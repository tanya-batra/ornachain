<?php

use Illuminate\Support\Facades\File;

function uploadImage($file, $folder, $oldFile = null)
{
    if (!$file) {
        return $oldFile; // keep old file path if no new file
    }

    // Delete old file if exists
    if ($oldFile && file_exists(public_path($oldFile))) {
        @unlink(public_path($oldFile));
    }

    $extension = $file->getClientOriginalExtension();
    $filename = date('Y_m_d_H_i_s') . '_' . uniqid() . '.' . $extension;

    $path = $folder . '/' . $filename;

    $file->move(public_path($folder), $filename);

    return $path;
}

/**
 * Return full URL of image.
 */
function imageUrl($path)
{
    return $path ? asset($path) : null;
}

function appendRoutes($file, $moduleName, $cleanLocation)
{
    $lowerModule = strtolower($moduleName);
    $namespaceModule = ucfirst($moduleName);

    if (!File::exists($file)) return;

    $content = File::get($file);

    // ─────────────────────────────────────────────
    // 1️⃣ Ensure ADMIN group exists only once
    // ─────────────────────────────────────────────
    if (!str_contains($content, "prefix' => 'admin'")) {
        $adminGroup = <<<TXT
        Route::group(['namespace' => 'Admin', 'middleware' => ['can:' . config('custom_middleware.view_admin'), 'auth:admin'], 'prefix' => 'admin', 'as' => 'admin.'], function () {

        });
        TXT;
        $content .= "\n\n" . $adminGroup;
    }

    // Refresh content
    $content = File::get($file);

    // ─────────────────────────────────────────────
    // 2️⃣ Build path groups (like master, city)
    // ─────────────────────────────────────────────
    $locationParts = $cleanLocation ? explode('/', $cleanLocation) : [];

    $baseIndent = "    "; // indentation
    $currentPath = "admin."; // for searching

    // 3️⃣ Check and insert each location group only if missing
    foreach ($locationParts as $part) {
        $ns = ucfirst($part);
        $prefix = strtolower($part);
        $as = strtolower($part) . ".";

        if (!str_contains($content, "as' => '{$as}'")) {
            // Insert this group INTO the parent group
            $pattern = "/(as' => '{$currentPath}'.*?function \(\) \{)/s";

            $insertGroup = "\n{$baseIndent}Route::group(['namespace' => '{$ns}', 'prefix' => '{$prefix}', 'as' => '{$as}'], function () {\n\n{$baseIndent}});\n";

            $content = preg_replace($pattern, "$1\n" . $insertGroup, $content, 1);
        }

        $currentPath = $as; // move deeper
    }

    // Refresh again
    File::put($file, $content);
    $content = File::get($file);

    // ─────────────────────────────────────────────
    // 4️⃣ Insert MODULE ROUTES inside the deepest group
    // ─────────────────────────────────────────────
    $finalPattern = "/(as' => '{$currentPath}'.*?function \(\) \{)/s";

    $controller = "\\App\\Http\\Controllers\\Admin" .
        ($cleanLocation ? "\\" . str_replace('/', '\\', $cleanLocation) : "") .
        "\\{$moduleName}Controller::class";

    $moduleRoutes = <<<TXT

    {$baseIndent}Route::group(['namespace' => '{$namespaceModule}', 'prefix' => '{$lowerModule}', 'as' => '{$lowerModule}.'], function () {
    {$baseIndent}    \$controller = {$controller};
    {$baseIndent}    Route::get('/', [\$controller, 'index'])->name('index')->middleware('check.permission:{$lowerModule},view');
    {$baseIndent}    Route::get('/add', [\$controller, 'create'])->name('add')->middleware('check.permission:{$lowerModule},create');
    {$baseIndent}    Route::post('/add', [\$controller, 'store'])->name('add')->middleware('check.permission:{$lowerModule},create');
    {$baseIndent}    Route::get('/edit/{id}', [\$controller, 'edit'])->name('edit')->middleware('check.permission:{$lowerModule},edit');
    {$baseIndent}    Route::post('/update', [\$controller, 'update'])->name('update')->middleware('check.permission:{$lowerModule},edit');
    {$baseIndent}    Route::get('/status/{id}/{active}', [\$controller, 'changeStatus'])->name('status')->middleware('check.permission:{$lowerModule},edit');
    {$baseIndent}    Route::get('/delete/{id}', [\$controller, 'delete'])->name('delete')->middleware('check.permission:{$lowerModule},delete');
    {$baseIndent}});

    TXT;

    // Insert only if this module is not already present
    if (!str_contains($content, "{$lowerModule}.index")) {
        $content = preg_replace($finalPattern, "$1\n" . $moduleRoutes, $content, 1);
    }

    File::put($file, $content);
}


