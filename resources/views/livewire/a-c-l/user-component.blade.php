@section('breadcrumb')
    <ul class="my-1 breadcrumb breadcrumb-separatorless fw-semibold fs-base">
        <li class="text-gray-500 breadcrumb-item">
            <a href="" class="text-gray-500 text-hover-primary">ACL</a>
        </li>
        <li class="breadcrumb-item">
            <span class="text-gray-500">/</span>
        </li>
        <li class="text-gray-500 breadcrumb-item">Users</li>
    </ul>
@endsection
@section('title', 'Users')
<div>
    @include('components.layouts.partial.offline_div')
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="card">
            <div class="pt-6 border-0 card-header">
                <div class="card-title">
                    <h3 class="fw-bolder">Users List</h3>
                </div>
                <div class="card-toolbar">
                    <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                        <button type="button" class="btn btn-light-primary btn-sm" data-bs-toggle="modal"
                            data-bs-target="#create_modal" wire:loading.attr="disabled" wire:click="create">
                            <i class="ki-outline ki-plus fs-2"></i>Add New User
                        </button>
                    </div>
                </div>
            </div>
            <div class="py-4 card-body">
                <div class="table-responsive">
                    <table class="table align-middle table-hover table-row-dashed fs-6 gy-5">
                        <thead>
                            <tr class="text-gray-400 text-start fw-bolder fs-7 text-uppercase gs-0">
                                <th class="min-w-125px">Name</th>
                                <th class="min-w-125px">Email</th>
                                <th class="min-w-125px">Roles</th>
                                <th class="min-w-250px">Status</th>
                                <th class="min-w-100px">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 fw-semibold">
                            @foreach ($allUsers as $i => $u)
                                <tr>
                                    <td>{{ $u->name }}</td>
                                    <td>{{ $u->email }}</td>
                                    <td>
                                        @foreach ($u->roles as $i => $r)
                                            <p class="m-1 badge badge-light-primary fs-7">{{ $r ? $r->name : '' }}</p>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if ($u->is_active == 0)
                                            <p class="m-1 badge badge-light-warning fs-7">Inactive</p>
                                        @else
                                            <p class="m-1 badge badge-light-info fs-7">Active</p>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-icon btn-light-success w-30px h-30px me-3"
                                            wire:click="edit({{ $u->id }})" title="Edit">
                                            <i class="ki-duotone ki-feather fs-1">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                        </button>
                                        @if ($u->is_active == 0)
                                            <button class="btn btn-light-info btn-sm me-3"
                                                wire:click="statusChange({{ $u->id }}, '1')" title="Make Active"
                                                wire:confirm="Are you sure you want to make the user ACTIVE ?">
                                                Make Active
                                            </button>
                                        @else
                                            <button class="btn btn-light-warning btn-sm me-3"
                                                wire:click="statusChange({{ $u->id }}, '0')"
                                                title="Make Inactive"
                                                wire:confirm="Are you sure you want to make the user INACTIVE ?">
                                                Make Inactive
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- create modal start --}}
    <div wire:ignore.self class="modal fade" id="create_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold">Create User</h2>
                    <div data-bs-dismiss="modal" class="btn btn-icon btn-sm btn-active-icon-primary">
                        <i class="ki-outline ki-cross fs-1"></i>
                    </div>
                </div>
                <div class="px-5 modal-body my-7">
                    <form class="form" wire:submit="store">
                        <div class="px-5 d-flex flex-column scroll-y px-lg-10" data-kt-scroll-offset="300px"
                            data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-max-height="auto">
                            <div class="fv-row mb-7">
                                <label class="mb-2 required fw-semibold fs-6">Name</label>
                                <input type="text" wire:model="name" minlength="1" maxlength="191" required
                                    class="mb-3 form-control form-control-solid mb-lg-0 @error('name') is-invalid @enderror" />
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7">
                                <label class="mb-2 required fw-semibold fs-6">Email</label>
                                <input type="email" wire:model="email" minlength="1" maxlength="191" required
                                    class="mb-3 form-control form-control-solid mb-lg-0 @error('email') is-invalid @enderror" />
                                <span class="text-muted">User email has to be unique*</span>
                                @error('email')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7">
                                <label class="mb-2 required fw-semibold fs-6">Roles</label>
                                @error('assignedRoles')
                                    <div class="mb-2 invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                @foreach ($allRoles as $i => $r)
                                    <div class="mb-2 form-check form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" value="{{ $r->id }}"
                                            wire:model="assignedRoles" id="{{ $i . $r->name }}" />
                                        <label class="form-check-label" for="{{ $i . $r->name }}">
                                            {{ $r->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="pt-10 text-center">
                            <button type="reset" data-bs-dismiss="modal" class="btn btn-light me-3">Discard</button>
                            <button type="submit" class="btn btn-primary" data-kt-users-modal-action="submit">
                                <span class="indicator-label" wire:loading.class='d-none'>Create</span>
                                <span class="indicator-progress" wire:loading>Please wait...
                                    <span class="align-middle spinner-border spinner-border-sm ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- create modal end --}}

    {{-- edit modal start --}}
    <div wire:ignore.self class="modal fade" id="edit_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold">Edit User</h2>
                    <div data-bs-dismiss="modal" class="btn btn-icon btn-sm btn-active-icon-primary">
                        <i class="ki-outline ki-cross fs-1"></i>
                    </div>
                </div>
                <div class="px-5 modal-body my-7">
                    <form class="form" wire:submit="update">
                        <div class="px-5 d-flex flex-column scroll-y px-lg-10" data-kt-scroll-offset="300px"
                            data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-max-height="auto">
                            <div class="fv-row mb-7">
                                <label class="mb-2 required fw-semibold fs-6">Name</label>
                                <input type="text" wire:model="editedName" minlength="1" maxlength="191"
                                    required
                                    class="mb-3 form-control form-control-solid mb-lg-0 @error('editedName') is-invalid @enderror" />
                                @error('editedName')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7">
                                <label class="mb-2 required fw-semibold fs-6">Email</label>
                                <input type="email" wire:model="editedEmail" minlength="1" maxlength="191"
                                    required
                                    class="mb-3 form-control form-control-solid mb-lg-0 @error('editedEmail') is-invalid @enderror" />
                                <span class="text-muted">User email has to be unique*</span>
                                @error('editedEmail')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7">
                                <label class="mb-2 fw-semibold fs-6">Roles</label>
                                @error('assignedEditedRoles')
                                    <div class="mb-2 invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                @foreach ($allRoles as $i => $r)
                                    <div class="mb-2 form-check form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" value="{{ $r->id }}"
                                            wire:model="assignedEditedRoles" id="{{ $i . $r->name . 'edit' }}" />
                                        <label class="form-check-label" for="{{ $i . $r->name . 'edit' }}">
                                            {{ $r->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="pt-10 text-center">
                            <button type="reset" data-bs-dismiss="modal"
                                class="btn btn-light me-3">Discard</button>
                            <button type="submit" class="btn btn-primary" data-kt-users-modal-action="submit">
                                <span class="indicator-label" wire:loading.class='d-none'>Update</span>
                                <span class="indicator-progress" wire:loading>Please wait...
                                    <span class="align-middle spinner-border spinner-border-sm ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- edit modal end --}}

</div>
