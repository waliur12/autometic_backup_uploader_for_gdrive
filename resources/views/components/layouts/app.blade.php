<!DOCTYPE html>
<html lang="en">

<head>
    <title>Twinbit | Invoice Maker</title>
    <meta name="description" content="Backend Panel of Twinbit Invoice Maker" />
    <meta name="keywords" content="Invoice Maker, Twinbit" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="utf-8" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="Twinbit Invoice Maker" />
    <link rel="shortcut icon" href="{{ asset('twinbit.jpg') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="{{ asset('metro/assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metro/assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metro/assets/css/custom.css') }}" rel="stylesheet" type="text/css" />
    @livewireStyles
    <script src="{{ asset('metro/assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('metro/assets/js/scripts.bundle.js') }}"></script>
    @stack('style')
</head>

<body id="kt_app_body" data-kt-app-header-fixed="true" data-kt-app-header-fixed-mobile="true"
    data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-push-header="true"
    data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" data-kt-app-sidebar-stacked="true"
    data-kt-app-sidebar-secondary-enabled="true" data-kt-app-toolbar-enabled="true" class="app-default"
    data-kt-app-sidebar-secondary-collapse="{{ session()->get('sidebar_secondary_collapse', 'on') }}">
    <script>
        var defaultThemeMode = "light";
        var themeMode;
        if (document.documentElement) {
            if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
                themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
            } else {
                if (localStorage.getItem("data-bs-theme") !== null) {
                    themeMode = localStorage.getItem("data-bs-theme");
                } else {
                    themeMode = defaultThemeMode;
                }
            }
            if (themeMode === "system") {
                themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
            }
            document.documentElement.setAttribute("data-bs-theme", themeMode);
        }
    </script>

    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
            <div id="kt_app_header" class="app-header" data-kt-sticky="true"
                data-kt-sticky-activate="{default: true, lg: true}" data-kt-sticky-name="app-header-minimize"
                data-kt-sticky-offset="{default: '200px', lg: '300px'}" data-kt-sticky-animation="false">
                <div class="app-container container-xxl d-flex align-items-stretch flex-stack"
                    id="kt_app_header_container">
                    @include('components.layouts.partial.header_mobile')
                    <div class="d-flex flex-stack justify-content-end flex-row-fluid" id="kt_app_navbar_wrapper">
                        <div class="page-entry d-flex flex-column flex-row-fluid" data-kt-swapper="true"
                            data-kt-swapper-mode="{default: 'prepend', lg: 'prepend'}"
                            data-kt-swapper-parent="{default: '#kt_app_toolbar_container', lg: '#kt_app_navbar_wrapper'}">

                            @yield('breadcrumb')

                            <div class="page-title d-flex align-items-center">
                                <h1
                                    class="my-0 text-gray-900 page-heading d-flex fw-bolder fs-2x flex-column justify-content-center">

                                    @yield('title')

                                </h1>
                                <div class="d-none" wire:loading.class.remove="d-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        style="margin:auto;background:#fff;display:block;" width="50px" height="40px"
                                        viewBox="0 0 100 100" preserveAspectRatio="xMidYMid">
                                        <defs>
                                            <clipPath id="lDio-6lo85b9cf6e-cp">
                                                <rect x="20" y="0" width="60" height="100"></rect>
                                            </clipPath>
                                        </defs>
                                        <path fill="none" stroke="#04B440" stroke-width="5" stroke-linecap="round"
                                            stroke-linejoin="round" stroke-miterlimit="10"
                                            clip-path="url(#lDio-6lo85b9cf6e-cp)"
                                            d="M90,76.7V28.3c0-2.7-2.2-5-5-5h-3.4c-2.7,0-5,2.2-5,5v43.4c0,2.7-2.2,5-5,5h-3.4c-2.7,0-5-2.2-5-5V28.3c0-2.7-2.2-5-5-5H55 c-2.7,0-5,2.2-5,5v43.4c0,2.7-2.2,5-5,5h-3.4c-2.7,0-5-2.2-5-5V28.3c0-2.7-2.2-5-5-5h-3.4c-2.7,0-5,2.2-5,5v43.4c0,2.7-2.2,5-5,5H15 c-2.7,0-5-2.2-5-5V23.3">
                                            <animateTransform attributeName="transform" type="translate"
                                                repeatCount="indefinite" dur="1s" values="-20 0;7 0"
                                                keyTimes="0;1">
                                            </animateTransform>
                                            <animate attributeName="stroke-dasharray" repeatCount="indefinite"
                                                dur="1s" values="0 72 125 232;0 197 125 233" keyTimes="0;1">
                                            </animate>
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="flex-shrink-0 app-navbar">
                            @include('components.layouts.partial.our_app')
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">

                @livewire('partial.sidebar-component')

                <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                    <div class="d-flex flex-column flex-column-fluid">
                        <div id="kt_app_toolbar" class="mb-5 app-toolbar mb-lg-0">
                            <div id="kt_app_toolbar_container"
                                class="flex-wrap app-container container-xxl d-flex flex-stack"></div>
                        </div>
                        <div id="kt_app_content" class="app-content flex-column-fluid">

                            @yield('content')

                        </div>
                    </div>
                    <div id="kt_app_footer" class="app-footer">
                        <div
                            class="py-3 app-container container-xxl d-flex flex-column flex-md-row flex-center flex-md-stack">
                            <div class="order-2 text-gray-900 order-md-1">
                                <span class="text-muted fw-semibold me-1">{{ date('Y') }}&copy;</span>
                                <a href="https://twinbit.net" target="_blank"
                                    class="text-gray-800 text-hover-primary">Twinbit</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
        <i class="ki-outline ki-arrow-up"></i>
    </div>

    @stack('scripts')
    @include('components.layouts.partial.js')

</body>

</html>