function generateMigration($tableName, $fields, $dbTypes)
{
    $timestamp = date('Y_m_d_His');
    $fileName = database_path("migrations/{$timestamp}_create_{$tableName}_table.php");

    $columns = '';
    foreach ($fields as $i => $field) {
        $type = $dbTypes[$i] ?? 'string';
        $columns .= "            \$table->{$type}('{$field}')->nullable();\n";
    }

    $migrationTemplate = "<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('{$tableName}', function (Blueprint \$table) {
            \$table->id();
{$columns}
            // Default system fields
            \$table->boolean('is_active')->default(1);
            \$table->timestamps();
            \$table->softDeletes('deleted_at', 0);
            \$table->integer('created_by')->nullable();
            \$table->integer('updated_by')->nullable();
            \$table->integer('deleted_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('{$tableName}');
    }
};
";
    File::put($fileName, $migrationTemplate);
}

function appendSidebar($file, $moduleNameLower, $moduleName, $cleanLocation = null)
{
    if (!File::exists($file)) return;

    $content = File::get($file);

    // -----------------------------------------------------------
    // SAME LOGIC AS CONTROLLER (MUST MATCH EXACTLY)
    // -----------------------------------------------------------
    $cleanLocation = trim($cleanLocation, '/');   // e.g., "master/product"
    $locationPrefix = $cleanLocation
        ? 'admin.' . str_replace('/', '.', $cleanLocation)
        : 'admin';

    $fullRouteName = $locationPrefix . '.' . $moduleNameLower;

    // -----------------------------------------------------------
    // Sidebar Item HTML
    // -----------------------------------------------------------
    $moduleNameLower = strtolower($moduleName); // e.g., "product"
    $fullRouteName   = $cleanLocation
        ? str_replace('/', '.', 'admin/' . $cleanLocation) . '.' . $moduleNameLower
        : 'admin.' . $moduleNameLower;

    $menuItem = "
            @if(isset(\$permissions['{$moduleNameLower}']) && \$permissions['{$moduleNameLower}']->view)
                <li class=\"menu-item {{ request()->routeIs('{$fullRouteName}.*') ? 'open' : '' }}\">
                  <a href=\"{{ route('{$fullRouteName}.index') }}\" class=\"menu-link {{ request()->routeIs('{$fullRouteName}.*') ? 'active' : '' }}\">
                    <span class=\"material-symbols-outlined menu-icon\">auto_fix_high</span>
                    <span class=\"title\">{$moduleName}</span>
                  </a>
                </li>
            @endif
            ";


    // PREVENT DUPLICATE
    if (str_contains($content, "route('{$fullRouteName}.index')")) {
        return;
    }

    // -----------------------------------------------------------
    // INSERT ALWAYS JUST ABOVE </aside>
    // -----------------------------------------------------------
    $updated = preg_replace(
        '/(<\/aside>)/',
        $menuItem . "\n$1",
        $content,
        1
    );

    File::put($file, $updated);
}



