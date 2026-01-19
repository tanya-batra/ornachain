<div class="row">
    <div class="col-md-6">
        <div class="form-group mb-4">
            <label class="label">{{ $label }}</label>

            <div class="form-control h-100 w-100 text-center position-relative p-4 p-lg-5">
                <label for="{{ $id }}" class="file-upload mb-0">
                    <i class="ri-folder-image-line bg-primary bg-opacity-10 p-2 rounded-1 text-primary"></i>
                    <span class="d-block text-body fs-14">
                        Drag & drop or <span class="text-primary">Browse</span>
                    </span>
                </label>
                <input id="{{ $id }}" name="{{ $name ?? 'image' }}" type="file"
                    class="d-none" accept="image/*"
                    onchange="previewImage(event, '{{ $id }}-preview')" />
            </div>

            @error($name)
            <span class="text-danger small">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="col-md-4">
        <img id="{{ $id }}-preview" src="{{ $default ?? '' }}" class="img-thumbnail mt-4" style="max-width:120px; display: <?php echo (isset($default) && $default != '') ? 'block' : 'none'; ?>;">
    </div>
</div>

<script>
    function previewImage(event, previewId) {
        const output = document.getElementById(previewId);
        output.src = URL.createObjectURL(event.target.files[0]);
        output.style.display = 'block';
    }
</script>