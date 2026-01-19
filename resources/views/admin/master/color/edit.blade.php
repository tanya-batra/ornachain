@extends('partials.main')
@section('title', 'Color Edit')
@section('content')

<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h3 class="mb-0">Color Edit</h3>

        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-decoration-none">
                        <i class="ri-home-4-line fs-18 text-primary me-1"></i>
                        <span class="text-secondary fw-medium hover">Dashboard</span>
                    </a>
                </li>
                <li class="breadcrumb-item active">
                    <span class="fw-medium">Color</span>
                </li>
                <li class="breadcrumb-item active">
                    <span class="fw-medium">Color Edit</span>
                </li>
            </ol>
        </nav>
    </div>

    <div class="card custom-shadow rounded-3 bg-white border mb-4">
        <div class="card-body p-0">
            <div class="p-4">
                <form action="{{ route('admin.master.color.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" value="{{ $model->id }}">

                    <div class="row">

                        <!-- Color Name -->
                        <div class="col-lg-6">
                            <div class="form-group mb-4">
                                <label class="label">Color Name <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter Color Name"
                                    name="name"
                                    value="{{ old('name', $model->name) }}"
                                >
                                @error('name')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Color Code -->
                        <div class="col-lg-6">
                            <div class="form-group mb-4">
                                <label class="label">Color Code <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control @error('code') is-invalid @enderror"
                                    placeholder="Ex: #FF0000"
                                    name="code"
                                    value="{{ old('code', $model->code) }}"
                                >
                                @error('code')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="col-lg-12">
                            <div class="d-flex flex-wrap gap-3 justify-content-end">
                                <a href="{{ route('admin.master.color.index') }}"
                                   class="btn btn-danger py-2 px-4 fw-medium fs-16 text-white">
                                    Cancel
                                </a>
                                <button type="submit"
                                        class="btn btn-primary py-2 px-4 fw-medium fs-16">
                                    Update
                                </button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
