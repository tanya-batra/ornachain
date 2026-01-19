@extends('partials.main')
@section('title', 'My Profile')
@section('content')

<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h3 class="mb-0">Profile </h3>

        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item">
                    <a href="{{route('admin.dashboard')}}" class="d-flex align-items-center text-decoration-none">
                        <i class="ri-home-4-line fs-18 text-primary me-1"></i>
                        <span class="text-secondary fw-medium hover">Dashboard</span>
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <span class="fw-medium">Profile</span>
                </li>
            </ol>
        </nav>
    </div>

    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">

            <div class="mb-4">
                <h4 class="fs-20 mb-1">Profile</h4>
                <p class="fs-15">Update your photo and personal details here.</p>
            </div>

            <form method="post" action="{{ route('admin.profile_update') }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">First Name <span class="text-danger">*</span></label>
                            <div class="form-group position-relative">
                                <input type="text" name="name" class="form-control text-dark ps-5 h-55 @error('name') is-invalid @enderror"
                                    value="{{ old('name', $model->name) }}">
                                <i class="ri-user-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                            </div>
                            @error('name')
                            <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">Email Address <span class="text-danger">*</span></label>
                            <div class="form-group position-relative">
                                <input type="email" name="email" class="form-control text-dark ps-5 h-55 @error('email') is-invalid @enderror"
                                    value="{{ old('email', $model->email) }}">
                                <i class="ri-mail-line position-absolute top-50 start-0 translate-middle-y fs-20 text-gray-light ps-20"></i>
                            </div>
                            @error('email')
                            <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="row">
                            <x-image-upload label="Profile Image" name="image" id="profileImage" :default="$model->image ? asset($model->image) : asset('images/default.png')" />
                        </div>
                    </div>
                </div>

                <div class="d-flex  mt-5  flex-wrap gap-3 justify-content-end mt-5">
                    <a href="{{ route('admin.myprofile') }}" class="btn btn-danger py-2 px-4 fw-medium fs-16 text-white">Cancel</a>
                    <button type="submit" class="btn btn-primary py-2 px-4 fw-medium fs-16"> Upload Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection