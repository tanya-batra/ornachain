@extends('partials.main')
@section('title', 'My Profile')
@section('content')

<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h3 class="mb-0">My Profile</h3>

        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item">
                    <a href="{{route('admin.dashboard')}}" class="d-flex align-items-center text-decoration-none">
                        <i class="ri-home-4-line fs-18 text-primary me-1"></i>
                        <span class="text-secondary fw-medium hover">Dashboard</span>
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <span class="fw-medium">My Profile</span>
                </li>
            </ol>
        </nav>
    </div>
    @include('partials.toaster')
    <div class="card bg-white border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="row mt-4">
                <div class="text-center">
                    <img src="{{ !empty(auth()->user()->image) ? asset(auth()->user()->image) : asset('images/default-profile.png') }}"
                        alt="Profile Photo"
                        style="width:190px;"
                        class="border border-2 mb-2 mx-auto d-block">
                </div>
                <h4 class="fs-17 mb-1 fw-semibold text-center" style="text-transform: capitalize;">
                    {{ auth()->user()->name }}
                </h4>
                <span class="fs-14 fw-semibold text-center" style="text-transform: capitalize;">
                    {{ auth()->user()->role_name }}
                </span>

                <div class="d-flex flex-wrap gap-3 justify-content-end mt-5">
                    <div class="form-group d-flex gap-3 align-items-center">
                        <button type="button" class="btn btn-outline-success py-2 px-4 fw-medium fs-16" data-url="{{ route('admin.account_settings') }}" onclick="window.location.href=this.dataset.url"> Edit Profile</button>
                        <button type="button" class="btn btn-outline-primary py-2 px-4 fw-medium fs-16" data-url="{{ route('admin.change_password') }}" onclick="window.location.href=this.dataset.url"> Change Password</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>


@endsection