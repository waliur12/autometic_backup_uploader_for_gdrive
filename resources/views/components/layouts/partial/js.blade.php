<script data-navigate-once>
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toastr-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
    window.addEventListener('successToaster', event => {
        toastr.success(event.detail.message, "Success");
    });
    window.addEventListener('errorToaster', event => {
        toastr.error(event.detail.message, "Error");
    });
    window.addEventListener('infoToaster', event => {
        toastr.info(event.detail.message, "Information");
    });
    window.addEventListener('warningToaster', event => {
        toastr.warning(event.detail.message, "Warning");
    });

    window.addEventListener('edit_modal_show', event => {
        $("#edit_modal").modal('show');
    });
    window.addEventListener('edit_modal_hide', event => {
        $("#edit_modal").modal('hide');
    });
    window.addEventListener('create_modal_show', event => {
        $("#create_modal").modal('show');
    });
    window.addEventListener('create_modal_hide', event => {
        $("#create_modal").modal('hide');
    });
    window.addEventListener('show_modal_show', event => {
        $("#show_modal").modal('show');
    });
    window.addEventListener('show_modal_hide', event => {
        $("#show_modal").modal('hide');
    });

    document.addEventListener('livewire:navigated', () => {

        $(function() {
            $('#kt_app_sidebar_secondary_toggle').on('click', function() {
                $('#user_image_toggle').toggleClass('mb-9 mb-20');
            });
            setActiveMenuButtons();
        });

        KTDrawerHandlersInitialized = false;
        KTMenuHandlersInitialized = false;
        KTScrollHandlersInitialized = false;
        KTStickyHandlersInitialized = false;
        KTSwapperHandlersInitialized = false;
        KTComponents.init();

    });


    document.addEventListener('sidebarStateChanged', event => {
        setTimeout(() => {
            setActiveMenuButtons();
        }, 5);
    });

    function setActiveMenuButtons() {
        let url = location.href;
        if (url.includes('?')) {
            // only take the url before ?
            var check = url.substr(0, url.indexOf('?'));
        } else {
            var check = url;
        }
        if (check.includes('#')) {
            // only take the url before #
            check = check.substr(0, url.indexOf('#'));
        }
        // check after uploading to server
        var resultUrl = check.split('/').slice(0, 5).join('/');
        // const resultUrl = check.split('/').slice(0, 4).join('/');

        var primaryUrlBtn = $($('.primary-menu-link').filter((index, element) => element.href ===
            resultUrl)[0]);
        primaryUrlBtn.addClass('active');
        primaryUrlBtn.closest('.menu-sub').siblings('.main-menu-link').addClass('active');

        var secondaryUrlBtn = $($('.secondary-menu-link').filter((index, element) => element
            .href === resultUrl)[0]);
        secondaryUrlBtn.addClass('active');

        // console.log(primaryUrlBtn);
    }
</script>

@livewireScripts