function generateAddView($moduleName, $fields, $labels, $inputTypes, $required, $options, $cleanLocation)
{
    $lowerModule = strtolower($moduleName);

    $cleanLocation = trim($cleanLocation, '/');

    $locationPrefix = $cleanLocation ? 'admin.' . str_replace('/', '.', $cleanLocation) : 'admin';

    $routePrefix = $locationPrefix . '.' . $lowerModule;
    $viewPrefix  = $locationPrefix . '.' . $lowerModule;

    // Store inputs by type for fixed ordering
    $normalInputs = [];
    $radioCheckboxInputs = [];
    $textareaInputs = [];
    $fileInputs = [];

    foreach ($fields as $i => $f) {

        $label = $labels[$i];
        $type = $inputTypes[$i];
        $req = $required[$i] === 'yes' ? 'required' : '';
        $fieldOptions = $options[$i] ?? [];

        switch ($type) {

            case 'radio':
            case 'checkbox':
                $radioCheckboxInputs[] = [
                    'name' => $f,
                    'label' => $label,
                    'type' => $type,
                    'options' => $fieldOptions,
                    'required' => $req
                ];
                break;

            case 'textarea':
                $textareaInputs[] = [
                    'name' => $f,
                    'label' => $label,
                    'required' => $req
                ];
                break;

            case 'file':
            case 'image':
                $fileInputs[] = [
                    'name' => $f,
                    'label' => $label,
                    'required' => $req
                ];
                break;

            case 'select':
                $normalInputs[] = [
                    'name' => $f,
                    'label' => $label,
                    'type' => 'custom',
                    'required' => $req,
                    'options' => $fieldOptions
                ];
                break;

            default:
                $normalInputs[] = [
                    'name' => $f,
                    'label' => $label,
                    'type' => $type,
                    'required' => $req
                ];
                break;
        }
    }

    $formFields = '';

    // ---------------- NORMAL INPUTS FIRST ----------------
    $chunks = array_chunk($normalInputs, 4);

    foreach ($chunks as $chunk) {

        $formFields .= "<div class='row'>";

        foreach ($chunk as $input) {

            $requiredStar = $input['required'] ? "<span class='text-danger'>*</span>" : "";

            if ($input['type'] === 'custom') {

                $html = "
                <select class='form-select form-control @error(\"{$input['name']}\") is-invalid @enderror' name='{$input['name']}' {$input['required']}>
                    <option disabled selected>Select {$input['label']}</option>";
                foreach ($input['options'] as $op) {
                    $html .= "<option value='{$op}'>{$op}</option>";
                }

                $html .= "</select>

                @error('{$input['name']}')
                    <div class='invalid-feedback'>{{ \$message }}</div>
                @enderror";
            } else {

                $html = "
                <input type='{$input['type']}' 
                       class='form-control @error(\"{$input['name']}\") is-invalid @enderror' 
                       name='{$input['name']}' 
                       value='{{ old(\"{$input['name']}\") }}' 
                       {$input['required']}>

                @error('{$input['name']}')
                    <div class='invalid-feedback'>{{ \$message }}</div>
                @enderror";
            }

            $formFields .= "
            <div class='col-lg-3'>
                <div class='form-group mb-4'>
                    <label class='label'>{$input['label']} {$requiredStar}</label>
                    {$html}
                </div>
            </div>";
        }

        $formFields .= "</div>";
    }

    // ---------------- RADIO / CHECKBOX AFTER NORMAL INPUTS ----------------
    foreach ($radioCheckboxInputs as $r) {

        $requiredStar = $r['required'] ? "<span class='text-danger'>*</span>" : "";

        $formFields .= "<div class='row'><div class='col-lg-6'>
            <label class='label'>{$r['label']} {$requiredStar}</label>
            <div class='d-flex gap-4'>";

        foreach ($r['options'] as $k => $op) {

            $id = $r['name'] . '_' . $k;
            $nameAttr = $r['type'] === 'checkbox' ? $r['name'] . '[]' : $r['name'];

            $formFields .= "
            <div class='form-check'>
                <input class='form-check-input @error(\"{$r['name']}\") is-invalid @enderror' type='{$r['type']}' name='{$nameAttr}' value='{$op}'  id='{$id}'>
                <label class='form-check-label' for='{$id}'>{$op}</label>
            </div>";
        }

        $formFields .= "</div>
        @error('{$r['name']}')
            <div class='invalid-feedback d-block'>{{ \$message }}</div>
        @enderror
        </div></div>";
    }

    // ---------------- TEXTAREA (3rd) ----------------
    foreach ($textareaInputs as $t) {

        $requiredStar = $t['required'] ? "<span class='text-danger'>*</span>" : "";

        $formFields .= "
        <div class='row'>
            <div class='col-lg-12'>
                <div class='form-group mb-4'>
                    <label class='label'>{$t['label']} {$requiredStar}</label>

                    <textarea class='form-control @error(\"{$t['name']}\") is-invalid @enderror' 
                              name='{$t['name']}' {$t['required']}>{{ old('{$t['name']}') }}</textarea>

                    @error('{$t['name']}')
                        <div class='invalid-feedback'>{{ \$message }}</div>
                    @enderror
                </div>
            </div>
        </div>";
    }

    // ---------------- FILE/IMAGE (LAST) ----------------
    foreach ($fileInputs as $fi) {

        $requiredStar = $fi['required'] ? "<span class='text-danger'>*</span>" : "";

        $formFields .= "
        <div class='row'>
            <div class='col-lg-12'>
                <div class='form-group mb-4'>
                    <label class='label'>{$fi['label']} {$requiredStar}</label>

                    <x-image-upload name='{$fi['name']}' id='{$fi['name']}' 
                        class='@error(\"{$fi['name']}\") is-invalid @enderror' />

                    @error('{$fi['name']}')
                        <div class='invalid-feedback d-block'>{{ \$message }}</div>
                    @enderror
                </div>
            </div>
        </div>";
    }

    // --- FINAL BLADE VIEW ---
    return "@extends('partials.main')
            @section('title', '{$moduleName} Add')
            @section('content')
                    <div class='main-content-container overflow-hidden'>
                        <div class='d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4'>
                            <h3 class='mb-0'>{$moduleName}</h3>
                            <nav style=\"--bs-breadcrumb-divider: '>';\">
                                <ol class='breadcrumb mb-0'>
                                    <li class='breadcrumb-item'>
                                        <a href='{{ route(\"admin.dashboard\") }}'> 
                                           <i class='ri-home-4-line fs-18 text-primary me-1'></i> Dashboard
                                        </a>
                                    </li>
                                    <li class='breadcrumb-item active'> <span class='fw-medium'>{$moduleName}</span> </li>
                                    <li class='breadcrumb-item active'> <span class='fw-medium'>{$moduleName} Add</span> </li>
                                </ol>
                            </nav>
                        </div>

                            <div class='card custom-shadow rounded-3 bg-white border mb-4'>
                                <div class='card-body p-0'>
                                    <div class='p-4'>
                                       <form method='post' action='{{ route(\"{$routePrefix}.add\") }}' enctype='multipart/form-data'>
                                            @csrf
                                            {$formFields}
                                            <div class='d-flex flex-wrap gap-3 justify-content-end mt-5'>
                                                <a href='{{ route(\"{$routePrefix}.index\") }}' class='btn btn-danger px-4'>Cancel</a>
                                                <button type='submit' class='btn btn-primary px-4'>Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                    </div>       
                @endsection";
}



