<div>
    <div class="d-flex flex-center flex-column align-items-stretch h-lg-100 w-md-400px">

        <div class="d-flex flex-center flex-column flex-column-fluid pb-15 pb-lg-20">

            {{-- <form class="form w-100" novalidate="novalidate" id="kt_sign_in_form" data-kt-redirect-url="index.html" action="#"> --}}
            <form class="form w-100" id="kt_sign_in_form" wire:submit="userLogin">

                <div class="d-none" style="z-index: 9999" wire:offline.class.remove="d-none">
                    <div class="p-5 mb-10 alert alert-danger d-flex align-items-center">
                        <span class="svg-icon svg-icon-2hx svg-icon-danger me-4">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path fill="#000000" d="M15,15 L15,10 C15,9.44771525 15.4477153,9 16,9 C16.5522847,9 17,9.44771525 17,10 L17,15 L20,15 C21.1045695,15 22,15.8954305 22,17 L22,19 C22,20.1045695 21.1045695,21 20,21 L4,21 C2.8954305,21 2,20.1045695 2,19 L2,17 C2,15.8954305 2.8954305,15 4,15 L15,15 Z M5,17 C4.44771525,17 4,17.4477153 4,18 C4,18.5522847 4.44771525,19 5,19 L10,19 C10.5522847,19 11,18.5522847 11,18 C11,17.4477153 10.5522847,17 10,17 L5,17 Z" />
                                    <path fill="#000000" fill-rule="nonzero" opacity="0.3" d="M20.5,7.7155722 L19.2133304,8.85714286 C18.425346,7.82897283 17.2569914,7.22292937 15.9947545,7.22292937 C14.7366498,7.22292937 13.571742,7.82497398 12.7836854,8.84737587 L11.5,7.70192243 C12.6016042,6.27273291 14.2349886,5.42857143 15.9947545,5.42857143 C17.7603123,5.42857143 19.3985009,6.27832502 20.5,7.7155722 Z M23.5,5.46053062 L22.1362873,6.57142857 C20.629466,4.78945909 18.4012066,3.73944576 15.9963045,3.73944576 C13.5947271,3.73944576 11.3692392,4.78653417 9.8623752,6.56427829 L8.5,5.45180053 C10.340077,3.28094376 13.0626024,2 15.9963045,2 C18.934073,2 21.6599771,3.28451636 23.5,5.46053062 Z" />
                                </g>
                            </svg>
                        </span>
                        <div class="d-flex flex-column">
                            <h4 class="mb-1 text-danger">This is an alert</h4>
                            <span>YOU ARE OFFLINE</span>
                        </div>
                    </div>
                    <br>
                </div>
                <div class="text-center mb-11">
                    <h1 class="mb-3 text-gray-900 fw-bolder">Sign In</h1>
                    <div class="text-gray-500 fw-semibold fs-6">Invoice Maker</div>
                </div>
                <div class="mb-10 alert alert-danger" role="alert" id="errorDiv" style="display: none;" wire:ignore>
                    <span id="errorText"></span>
                </div>
                <div class="mb-8 fv-row">
                    <input type="text" placeholder="Email" name="email" class="bg-transparent form-control" wire:model="email" />
                    @error('email')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3 position-relative fv-row">
                    <input type="password" placeholder="Password" name="password" autocomplete="off" class="bg-transparent form-control" wire:model="password" id="passwordField" />
                    <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2">
                        <i class="bi bi-eye-slash fs-2"></i>
                        <i class="bi bi-eye fs-2" style="display: none;"></i>
                    </span>
                    @error('password')
                    <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex-wrap gap-3 mb-8 d-flex flex-stack fs-base fw-semibold">
                    <div></div>
                    {{-- <a href="authentication/layouts/overlay/reset-password.html" class="link-primary">Forgot Password ?</a> --}}
                </div>
                <div class="mb-10 d-grid">
                    <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                        <span class="indicator-label" wire:loading.class='d-none'>Sign In</span>
                        <span class="indicator-progress" wire:loading>Please wait...
                            <span class="align-middle spinner-border spinner-border-sm ms-2"></span>
                        </span>
                    </button>
                </div>
                {{-- <div class="text-center text-gray-500 fw-semibold fs-6">Not a Member yet?
                    <a href="authentication/layouts/overlay/sign-up.html" class="link-primary">Sign up</a>
                </div> --}}
            </form>
        </div>
        <div class="d-flex flex-stack">
            <div class="me-10">
                <button class="btn btn-flex btn-link btn-color-gray-700 btn-active-color-primary rotate fs-base" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-start" data-kt-menu-offset="0px, 0px">
                    <img data-kt-element="current-lang-flag" class="rounded w-20px h-20px me-3" src="{{ asset('metro/assets/media/flags/united-states.svg') }}" alt="" />
                    <span data-kt-element="current-lang-name" class="me-1">English</span>
                    <i class="m-0 rotate-180 ki-outline ki-down fs-5 text-muted"></i>
                </button>
                <div class="py-4 menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px fs-7" data-kt-menu="true" id="kt_auth_lang_menu">

                    <div class="px-3 menu-item">
                        <a href="#" class="px-5 menu-link d-flex" data-kt-lang="English">
                            <span class="symbol symbol-20px me-4">
                                <img data-kt-element="lang-flag" class="rounded-1" src="{{ asset('metro/assets/media/flags/united-states.svg') }}" alt="" />
                            </span>
                            <span data-kt-element="lang-name">English</span>
                        </a>
                    </div>
                    {{-- <div class="px-3 menu-item">
                        <a href="#" class="px-5 menu-link d-flex" data-kt-lang="Spanish">
                            <span class="symbol symbol-20px me-4">
                                <img data-kt-element="lang-flag" class="rounded-1" src="{{ asset('metro/assets/media/flags/spain.svg') }}" alt="" />
                    </span>
                    <span data-kt-element="lang-name">Spanish</span>
                    </a>
                </div>
                <div class="px-3 menu-item">
                    <a href="#" class="px-5 menu-link d-flex" data-kt-lang="German">
                        <span class="symbol symbol-20px me-4">
                            <img data-kt-element="lang-flag" class="rounded-1" src="{{ asset('metro/assets/media/flags/germany.svg') }}" alt="" />
                        </span>
                        <span data-kt-element="lang-name">German</span>
                    </a>
                </div>
                <div class="px-3 menu-item">
                    <a href="#" class="px-5 menu-link d-flex" data-kt-lang="Japanese">
                        <span class="symbol symbol-20px me-4">
                            <img data-kt-element="lang-flag" class="rounded-1" src="{{ asset('metro/assets/media/flags/japan.svg') }}" alt="" />
                        </span>
                        <span data-kt-element="lang-name">Japanese</span>
                    </a>
                </div>
                <div class="px-3 menu-item">
                    <a href="#" class="px-5 menu-link d-flex" data-kt-lang="French">
                        <span class="symbol symbol-20px me-4">
                            <img data-kt-element="lang-flag" class="rounded-1" src="{{ asset('metro/assets/media/flags/france.svg') }}" alt="" />
                        </span>
                        <span data-kt-element="lang-name">French</span>
                    </a>
                </div> --}}
            </div>
        </div>
        <div class="gap-5 d-flex fw-semibold text-primary fs-base">
            {{-- <a href="pages/team.html" target="_blank">Terms</a>
                <a href="pages/pricing/column.html" target="_blank">Plans</a>
                <a href="pages/contact.html" target="_blank">Contact Us</a> --}}
        </div>
    </div>
</div>
</div>
@push('scripts')
<script>
    $(function() {

        $(".bi-eye-slash").on('click', function() {
            $("#passwordField").attr('type', 'text');
            $(".bi-eye").css("display", "block");
            $(this).css("display", "none");
        })

        $(".bi-eye").on('click', function() {
            $("#passwordField").attr('type', 'password');
            $(".bi-eye-slash").css("display", "block");
            $(this).css("display", "none");
        })

    });

</script>

<script>
    document.addEventListener('errorLogin', (event) => {
        $("#errorDiv").css('display', 'block');
        $("#errorText").html(event.detail.message);
    });

</script>
@endpush
