@extends('partials.main')
@section('title', 'Admin User List')
@section('content')

<div class="main-content-container overflow-hidden">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h3 class="mb-0">Admin User List</h3>

        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb align-items-center mb-0 lh-1">
                <li class="breadcrumb-item">
                    <a href="{{route('admin.dashboard')}}" class="d-flex align-items-center text-decoration-none">
                        <i class="ri-home-4-line fs-18 text-primary me-1"></i>
                        <span class="text-secondary fw-medium hover">Dashboard</span>
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <span class="fw-medium">Admin User</span>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <span class="fw-medium">Admin User List</span>
                </li>
            </ol>
        </nav>
    </div>
    @include('partials.toaster')
    <div class="card custom-shadow rounded-3 bg-white border mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 custom-padding-30 border-bottom pb-4 custom-padding-30">
            <h3 class="mb-0"></h3>
            <div class="d-flex align-items-center">
                <form class="position-relative table-src-form">
                    <input type="text" class="form-control border-0" id="SearchControl" style="width: 200px;" placeholder="Search for a record....">
                    <i class="material-symbols-outlined position-absolute top-50 start-0 translate-middle-y">search</i>
                </form>
                @if(isset($permissions['adminusers']) && $permissions['adminusers']->create)
                <a href="{{route('admin.admin_user.add')}}" class="btn btn-outline-primary py-1 px-2 px-sm-4 fs-14 fw-medium rounded-3 hover-bg">
                    <span class="py-sm-1 d-block">
                        <i class="ri-add-line d-none d-sm-inline-block"></i>
                        <span>Add New Admin User</span>
                    </span>
                </a>
                @endif
            </div>
        </div>

        <div class="default-table-area style-three employee-list for-data-table">
            <div class="table-responsive">
                <table class="table align-middle border-0" id="myTable">
                    <thead class="border-bottom">
                        <tr>
                            <th scope="col" class="bg-transparent">ID</th>
                            <th scope="col" class="bg-transparent">Profile</th>
                            <th scope="col" class="bg-transparent">Role</th>
                            <th scope="col" class="bg-transparent">Name</th>
                            <th scope="col" class="bg-transparent">Email</th>
                            @if(
                            (isset($permissions['adminusers']) && ($permissions['adminusers']->edit || $permissions['adminusers']->delete))
                            )
                            <th scope="col" class="bg-transparent">Action</th>
                            @endif

                        </tr>
                    </thead>
                    <tbody>
                        @foreach($model as $key => $row)
                        <tr>
                            <td class="fw-medium">{{ $key + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div style="width: 50px; height: 50px; overflow: hidden; border-radius: 6px;">
                                        <img src="{{ !empty($row->image) ? asset($row->image) : asset('images/default.png') }}" alt="Photo" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1 ">
                                        <h4 class="fs-14 fw-medium mb-0">{{ $row->role_name }}</h4>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h4 class="fs-14 fw-medium mb-0">{{ $row->name }}</h4>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h4 class="fs-14 fw-medium mb-0">{{ $row->email }}</h4>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if(isset($permissions['adminusers']) && $permissions['adminusers']->edit)
                                    <a href="{{ route('admin.admin_user.edit', $row->id) }}" class="ps-0 border-0 bg-transparent lh-1 position-relative top-2">
                                        <i class="material-symbols-outlined fs-18 text-body">edit</i>
                                    </a>
                                    @endif
                                    @if(isset($permissions['adminusers']) && $permissions['adminusers']->delete)
                                    <a href="javascript:void(0);"
                                        data-url="{{ route('admin.admin_user.delete', $row->id) }}"
                                        onclick="showSweetAlert(this.dataset.url)"
                                        class="ps-0 border-0 bg-transparent lh-1 position-relative top-2">
                                        <i class="material-symbols-outlined fs-18 text-danger">delete</i>
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
@endsection