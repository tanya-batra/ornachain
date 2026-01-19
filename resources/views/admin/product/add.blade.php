@extends('partials.main')
@section('title', 'Product Add')
@section('content')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
    .select2-container--default .select2-selection--multiple {
        height: 46% !important;
    }
</style>
<div class='main-content-container overflow-hidden'>
    <div class='d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4'>
        <h3 class='mb-0'>Product</h3>
        <nav style="--bs-breadcrumb-divider: '>';">
            <ol class='breadcrumb mb-0'>
                <li class='breadcrumb-item'>
                    <a href='{{ route("admin.dashboard") }}'>
                        <i class='ri-home-4-line fs-18 text-primary me-1'></i> Dashboard
                    </a>
                </li>
                <li class='breadcrumb-item active'> <span class='fw-medium'>Product</span> </li>
                <li class='breadcrumb-item active'> <span class='fw-medium'>Product Add</span> </li>
            </ol>
        </nav>
    </div>

    <div class='card custom-shadow rounded-3 bg-white border mb-4'>
        <div class='card-body p-0'>
            <div class='p-4'>
                <form method='post' action='{{ route("admin.product.add") }}' enctype='multipart/form-data'>
                    @csrf
                    <div class='row'>
                        <div class='col-lg-4'>
                            <div class='form-group mb-4'>
                                <label class='label'>Category Name <span class='text-danger'>*</span></label>
                                <select name="category_id" class="form-select form-control" aria-label="Select Genre" id="category_id" required>
                                    <option value="" selected disabled>Select Category</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ ucfirst($category->name) }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <div class='invalid-feedback'>{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class='col-lg-4'>
                            <div class='form-group mb-4'>
                                <label class='label'>Sub Category Name <span class='text-danger'>*</span></label>
                                <select name="sub_category_id" class="form-select form-control" aria-label="Select Genre" id="sub_category_id" required>
                                    <option value="" selected disabled>Select Sub Category</option>
                                </select>
                                @error('sub_category_id')
                                <div class='invalid-feedback'>{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class='col-lg-4'>
                            <div class='form-group mb-4'>
                                <label class='label'>Sub-Sub Category Name <span class='text-danger'>*</span></label>
                                <select name="sub_sub_category_id" class="form-select form-control" id="sub_sub_category_id" required>
                                    <option value="" selected disabled>Select Sub-Sub Category</option>
                                </select>
                                @error('sub_sub_category_id')
                                <div class='invalid-feedback'>{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>
                    <div class='row'>
                        <div class='col-lg-4'>
                            <div class='form-group mb-4'>
                                <label class='label'>Title <span class='text-danger'>*</span></label>

                                <input type='text'
                                    class='form-control @error("title") is-invalid @enderror'
                                    name='title'
                                    value='{{ old("title") }}'
                                    required>

                                @error('title')
                                <div class='invalid-feedback'>{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class='col-lg-6'>
                            <div class='form-group mb-4'>
                                <label class='label'>Description <span class='text-danger'>*</span></label>

                                <textarea class='form-control @error("description") is-invalid @enderror'
                                    name='description' required>{{ old('description') }}</textarea>

                                @error('description')
                                <div class='invalid-feedback'>{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class='col-lg-4'>
                            <div class='form-group mb-4'>
                                <label class='label'>Sizes</label>
                                <select id="sizes" class="form-select select2" multiple required>
                                    <option value="" disabled>Select Sizes</option>
                                    @foreach($sizes as $size)
                                    <option value="{{ $size->id }}">{{ $size->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class='col-lg-4'>
                            <div class='form-group mb-4'>
                                <label class='label'>Colors</label>
                                <select id="colors" class="form-select select2" multiple required>
                                    <option value="" disabled>Select Colors</option>
                                    @foreach($colors as $color)
                                    <option value="{{ $color->id }}">{{ $color->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <h5>Product Variants</h5>
                                <table class="table table-bordered" id="variantTable">
                                    <thead>
                                        <tr>
                                            <th>Size</th>
                                            <th>Color</th>
                                            <th>User Price</th>
                                            <th>Vendor Price</th>
                                            <th>Discount Price</th>
                                            <th>Quantity</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        <div class='row'>
                            <div class='col-lg-12'>
                                <div class='form-group mb-4'>
                                    <label class='label'>Image <span class='text-danger'>*</span></label>

                                    <x-image-upload name='image' id='image'
                                        class='@error("image") is-invalid @enderror' />

                                    @error('image')
                                    <div class='invalid-feedback d-block'>{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <label class="label mb-2">Product Images (4 Required)</label>
                                <div class="d-flex gap-3 flex-wrap">

                                    @for ($i = 1; $i <= 4; $i++)
                                        <div class="text-center">

                                        <input type="file"
                                            name="images[]"
                                            class="form-control image-input"
                                            data-preview="preview{{ $i }}"
                                            accept="image/*"
                                            style="width:200px">

                                        <div class="border mt-2 rounded d-flex align-items-center justify-content-center"
                                            style="width:200px;height:150px">

                                            <img id="preview{{ $i }}"
                                                src=""
                                                style="max-width:100%;max-height:100%;display:none;">
                                        </div>
                                </div>
                                @endfor
                            </div>
                        </div>
                    </div>

                    <div class='d-flex flex-wrap gap-3 justify-content-end mt-5'>
                        <a href='{{ route("admin.product.index") }}' class='btn btn-danger px-4'>Cancel</a>
                        <button type='submit' class='btn btn-primary px-4'>Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@include('partials/select2')
<script>
    $(document).ready(function() {

        $('.image-input').on('change', function() {

            let input = this;
            let previewId = $(this).data('preview');
            let preview = $('#' + previewId);

            if (input.files && input.files[0]) {

                let reader = new FileReader();

                reader.onload = function(e) {
                    preview
                        .attr('src', e.target.result)
                        .show();
                };

                reader.readAsDataURL(input.files[0]);
            }
        });

        var old_category_id = $("#category_id").val();
        var old_sub_category_id = @json(old('sub_category_id', []));
        var old_sub_sub_category_id = @json(old('sub_sub_category_id', []));
        // Category → Sub Category
        $("#category_id").on('change', function() {
            var category_id = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.master.subsubcategory.getsubcategory') }}",
                data: {
                    category_id: category_id,
                    sub_category_id: old_sub_category_id,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    $("#sub_category_id").html(res);

                    if (old_sub_category_id) {
                        $("#sub_category_id").val(old_sub_category_id).trigger("change");
                    }
                }
            });
        });

        // Sub Category → Sub Sub Category
        $("#sub_category_id").on('change', function() {
            var sub_category_id = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.master.subsubcategory.getsubsubcategory') }}",
                data: {
                    sub_category_id: sub_category_id,
                    sub_sub_category_id: old_sub_sub_category_id,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    $("#sub_sub_category_id").html(res);

                    if (old_sub_sub_category_id) {
                        $("#sub_sub_category_id").val(old_sub_sub_category_id);
                    }
                }
            });
        });

        // Page reload ke baad auto load
        if (old_category_id) {
            $("#category_id").val(old_category_id).trigger("change");
        }




    });
</script>

<script>
    let sizesData = @json($sizes);
    let colorsData = @json($colors);

    function generateVariants() {
        let sizes = $('#sizes').val() || [];
        let colors = $('#colors').val() || [];

        let tbody = $('#variantTable tbody');
        tbody.html('');

        if (sizes.length === 0 && colors.length === 0) return;

        if (sizes.length === 0) sizes = [null];
        if (colors.length === 0) colors = [null];

        function getColorNameById(id) {
            let found = colorsData.find(item => item.id == id);
            return found ? found.name : 'N/A';
        }

        function getSizeNameById(id) {
            let found = sizesData.find(item => item.id == id);
            return found ? found.name : 'N/A';
        }

        sizes.forEach(size => {
            colors.forEach(color => {

                let key = `${size ?? 0}_${color ?? 0}`;

                let sizeName = size ? getSizeNameById(size) : 'N/A';
                let colorName = color ? getColorNameById(color) : 'N/A';

                tbody.append(`
                    <tr>
                        <td>${sizeName}</td>
                        <td>${colorName}</td>

                        <td>
                            <input type="number" name="variants[${key}][user_price]"
                                class="form-control" required value="">
                        </td>

                        <td>
                            <input type="number" name="variants[${key}][vendor_price]"
                                class="form-control" value="">
                        </td>

                        <td>
                            <input type="number" name="variants[${key}][discount_price]"
                                class="form-control" value="">
                        </td>

                        <td>
                            <input type="number" name="variants[${key}][quantity]"
                                class="form-control" required value="">
                        </td>
                        <td class="text-center">
                                            <button type="button" class="btn btn-danger btn-sm delete-variant">
                                                <i class="material-symbols-outlined fs-18 text-white">delete</i>
                                            </button>
                                        </td>
                    </tr>
                `);
            });
        });
    }


    // Use event delegation since rows are added dynamically
    $('#variantTable').on('click', '.delete-variant', function() {
        $(this).closest('tr').remove();
    });

    $('#sizes, #colors').on('change', generateVariants);

    $(document).ready(function() {
        generateVariants(); // page load pe bhi variants generate ho jayenge
    });
</script>

@endsection