function generateEditView($moduleName, $fields, $labels, $inputTypes, $required, $options, $cleanLocation)
{
    $lowerModule = strtolower($moduleName);

    $cleanLocation = trim($cleanLocation, '/');

    $locationPrefix = $cleanLocation ? 'admin.' . str_replace('/', '.', $cleanLocation) : 'admin';

    $routePrefix = $locationPrefix . '.' . $lowerModule;
    $viewPrefix  = $locationPrefix . '.' . $lowerModule;


    $formFields = '';

    // Sorted groups
    $normalInputs = [];
    $radioCheckboxInputs = [];
    $textareaInputs = [];
    $fileInputs = [];

    foreach ($fields as $i => $f) {

        $label = $labels[$i];
        $type = $inputTypes[$i];
        $req = $required[$i] === 'yes' ? 'required' : '';
        $fieldOptions = $options[$i] ?? [];

        switch ($type) {

            // -------------------- DATE --------------------
            case 'date':
                $html = "
                    <input type='date' 
                        name='{$f}' 
                        class='form-control h-55 text-dark ps-5 h-58 @error(\"{$f}\") is-invalid @enderror' 
                        value='{{ old(\"{$f}\", \$model->{$f}) }}' {$req}>

                    <i class='ri-calendar-line position-absolute top-50 translate-middle-y fs-20 text-gray-light ps-20'></i>
                ";

                $normalInputs[] = [
                    'name' => $f,
                    'label' => $label,
                    'type' => 'custom',
                    'required' => $req,
                    'html' => $html
                ];
                break;

            // -------------------- SELECT --------------------
            case 'select':
                $selectHtml = "<select class='form-select form-control @error(\"{$f}\") is-invalid @enderror' 
                                name='{$f}' {$req}>
                                <option disabled>Select {$label}</option>";

                foreach ($fieldOptions as $op) {
                    $selectHtml .= "<option value='{$op}' {{ old('{$f}', \$model->{$f}) == '{$op}' ? 'selected' : '' }}>
                                        {$op}
                                   </option>";
                }
                $selectHtml .= "</select>";

                $normalInputs[] = [
                    'name' => $f,
                    'label' => $label,
                    'type' => 'custom',
                    'required' => $req,
                    'html' => $selectHtml
                ];
                break;

            // -------------------- RADIO / CHECKBOX --------------------
            case 'radio':
            case 'checkbox':
                $radioCheckboxInputs[] = [
                    'name' => $f,
                    'label' => $label,
                    'type' => $type,
                    'options' => $fieldOptions,
                    'required' => $req
                ];
                break;

            // -------------------- TEXTAREA --------------------
            case 'textarea':
                $textareaInputs[] = [
                    'name'   => $f,
                    'label'  => $label,
                    'required' => $req
                ];
                break;

            // -------------------- IMAGE --------------------
            case 'image':
                $fileInputs[] = [
                    'name'  => $f,
                    'label' => $label
                ];
                break;

            // -------------------- NORMAL INPUTS --------------------
            default:
                $normalInputs[] = [
                    'name' => $f,
                    'label' => $label,
                    'type'  => $type,
                    'required' => $req
                ];
                break;
        }
    }

    // ----------------------------------------------------------
    // 1. NORMAL INPUTS (text/number/date/select) – 4 per row
    // ----------------------------------------------------------
    $chunks = array_chunk($normalInputs, 4);
    foreach ($chunks as $chunk) {

        $formFields .= "<div class='row'>";

        foreach ($chunk as $input) {

            $html = $input['html'] ??
                "<input type='{$input['type']}' 
                    class='form-control @error(\"{$input['name']}\") is-invalid @enderror' 
                    name='{$input['name']}' 
                    value='{{ old(\"{$input['name']}\", \$model->{$input['name']}) }}'
                    {$input['required']}>";

            $formFields .= "
            <div class='col-lg-3'>
                <div class='form-group mb-4'>
                    <label class='label'>
                        {$input['label']}" . ($input['required'] ? " <span class='text-danger'>*</span>" : "") . "
                    </label>
                    {$html}
                    @error('{$input['name']}')<span class='text-danger small'>{{ \$message }}</span>@enderror
                </div>
            </div>";
        }

        $formFields .= "</div>";
    }

    // ----------------------------------------------------------
    // 2. RADIO & CHECKBOX
    // ----------------------------------------------------------
    foreach ($radioCheckboxInputs as $r) {

        $formFields .= "<div class='row'>
            <div class='col-lg-6'>
                <label class='label'>
                    {$r['label']}" . ($r['required'] ? " <span class='text-danger'>*</span>" : "") . "
                </label>
                <div class='d-flex gap-4'>
        ";

        foreach ($r['options'] as $k => $op) {

            $id = $r['name'] . '_' . $k;
            $nameAttr = $r['type'] === 'checkbox' ? $r['name'] . '[]' : $r['name'];

            $checked = $r['type'] === 'checkbox'
                ? "{{ in_array('{$op}', old('{$r['name']}', json_decode(\$model->{$r['name']}, true) ?? [])) ? 'checked' : '' }}"
                : "{{ old('{$r['name']}', \$model->{$r['name']}) == '{$op}' ? 'checked' : '' }}";

            $formFields .= "
                <div class='form-check'>
                    <input class='form-check-input' 
                        type='{$r['type']}' 
                        name='{$nameAttr}' 
                        value='{$op}' 
                        id='{$id}' 
                        {$checked}>
                    <label class='form-check-label' for='{$id}'>{$op}</label>
                </div>";
        }

        $formFields .= "
                </div>
            </div>
        </div>";
    }

    // ----------------------------------------------------------
    // 3. TEXTAREA
    // ----------------------------------------------------------
    foreach ($textareaInputs as $t) {

        $formFields .= "
        <div class='row'>
            <div class='col-lg-12'>
                <div class='form-group mb-4'>
                    <label class='label'>{$t['label']}</label>
                    <textarea 
                        class='form-control @error(\"{$t['name']}\") is-invalid @enderror' 
                        name='{$t['name']}' {$t['required']}>{{ old('{$t['name']}', \$model->{$t['name']}) }}</textarea>
                </div>
            </div>
        </div>";
    }

    // ----------------------------------------------------------
    // 4. FILE / IMAGE (Always Last)
    // ----------------------------------------------------------
    foreach ($fileInputs as $fi) {

        $formFields .= "
        <div class='row mb-4'>
            <div class='col-lg-12'>
                <x-image-upload 
                    name=\"{$fi['name']}\" 
                    id=\"{$fi['name']}\" 
                    :default=\"\$model->{$fi['name']} ? asset(\$model->{$fi['name']}) : asset('images/default.png')\" 
                />
            </div>
        </div>";
    }

    // ----------------------------------------------------------
    // FINAL BLADE RETURN
    // ----------------------------------------------------------
    return "@extends('partials.main')
    @section('title', '{$moduleName} Edit')
    @section('content')

    <div class='main-content-container overflow-hidden'>

    <!-- Page Title + Breadcrumb -->
    <div class='d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4'>
        <h3 class='mb-0'>{$moduleName} Edit</h3>

        <nav style=\"--bs-breadcrumb-divider: '>';\">
            <ol class='breadcrumb mb-0'>
                <li class='breadcrumb-item'>
                    <a href='{{ route(\"admin.dashboard\") }}'>
                        <i class='ri-home-4-line fs-18 text-primary me-1'></i> Dashboard
                    </a>
                </li>
                <li class='breadcrumb-item active' aria-current='page'>
                    <span class='fw-medium'>{$moduleName}</span>
                </li>
                <li class='breadcrumb-item active' aria-current='page'>
                    <span class='fw-medium'>{$moduleName} Edit</span>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Card -->
    <div class='card custom-shadow rounded-3 bg-white border mb-4'>
        <div class='card-body p-0'>
            <div class='p-4'>

                <!-- FORM START -->
                <form method='post' action='{{ route(\"{$routePrefix}.update\") }}' enctype='multipart/form-data'>
                    @csrf
                    <input type='hidden' name='id' value='{{ \$model->id }}'>

                    {$formFields}

                    <!-- ACTION BUTTONS -->
                    <div class='d-flex justify-content-end gap-3 mt-5'>
                        <a href='{{ route(\"{$routePrefix}.index\") }}' class='btn btn-danger px-4'>Cancel</a>
                        <button type='submit' class='btn btn-primary px-4'>Update</button>
                    </div>

                </form>
                <!-- FORM END -->
            </div>
        </div>
    </div>
    </div>
    @endsection";
}


