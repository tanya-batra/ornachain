@extends('partials.main')
@section('title', 'Permission')
@section('content')

<div class="main-content-container overflow-hidden">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h3 class="mb-0">
            Role Permissions —
            <span class="text-primary">{{ $role->name ?? '' }}</span>
        </h3>
    </div>


    <div class="card custom-shadow rounded-3 bg-white border mb-4">
        <div class="card-body">

            <form action="{{ route('admin.role.permission.save') }}" method="POST">
                @csrf
                <input type="hidden" name="role_id" value="{{ $id }}">

                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Module</th>
                            <th class="text-center">View</th>
                            <th class="text-center">Create</th>
                            <th class="text-center">Edit</th>
                            <th class="text-center">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($modules as $module)
                        @php
                        $perm = $rolePermissions[strtolower($module)] ?? null;
                        @endphp

                        <tr>
                            <td class="fw-semibold">{{ $module }}</td>

                            @foreach (['view','create','edit','delete'] as $action)
                            <td class="text-center">
                                <input type="checkbox"
                                    name="modules[{{ $loop->parent->index }}][permissions][{{ $action }}]"
                                    @if($perm && $perm->$action == 1) checked @endif
                                >
                            </td>
                            @endforeach

                            <input type="hidden" name="modules[{{ $loop->index }}][name]"
                                value="{{ $module }}">
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="text-end mt-3">
                    <a href="{{ route('admin.role.index') }}" class="btn btn-danger px-4">Cancel</a>
                    @if(isset($loggedUserPermissions['permissions']) && $loggedUserPermissions['permissions']->create)
                    <button class="btn btn-primary px-4">Save Permissions</button>
                    @endif

                </div>

            </form>

        </div>
    </div>
</div>

@endsection