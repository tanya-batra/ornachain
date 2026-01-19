@extends('partials.main')
@section('title', 'SubSubCategory List')
@section('content')

<div class='main-content-container overflow-hidden'>

    <!-- PAGE TITLE + BREADCRUMB -->
    <div class='d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4'>
        <h3 class='mb-0'>Sub SubCategory List</h3>

        <nav style="--bs-breadcrumb-divider: '>';">
            <ol class='breadcrumb mb-0'>
                <li class='breadcrumb-item'>
                    <a href='{{ route("admin.dashboard") }}'>Dashboard</a>
                </li>
                <li class='breadcrumb-item active'>
                    <span class='fw-medium'>Sub SubCategory</span>
                </li>
                <li class='breadcrumb-item active'>
                    <span class='fw-medium'>Sub SubCategory List</span>
                </li>
            </ol>
        </nav>
    </div>

    @include('partials.toaster')

    <!-- CARD START -->
    <div class='card custom-shadow rounded-3 bg-white border mb-4'>

        <!-- TOP BAR: SEARCH + ADD BUTTON -->
        <div class='d-flex justify-content-between align-items-center flex-wrap gap-3 custom-padding-30 border-bottom pb-4'>

            <h3 class='mb-0'></h3>

            <div class='d-flex align-items-center' style='margin-right: 10px;'>

                <form class='position-relative table-src-form me-3'>
                    <input type='text' class='form-control border-0'
                        id='SearchControl'
                        style='width: 220px;'
                        placeholder='Search for a record...'>
                    <i class='material-symbols-outlined position-absolute top-50 start-0 translate-middle-y'>search</i>
                </form>
                @if(isset($permissions['subsubcategory']) && $permissions['subsubcategory']->create)
                <a href='{{ route("admin.master.subsubcategory.add") }}'
                    class='btn btn-outline-primary py-1 px-3 px-sm-4 fs-14 fw-medium rounded-3 hover-bg'>
                    <span class='py-sm-1 d-block'>
                        <i class='ri-add-line d-none d-sm-inline-block'></i>
                        <span>Add New SubSubCategory</span>
                    </span>
                </a>
                @endif

            </div>
        </div>

        <!-- TABLE SECTION -->
        <div class='default-table-area style-three employee-list for-data-table'>
            <div class='table-responsive px-3 pb-3'>
                <table class='table align-middle border-0' id='myTable'>

                    <thead class='border-bottom'>
                        <tr>
                            <th class='bg-transparent'>ID</th>
                            <th class='bg-transparent'>Image</th>
                            <th class='bg-transparent'>Category Name</th>
                            <th class='bg-transparent'>Sub Category Name</th>
                            <th class='bg-transparent'>Name</th>
                            <th class='bg-transparent'>Description</th>
                            @if(
                            (isset($permissions['subsubcategory']) && ($permissions['subsubcategory']->edit || $permissions['subsubcategory']->delete))
                            )
                            <th class='bg-transparent text-end pe-4'>Status</th>
                            <th class='bg-transparent text-end pe-4'>Action</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($model as $key => $row)
                        <tr>
                            <td class='fw-medium'>{{ $loop->iteration }}</td>
                            <td>
                                <div style="width: 50px; height: 50px; overflow: hidden; border-radius: 6px;">
                                    <img src="{{ !empty($row->image) ? asset($row->image) : asset('images/default.png') }}" alt="Photo" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            </td>
                            <td>
                                <div class='d-flex align-items-center'>
                                    <div class='flex-grow-1 '>
                                        {{$row->category ? ucfirst($row->category->name) : ''}}
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class='d-flex align-items-center'>
                                    <div class='flex-grow-1 '>
                                        {{$row->subcategory ? ucfirst($row->subcategory->name) : ''}}
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class='d-flex align-items-center'>
                                    <div class='flex-grow-1 '>
                                        {{$row?ucfirst($row->name):''}}
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class='d-flex align-items-center'>
                                    <div class='flex-grow-1 '>
                                        {{$row?ucfirst($row->description):''}}
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class='d-flex align-items-center'>
                                    <div class='flex-grow-1'>
                                        @if($row && $row->is_active == 1)
                                        <span class='d-inline-block py-1 px-2 bg-success bg-opacity-10 rounded-2 text-success'>
                                            Active
                                        </span>
                                        @else
                                        <span class='d-inline-block py-1 px-2 bg-danger bg-opacity-10 rounded-2 text-danger'>
                                            Inactive
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class='d-flex align-items-center gap-2'>
                                    @if(isset($permissions['subsubcategory']) && $permissions['subsubcategory']->edit)
                                    <a href='{{ route("admin.master.subsubcategory.edit", $row->id) }}'
                                        class='ps-0 border-0 bg-transparent lh-1'>
                                        <i class='material-symbols-outlined fs-18 text-body'>edit</i>
                                    </a>
                                    @endif
                                    @if(isset($permissions['subsubcategory']) && $permissions['subsubcategory']->edit)
                                    @if($row->is_active == 1)
                                    <a href='{{ route("admin.master.subsubcategory.status", ['id' => $row->id, 'active' => 0]) }}'
                                        class='ps-0 border-0 bg-transparent lh-1'>
                                        <i class='material-symbols-outlined fs-18 text-success'>check</i>
                                    </a>
                                    @else
                                    <a href='{{ route("admin.master.subsubcategory.status", ['id' => $row->id, 'active' => 1]) }}'
                                        class='ps-0 border-0 bg-transparent lh-1'>
                                        <i class='material-symbols-outlined fs-18 text-danger'>close</i>
                                    </a>
                                    @endif
                                    @endif
                                    @if(isset($permissions['subsubcategory']) && $permissions['subsubcategory']->delete)
                                    <a href='javascript:void(0);'
                                        data-url='{{ route("admin.master.subsubcategory.delete", $row->id) }}'
                                        onclick='showSweetAlert(this.dataset.url)'>
                                        <i class='material-symbols-outlined fs-18 text-danger'>delete</i>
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