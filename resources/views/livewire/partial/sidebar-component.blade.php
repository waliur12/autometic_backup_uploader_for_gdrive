<div id="kt_app_sidebar" class="app-sidebar" data-kt-drawer="true" data-kt-drawer-name="app-sidebar"
    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="auto"
    data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">

    <!--begin::Sidebar primary-->
    <div class="app-sidebar-primary">
        <div class="pt-10 pb-2 app-sidebar-logo d-none d-md-flex flex-center" id="kt_app_sidebar_logo">
            <a href="{{ route('dashboard') }}" wire:navigate>
                <img alt="Logo" src="{{ asset('twinbit.jpg') }}" class="h-40px" style="border-radius: 0.65rem" />
            </a>
        </div>
        <div class="my-5 app-sidebar-menu flex-grow-1 hover-scroll-y scroll-ms" id="kt_aside_menu_wrapper"
            data-kt-scroll="true" data-kt-scroll-height="auto"
            data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
            data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px">
            <div id="kt_aside_menu" data-kt-menu="true"
                class="menu menu-column menu-title-gray-600 menu-state-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500 fw-semibold fs-6">

                {{-- Dashboard Start --}}
                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="py-2 menu-item">
                    <span class="menu-link menu-center main-menu-link">
                        <span class="menu-icon me-0">
                            <i class="ki-outline ki-home-1 fs-1"></i>
                        </span>
                    </span>
                    <div class="px-2 py-4 overflow-auto menu-sub menu-sub-dropdown w-250px mh-75">
                        <div class="menu-item">
                            <div class="menu-content">
                                <span class="py-1 menu-section fs-5 fw-bolder ps-1">Dashboard</span>
                            </div>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link primary-menu-link" href="{{ route('dashboard') }}" wire:navigate>
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Home</span>
                            </a>
                        </div>
                    </div>
                </div>
                {{-- Dashboard End --}}

                {{-- ACL Start --}}
                <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="right-start"
                    class="py-2 menu-item">
                    <span class="menu-link menu-center main-menu-link">
                        <span class="menu-icon me-0">
                            <i class="ki-outline ki-fingerprint-scanning fs-1"></i>
                        </span>
                    </span>
                    <div class="px-2 py-4 overflow-auto menu-sub menu-sub-dropdown w-250px mh-75">
                        <div class="menu-item">
                            <div class="menu-content">
                                <span class="py-1 menu-section fs-5 fw-bolder ps-1">ACL</span>
                            </div>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link primary-menu-link" href="{{ route('permission') }}" wire:navigate>
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Permissions</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link primary-menu-link" href="{{ route('role') }}" wire:navigate>
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Roles</span>
                            </a>
                        </div>
                        <div class="menu-item">
                            <a class="menu-link primary-menu-link" href="{{ route('user') }}" wire:navigate>
                                <span class="menu-bullet">
                                    <span class="bullet bullet-dot"></span>
                                </span>
                                <span class="menu-title">Users</span>
                            </a>
                        </div>
                    </div>
                </div>
                {{-- ACL End --}}

            </div>
        </div>

        @livewire('partial.sidebar-footer-component')

    </div>
    <!--end::Sidebar primary-->

    <!--begin::Sidebar secondary-->
    <div class="app-sidebar-secondary" style="background-color: #111924">
        <div class="py-4 menu menu-sub-indention menu-rounded menu-column fw-semibold fs-6 py-lg-6"
            id="kt_app_sidebar_secondary_menu" data-kt-menu="true">

            @if ($sidebarSection === 'dashboard-sidebar')
                <div id="kt_app_sidebar_secondary_menu_wrapper" class="px-4 mx-3 hover-scroll-y" data-kt-scroll="true"
                    data-kt-scroll-activate="{default: true, lg: true}" data-kt-scroll-height="auto"
                    data-kt-scroll-wrappers="#kt_app_sidebar_secondary_menu" data-kt-scroll-offset="20px">
                    <div class="menu-item">
                        <div class="menu-content">
                            <span class="py-1 menu-section fs-5 fw-bolder ps-1">Dashboard</span>
                        </div>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link secondary-menu-link" href="{{ route('dashboard') }}" wire:navigate>
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Home</span>
                        </a>
                    </div>
                </div>
            @elseif ($sidebarSection === 'acl-sidebar')
                <div id="kt_app_sidebar_secondary_menu_wrapper" class="px-4 mx-3 hover-scroll-y" data-kt-scroll="true"
                    data-kt-scroll-activate="{default: true, lg: true}" data-kt-scroll-height="auto"
                    data-kt-scroll-wrappers="#kt_app_sidebar_secondary_menu" data-kt-scroll-offset="20px">
                    <div class="menu-item">
                        <div class="menu-content">
                            <span class="py-1 menu-section fs-5 fw-bolder ps-1">ACL</span>
                        </div>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link secondary-menu-link" href="{{ route('permission') }}" wire:navigate>
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Permissions</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link secondary-menu-link" href="{{ route('role') }}" wire:navigate>
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Roles</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link secondary-menu-link" href="{{ route('user') }}" wire:navigate>
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Users</span>
                        </a>
                    </div>
                </div>
            @else
                <div id="kt_app_sidebar_secondary_menu_wrapper" class="px-4 mx-3 hover-scroll-y"
                    data-kt-scroll="true" data-kt-scroll-activate="{default: true, lg: true}"
                    data-kt-scroll-height="auto" data-kt-scroll-wrappers="#kt_app_sidebar_secondary_menu"
                    data-kt-scroll-offset="20px">
                    <div class="menu-item">
                        <div class="menu-content">
                            <span class="py-1 menu-section fs-5 fw-bolder ps-1">Dashboard</span>
                        </div>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link secondary-menu-link" href="{{ route('dashboard') }}" wire:navigate>
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">Home</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <!--end::Sidebar secondary-->

    <button id="kt_app_sidebar_secondary_toggle" data-kt-toggle="true" data-kt-toggle-state="active"
        data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-secondary-collapse"
        wire:click="toggleSidebarSecondary"
        class="bottom-0 mb-4 shadow-sm app-sidebar-secondary-toggle btn btn-sm btn-icon bg-body btn-color-gray-600 btn-active-color-primary position-absolute translate-middle z-index-1 start-100 end-0 d-none d-lg-flex {{ $sidebarSecondaryCollapse === 'on' ? 'active' : '' }}">
        <i class="rotate-180 ki-outline ki-arrow-left fs-2"></i>
    </button>

</div>
