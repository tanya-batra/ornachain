@extends('partials.main')
@section('title', 'Product Edit')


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

    <!-- Page Title + Breadcrumb -->
    <div class='d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4'>
        <h3 class='mb-0'>Product Edit</h3>

        <nav style="--bs-breadcrumb-divider: '>';">
            <ol class='breadcrumb mb-0'>
                <li class='breadcrumb-item'>
                    <a href='{{ route("admin.dashboard") }}'>
                        <i class='ri-home-4-line fs-18 text-primary me-1'></i> Dashboard
                    </a>
                </li>
                <li class='breadcrumb-item active' aria-current='page'>
                    <span class='fw-medium'>Product</span>
                </li>
                <li class='breadcrumb-item active' aria-current='page'>
                    <span class='fw-medium'>Product Edit</span>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Card -->
    <div class='card custom-shadow rounded-3 bg-white border mb-4'>
        <div class='card-body p-0'>
            <div class='p-4'>

                <!-- FORM START -->
                <form method='post' action='{{ route("admin.product.update") }}' enctype='multipart/form-data'>
                    @csrf
                    <input type='hidden' name='id' value='{{ $model->id }}'>


                    <div class='row'>
                        <div class='col-lg-4'>
                            <div class='form-group mb-4'>
                                <label class='label'>Category Name <span class='text-danger'>*</span></label>
                                <select class="form-select form-control" name="category_id" aria-label="Select Category" id="category_id">
                                    <option value="" disabled selected>Select Category</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ (collect(old('category_id', $model->category_id))->contains($category->id)) ? 'selected' : '' }}>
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
                                <select name="sub_category_id" class="form-select form-control" aria-label="Select Genre" id="sub_category_id">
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
                                <select name="sub_sub_category_id" class="form-select form-control" id="sub_sub_category_id">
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
                                <label class='label'>
                                    Title <span class='text-danger'>*</span>
                                </label>
                                <input type='text'
                                    class='form-control @error("title") is-invalid @enderror'
                                    name='title'
                                    value='{{ old("title", $model->title) }}'
                                    required>
                                @error('title')<span class='text-danger small'>{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class='col-lg-8'>
                            <div class='form-group mb-4'>
                                <label class='label'>Description<span class='text-danger'>*</span></label>
                                <textarea
                                    class='form-control @error("description") is-invalid @enderror'
                                    name='description' required>{{ old('description', $model->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class='row'>
                        <div class="col-lg-6">
                            <div class="form-group mb-4">
                                <label>Sizes</label>
                                <select id="sizes" class="form-select select2" multiple>
                                    @foreach($sizes as $size)
                                    <option value="{{ $size->id }}" {{ in_array($size->id, $model->variants->pluck('size_id')->toArray())?'selected':'' }}>
                                        {{ $size->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Colors -->
                        <div class="col-lg-6">
                            <div class="form-group mb-4">
                                <label>Colors</label>
                                <select id="colors" class="form-select select2" multiple>
                                    @foreach($colors as $color)
                                    <option value="{{ $color->id }}" {{ in_array($color->id, $model->variants->pluck('color_id')->toArray())?'selected':'' }}>
                                        {{ $color->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Variants Table -->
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
                                <tbody>
                                    @foreach($model->variants as $variant)
                                    @php $key = $variant->size_id.'_'.$variant->color_id; @endphp
                                    <tr id="variantRow_{{ $key }}">
                                        <td>{{ $variant->size->name ?? 'N/A' }}</td>
                                        <td>{{ $variant->color->name ?? 'N/A' }}</td>
                                        <td><input type="number" name="variants[{{ $key }}][user_price]" class="form-control" value="{{ $variant->user_price }}" required></td>
                                        <td><input type="number" name="variants[{{ $key }}][vendor_price]" class="form-control" value="{{ $variant->vendor_price }}"></td>
                                        <td><input type="number" name="variants[{{ $key }}][discount_price]" class="form-control" value="{{ $variant->discount_price }}"></td>
                                        <td><input type="number" name="variants[{{ $key }}][quantity]" class="form-control" value="{{ $variant->quantity }}" required></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-danger btn-sm delete-variant">
                                                <i class="material-symbols-outlined fs-18 text-white">delete</i>
                                            </button>
                                        </td>

                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class='row'>
                        <div class='col-lg-12'>
                            <div class="row">
                                <x-image-upload label="Image" name="image" id="Image" :default="$model->image ? asset($model->image) : asset('images/default.png')" />
                            </div>
                        </div>
                    </div>

                    <div class="row" style="margin-top: 10%;">
                        <div class="col-lg-12">
                            <label class="label mb-2">Product Images (4)</label>

                            <div class="d-flex gap-3 flex-wrap">

                                @for ($i = 0; $i < 4; $i++)
                                    @php
                                    $img=$model->images[$i] ?? null;
                                    @endphp

                                    <div class="text-center">

                                        {{-- Hidden image id (for update) --}}
                                        @if($img)
                                        <input type="hidden"
                                            name="old_image_ids[]"
                                            value="{{ $img->id }}">
                                        @endif

                                        <input type="file"
                                            name="images[]"
                                            class="form-control image-input"
                                            data-preview="preview{{ $i }}"
                                            accept="image/*"
                                            style="width:200px">

                                        <div class="border mt-2 rounded d-flex align-items-center justify-content-center"
                                            style="width:200px;height:150px">

                                            <img id="preview{{ $i }}"
                                                src="{{ $img ? asset($img->image) : '' }}"
                                                style="max-width:100%;max-height:100%;
                                    {{ $img ? '' : 'display:none;' }}">
                                        </div>
                                    </div>
                                    @endfor

                            </div>
                        </div>
                    </div>


                    <!-- ACTION BUTTONS -->
                    <div class='d-flex justify-content-end gap-3 mt-5'>
                        <a href='{{ route("admin.product.index") }}' class='btn btn-danger px-4'>Cancel</a>
                        <button type='submit' class='btn btn-primary px-4'>Update</button>
                    </div>

                </form>
                <!-- FORM END -->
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
        var old_sub_category_id = "{{ old('sub_category_id',$model->sub_category_id)  }}";
        var old_sub_sub_category_id = "{{ old('sub_category_id',$model->sub_sub_category_id)  }}";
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
    $(document).ready(function() {
        $('.select2').select2();

        // Add new row function
        function addVariantRow(size_id, size_name, color_id, color_name) {
            let key = size_id + '_' + color_id;
            if ($('#variantRow_' + key).length === 0) {
                let row = `<tr id="variantRow_${key}">
            <td>${size_name}</td>
            <td>${color_name}</td>
            <td><input type="number" name="variants[${key}][user_price]" class="form-control" required></td>
            <td><input type="number" name="variants[${key}][vendor_price]" class="form-control"></td>
            <td><input type="number" name="variants[${key}][discount_price]" class="form-control"></td>
            <td><input type="number" name="variants[${key}][quantity]" class="form-control" required></td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm delete-variant">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>`;
                $('#variantTable tbody').append(row);
            }
        }

        // Use event delegation since rows are added dynamically
        $('#variantTable').on('click', '.delete-variant', function() {
            $(this).closest('tr').remove();
        });



        function updateVariantTable() {
            let selectedSizes = $('#sizes').val() || [];
            let selectedColors = $('#colors').val() || [];

            // Remove unselected
            $('#variantTable tbody tr').each(function() {
                let rowId = $(this).attr('id'); // variantRow_1_2
                if (rowId) {
                    let parts = rowId.replace('variantRow_', '').split('_');
                    let sizeId = parts[0];
                    let colorId = parts[1];
                    if (!selectedSizes.includes(sizeId) || !selectedColors.includes(colorId)) {
                        $(this).remove();
                    }
                }
            });

            // Add new
            selectedSizes.forEach(function(size_id) {
                let size_name = $('#sizes option[value="' + size_id + '"]').text();
                selectedColors.forEach(function(color_id) {
                    let color_name = $('#colors option[value="' + color_id + '"]').text();
                    addVariantRow(size_id, size_name, color_id, color_name);
                });
            });
        }

        $('#sizes,#colors').on('change', updateVariantTable);

        // Initialize table for preselected options
        updateVariantTable();
    });
</script>
@endsection