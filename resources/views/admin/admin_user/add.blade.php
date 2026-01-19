@extends('partials.main')
@section('title', 'Admin User Add')
@section('content')

<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h3 class="mb-0">Admin User Add</h3>

        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item">
                    <a href="{{route('admin.dashboard')}}" class="d-flex align-items-center text-decoration-none">
                        <i class="ri-home-4-line fs-18 text-primary me-1"></i>
                        <span class="text-secondary fw-medium hover">Dashboard</span>
                    </a>
                </li>
                <li class="breadcrumb-item active"><span class="fw-medium">Admin User</span></li>
                <li class="breadcrumb-item active"><span class="fw-medium">Admin User Add</span></li>
            </ol>
        </nav>
    </div>





    <div class="card custom-shadow rounded-3 bg-white border mb-4">
        <div class="card-body p-0">
            <div class="p-4">
                <form method="post" action="{{ route('admin.admin_user.add') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group mb-4">
                                <label class="label">Role <span class="text-danger">*</span></label>
                                <select class="form-select form-control @error('role_id') is-invalid @enderror" name="role_id">
                                    <option value="" selected disabled>Select Option</option>
                                    @foreach($model as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                                @error('role_id')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="form-group mb-4">
                                <label class="label">User Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="Enter User Name" value="{{ old('name') }}">
                                @error('name')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="form-group mb-4">
                                <label class="label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Enter Email" value="{{ old('email') }}">
                                @error('email')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="form-group mb-4">
                                <label class="label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Enter Password">
                                @error('password')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <x-image-upload label="Profile Image" name="image" id="profileImage" />
                    </div>
                    <div class="d-flex flex-wrap gap-3 justify-content-end mt-5">
                        <a href="{{ route('admin.admin_user.index') }}" class="btn btn-danger px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection