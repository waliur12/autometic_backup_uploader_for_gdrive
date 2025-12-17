@section('breadcrumb')
<ul class="my-1 breadcrumb breadcrumb-separatorless fw-semibold fs-base">
    <li class="text-gray-500 breadcrumb-item">
        <a href="" class="text-gray-500 text-hover-primary">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-gray-500">/</span>
    </li>
    <li class="text-gray-500 breadcrumb-item">Home</li>
</ul>
@endsection
@section('title', 'Dashboard')
<div>
    <div id="kt_app_content_container" class="app-container container-xxl">
        <!--begin::Row-->
        <div class="row gx-5 gx-xl-10">
            <!--begin::Col-->
            <div class="mb-5 col-xl-6 mb-xl-10">
                <!--begin::Table widget 9-->
                <div class="card card-flush h-xl-100">
                    <!--begin::Header-->
                    <div class="pt-5 card-header">
                        <!--begin::Title-->
                        <h3 class="card-title align-items-start flex-column">
                            <span class="text-gray-800 card-label fw-bold">Top Referral
                                Sources</span>
                            <span class="pt-1 text-gray-500 fw-semibold fs-6">Counted in
                                Millions</span>
                        </h3>
                        <!--end::Title-->
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <a href="#" class="btn btn-sm btn-light">PDF Report</a>
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="py-3 card-body">
                        <!--begin::Table container-->
                        <div class="table-responsive">
                            <!--begin::Table-->
                            <table class="table align-middle table-row-dashed gs-0 gy-4">
                                <!--begin::Table head-->
                                <thead>
                                    <tr class="text-gray-500 border-0 fs-7 fw-bold">
                                        <th class="min-w-150px" colspan="2">CAMPAIGN</th>
                                        <th class="min-w-150px text-end pe-0"
                                            colspan="2">SESSIONS</th>
                                        <th class="text-end min-w-150px" colspan="2">
                                            CONVERSION RATE</th>
                                    </tr>
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody>
                                    <tr>
                                        <td class="" colspan="2">
                                            <a href="#"
                                                class="mb-1 text-gray-800 fw-bold text-hover-primary fs-6">Google</a>
                                        </td>
                                        <td class="pe-0" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-800 fw-bold fs-6 me-1">1,256</span>
                                                <span
                                                    class="text-danger min-w-50px d-block text-end fw-bold fs-6">-935</span>
                                            </div>
                                        </td>
                                        <td class="" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-900 fw-bold fs-6 me-3">23.63%</span>
                                                <span
                                                    class="text-danger min-w-60px d-block text-end fw-bold fs-6">-9.35%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="" colspan="2">
                                            <a href="#"
                                                class="mb-1 text-gray-800 fw-bold text-hover-primary fs-6">Facebook</a>
                                        </td>
                                        <td class="pe-0" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-800 fw-bold fs-6 me-1">446</span>
                                                <span
                                                    class="text-danger min-w-50px d-block text-end fw-bold fs-6">-576</span>
                                            </div>
                                        </td>
                                        <td class="" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-900 fw-bold fs-6 me-3">12.45%</span>
                                                <span
                                                    class="text-danger min-w-60px d-block text-end fw-bold fs-6">-57.02%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="" colspan="2">
                                            <a href="#"
                                                class="mb-1 text-gray-800 fw-bold text-hover-primary fs-6">Bol.com</a>
                                        </td>
                                        <td class="pe-0" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-800 fw-bold fs-6 me-1">67</span>
                                                <span
                                                    class="text-success min-w-50px d-block text-end fw-bold fs-6">+24</span>
                                            </div>
                                        </td>
                                        <td class="" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-900 fw-bold fs-6 me-3">73.63%</span>
                                                <span
                                                    class="text-success min-w-60px d-block text-end fw-bold fs-6">+28.73%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="" colspan="2">
                                            <a href="#"
                                                class="mb-1 text-gray-800 fw-bold text-hover-primary fs-6">Dutchnews.nl</a>
                                        </td>
                                        <td class="pe-0" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-800 fw-bold fs-6 me-1">2,136</span>
                                                <span
                                                    class="text-danger min-w-50px d-block text-end fw-bold fs-6">-1,229</span>
                                            </div>
                                        </td>
                                        <td class="" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-900 fw-bold fs-6 me-3">3.67%</span>
                                                <span
                                                    class="text-danger min-w-60px d-block text-end fw-bold fs-6">-12.29%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="" colspan="2">
                                            <a href="#"
                                                class="mb-1 text-gray-800 fw-bold text-hover-primary fs-6">Stackoverflow</a>
                                        </td>
                                        <td class="pe-0" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-800 fw-bold fs-6 me-1">945</span>
                                                <span
                                                    class="text-danger min-w-50px d-block text-end fw-bold fs-6">-634</span>
                                            </div>
                                        </td>
                                        <td class="" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-900 fw-bold fs-6 me-3">25.03%</span>
                                                <span
                                                    class="text-danger min-w-60px d-block text-end fw-bold fs-6">-9.35%</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="" colspan="2">
                                            <a href="#"
                                                class="mb-1 text-gray-800 fw-bold text-hover-primary fs-6">Themeforest</a>
                                        </td>
                                        <td class="pe-0" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-800 fw-bold fs-6 me-1">237</span>
                                                <span
                                                    class="text-success min-w-50px d-block text-end fw-bold fs-6">106</span>
                                            </div>
                                        </td>
                                        <td class="" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-900 fw-bold fs-6 me-3">36.52%</span>
                                                <span
                                                    class="text-success min-w-60px d-block text-end fw-bold fs-6">+3.06%</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                <!--end::Table body-->
                            </table>
                            <!--end::Table-->
                        </div>
                        <!--end::Table container-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Table Widget 9-->
            </div>
            <!--end::Col-->
            <!--begin::Col-->
            <div class="mb-5 col-xl-6 mb-xl-10">
                <!--begin::Table widget 10-->
                <div class="card card-flush h-xl-100">
                    <!--begin::Header-->
                    <div class="pt-5 card-header">
                        <!--begin::Title-->
                        <h3 class="card-title align-items-start flex-column">
                            <span class="text-gray-800 card-label fw-bold">Top Performing
                                Pages</span>
                            <span class="pt-1 text-gray-500 fw-semibold fs-6">Counted in
                                Millions</span>
                        </h3>
                        <!--end::Title-->
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <a href="#" class="btn btn-sm btn-light">PDF Report</a>
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="py-3 card-body">
                        <!--begin::Table container-->
                        <div class="table-responsive">
                            <!--begin::Table-->
                            <table class="table align-middle table-row-dashed gs-0 gy-4">
                                <!--begin::Table head-->
                                <thead>
                                    <tr class="text-gray-500 border-0 fs-7 fw-bold">
                                        <th class="min-w-200px" colspan="2">LANDING PAGE
                                        </th>
                                        <th class="min-w-100px text-end pe-0"
                                            colspan="2">CLICKS</th>
                                        <th class="text-end min-w-100px" colspan="2">AVG.
                                            POSITION</th>
                                    </tr>
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody>
                                    <tr>
                                        <td class="" colspan="2">
                                            <a href="#"
                                                class="mb-1 text-gray-800 fw-bold text-hover-primary fs-6">Index</a>
                                        </td>
                                        <td class="pe-0" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-800 fw-bold fs-6">1,256</span>
                                                <span
                                                    class="text-danger min-w-50px d-block text-end fw-bold fs-6">-935</span>
                                            </div>
                                        </td>
                                        <td class="" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-900 fw-bold fs-6">2.63</span>
                                                <span
                                                    class="text-danger min-w-50px d-block text-end fw-bold fs-6">-1.35</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="" colspan="2">
                                            <a href="#"
                                                class="mb-1 text-gray-800 fw-bold text-hover-primary fs-6">Products</a>
                                        </td>
                                        <td class="pe-0" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-800 fw-bold fs-6">446</span>
                                                <span
                                                    class="text-danger min-w-50px d-block text-end fw-bold fs-6">-576</span>
                                            </div>
                                        </td>
                                        <td class="" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-900 fw-bold fs-6">1.45</span>
                                                <span
                                                    class="text-danger min-w-50px d-block text-end fw-bold fs-6">0.32</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="" colspan="2">
                                            <a href="#"
                                                class="mb-1 text-gray-800 fw-bold text-hover-primary fs-6">devs.keenthemes.com</a>
                                        </td>
                                        <td class="pe-0" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-800 fw-bold fs-6">67</span>
                                                <span
                                                    class="text-success min-w-50px d-block text-end fw-bold fs-6">+24</span>
                                            </div>
                                        </td>
                                        <td class="" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-900 fw-bold fs-6">7.63</span>
                                                <span
                                                    class="text-success min-w-50px d-block text-end fw-bold fs-6">+8.73</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="" colspan="2">
                                            <a href="#"
                                                class="mb-1 text-gray-800 fw-bold text-hover-primary fs-6">studio.keenthemes.com</a>
                                        </td>
                                        <td class="pe-0" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-800 fw-bold fs-6">2,136</span>
                                                <span
                                                    class="text-danger min-w-50px d-block text-end fw-bold fs-6">-1,229</span>
                                            </div>
                                        </td>
                                        <td class="" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-900 fw-bold fs-6">3.67</span>
                                                <span
                                                    class="text-danger min-w-50px d-block text-end fw-bold fs-6">-2.29</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="" colspan="2">
                                            <a href="#"
                                                class="mb-1 text-gray-800 fw-bold text-hover-primary fs-6">graphics.keenthemes.com</a>
                                        </td>
                                        <td class="pe-0" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-800 fw-bold fs-6">945</span>
                                                <span
                                                    class="text-danger min-w-50px d-block text-end fw-bold fs-6">-634</span>
                                            </div>
                                        </td>
                                        <td class="" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-900 fw-bold fs-6">5.03</span>
                                                <span
                                                    class="text-danger min-w-50px d-block text-end fw-bold fs-6">-0.35</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="" colspan="2">
                                            <a href="#"
                                                class="mb-1 text-gray-800 fw-bold text-hover-primary fs-6">Licenses</a>
                                        </td>
                                        <td class="pe-0" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-800 fw-bold fs-6">237</span>
                                                <span
                                                    class="text-success min-w-50px d-block text-end fw-bold fs-6">106</span>
                                            </div>
                                        </td>
                                        <td class="" colspan="2">
                                            <div class="d-flex justify-content-end">
                                                <span
                                                    class="text-gray-900 fw-bold fs-6">3.52</span>
                                                <span
                                                    class="text-success min-w-50px d-block text-end fw-bold fs-6">+3.06</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                <!--end::Table body-->
                            </table>
                            <!--end::Table-->
                        </div>
                        <!--end::Table container-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Table Widget 10-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Row-->
        <!--begin::Row-->
        <div class="row gx-5 gx-xl-10">
            <!--begin::Col-->
            <div class="mb-5 col-xl-6 mb-xl-10">
                <!--begin::Chart widget 15-->
                <div class="card card-flush h-xl-100">
                    <!--begin::Header-->
                    <div class="card-header pt-7">
                        <!--begin::Title-->
                        <h3 class="card-title align-items-start flex-column">
                            <span class="text-gray-900 card-label fw-bold">Author Sales</span>
                            <span class="pt-2 text-gray-500 fw-semibold fs-6">Statistics by
                                Countries</span>
                        </h3>
                        <!--end::Title-->
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <div class="card-toolbar">
                                <a href="#" class="btn btn-sm btn-light">PDF
                                    Report</a>
                            </div>
                            <!--begin::Menu-->
                            <div class="py-4 menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold w-100px"
                                data-kt-menu="true">
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <a href="#" class="px-3 menu-link">Remove</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <a href="#" class="px-3 menu-link">Mute</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <a href="#" class="px-3 menu-link">Settings</a>
                                </div>
                                <!--end::Menu item-->
                            </div>
                            <!--end::Menu-->
                            <!--end::Menu-->
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="pt-5 card-body">
                        <!--begin::Chart container-->
                        <div id="kt_charts_widget_15_chart"
                            class="mb-3 min-h-auto ps-4 pe-6 h-300px"></div>
                        <!--end::Chart container-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Chart widget 15-->
            </div>
            <!--end::Col-->
            <!--begin::Col-->
            <div class="mb-5 col-xl-6 mb-xl-10">
                <!--begin::Table widget 11-->
                <div class="card card-flush h-xl-100">
                    <!--begin::Header-->
                    <div class="pt-5 card-header">
                        <!--begin::Title-->
                        <h3 class="card-title align-items-start flex-column">
                            <span class="text-gray-800 card-label fw-bold">Top Queries by
                                Clicks</span>
                            <span class="pt-2 text-gray-500 fw-semibold fs-6">Counted in
                                Millions</span>
                        </h3>
                        <!--end::Title-->
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <a href="#" class="btn btn-sm btn-light">PDF Report</a>
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="py-3 card-body d-flex justify-content-between flex-column">
                        <!--begin::Block-->
                        <div class="m-0"></div>
                        <!--end::Block-->
                        <!--begin::Table container-->
                        <div class="table-responsive mb-n2">
                            <!--begin::Table-->
                            <table class="table table-row-dashed gs-0 gy-4">
                                <!--begin::Table head-->
                                <thead>
                                    <tr class="text-gray-500 border-0 fs-7 fw-bold">
                                        <th class="min-w-300px">KEYWORD</th>
                                        <th class="min-w-100px">CLICKS</th>
                                    </tr>
                                </thead>
                                <!--end::Table head-->
                                <!--begin::Table body-->
                                <tbody>
                                    <tr>
                                        <td>
                                            <a href="#"
                                                class="mb-1 text-gray-600 fw-bold text-hover-primary fs-6">Buy
                                                phone online</a>
                                        </td>
                                        <td class="border-0 d-flex align-items-center">
                                            <span
                                                class="text-gray-800 fw-bold fs-6 me-3">263</span>
                                            <div class="progress rounded-start-0">
                                                <div class="m-0 progress-bar bg-success"
                                                    role="progressbar"
                                                    style="height: 12px;width: 166px"
                                                    aria-valuenow="166" aria-valuemin="0"
                                                    aria-valuemax="166px"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <a href="#"
                                                class="mb-1 text-gray-600 fw-bold text-hover-primary fs-6">Top
                                                10 Earbuds</a>
                                        </td>
                                        <td class="border-0 d-flex align-items-center">
                                            <span
                                                class="text-gray-800 fw-bold fs-6 me-3">238</span>
                                            <div class="progress rounded-start-0">
                                                <div class="m-0 progress-bar bg-success"
                                                    role="progressbar"
                                                    style="height: 12px;width: 158px"
                                                    aria-valuenow="158" aria-valuemin="0"
                                                    aria-valuemax="158px"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <a href="#"
                                                class="mb-1 text-gray-600 fw-bold text-hover-primary fs-6">Cyber
                                                Monday</a>
                                        </td>
                                        <td class="border-0 d-flex align-items-center">
                                            <span
                                                class="text-gray-800 fw-bold fs-6 me-3">189</span>
                                            <div class="progress rounded-start-0">
                                                <div class="m-0 progress-bar bg-success"
                                                    role="progressbar"
                                                    style="height: 12px;width: 129px"
                                                    aria-valuenow="129" aria-valuemin="0"
                                                    aria-valuemax="129px"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <a href="#"
                                                class="mb-1 text-gray-600 fw-bold text-hover-primary fs-6">OLED
                                                TV in Amsterdam</a>
                                        </td>
                                        <td class="border-0 d-flex align-items-center">
                                            <span
                                                class="text-gray-800 fw-bold fs-6 me-3">263</span>
                                            <div class="progress rounded-start-0">
                                                <div class="m-0 progress-bar bg-success"
                                                    role="progressbar"
                                                    style="height: 12px;width: 112px"
                                                    aria-valuenow="112" aria-valuemin="0"
                                                    aria-valuemax="112px"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <a href="#"
                                                class="mb-1 text-gray-600 fw-bold text-hover-primary fs-6">Macbook
                                                M1</a>
                                        </td>
                                        <td class="border-0 d-flex align-items-center">
                                            <span
                                                class="text-gray-800 fw-bold fs-6 me-3">263</span>
                                            <div class="progress rounded-start-0">
                                                <div class="m-0 progress-bar bg-success"
                                                    role="progressbar"
                                                    style="height: 12px;width: 107px"
                                                    aria-valuenow="107" aria-valuemin="0"
                                                    aria-valuemax="107px"></div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <a href="#"
                                                class="mb-1 text-gray-600 fw-bold text-hover-primary fs-6">Best
                                                noise cancelation headsets</a>
                                        </td>
                                        <td class="border-0 d-flex align-items-center">
                                            <span
                                                class="text-gray-800 fw-bold fs-6 me-3">263</span>
                                            <div class="progress rounded-start-0">
                                                <div class="m-0 progress-bar bg-success"
                                                    role="progressbar"
                                                    style="height: 12px;width: 74px"
                                                    aria-valuenow="74" aria-valuemin="0"
                                                    aria-valuemax="74px"></div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                <!--end::Table body-->
                            </table>
                            <!--end::Table-->
                        </div>
                        <!--end::Table container-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Table Widget 11-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Row-->
        <!--begin::Row-->
        <div class="row gx-5 gx-xl-10">
            <!--begin::Col-->
            <div class="mb-5 col-xl-4 mb-xl-10">
                <!--begin::Chart widget 29-->
                <div class="card card-flush h-xl-100">
                    <!--begin::Header-->
                    <div class="card-header py-7">
                        <!--begin::Statistics-->
                        <div class="m-0">
                            <!--begin::Heading-->
                            <div class="mb-2 d-flex align-items-center">
                                <!--begin::Title-->
                                <span
                                    class="text-gray-800 fs-2hx fw-bold me-2 lh-1 ls-n2">7,9</span>
                                <!--end::Title-->
                                <!--begin::Label-->
                                <span class="badge badge-light-success fs-base">
                                    <i
                                        class="ki-outline ki-arrow-up fs-5 text-success ms-n1"></i>2.2%</span>
                                <!--end::Label-->
                            </div>
                            <!--end::Heading-->
                            <!--begin::Description-->
                            <span class="text-gray-500 fs-6 fw-semibold">Avarage
                                Position</span>
                            <!--end::Description-->
                        </div>
                        <!--end::Statistics-->
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <!--begin::Menu-->
                            <button
                                class="btn btn-icon btn-color-gray-500 btn-active-color-primary justify-content-end"
                                data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end"
                                data-kt-menu-overflow="true">
                                <i
                                    class="text-gray-500 ki-outline ki-dots-square fs-1 me-n1"></i>
                            </button>
                            <!--begin::Menu 2-->
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px"
                                data-kt-menu="true">
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <div
                                        class="px-3 py-4 text-gray-900 menu-content fs-6 fw-bold">
                                        Quick Actions</div>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu separator-->
                                <div class="mb-3 opacity-75 separator"></div>
                                <!--end::Menu separator-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <a href="#" class="px-3 menu-link">New Ticket</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <a href="#" class="px-3 menu-link">New
                                        Customer</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item" data-kt-menu-trigger="hover"
                                    data-kt-menu-placement="right-start">
                                    <!--begin::Menu item-->
                                    <a href="#" class="px-3 menu-link">
                                        <span class="menu-title">New Group</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <!--end::Menu item-->
                                    <!--begin::Menu sub-->
                                    <div class="py-4 menu-sub menu-sub-dropdown w-175px">
                                        <!--begin::Menu item-->
                                        <div class="px-3 menu-item">
                                            <a href="#" class="px-3 menu-link">Admin
                                                Group</a>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu item-->
                                        <div class="px-3 menu-item">
                                            <a href="#" class="px-3 menu-link">Staff
                                                Group</a>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu item-->
                                        <div class="px-3 menu-item">
                                            <a href="#" class="px-3 menu-link">Member
                                                Group</a>
                                        </div>
                                        <!--end::Menu item-->
                                    </div>
                                    <!--end::Menu sub-->
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <a href="#" class="px-3 menu-link">New Contact</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu separator-->
                                <div class="mt-3 opacity-75 separator"></div>
                                <!--end::Menu separator-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <div class="px-3 py-3 menu-content">
                                        <a class="px-4 btn btn-primary btn-sm"
                                            href="#">Generate Reports</a>
                                    </div>
                                </div>
                                <!--end::Menu item-->
                            </div>
                            <!--end::Menu 2-->
                            <!--end::Menu-->
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="p-0 card-body d-flex align-items-end">
                        <!--begin::Chart-->
                        <div id="kt_charts_widget_29"
                            class="mb-5 h-300px w-100 min-h-auto ps-7 pe-0"></div>
                        <!--end::Chart-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Chart widget 29-->
            </div>
            <!--end::Col-->
            <!--begin::Col-->
            <div class="mb-5 col-xl-8 mb-xl-10">
                <!--begin::Chart widget 24-->
                <div class="overflow-hidden card card-flush h-xl-100">
                    <!--begin::Header-->
                    <div class="py-5 card-header">
                        <!--begin::Title-->
                        <h3 class="card-title align-items-start flex-column">
                            <span class="text-gray-900 card-label fw-bold">Human
                                Resources</span>
                            <span class="mt-1 text-gray-500 fw-semibold fs-6">Reports by
                                states and ganders</span>
                        </h3>
                        <!--end::Title-->
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <!--begin::Menu-->
                            <button
                                class="btn btn-icon btn-color-gray-500 btn-active-color-primary justify-content-end"
                                data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end"
                                data-kt-menu-overflow="true">
                                <i class="ki-outline ki-dots-square fs-1"></i>
                            </button>
                            <!--begin::Menu 2-->
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px"
                                data-kt-menu="true">
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <div
                                        class="px-3 py-4 text-gray-900 menu-content fs-6 fw-bold">
                                        Quick Actions</div>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu separator-->
                                <div class="mb-3 opacity-75 separator"></div>
                                <!--end::Menu separator-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <a href="#" class="px-3 menu-link">New Ticket</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <a href="#" class="px-3 menu-link">New
                                        Customer</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item" data-kt-menu-trigger="hover"
                                    data-kt-menu-placement="right-start">
                                    <!--begin::Menu item-->
                                    <a href="#" class="px-3 menu-link">
                                        <span class="menu-title">New Group</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <!--end::Menu item-->
                                    <!--begin::Menu sub-->
                                    <div class="py-4 menu-sub menu-sub-dropdown w-175px">
                                        <!--begin::Menu item-->
                                        <div class="px-3 menu-item">
                                            <a href="#" class="px-3 menu-link">Admin
                                                Group</a>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu item-->
                                        <div class="px-3 menu-item">
                                            <a href="#" class="px-3 menu-link">Staff
                                                Group</a>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu item-->
                                        <div class="px-3 menu-item">
                                            <a href="#" class="px-3 menu-link">Member
                                                Group</a>
                                        </div>
                                        <!--end::Menu item-->
                                    </div>
                                    <!--end::Menu sub-->
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <a href="#" class="px-3 menu-link">New Contact</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu separator-->
                                <div class="mt-3 opacity-75 separator"></div>
                                <!--end::Menu separator-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <div class="px-3 py-3 menu-content">
                                        <a class="px-4 btn btn-primary btn-sm"
                                            href="#">Generate Reports</a>
                                    </div>
                                </div>
                                <!--end::Menu item-->
                            </div>
                            <!--end::Menu 2-->
                            <!--end::Menu-->
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Card body-->
                    <div class="pt-0 card-body">
                        <!--begin::Chart-->
                        <div id="kt_charts_widget_24" class="min-h-auto"
                            style="height: 300px"></div>
                        <!--end::Chart-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Chart widget 24-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Row-->
        <!--begin::Row-->
        <div class="row gx-5 gx-xl-10">
            <!--begin::Col-->
            <div class="mb-5 col-xl-4 mb-xl-0">
                <!--begin::List widget 12-->
                <div class="card card-flush h-xl-100">
                    <!--begin::Header-->
                    <div class="card-header pt-7">
                        <!--begin::Title-->
                        <h3 class="card-title align-items-start flex-column">
                            <span class="text-gray-800 card-label fw-bold">Visits by
                                Source</span>
                            <span class="mt-1 text-gray-500 fw-semibold fs-6">29.4k
                                visitors</span>
                        </h3>
                        <!--end::Title-->
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <!--begin::Menu-->
                            <button
                                class="btn btn-icon btn-color-gray-500 btn-active-color-primary justify-content-end"
                                data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end"
                                data-kt-menu-overflow="true">
                                <i
                                    class="text-gray-500 ki-outline ki-dots-square fs-1 me-n1"></i>
                            </button>
                            <!--begin::Menu 2-->
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px"
                                data-kt-menu="true">
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <div
                                        class="px-3 py-4 text-gray-900 menu-content fs-6 fw-bold">
                                        Quick Actions</div>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu separator-->
                                <div class="mb-3 opacity-75 separator"></div>
                                <!--end::Menu separator-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <a href="#" class="px-3 menu-link">New Ticket</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <a href="#" class="px-3 menu-link">New
                                        Customer</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item" data-kt-menu-trigger="hover"
                                    data-kt-menu-placement="right-start">
                                    <!--begin::Menu item-->
                                    <a href="#" class="px-3 menu-link">
                                        <span class="menu-title">New Group</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <!--end::Menu item-->
                                    <!--begin::Menu sub-->
                                    <div class="py-4 menu-sub menu-sub-dropdown w-175px">
                                        <!--begin::Menu item-->
                                        <div class="px-3 menu-item">
                                            <a href="#" class="px-3 menu-link">Admin
                                                Group</a>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu item-->
                                        <div class="px-3 menu-item">
                                            <a href="#" class="px-3 menu-link">Staff
                                                Group</a>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu item-->
                                        <div class="px-3 menu-item">
                                            <a href="#" class="px-3 menu-link">Member
                                                Group</a>
                                        </div>
                                        <!--end::Menu item-->
                                    </div>
                                    <!--end::Menu sub-->
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <a href="#" class="px-3 menu-link">New Contact</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu separator-->
                                <div class="mt-3 opacity-75 separator"></div>
                                <!--end::Menu separator-->
                                <!--begin::Menu item-->
                                <div class="px-3 menu-item">
                                    <div class="px-3 py-3 menu-content">
                                        <a class="px-4 btn btn-primary btn-sm"
                                            href="#">Generate Reports</a>
                                    </div>
                                </div>
                                <!--end::Menu item-->
                            </div>
                            <!--end::Menu 2-->
                            <!--end::Menu-->
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body d-flex align-items-end">
                        <!--begin::Wrapper-->
                        <div class="w-100">
                            <!--begin::Item-->
                            <div class="d-flex align-items-center">
                                <!--begin::Symbol-->
                                <div class="symbol symbol-30px me-5">
                                    <span class="symbol-label">
                                        <i
                                            class="text-gray-600 ki-outline ki-rocket fs-3"></i>
                                    </span>
                                </div>
                                <!--end::Symbol-->
                                <!--begin::Container-->
                                <div
                                    class="flex-wrap gap-1 d-flex align-items-center flex-stack d-grid flex-row-fluid">
                                    <!--begin::Content-->
                                    <div class="me-5">
                                        <!--begin::Title-->
                                        <a href="#"
                                            class="text-gray-800 fw-bold text-hover-primary fs-6">Direct
                                            Source</a>
                                        <!--end::Title-->
                                        <!--begin::Desc-->
                                        <span
                                            class="text-gray-500 fw-semibold fs-7 d-block text-start ps-0">Direct
                                            link clicks</span>
                                        <!--end::Desc-->
                                    </div>
                                    <!--end::Content-->
                                    <!--begin::Wrapper-->
                                    <div class="d-flex align-items-center">
                                        <!--begin::Number-->
                                        <span
                                            class="text-gray-800 fw-bold fs-4 me-3">1,067</span>
                                        <!--end::Number-->
                                        <!--begin::Info-->
                                        <!--begin::label-->
                                        <span class="badge badge-light-success fs-base">
                                            <i
                                                class="ki-outline ki-arrow-up fs-5 text-success ms-n1"></i>2.6%</span>
                                        <!--end::label-->
                                        <!--end::Info-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>
                                <!--end::Container-->
                            </div>
                            <!--end::Item-->
                            <!--begin::Separator-->
                            <div class="my-3 separator separator-dashed"></div>
                            <!--end::Separator-->
                            <!--begin::Item-->
                            <div class="d-flex align-items-center">
                                <!--begin::Symbol-->
                                <div class="symbol symbol-30px me-5">
                                    <span class="symbol-label">
                                        <i
                                            class="text-gray-600 ki-outline ki-tiktok fs-3"></i>
                                    </span>
                                </div>
                                <!--end::Symbol-->
                                <!--begin::Container-->
                                <div
                                    class="flex-wrap gap-1 d-flex align-items-center flex-stack d-grid flex-row-fluid">
                                    <!--begin::Content-->
                                    <div class="me-5">
                                        <!--begin::Title-->
                                        <a href="#"
                                            class="text-gray-800 fw-bold text-hover-primary fs-6">Social
                                            Networks</a>
                                        <!--end::Title-->
                                        <!--begin::Desc-->
                                        <span
                                            class="text-gray-500 fw-semibold fs-7 d-block text-start ps-0">All
                                            Social Channels</span>
                                        <!--end::Desc-->
                                    </div>
                                    <!--end::Content-->
                                    <!--begin::Wrapper-->
                                    <div class="d-flex align-items-center">
                                        <!--begin::Number-->
                                        <span
                                            class="text-gray-800 fw-bold fs-4 me-3">24,588</span>
                                        <!--end::Number-->
                                        <!--begin::Info-->
                                        <!--begin::label-->
                                        <span class="badge badge-light-success fs-base">
                                            <i
                                                class="ki-outline ki-arrow-up fs-5 text-success ms-n1"></i>4.1%</span>
                                        <!--end::label-->
                                        <!--end::Info-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>
                                <!--end::Container-->
                            </div>
                            <!--end::Item-->
                            <!--begin::Separator-->
                            <div class="my-3 separator separator-dashed"></div>
                            <!--end::Separator-->
                            <!--begin::Item-->
                            <div class="d-flex align-items-center">
                                <!--begin::Symbol-->
                                <div class="symbol symbol-30px me-5">
                                    <span class="symbol-label">
                                        <i class="text-gray-600 ki-outline ki-sms fs-3"></i>
                                    </span>
                                </div>
                                <!--end::Symbol-->
                                <!--begin::Container-->
                                <div
                                    class="flex-wrap gap-1 d-flex align-items-center flex-stack d-grid flex-row-fluid">
                                    <!--begin::Content-->
                                    <div class="me-5">
                                        <!--begin::Title-->
                                        <a href="#"
                                            class="text-gray-800 fw-bold text-hover-primary fs-6">Email
                                            Newsletter</a>
                                        <!--end::Title-->
                                        <!--begin::Desc-->
                                        <span
                                            class="text-gray-500 fw-semibold fs-7 d-block text-start ps-0">Mailchimp
                                            Campaigns</span>
                                        <!--end::Desc-->
                                    </div>
                                    <!--end::Content-->
                                    <!--begin::Wrapper-->
                                    <div class="d-flex align-items-center">
                                        <!--begin::Number-->
                                        <span
                                            class="text-gray-800 fw-bold fs-4 me-3">794</span>
                                        <!--end::Number-->
                                        <!--begin::Info-->
                                        <!--begin::label-->
                                        <span class="badge badge-light-success fs-base">
                                            <i
                                                class="ki-outline ki-arrow-up fs-5 text-success ms-n1"></i>0.2%</span>
                                        <!--end::label-->
                                        <!--end::Info-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>
                                <!--end::Container-->
                            </div>
                            <!--end::Item-->
                            <!--begin::Separator-->
                            <div class="my-3 separator separator-dashed"></div>
                            <!--end::Separator-->
                            <!--begin::Item-->
                            <div class="d-flex align-items-center">
                                <!--begin::Symbol-->
                                <div class="symbol symbol-30px me-5">
                                    <span class="symbol-label">
                                        <i class="text-gray-600 ki-outline ki-icon fs-3"></i>
                                    </span>
                                </div>
                                <!--end::Symbol-->
                                <!--begin::Container-->
                                <div
                                    class="flex-wrap gap-1 d-flex align-items-center flex-stack d-grid flex-row-fluid">
                                    <!--begin::Content-->
                                    <div class="me-5">
                                        <!--begin::Title-->
                                        <a href="#"
                                            class="text-gray-800 fw-bold text-hover-primary fs-6">Referrals</a>
                                        <!--end::Title-->
                                        <!--begin::Desc-->
                                        <span
                                            class="text-gray-500 fw-semibold fs-7 d-block text-start ps-0">Impact
                                            Radius visits</span>
                                        <!--end::Desc-->
                                    </div>
                                    <!--end::Content-->
                                    <!--begin::Wrapper-->
                                    <div class="d-flex align-items-center">
                                        <!--begin::Number-->
                                        <span
                                            class="text-gray-800 fw-bold fs-4 me-3">6,578</span>
                                        <!--end::Number-->
                                        <!--begin::Info-->
                                        <!--begin::label-->
                                        <span class="badge badge-light-danger fs-base">
                                            <i
                                                class="ki-outline ki-arrow-down fs-5 text-danger ms-n1"></i>0.4%</span>
                                        <!--end::label-->
                                        <!--end::Info-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>
                                <!--end::Container-->
                            </div>
                            <!--end::Item-->
                            <!--begin::Separator-->
                            <div class="my-3 separator separator-dashed"></div>
                            <!--end::Separator-->
                            <!--begin::Item-->
                            <div class="d-flex align-items-center">
                                <!--begin::Symbol-->
                                <div class="symbol symbol-30px me-5">
                                    <span class="symbol-label">
                                        <i
                                            class="text-gray-600 ki-outline ki-abstract-25 fs-3"></i>
                                    </span>
                                </div>
                                <!--end::Symbol-->
                                <!--begin::Container-->
                                <div
                                    class="flex-wrap gap-1 d-flex align-items-center flex-stack d-grid flex-row-fluid">
                                    <!--begin::Content-->
                                    <div class="me-5">
                                        <!--begin::Title-->
                                        <a href="#"
                                            class="text-gray-800 fw-bold text-hover-primary fs-6">Other</a>
                                        <!--end::Title-->
                                        <!--begin::Desc-->
                                        <span
                                            class="text-gray-500 fw-semibold fs-7 d-block text-start ps-0">Many
                                            Sources</span>
                                        <!--end::Desc-->
                                    </div>
                                    <!--end::Content-->
                                    <!--begin::Wrapper-->
                                    <div class="d-flex align-items-center">
                                        <!--begin::Number-->
                                        <span
                                            class="text-gray-800 fw-bold fs-4 me-3">79,458</span>
                                        <!--end::Number-->
                                        <!--begin::Info-->
                                        <!--begin::label-->
                                        <span class="badge badge-light-success fs-base">
                                            <i
                                                class="ki-outline ki-arrow-up fs-5 text-success ms-n1"></i>8.3%</span>
                                        <!--end::label-->
                                        <!--end::Info-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>
                                <!--end::Container-->
                            </div>
                            <!--end::Item-->
                            <!--begin::Separator-->
                            <div class="my-3 separator separator-dashed"></div>
                            <!--end::Separator-->
                            <!--begin::Item-->
                            <div class="d-flex align-items-center">
                                <!--begin::Symbol-->
                                <div class="symbol symbol-30px me-5">
                                    <span class="symbol-label">
                                        <i
                                            class="text-gray-600 ki-outline ki-abstract-39 fs-3"></i>
                                    </span>
                                </div>
                                <!--end::Symbol-->
                                <!--begin::Container-->
                                <div
                                    class="flex-wrap gap-1 d-flex align-items-center flex-stack d-grid flex-row-fluid">
                                    <!--begin::Content-->
                                    <div class="me-5">
                                        <!--begin::Title-->
                                        <a href="#"
                                            class="text-gray-800 fw-bold text-hover-primary fs-6">Rising
                                            Networks</a>
                                        <!--end::Title-->
                                        <!--begin::Desc-->
                                        <span
                                            class="text-gray-500 fw-semibold fs-7 d-block text-start ps-0">Social
                                            Network</span>
                                        <!--end::Desc-->
                                    </div>
                                    <!--end::Content-->
                                    <!--begin::Wrapper-->
                                    <div class="d-flex align-items-center">
                                        <!--begin::Number-->
                                        <span
                                            class="text-gray-800 fw-bold fs-4 me-3">18,047</span>
                                        <!--end::Number-->
                                        <!--begin::Info-->
                                        <!--begin::label-->
                                        <span class="badge badge-light-success fs-base">
                                            <i
                                                class="ki-outline ki-arrow-up fs-5 text-success ms-n1"></i>1.9%</span>
                                        <!--end::label-->
                                        <!--end::Info-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>
                                <!--end::Container-->
                            </div>
                            <!--end::Item-->
                        </div>
                        <!--end::Wrapper-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::List widget 12-->
            </div>
            <!--end::Col-->
            <!--begin::Col-->
            <div class="mb-5 col-xl-4 mb-xl-0">
                <!--begin::Chart widget 31-->
                <div class="card card-flush h-xl-100">
                    <!--begin::Header-->
                    <div class="card-header pt-7 mb-7">
                        <!--begin::Title-->
                        <h3 class="card-title align-items-start flex-column">
                            <span class="text-gray-800 card-label fw-bold">Warephase
                                stats</span>
                            <span class="mt-1 text-gray-500 fw-semibold fs-6">8k social
                                visitors</span>
                        </h3>
                        <!--end::Title-->
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <a href="apps/ecommerce/catalog/add-product.html"
                                class="btn btn-sm btn-light">PDF Report</a>
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="pt-0 card-body d-flex align-items-end">
                        <!--begin::Chart-->
                        <div id="kt_charts_widget_31_chart" class="w-100 h-300px"></div>
                        <!--end::Chart-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Chart widget 31-->
            </div>
            <!--end::Col-->
            <!--begin::Col-->
            <div class="mb-5 col-xl-4 mb-xl-0">
                <!--begin::Chart widget 30-->
                <div class="card card-flush h-xl-100">
                    <!--begin::Header-->
                    <div class="card-header pt-7 mb-7">
                        <!--begin::Title-->
                        <h3 class="card-title align-items-start flex-column">
                            <span class="text-gray-800 card-label fw-bold">Stats by
                                Department</span>
                            <span class="mt-1 text-gray-500 fw-semibold fs-6">8k social
                                visitors</span>
                        </h3>
                        <!--end::Title-->
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <a href="apps/ecommerce/catalog/add-product.html"
                                class="btn btn-sm btn-light">PDF Report</a>
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body d-flex justify-content-between flex-column">
                        <!--begin::Items-->
                        <div class="flex-wrap gap-5 mb-10 d-flex d-grid">
                            <!--begin::Item-->
                            <div
                                class="border-gray-300 border-end-dashed border-end pe-xxl-7 me-xxl-5">
                                <!--begin::Statistics-->
                                <div class="mb-2 d-flex">
                                    <span class="text-gray-500 fs-4 fw-semibold me-1">$</span>
                                    <span
                                        class="text-gray-800 fs-2hx fw-bold me-2 lh-1 ls-n2">8,035</span>
                                </div>
                                <!--end::Statistics-->
                                <!--begin::Description-->
                                <span class="text-gray-500 fs-6 fw-semibold">Actual for
                                    April</span>
                                <!--end::Description-->
                            </div>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <div class="m-0">
                                <!--begin::Statistics-->
                                <div class="mb-2 d-flex align-items-center">
                                    <!--begin::Currency-->
                                    <span
                                        class="text-gray-500 fs-4 fw-semibold align-self-start me-1">$</span>
                                    <!--end::Currency-->
                                    <!--begin::Value-->
                                    <span
                                        class="text-gray-800 fs-2hx fw-bold me-2 lh-1 ls-n2">4,684</span>
                                    <!--end::Value-->
                                    <!--begin::Label-->
                                    <span class="badge badge-light-success fs-base">
                                        <i
                                            class="ki-outline ki-arrow-up fs-5 text-success ms-n1"></i>4.5%</span>
                                    <!--end::Label-->
                                </div>
                                <!--end::Statistics-->
                                <!--begin::Description-->
                                <span class="text-gray-500 fs-6 fw-semibold">GAP</span>
                                <!--end::Description-->
                            </div>
                            <!--end::Item-->
                        </div>
                        <!--end::Items-->
                        <!--begin::Chart container-->
                        <div id="kt_charts_widget_30_chart" class="w-100 h-200px"></div>
                        <!--end::Chart container-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Chart widget 30-->
            </div>
            <!--end::Col-->
        </div>
        <!--end::Row-->
    </div>
</div>
@push('scripts')
<script src="{{ asset('metro/assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
<script src="{{ asset('metro/assets/plugins/custom/vis-timeline/vis-timeline.bundle.js') }}"></script>
<script src="https://cdn.amcharts.com/lib/5/index.js"></script>
<script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
<script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
<script src="https://cdn.amcharts.com/lib/5/radar.js"></script>
<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
<script src="https://cdn.amcharts.com/lib/5/map.js"></script>
<script src="https://cdn.amcharts.com/lib/5/geodata/worldLow.js"></script>
<script src="https://cdn.amcharts.com/lib/5/geodata/continentsLow.js"></script>
<script src="https://cdn.amcharts.com/lib/5/geodata/usaLow.js"></script>
<script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZonesLow.js"></script>
<script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZoneAreasLow.js"></script>
<script src="{{ asset('metro/assets/js/widgets.bundle.js') }}"></script>
<script src="{{ asset('metro/assets/js/custom/widgets.js') }}"></script>
@endpush
