<!DOCTYPE html>
<html lang="en">

<head>
    <title>500</title>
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
</head>

<body id="kt_body" class="app-blank bgi-size-cover bgi-position-center bgi-no-repeat">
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
                background-image: url('{{ asset("metro/assets/media/auth/bg7.jpg") }}');
            }

            [data-bs-theme="dark"] body {
                background-image: url('{{ asset("metro/assets/media/auth/bg7-dark.jpg") }}');
            }
        </style>
        <div class="d-flex flex-column flex-center flex-column-fluid">
            <div class="p-10 text-center d-flex flex-column flex-center">
                <div class="py-5 card card-flush w-lg-650px">
                    <div class="card-body py-15 py-lg-20">
                        <h1 class="mb-4 text-gray-900 fw-bolder fs-2qx">System Error</h1>
                        <div class="text-gray-500 fw-semibold fs-6 mb-7">Something went wrong! Please try again later.
                        </div>
                        <div class="mb-11">
                            <img src="{{ asset('metro/assets/media/auth/500-error.png') }}" class="mw-100 mh-300px theme-light-show"
                                alt="" />
                            <img src="{{ asset('metro/assets/media/auth/500-error-dark.png') }}" class="mw-100 mh-300px theme-dark-show"
                                alt="" />
                        </div>
                        <div class="mb-0">
                            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary">Return Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
