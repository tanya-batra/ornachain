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
            <input type="text" name="options[{{ $index }}][]" class="form-control h-45 mb-2" placeholder="Option Value">
        </div>
        <button type="button" class="btn btn-sm btn-dark add-option-btn">+ Add Option</button>
    </div>

    <!-- Buttons (add + delete) -->
    <div class="col-lg-2 mt-3 d-flex gap-2">
        <button type="button" onclick="addFieldRow()" class="btn btn-primary h-45 w-50">+ Add</button>
        <button type="button" onclick="deleteFieldRow(this)" class="btn btn-danger h-45 w-50">Delete</button>
    </div>
</div>