function generateIndexView($moduleName, $fields, $cleanLocation)
{
    $lowerModule = strtolower($moduleName);

    $cleanLocation = trim($cleanLocation, '/');

    $locationPrefix = $cleanLocation ? 'admin.' . str_replace('/', '.', $cleanLocation) : 'admin';

    $routePrefix = $locationPrefix . '.' . $lowerModule;
    $viewPrefix  = $locationPrefix . '.' . $lowerModule;

    $tableHeaders = '';
    $tableRows = '';

    foreach ($fields as $f) {
        $tableHeaders .= "<th class='bg-transparent'>" . ucfirst($f) . "</th>";
        $tableRows .= "<td> <div class='d-flex align-items-center'>
                                <div class='flex-grow-1 '>
                                 {{\$row?ucfirst(\$row->{$f}):''}}
                                </div>
                                </div>
                        </td>";
    }

    return "@extends('partials.main')
    @section('title', '{$moduleName} List')
     @section('content')

    <div class='main-content-container overflow-hidden'>

    <!-- PAGE TITLE + BREADCRUMB -->
    <div class='d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4'>
        <h3 class='mb-0'>{$moduleName} List</h3>

        <nav style=\"--bs-breadcrumb-divider: '>';\">
            <ol class='breadcrumb mb-0'>
                <li class='breadcrumb-item'>
                    <a href='{{ route(\"admin.dashboard\") }}'>Dashboard</a>
                </li>
                <li class='breadcrumb-item active'>
                    <span class='fw-medium'>{$moduleName}</span>
                </li>
                <li class='breadcrumb-item active'>
                    <span class='fw-medium'>{$moduleName} List</span>
                </li>
            </ol>
        </nav>
    </div>

    @include('partials.toaster')

    <!-- CARD START -->
    <div class='card custom-shadow rounded-3 bg-white border mb-4'>

        <!-- TOP BAR: SEARCH + ADD BUTTON -->
        <div class='d-flex justify-content-between align-items-center flex-wrap gap-3 custom-padding-30 border-bottom pb-4'>

            <h3 class='mb-0'></h3>

            <div class='d-flex align-items-center' style='margin-right: 10px;'>

                <form class='position-relative table-src-form me-3'>
                    <input type='text' class='form-control border-0' 
                           id='SearchControl' 
                           style='width: 220px;'
                           placeholder='Search for a record...'>
                    <i class='material-symbols-outlined position-absolute top-50 start-0 translate-middle-y'>search</i>
                </form>
           @if(isset(\$permissions['{$lowerModule}']) && \$permissions['{$lowerModule}']->create)
                <a href='{{ route(\"{$routePrefix}.add\") }}'
                   class='btn btn-outline-primary py-1 px-3 px-sm-4 fs-14 fw-medium rounded-3 hover-bg'>
                    <span class='py-sm-1 d-block'>
                        <i class='ri-add-line d-none d-sm-inline-block'></i>
                        <span>Add New {$moduleName}</span>
                    </span>
                </a>
                @endif

            </div>
        </div>

        <!-- TABLE SECTION -->
        <div class='default-table-area style-three employee-list for-data-table'>
            <div class='table-responsive px-3 pb-3'>
                <table class='table align-middle border-0' id='myTable'>

                    <thead class='border-bottom'>
                        <tr>
                            <th class='bg-transparent'>ID</th>
                            {$tableHeaders}
                             @if(
                            (isset(\$permissions['{$lowerModule}']) && (\$permissions['{$lowerModule}']->edit || \$permissions['{$lowerModule}']->delete))
                            )
                            <th class='bg-transparent text-end pe-4'>Status</th>
                            <th class='bg-transparent text-end pe-4'>Action</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @foreach(\$model as \$key => \$row)
                        <tr>
                            <td class='fw-medium'>{{ \$loop->iteration }}</td>

                            {$tableRows}
                            <td>
                                <div class='d-flex align-items-center'>
                                    <div class='flex-grow-1'>
                                        @if(\$row && \$row->is_active == 1)
                                        <span class='d-inline-block py-1 px-2 bg-success bg-opacity-10 rounded-2 text-success'>
                                            Active
                                        </span>
                                        @else
                                        <span class='d-inline-block py-1 px-2 bg-danger bg-opacity-10 rounded-2 text-danger'>
                                            Inactive
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                           <td>
                                  <div class='d-flex align-items-center gap-2'>
                                    @if(isset(\$permissions['{$lowerModule}']) && \$permissions['{$lowerModule}']->edit)
                                    <a href='{{ route(\"{$routePrefix}.edit\", \$row->id) }}'
                                       class='ps-0 border-0 bg-transparent lh-1'>
                                        <i class='material-symbols-outlined fs-18 text-body'>edit</i>
                                    </a>
                                    @endif
                                   @if(isset(\$permissions['{$lowerModule}']) && \$permissions['{$lowerModule}']->edit)
                                    @if(\$row->is_active == 1)
                                          <a href='{{ route(\"{$routePrefix}.status\", ['id' => \$row->id, 'active' => 0]) }}'
                                        class='ps-0 border-0 bg-transparent lh-1'>
                                        <i class='material-symbols-outlined fs-18 text-success'>check</i>
                                    </a>
                                    @else
                                     <a href='{{ route(\"{$routePrefix}.status\", ['id' => \$row->id, 'active' => 1]) }}'
                                        class='ps-0 border-0 bg-transparent lh-1'>
                                        <i class='material-symbols-outlined fs-18 text-danger'>close</i>
                                    </a>
                                    @endif
                                    @endif
                                     @if(isset(\$permissions['{$lowerModule}']) && \$permissions['{$lowerModule}']->delete)
                                    <a href='javascript:void(0);'
                                       data-url='{{ route(\"{$routePrefix}.delete\", \$row->id) }}'
                                       onclick='showSweetAlert(this.dataset.url)'>
                                        <i class='material-symbols-outlined fs-18 text-danger'>delete</i>
                                    </a>
                                    @endif
                                </div>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>

    </div>

   </div>

   @endsection";
}

