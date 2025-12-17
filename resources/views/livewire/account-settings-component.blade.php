@section('breadcrumb')
    <ul class="my-1 breadcrumb breadcrumb-separatorless fw-semibold fs-base">
        <li class="text-gray-500 breadcrumb-item">
            <a href="" class="text-gray-500 text-hover-primary">Dashboard</a>
        </li>
        <li class="breadcrumb-item">
            <span class="text-gray-500">/</span>
        </li>
        <li class="text-gray-500 breadcrumb-item">Account Settings</li>
    </ul>
@endsection
@section('title', 'Account Settings')
<div>
    @include('components.layouts.partial.offline_div')
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="mb-5 card mb-xl-10">
            <div class="border-0 cursor-pointer card-header" role="button" data-bs-toggle="collapse"
                data-bs-target="#kt_account_profile_details" aria-expanded="true"
                aria-controls="kt_account_profile_details">
                <div class="m-0 card-title">
                    <h3 class="m-0 fw-bold">Password Reset</h3>
                </div>
            </div>
            <div id="kt_account_settings_profile_details" class="collapse show">
                <form id="kt_account_profile_details_form" class="form" wire:submit="passwordUpdate">
                    <div class="card-body border-top p-9">
                        <div class="mb-6 row">
                            <label class="col-lg-3 col-form-label required fw-semibold fs-6">Old Password</label>
                            <div class="col-lg-9 fv-row">
                                <input type="password" required wire:model="oldPassword" minlength="1"
                                    maxlength="60" placeholder="Old Password"
                                    class="form-control form-control-lg form-control-solid @error('oldPassword') is-invalid @enderror" />
                                @error('oldPassword')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-6 row">
                            <label class="col-lg-3 col-form-label required fw-semibold fs-6">New Password</label>
                            <div class="col-lg-9 fv-row">
                                <input type="password" required wire:model="password" minlength="1"
                                    maxlength="60" placeholder="New Password"
                                    class="form-control form-control-lg form-control-solid @error('password') is-invalid @enderror" />
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-6 row">
                            <label class="col-lg-3 col-form-label required fw-semibold fs-6">Confirm Password</label>
                            <div class="col-lg-9 fv-row">
                                <input type="password" required wire:model="confirmPassword"
                                    placeholder="Confirm Password" minlength="1" maxlength="60"
                                    class="form-control form-control-lg form-control-solid @error('confirmPassword') is-invalid @enderror" />
                                @error('confirmPassword')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="py-6 card-footer d-flex justify-content-end px-9">
                        {{-- <button type="reset" class="btn btn-light btn-active-light-primary me-2">Discard</button> --}}
                        <button type="submit" class="btn btn-primary">
                            <span class="indicator-label" wire:loading.class='d-none'>Update Password</span>
                            <span class="indicator-progress" wire:loading>Please wait...
                                <span class="align-middle spinner-border spinner-border-sm ms-2"></span>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="mb-5 card mb-xl-10">
            <div class="border-0 cursor-pointer card-header" role="button" data-bs-toggle="collapse"
                data-bs-target="#kt_account_profile_details" aria-expanded="true"
                aria-controls="kt_account_profile_details">
                <div class="m-0 card-title">
                    <h3 class="m-0 fw-bold">Image Reset</h3>
                </div>
            </div>
            <div id="kt_account_settings_profile_details" class="collapse show">
                <form id="kt_account_profile_details_form" class="form" wire:submit="imageUpdate"
                    enctype="multipart/form-data">
                    <div class="card-body border-top p-9">
                        <div class="mb-6 row">
                            <label class="col-lg-3 col-form-label required fw-semibold fs-6">Select Profile Pic</label>
                            <div class="col-lg-9 fv-row">
                                <input type="file" required wire:model="image"
                                    class="form-control form-control-lg form-control-solid @error('image') is-invalid @enderror" />
                                @error('image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-6 row">
                            <div class="col-md-6">
                                <div class="py-10 modal-body px-lg-17">
                                    <div class="scroll-y me-n7 pe-7">
                                        <div class="mb-5 d-flex flex-column fv-row">
                                            <label class="mb-2 fs-5 fw-bold">Current Image</label>
                                            <div class="mb-1 col-md-2">
                                                @if (auth()->user()->image)
                                                    <img src="{{ asset(auth()->user()->image) }}" alt=""
                                                        height="60px" width="60px">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="py-10 modal-body px-lg-17">
                                    <div class="scroll-y me-n7 pe-7">
                                        <div class="mb-5 d-flex flex-column fv-row">
                                            <label class="mb-2 fs-5 fw-bold">Preview</label>
                                            <div class="mb-1 col-md-2">
                                                @if ($image)
                                                    <img src="{{ $image->temporaryUrl() }}" alt=""
                                                        height="60px" width="60px">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="py-6 card-footer d-flex justify-content-end px-9">
                        <button type="submit" class="btn btn-primary">
                            <span class="indicator-label" wire:loading.class='d-none'>Update Image</span>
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
