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
    @livewireStyles
    <link href="{{ asset('metro/assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('metro/assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    @stack('style')
</head>
<body id="kt_body" class="app-blank bgi-size-cover bgi-attachment-fixed bgi-position-center">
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
    <div class="d-flex flex-column flex-root" id="kt_app_root">
        <style>
            body {
                background-image: url('{{ asset("metro/assets/media/auth/bg8.jpg") }}');
            }

            [data-bs-theme="dark"] body {
                background-image: url('{{ asset("metro/assets/media/auth/bg8-dark.jpg") }}');
            }

        </style>

        <div class="d-flex flex-column flex-lg-row flex-column-fluid">
            <div class="d-flex flex-lg-row-fluid">
                <div class="p-10 pb-0 d-flex flex-column flex-center pb-lg-10 w-100">
                    <img class="mx-auto mb-10 theme-light-show mw-100 w-150px w-lg-300px mb-lg-20" src="{{ asset('metro/assets/media/auth/agency.png') }}" alt="" />
                    <img class="mx-auto mb-10 theme-dark-show mw-100 w-150px w-lg-300px mb-lg-20" src="{{ asset('metro/assets/media/auth/agency-dark.png') }}" alt="" />
                    <h1 class="text-center text-gray-100 fs-2qx fw-bold mb-7">Invoice Maker</h1>
                    <div class="text-center text-gray-200 fs-base fw-semibold">
                        We leverage cutting-edge academic concepts to create technology,
                        <br/>
                        achieving results that amaze our users.
                    </div>
                </div>
            </div>
            <div class="p-12 d-flex flex-column-fluid flex-lg-row-auto justify-content-center justify-content-lg-end">

                <div class="p-10 bg-body d-flex flex-column flex-center rounded-4 w-md-600px">

                    @yield('content')

                </div>
            </div>
        </div>
    </div>

    <!--<script>var hostUrl = "metro/assets/";</script>-->
    <script src="{{ asset('metro/assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('metro/assets/js/scripts.bundle.js') }}"></script>
    <!-- <script src="{{ asset('metro/assets/js/custom/authentication/sign-in/general.js') }}"></script> -->
    @stack('scripts')

    @livewireScripts
</body>
</html>
