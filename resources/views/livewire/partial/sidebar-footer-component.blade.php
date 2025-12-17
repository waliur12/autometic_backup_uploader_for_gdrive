<div class="pb-4 d-flex flex-column flex-center pb-lg-8" id="kt_app_sidebar_footer">
    <div id="user_image_toggle" data-kt-attach="parent" data-kt-menu-placement="right-end"
        data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
        class="mb-{{ session('sidebar_secondary_collapse', 'on') == 'on' ? '20' : '9' }} cursor-pointer symbol symbol-40px">
        <img src="{{ asset(path: $image ? $image : 'admin.jpg') }}" alt="user" />
    </div>
    <div class="py-4 menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold fs-6 w-275px"
        data-kt-menu="true">
        <div class="px-3 menu-item">
            <div class="px-3 menu-content d-flex align-items-center">
                <div class="symbol symbol-50px me-5">
                    <img src="{{ asset(path: $image ? $image : 'admin.jpg') }}" alt="user" />
                </div>
                <div class="d-flex flex-column">
                    <div class="fw-bold d-flex align-items-center fs-5">
                        {{ $name }}
                        <span class="px-2 py-1 badge badge-light-success fw-bold fs-8 ms-2">
                            {{ $role }}
                        </span>
                    </div>
                    <a href="mailto:{{ $email }}" class="fw-semibold text-muted text-hover-primary fs-7">
                        {{ $email }}
                    </a>
                </div>
            </div>
        </div>
        <div class="my-2 separator"></div>
        <div class="px-5 menu-item" data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
            data-kt-menu-placement="left-start" data-kt-menu-offset="-15px, 0">
            <a href="#" class="px-5 menu-link">
                <span class="menu-title position-relative">Mode
                    <span class="ms-5 position-absolute translate-middle-y top-50 end-0">
                        <i class="ki-outline ki-night-day theme-light-show fs-2"></i>
                        <i class="ki-outline ki-moon theme-dark-show fs-2"></i>
                    </span></span>
            </a>
            <div data-kt-menu="true" data-kt-element="theme-mode-menu"
                class="py-4 menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold fs-base w-150px">
                <div class="px-3 my-0 menu-item">
                    <a href="#" class="px-3 py-2 menu-link" data-kt-element="mode" data-kt-value="light">
                        <span class="menu-icon" data-kt-element="icon">
                            <i class="ki-outline ki-night-day fs-2"></i>
                        </span>
                        <span class="menu-title">Light</span>
                    </a>
                </div>
                <div class="px-3 my-0 menu-item">
                    <a href="#" class="px-3 py-2 menu-link" data-kt-element="mode" data-kt-value="dark">
                        <span class="menu-icon" data-kt-element="icon">
                            <i class="ki-outline ki-moon fs-2"></i>
                        </span>
                        <span class="menu-title">Dark</span>
                    </a>
                </div>
                <div class="px-3 my-0 menu-item">
                    <a href="#" class="px-3 py-2 menu-link" data-kt-element="mode" data-kt-value="system">
                        <span class="menu-icon" data-kt-element="icon">
                            <i class="ki-outline ki-screen fs-2"></i>
                        </span>
                        <span class="menu-title">System</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="px-5 menu-item" data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
            data-kt-menu-placement="left-start" data-kt-menu-offset="0, 0">
            <a href="#" class="px-5 menu-link">
                <span class="menu-title position-relative">
                    Language
                    <span
                        class="px-3 py-2 rounded fs-8 bg-light position-absolute translate-middle-y top-50 end-0">English
                        <img class="w-15px h-15px rounded-1 ms-2" alt="English"
                            src="{{ asset('metro/assets/media/flags/united-states.svg') }}" />
                    </span>
                </span>
            </a>
            <div class="py-4 menu-sub menu-sub-dropdown w-175px">
                <div class="px-3 menu-item">
                    <a href="#" class="px-5 menu-link d-flex active">
                        <span class="symbol symbol-20px me-4">
                            <img class="rounded-1" src="{{ asset('metro/assets/media/flags/united-states.svg') }}"
                                alt="English" />
                        </span>English
                    </a>
                </div>
            </div>
        </div>
        <div class="px-5 my-1 menu-item">
            <a href="{{ route('account.settings') }}" class="px-5 menu-link" wire:navigate>Account Settings</a>
        </div>
        <div class="px-5 menu-item">
            <a href="{{ route('logout') }}" class="px-5 menu-link">Sign Out</a>
        </div>
    </div>
</div>
