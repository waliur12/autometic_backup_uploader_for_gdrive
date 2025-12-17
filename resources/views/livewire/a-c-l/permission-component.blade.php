@section('breadcrumb')
    <ul class="my-1 breadcrumb breadcrumb-separatorless fw-semibold fs-base">
        <li class="text-gray-500 breadcrumb-item">
            <a href="" class="text-gray-500 text-hover-primary">ACL</a>
        </li>
        <li class="breadcrumb-item">
            <span class="text-gray-500">/</span>
        </li>
        <li class="text-gray-500 breadcrumb-item">Permissions</li>
    </ul>
@endsection
@section('title', 'Permissions')
<div>
    @include('components.layouts.partial.offline_div')
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="card">
            <div class="pt-6 border-0 card-header">
                <div class="card-title">
                    <h3 class="fw-bolder">Permissions List</h3>
                </div>
                <div class="card-toolbar">
                    <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                        {{-- <button type="button" class="btn btn-light-primary btn-sm" data-bs-toggle="modal"
                            data-bs-target="#create_modal" wire:loading.attr="disabled">
                            <i class="ki-outline ki-plus fs-2"></i>Add User
                        </button> --}}
                    </div>
                </div>
            </div>
            <div class="py-4 card-body">
                <div class="table-responsive">
                    <table class="table align-middle table-hover table-row-dashed fs-6 gy-5">
                        <thead>
                            <tr class="text-gray-400 text-start fw-bolder fs-7 text-uppercase gs-0">
                                <th class="min-w-125px">Display Name</th>
                                <th class="min-w-125px">Description</th>
                                <th class="min-w-250px">Assigned to</th>
                                <th class="min-w-100px">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 fw-semibold">
                            @foreach ($permissions as $p)
                                <tr>
                                    <td>{{ $p->display_name }}</td>
                                    <td>{{ $p->description }}</td>
                                    <td>
                                        @foreach ($p->roles as $i => $r)
                                            @if ($i < 2)
                                                <p class="m-1 badge badge-light-primary fs-7">{{ $r->name }}</p>
                                            @else
                                                <p class="m-1 badge badge-light-info fs-7">{{ $r->name }}</p>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-icon btn-light-success w-30px h-30px me-3"
                                            wire:click="edit({{ $p->id }})" title="Edit">
                                            <i class="ki-duotone ki-feather fs-1">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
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

    {{-- edit modal start --}}
    <div wire:ignore.self class="modal fade" id="edit_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold">Edit Permission</h2>
                    <div data-bs-dismiss="modal" class="btn btn-icon btn-sm btn-active-icon-primary">
                        <i class="ki-outline ki-cross fs-1"></i>
                    </div>
                </div>
                <div class="px-5 modal-body my-7">
                    <form class="form" wire:submit="update">
                        <div class="px-5 d-flex flex-column scroll-y px-lg-10" data-kt-scroll-offset="300px"
                            data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-max-height="auto">
                            <div class="p-6 border border-dashed rounded notice d-flex bg-light-warning border-warning mb-9">
                                <span class="svg-icon svg-icon-2tx svg-icon-warning me-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none">
                                        <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10"
                                            fill="black" />
                                        <rect x="11" y="14" width="7" height="2" rx="1"
                                            transform="rotate(-90 11 14)" fill="black" />
                                        <rect x="11" y="17" width="2" height="2" rx="1"
                                            transform="rotate(-90 11 17)" fill="black" />
                                    </svg>
                                </span>
                                <div class="d-flex flex-stack flex-grow-1">
                                    <div class="fw-bold">
                                        <h4 class="text-gray-900 fw-bolder">Warning</h4>
                                        <div class="text-gray-700 fs-6">
                                            Actual Permission can not be edited
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="fv-row mb-7">
                                <label class="mb-2 required fw-semibold fs-6">Display Name</label>
                                <input type="text" wire:model="editedName" minlength="1" maxlength="191" required
                                    class="mb-3 form-control form-control-solid mb-lg-0 @error('editedName') is-invalid @enderror" />
                                @error('editedName')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7">
                                <label class="mb-2 required fw-semibold fs-6">Description</label>
                                <input type="text" wire:model="editedDescription" minlength="1" maxlength="191" required
                                    class="mb-3 form-control form-control-solid mb-lg-0 @error('editedDescription') is-invalid @enderror" />
                                @error('editedDescription')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="pt-10 text-center">
                            <button type="reset" data-bs-dismiss="modal" class="btn btn-light me-3">Discard</button>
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
