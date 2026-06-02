<!-- [Page Specific JS] start -->
<!-- <script src="{{url('/')}}/js/pages/dashboard-default.js"></script> -->
<!-- [Page Specific JS] end -->
<!-- Required Js -->
<script src="{{url('/')}}/js/plugins/popper.min.js"></script>
<script src="{{url('/')}}/js/plugins/simplebar.min.js"></script>
<script src="{{url('/')}}/js/plugins/bootstrap.min.js"></script>
<script src="{{url('/')}}/js/fonts/custom-font.js"></script>
<script src="{{url('/')}}/js/pcoded.js"></script>
<script src="{{url('/')}}/js/plugins/feather.min.js"></script>
<script>
    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        dark_layout = 'true';
    } else {
        dark_layout = 'false';
    }
    layout_change_default();
    if (dark_layout == 'true') {
        layout_change('dark');
    } else {
        layout_change('light');
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.3.0/dist/sweetalert2.all.min.js"></script>
<!-- Scripts -->
<!-- <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.0/dist/jquery.slim.min.js"></script> -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>