@extends('partials.main')
@section('title', 'SubSubCategory Edit')
@section('content')

<div class='main-content-container overflow-hidden'>

    <!-- Page Title + Breadcrumb -->
    <div class='d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4'>
        <h3 class='mb-0'>Sub SubCategory Edit</h3>

        <nav style="--bs-breadcrumb-divider: '>';">
            <ol class='breadcrumb mb-0'>
                <li class='breadcrumb-item'>
                    <a href='{{ route("admin.dashboard") }}'>
                        <i class='ri-home-4-line fs-18 text-primary me-1'></i> Dashboard
                    </a>
                </li>
                <li class='breadcrumb-item active' aria-current='page'>
                    <span class='fw-medium'>Sub SubCategory</span>
                </li>
                <li class='breadcrumb-item active' aria-current='page'>
                    <span class='fw-medium'>Sub SubCategory Edit</span>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Card -->
    <div class='card custom-shadow rounded-3 bg-white border mb-4'>
        <div class='card-body p-0'>
            <div class='p-4'>

                <!-- FORM START -->
                <form method='post' action='{{ route("admin.master.subsubcategory.update") }}' enctype='multipart/form-data'>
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
                                <label class='label'>
                                    Name <span class='text-danger'>*</span>
                                </label>
                                <input type='text'
                                    class='form-control @error("name") is-invalid @enderror'
                                    name='name'
                                    value='{{ old("name", $model->name) }}'
                                    required>
                                @error('name')<span class='text-danger small'>{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                    <div class='row'>
                        <div class='col-lg-12'>
                            <div class='form-group mb-4'>
                                <label class='label'>Description</label>
                                <textarea
                                    class='form-control @error("description") is-invalid @enderror'
                                    name='description' required>{{ old('description', $model->description) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class='row'>
                        <div class='col-lg-12'>
                            <div class="row">
                                <x-image-upload label="Image" name="image" id="Image" :default="$model->image ? asset($model->image) : asset('images/default.png')" />
                            </div>
                        </div>
                    </div>

                    <!-- ACTION BUTTONS -->
                    <div class='d-flex justify-content-end gap-3 mt-5'>
                        <a href='{{ route("admin.master.subsubcategory.index") }}' class='btn btn-danger px-4'>Cancel</a>
                        <button type='submit' class='btn btn-primary px-4'>Update</button>
                    </div>

                </form>
                <!-- FORM END -->
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $("#category_id").change(function() {
            var category_id = $(this).val();
            var subcategoryId = "{{ old('sub_category_id',$model->sub_category_id)  }}";
            $.ajax({
                type: "POST",
                url: "{{ route('admin.master.subsubcategory.getsubcategory') }}",
                data: {
                    category_id: category_id,
                    sub_category_id: subcategoryId,
                    "is_edit": 1,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    $("#sub_category_id").html(res);
                }
            });
        });
        if ($("#category_id").val()) {
            $("#category_id").trigger("change");
        }
    });
</script>

@endsection