function generateController($moduleName, $fields, $cleanLocation = '')
{
    $modelName = $moduleName;
    $lowerModule = strtolower($moduleName);
    $cleanLocation = trim($cleanLocation, '/');

    // Build controller namespace
    $controllerNamespace = 'App\Http\Controllers\Admin';
    if ($cleanLocation !== '') {
        $segments = explode('/', $cleanLocation);
        foreach ($segments as $seg) {
            $controllerNamespace .= '\\' . ucfirst($seg);
        }
    }

    // Build model namespace
    $modelNamespace = 'App\Models';
    if ($cleanLocation !== '') {
        $segments = explode('/', $cleanLocation);
        foreach ($segments as $seg) {
            $modelNamespace .= '\\' . ucfirst($seg);
        }
    }

    // Build route & view prefixes
    $locationPrefix = $cleanLocation ? 'admin.' . str_replace('/', '.', $cleanLocation) : 'admin';
    $routePrefix = $locationPrefix . '.' . $lowerModule;
    $viewPrefix  = $locationPrefix . '.' . $lowerModule;

    // Check for image field
    $hasImage = in_array('image', $fields);

    // Validation rules & messages
    $validationRules = [];
    $validationMessages = [];
    foreach ($fields as $field) {
        if ($field === 'image') continue;
        $validationRules[] = "'{$field}' => 'required'";
        $validationMessages[] = "'{$field}.required' => '" . ucfirst(str_replace('_', ' ', $field)) . " is required.'";
    }

    // Assign fields (non-image)
    $assignFields = implode("\n", array_map(function ($f) {
        if ($f === 'image') return "";
        return "            \$model->$f = \$request->$f;";
    }, $fields));

    // Image upload code
    $imageUploadCode = $hasImage ? "
            if (\$request->hasFile('image')) {
                \$model->image = uploadImage(\$request->file('image'), 'images/{$lowerModule}');
            }
          " : "";

    return "<?php

                namespace {$controllerNamespace};

                use App\Http\Controllers\Controller;
                use {$modelNamespace}\\{$modelName};
                use Illuminate\Http\Request;
                use Illuminate\Support\Facades\DB;

                class {$moduleName}Controller extends Controller
                {
                    public function index()
                    {
                        try {
                               \$model = {$modelName}::all();
                                return view('{$viewPrefix}.index', compact('model'));
                            } catch (\\Throwable \$e) {
                                return redirect()->back()->with('error', 'Unable to load data.');
                             }
                    }

                    public function create()
                    {
                        return view('{$viewPrefix}.add');
                    }

                    public function store(Request \$request)
                    {
                        \$validatedData = \$request->validate([
                        " . implode(",\n            ", $validationRules) . "
                        ], [
                          " . implode(",\n            ", $validationMessages) . "
                        ]);

                        DB::beginTransaction();
                        try
                         {
                               \$model = new {$modelName}();

                                $assignFields

                                $imageUploadCode

                                if (\$model->save()) 
                                {
                                    DB::commit();
                                    return redirect()->route('{$routePrefix}.index')->with('success', '{$moduleName} added successfully.');
                                }
                                else
                                {
                                    DB::rollback();
                                    return redirect()->back()->with('error', 'Failed to add {$moduleName}.');
                                }
                            } catch (\\Throwable \$e)
                                {
                                    DB::rollback();
                                    return redirect()->back()->with('error', 'Something went wrong while adding {$moduleName}.');
                                }
                 }

    public function edit(\$id)
    {
        try {
            \$model = {$modelName}::findOrFail(\$id);
            return view('{$viewPrefix}.edit', compact('model'));
        } catch (\\Throwable \$e) {
            return redirect()->route('{$routePrefix}.index')->with('error', 'Record not found.');
        }
    }

    public function update(Request \$request)
    {
        \$validatedData = \$request->validate([
            " . implode(",\n            ", $validationRules) . "
        ], [
            " . implode(",\n            ", $validationMessages) . "
        ]);

        DB::beginTransaction();
        try {
            \$model = {$modelName}::find(\$request->id);

            if (!\$model) {
                return redirect()->route('{$routePrefix}.index')->with('error', '{$moduleName} not found.');
            }

            $assignFields

           $imageUploadCode

            if (\$model->save()) {
                DB::commit();
                return redirect()->route('{$routePrefix}.index')->with('success', '{$moduleName} updated successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to update {$moduleName}.');
            }
        } catch (\\Throwable \$e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while updating {$moduleName}.');
        }
    }

    public function delete(\$id)
    {
        DB::beginTransaction();
        try {
            \$model = {$modelName}::find(\$id);

            if (!\$model) {
                return redirect()->route('{$routePrefix}.index')->with('error', '{$moduleName} not found.');
            }

            if (\$model->delete()) {
                DB::commit();
                return redirect()->route('{$routePrefix}.index')->with('success', '{$moduleName} deleted successfully.');
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to delete {$moduleName}.');
            }
        } catch (\\Throwable \$e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while deleting {$moduleName}.');
        }
    }

        public function changeStatus(\$id, \$active)
    {
        DB::beginTransaction();

        try {
            \$model = {$moduleName}::find(\$id);

            if (!\$model) {
                return redirect()->route('{$routePrefix}.index')->with('error', '{$moduleName} not found.');
            }
            // Active (1) or Inactive (0)
            \$model->is_active = \$active;

            if (\$model->save()) {
                DB::commit();

                if (\$active == 1) {
                    return redirect()->route('{$routePrefix}.index')->with('success', '{$moduleName} Active successfully.');
                } else {
                    return redirect()->route('{$routePrefix}.index')->with('success', '{$moduleName} Inactive successfully.');
                }
            } else {
                DB::rollback();
                return redirect()->back()->with('error', 'Failed to change status.');
            }
        } catch (\Throwable \$e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Something went wrong while changing status.');
        }
    }
}
";
}
