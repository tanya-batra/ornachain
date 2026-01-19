@extends('partials.main')
@section('title', 'Change Password')
@section('content')
<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h3 class="mb-0">Change Password</h3>

        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item">
                    <a href="{{route('admin.dashboard')}}" class="d-flex align-items-center text-decoration-none">
                        <i class="ri-home-4-line fs-18 text-primary me-1"></i>
                        <span class="text-secondary fw-medium hover">Dashboard</span>
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <span class="fw-medium">Change Password</span>
                </li>
            </ol>
        </nav>
    </div>

    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <form action="{{route('admin.update_password')}}" method="post">
                @csrf
                <div class=" row">
                    <div class="col-lg-6">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">Old Password <span class="text-danger">*</span></label>
                            <div class="form-group">
                                <div class="password-wrapper position-relative">
                                    <input type="password" name="old_password" id="old_password" class="form-control @error('old_password') is-invalid @enderror" value="{{ old('old_password') }}">
                                </div>
                            </div>
                            @error('old_password')
                            <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">New Password <span class="text-danger">*</span></label>
                            <div class="form-group">
                                <div class="password-wrapper position-relative">
                                    <input type="password" name="new_password" id="new_password" class="form-control @error('new_password') is-invalid @enderror" value="{{ old('new_password') }}">
                                </div>
                            </div>
                            @error('new_password')
                            <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-group mb-4">
                            <label class="label text-secondary">Confirm Password <span class="text-danger">*</span></label>
                            <div class="form-group">
                                <div class="password-wrapper position-relative">
                                    <input type="password" name="confirm_password" id="confirm_password" class="form-control @error('confirm_password') is-invalid @enderror" value="{{ old('confirm_password') }}">
                                </div>
                            </div>
                            @error('confirm_password')
                            <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-3 justify-content-end mt-5">
                        <div class="form-group d-flex gap-3 align-items-center">
                            <a href="{{ route('admin.myprofile') }}" class="btn btn-danger py-2 px-4 fw-medium fs-16 text-white">Cancel</a>
                            <button type="submit" class="btn btn-primary py-2 px-4 fw-medium fs-16"> Change Password</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection