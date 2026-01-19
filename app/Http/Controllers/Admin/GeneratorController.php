<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;

class GeneratorController extends Controller
{
    public function index()
    {
        return view('admin.generator.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'module_name'     => 'required|string',
            'table_name'      => 'required|string',
            'module_location' => 'required|string', // admin OR admin/master
            'field_name.*'    => 'required|string',
            'field_label.*'   => 'required|string',
            'input_type.*'    => 'required|string',
            'db_type.*'       => 'required|string',
            'required.*'      => 'required|string',
        ]);

        // VARIABLES
        $moduleName      = ucfirst($request->module_name);
        $moduleNameLower = strtolower($moduleName);
        $tableName       = $request->table_name;

        // Remove "admin/" → so admin/master → master
        $cleanLocation = preg_replace('#^admin/?#', '', $request->module_location);

        $fields         = $request->field_name;
        $labels         = $request->field_label;
        $inputTypes     = $request->input_type;
        $dbTypes        = $request->db_type;
        $requiredFields = $request->required;
        $options        = $request->options ?? [];


        // 1️⃣ CONTROLLER DIRECTORY + NAMESPACE
        $controllerBase = app_path("Http/Controllers/Admin");
        $controllerNamespace = "App\Http\Controllers\Admin";

        if ($cleanLocation !== "") {
            $segments = explode('/', $cleanLocation);

            foreach ($segments as $segment) {
                $controllerBase .= '/' . ucfirst($segment);
                $controllerNamespace .= '\\' . ucfirst($segment);
            }
        }

        if (!File::exists($controllerBase)) {
            File::makeDirectory($controllerBase, 0755, true);
        }

        $controllerPath = $controllerBase . "/{$moduleName}Controller.php";


        // 2️⃣ MODEL DIRECTORY + NAMESPACE
        $modelBase = app_path("Models");
        $modelNamespace = "App\Models";

        if ($cleanLocation !== "") {
            $segments = explode('/', $cleanLocation);

            foreach ($segments as $segment) {
                $modelBase .= '/' . ucfirst($segment);
                $modelNamespace .= '\\' . ucfirst($segment);
            }
        }

        if (!File::exists($modelBase)) {
            File::makeDirectory($modelBase, 0755, true);
        }

        $modelPath = $modelBase . "/{$moduleName}.php";

        // Create Model File
        if (!File::exists($modelPath)) {
            $modelTemplate = "<?php

namespace {$modelNamespace};

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\SoftDeletes;

class {$moduleName} extends Model
{
    use SoftDeletes;

    protected \$table = '{$tableName}';
}
";
            File::put($modelPath, $modelTemplate);
        }


        // 3️⃣ VIEW DIRECTORY
        $viewPath = resource_path('views/admin/' . ($cleanLocation ? $cleanLocation . '/' : '') . $moduleNameLower);

        if (!File::exists($viewPath)) {
            File::makeDirectory($viewPath, 0755, true);
        }

        // 4️⃣ CREATE CONTROLLER
        if (!File::exists($controllerPath)) {
            $content = generateController($moduleName, $fields, $cleanLocation, $controllerNamespace);
            File::put($controllerPath, $content);
        }

        // 5️⃣ CREATE VIEWS
        File::put($viewPath . '/add.blade.php', generateAddView($moduleName, $fields, $labels, $inputTypes, $requiredFields, $options, $cleanLocation));
        File::put($viewPath . '/edit.blade.php', generateEditView($moduleName, $fields, $labels, $inputTypes, $requiredFields, $options, $cleanLocation));
        File::put($viewPath . '/index.blade.php', generateIndexView($moduleName, $fields, $cleanLocation));

        // 6️⃣ APPEND ROUTES
        appendRoutes(base_path('routes/web.php'), $moduleName, $cleanLocation);

        // 7️⃣ GENERATE MIGRATION
        generateMigration($tableName, $fields, $dbTypes);
        Artisan::call('migrate', ['--force' => true]);

        // 8️⃣ SIDEBAR UPDATE
        appendSidebar(resource_path('views/partials/sidebar.blade.php'), $moduleNameLower, $moduleName, $cleanLocation);
        return redirect()->back()->with('success', 'Module generated successfully!');
    }
}
