@extends('partials.main')
@section('title', 'Website User List')
@section('content')

<div class='main-content-container overflow-hidden'>

    <!-- PAGE TITLE + BREADCRUMB -->
    <div class='d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4'>
        <h3 class='mb-0'>Website User List</h3>

        <nav style="--bs-breadcrumb-divider: '>'; ">
            <ol class='breadcrumb mb-0'>
                <li class='breadcrumb-item'>
                    <a href='{{ route("admin.dashboard") }}'>Dashboard</a>
                </li>
                <li class='breadcrumb-item active'>
                    <span class='fw-medium'>Website User</span>
                </li>
                <li class='breadcrumb-item active'>
                    <span class='fw-medium'>Website User List</span>
                </li>
            </ol>
        </nav>
    </div>

    @include('partials.toaster')

    <!-- CARD START -->
    <div class='card custom-shadow rounded-3 bg-white border mb-4'>

        <!-- TOP BAR -->
        <div class='d-flex justify-content-between align-items-center flex-wrap gap-3 custom-padding-30 border-bottom pb-4'>
            <h3 class='mb-0'></h3>

            <div class='d-flex align-items-center'>
                <form class='position-relative table-src-form me-3'>
                    <input type='text' class='form-control border-0'
                        id='SearchControl'
                        style='width: 220px;'
                        placeholder='Search order...'>
                    <i class='material-symbols-outlined position-absolute top-50 start-0 translate-middle-y'>search</i>
                </form>
            </div>
        </div>

        <!-- TABLE -->
        <div class='default-table-area style-three employee-list for-data-table'>
            <div class='table-responsive px-3 pb-3'>
                <table class='table align-middle border-0' id='myTable'>

                    <thead class='border-bottom'>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Address</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class='text-end pe-4'>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    </tbody>

                </table>
            </div>
        </div>

    </div>

</div>
@endsection
