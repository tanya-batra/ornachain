@extends('partials.main')
@section('title', 'Module Generator')
@section('content')

<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h3 class="mb-0">Module Generator</h3>
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item">
                    <a href="{{route('admin.dashboard')}}" class="d-flex align-items-center text-decoration-none">
                        <i class="ri-home-4-line fs-18 text-primary me-1"></i>
                        <span class="text-secondary fw-medium hover">Dashboard</span>
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <span class="fw-medium">Module Generator</span>
                </li>
            </ol>
        </nav>
    </div>

    <div class="card custom-shadow rounded-3 bg-white border mb-4">
        <div class="card-body p-0">
            <div class="p-4">
                <form action="{{ route('admin.generator.generate') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group mb-4">
                                <label class="label text-secondary">Module Name <span class="text-danger">*</span></label>
                                <input name="module_name" type="text" required class="form-control h-45">
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="form-group mb-4">
                                <label class="label text-secondary">Table Name <span class="text-danger">*</span></label>
                                <input name="table_name" type="text" required class="form-control h-45">
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="form-group mb-4">
                                <label class="label text-secondary">Module Location <span class="text-danger">*</span></label>
                                <select name="module_location" class="form-control h-45">
                                    <option value="admin">admin</option>
                                    <option value="admin/master">admin/master</option>
                                    <option value="admin/modules">admin/modules</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- FIRST ROW -->
                    <div id="fields_area">
                        @include('admin.generator.field_row', ['index' => 0])
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success px-5 py-2 mt-3">Generate Module</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function addFieldRow() {
        let index = document.querySelectorAll('.field-row').length;

        let html = `
<div class="row field-row mb-4 align-items-end">

    <div class="col-lg-2">
        <label>Field Name <span class="text-danger">*</span></label>
        <input type="text" name="field_name[]" class="form-control h-45" required>
    </div>

    <div class="col-lg-2">
        <label>Field Label <span class="text-danger">*</span></label>
        <input type="text" name="field_label[]" class="form-control h-45" required>
    </div>

    <div class="col-lg-2">
        <label>Input Type <span class="text-danger">*</span></label>
        <select name="input_type[]" class="form-control h-45 input-type">
            <option value="text">Text</option>
            <option value="number">Number</option>
            <option value="textarea">Textarea</option>
            <option value="select">Dropdown</option>
            <option value="radio">Radio</option>
            <option value="checkbox">Checkbox</option>
            <option value="file">File Upload</option>
            <option value="date">Date</option>
        </select>
    </div>

    <div class="col-lg-2">
        <label>DB Type <span class="text-danger">*</span></label>
        <select name="db_type[]" class="form-control h-45">
            <option value="string">string</option>
            <option value="bigint">bigint</option>
            <option value="integer">integer</option>
            <option value="text">text</option>
            <option value="longText">longText</option>
            <option value="date">date</option>
            <option value="boolean">boolean</option>
        </select>
    </div>

    <div class="col-lg-2">
        <label>Required <span class="text-danger">*</span></label>
        <select name="required[]" class="form-control h-45">
            <option value="yes">Yes</option>
            <option value="no">No</option>
        </select>
    </div>

    <!-- Options -->
    <div class="col-lg-4 options-box mt-3" style="display:none;">
        <label>Options</label>
        <div class="option-wrapper">
            <input type="text" name="options[${index}][]" class="form-control h-45 mb-2" placeholder="Option Value">
        </div>
        <button type="button" class="btn btn-sm btn-dark add-option-btn">+ Add Option</button>
    </div>

    <!-- Buttons -->
   <div class="col-lg-2 mt-3 d-flex gap-2">
        <button type="button" onclick="addFieldRow()" class="btn btn-primary h-45 w-50">+ Add</button>
        <button type="button" onclick="deleteFieldRow(this)" class="btn btn-danger h-45 w-50">Delete</button>
    </div>

</div>`;

        document.getElementById('fields_area').insertAdjacentHTML('beforeend', html);
    }

    // Delete row
    function deleteFieldRow(btn) {
        let rows = document.querySelectorAll('.field-row');
        if (rows.length === 1) {
            alert("You cannot delete the only row.");
            return;
        }
        btn.closest('.field-row').remove();
    }

    // Show/hide options based on input type
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('input-type')) {
            let row = e.target.closest('.field-row');
            let box = row.querySelector('.options-box');

            if (['select', 'multiselect', 'radio', 'checkbox'].includes(e.target.value)) {
                box.style.display = 'block';
            } else {
                box.style.display = 'none';
            }
        }
    });

    // Add new option
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-option-btn')) {
            let row = e.target.closest('.field-row');
            let index = [...document.querySelectorAll('.field-row')].indexOf(row);
            let wrap = row.querySelector('.option-wrapper');

            wrap.insertAdjacentHTML('beforeend',
                `<input type="text" name="options[${index}][]" class="form-control h-45 mb-2" placeholder="Option Value">`
            );
        }
    });
</script>

@endsection