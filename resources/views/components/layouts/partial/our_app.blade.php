<div class="app-navbar-item ms-2 ms-lg-3">
    <div class="btn btn-icon btn-icon-gray-500 btn-active-light btn-active-color-primary w-35px h-35px w-lg-40px h-lg-40px"
        data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent"
        data-kt-menu-placement="bottom-end">
        <i class="ki-outline ki-element-11 fs-1"></i>
    </div>
    <div class="menu menu-sub menu-sub-dropdown menu-column w-100 w-sm-350px"
        data-kt-menu="true">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Other Apps</div>
            </div>
            <div class="py-5 card-body">
                <div class="mh-450px scroll-y me-n5 pe-5">
                    <div class="row g-2">
                        {{-- <div class="col-4">
                            <a href="#"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('metro/assets/media/svg/brand-logos/amazon.svg') }}"
                                    class="mb-2 w-25px h-25px" alt="" />
                                <span class="fw-semibold">AWS</span>
                            </a>
                        </div> --}}
                        <div class="col-4">
                            <a href="https://bgeraserapp.com/be" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/bgEraser.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="BG Eraser" style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">BG Eraser</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="https://thestoragecleaner.com/be" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/cleaner.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="Cleaner" style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">Cleaner</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="https://thestickermaker.com/be" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/sticker.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="Sticker" style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">Sticker</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="https://blurphotoeditor.com/be" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/blur_photo.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="Blur Photo" style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">Blur Photo</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="https://filtersforphotos.app/be" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/filter.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="Filter" style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">Filter</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="https://presetsforlightroom.app/be" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/lightroom.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="Lightroom" style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">Lightroom</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="https://api.theinvitationmaker.app" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/inva.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="Invitation Maker" style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">Invitation</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="https://aigenerator.pixeltouch.net" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/aig.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="AI G." style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">AI G.</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="https://apiv2.ringtonemaker.app" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/ringtone.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="Ringtone" style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">Ringtone</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="https://api.dynamicwallpaper.app" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/wallpaper.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="Wallpaper" style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">Wallpaper</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="https://api.makegif.app" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/gif_maker.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="Gif Maker" style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">Gif Maker</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="http://34.194.219.62/fitness" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/fitness.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="Fitness" style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">Fitness</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="http://54.147.68.166/screen_recorder" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/screen_recorder.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="Screen Recorder" style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">Screen R.</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="javascript: void 0" target="_blank"
                                class="px-3 py-4 mb-3 text-center text-gray-800 rounded d-flex flex-column flex-center text-hover-primary bg-hover-light">
                                <img src="{{ asset('app_image/sleep_sound.webp') }}"
                                    class="mb-2 w-40px h-40px" alt="Sleep Sound" style="border-radius: 0.65rem"/>
                                <span class="fw-semibold">Sleep S.</span>
                            </a>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
