@section('breadcrumb')
    <ul class="my-1 breadcrumb breadcrumb-separatorless fw-semibold fs-base">
        <li class="text-gray-500 breadcrumb-item">
            <a href="" class="text-gray-500 text-hover-primary">ACL</a>
        </li>
        <li class="breadcrumb-item">
            <span class="text-gray-500">/</span>
        </li>
        <li class="text-gray-500 breadcrumb-item">Roles</li>
    </ul>
@endsection
@section('title', 'Roles')
<div>
    @include('components.layouts.partial.offline_div')
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="card">
            <div class="pt-6 border-0 card-header">
                <div class="card-title">
                    <h3 class="fw-bolder">Roles List</h3>
                </div>
                <div class="card-toolbar">
                    <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                        <button type="button" class="btn btn-light-primary btn-sm" data-bs-toggle="modal"
                            data-bs-target="#create_modal" wire:loading.attr="disabled" wire:click="create">
                            <i class="ki-outline ki-plus fs-2"></i>Add New Role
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
                                <th class="min-w-125px">Permissions</th>
                                <th class="min-w-250px">Assigned to</th>
                                <th class="min-w-100px">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 fw-semibold">
                            @foreach ($allRoles as $r)
                                <tr>
                                    <td>{{ $r->name }}</td>
                                    <td>
                                        @foreach ($r->permissions as $i => $p)
                                            <p class="m-1 badge badge-light-primary fs-7">{{ $p->name }}</p>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($r->users as $i => $u)
                                            <p class="m-1 badge badge-light-info fs-7">{{ $u->name }}</p>
                                        @endforeach
                                    </td>
                                    <td>
                                        <button class="btn btn-icon btn-light-success w-30px h-30px me-3"
                                            wire:click="edit({{ $r->id }})" title="Edit">
                                            <i class="ki-duotone ki-feather fs-1">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                        </button>
                                        <button class="btn btn-icon btn-light-danger w-30px h-30px me-3"
                                            wire:click="delete({{ $r->id }})" title="Delete"
                                            wire:confirm="Are you sure you want to delete the role ?">
                                            <span class="svg-icon svg-icon-3">
                                                <i class="ki-duotone ki-basket fs-1">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    <span class="path4"></span>
                                                </i>
                                            </span>
                                        </button>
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
                    <h2 class="fw-bold">Create Role</h2>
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
                                <span class="text-muted">Role name has to be unique*</span>
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7">
                                <label class="mb-2 required fw-semibold fs-6">Description</label>
                                <input type="text" wire:model="description" minlength="1" maxlength="191" required
                                    class="mb-3 form-control form-control-solid mb-lg-0 @error('description') is-invalid @enderror" />
                                @error('description')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7">
                                <label class="mb-2 required fw-semibold fs-6">Permissions</label>
                                @error('assignedPermissions')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                @foreach ($allPermissions as $i => $p)
                                    <div class="mb-2 form-check form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" value="{{ $p->id }}"
                                            wire:model="assignedPermissions" id="{{ $i . $p->name }}" />
                                        <label class="form-check-label" for="{{ $i . $p->name }}">
                                            {{ $p->display_name }}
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
                    <h2 class="fw-bold">Edit Role</h2>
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
                                <span class="text-muted">Role name has to be unique*</span>
                                @error('editedName')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7">
                                <label class="mb-2 required fw-semibold fs-6">Description</label>
                                <input type="text" wire:model="editedDescription" minlength="1" maxlength="191"
                                    required
                                    class="mb-3 form-control form-control-solid mb-lg-0 @error('editedDescription') is-invalid @enderror" />
                                @error('editedDescription')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7">
                                <label class="mb-2 required fw-semibold fs-6">Permissions</label>
                                @error('assignedEditedPermissions')
                                    <div class="mb-2 invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                @foreach ($allPermissions as $i => $p)
                                    <div class="mb-2 form-check form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" value="{{ $p->id }}"
                                            wire:model="assignedEditedPermissions" id="{{ $i . $p->name . $i }}" />
                                        <label class="form-check-label" for="{{ $i . $p->name . $i }}">
                                            {{ $p->display_name }}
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
