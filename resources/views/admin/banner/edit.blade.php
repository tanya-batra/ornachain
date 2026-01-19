@extends('partials.main')
@section('title', 'Banner Edit')
@section('content')

<div class='main-content-container overflow-hidden'>

    <!-- Page Title + Breadcrumb -->
    <div class='d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4'>
        <h3 class='mb-0'>Banner Edit</h3>

        <nav style="--bs-breadcrumb-divider: '>';">
            <ol class='breadcrumb mb-0'>
                <li class='breadcrumb-item'>
                    <a href='{{ route("admin.dashboard") }}'>
                        <i class='ri-home-4-line fs-18 text-primary me-1'></i> Dashboard
                    </a>
                </li>
                <li class='breadcrumb-item active' aria-current='page'>
                    <span class='fw-medium'>Banner</span>
                </li>
                <li class='breadcrumb-item active' aria-current='page'>
                    <span class='fw-medium'>Banner Edit</span>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Card -->
    <div class='card custom-shadow rounded-3 bg-white border mb-4'>
        <div class='card-body p-0'>
            <div class='p-4'>

                <!-- FORM START -->
                <form method='post' action='{{ route("admin.banner.update") }}' enctype='multipart/form-data'>
                    @csrf
                    <input type='hidden' name='id' value='{{ $model->id }}'>

                    <div class='row'>
                        <div class='col-lg-3'>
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
                        <div class='col-lg-3'>
                            <div class='form-group mb-4'>
                                <label class='label'>
                                    Button Text <span class='text-danger'>*</span>
                                </label>
                                <input type='text'
                                    class='form-control @error("buttonText") is-invalid @enderror'
                                    name='buttonText'
                                    value='{{ old("buttonText", $model->buttonText) }}'
                                    required>
                                @error('buttonText')<span class='text-danger small'>{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class='col-lg-3'>
                            <div class='form-group mb-4'>
                                <label class='label'>
                                    Heading <span class='text-danger'>*</span>
                                </label>
                                <input type='text'
                                    class='form-control @error("heading") is-invalid @enderror'
                                    name='heading'
                                    value='{{ old("heading", $model->heading) }}'
                                    required>
                                @error('heading')<span class='text-danger small'>{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-lg-12'>
                                <div class="row">
                                    <x-image-upload label="Image" name="image" id="Image" :default="$model->image ? asset($model->image) : asset('images/default.png')" />
                                </div>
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

                    <!-- ACTION BUTTONS -->
                    <div class='d-flex justify-content-end gap-3 mt-5'>
                        <a href='{{ route("admin.banner.index") }}' class='btn btn-danger px-4'>Cancel</a>
                        <button type='submit' class='btn btn-primary px-4'>Update</button>
                    </div>

                </form>
                <!-- FORM END -->
            </div>
        </div>
    </div>
</div>
@endsection