@extends('partials.main')
            @section('title', 'Banner Add')
            @section('content')
                    <div class='main-content-container overflow-hidden'>
                        <div class='d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4'>
                            <h3 class='mb-0'>Banner</h3>
                            <nav style="--bs-breadcrumb-divider: '>';">
                                <ol class='breadcrumb mb-0'>
                                    <li class='breadcrumb-item'>
                                        <a href='{{ route("admin.dashboard") }}'> 
                                           <i class='ri-home-4-line fs-18 text-primary me-1'></i> Dashboard
                                        </a>
                                    </li>
                                    <li class='breadcrumb-item active'> <span class='fw-medium'>Banner</span> </li>
                                    <li class='breadcrumb-item active'> <span class='fw-medium'>Banner Add</span> </li>
                                </ol>
                            </nav>
                        </div>

                            <div class='card custom-shadow rounded-3 bg-white border mb-4'>
                                <div class='card-body p-0'>
                                    <div class='p-4'>
                                       <form method='post' action='{{ route("admin.banner.add") }}' enctype='multipart/form-data'>
                                            @csrf
                                            <div class='row'>
            <div class='col-lg-3'>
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
            <div class='col-lg-3'>
                <div class='form-group mb-4'>
                    <label class='label'>Button Text <span class='text-danger'>*</span></label>
                    
                <input type='text' 
                       class='form-control @error("buttonText") is-invalid @enderror' 
                       name='buttonText' 
                       value='{{ old("buttonText") }}' 
                       required>

                @error('buttonText')
                    <div class='invalid-feedback'>{{ $message }}</div>
                @enderror
                </div>
            </div>
            <div class='col-lg-3'>
                <div class='form-group mb-4'>
                    <label class='label'>Heading <span class='text-danger'>*</span></label>
                    
                <input type='text' 
                       class='form-control @error("heading") is-invalid @enderror' 
                       name='heading' 
                       value='{{ old("heading") }}' 
                       required>

                @error('heading')
                    <div class='invalid-feedback'>{{ $message }}</div>
                @enderror
                </div>
            </div></div>
        <div class='row'>
            <div class='col-lg-12'>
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
                                            <div class='d-flex flex-wrap gap-3 justify-content-end mt-5'>
                                                <a href='{{ route("admin.banner.index") }}' class='btn btn-danger px-4'>Cancel</a>
                                                <button type='submit' class='btn btn-primary px-4'>Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                    </div>       
                @endsection