<!--ALL THIRD PART JAVASCRIPTS-->
<script src="/public/vendor/js/vendor.footer.js?v={{ config('system.versioning') }}"></script>

<!--nextloop.core.js-->
<script src="/public/js/core/ajax.js?v={{ config('system.versioning') }}"></script>

<!--MAIN JS - AT END-->
<script src="/public/js/core/boot.js?v={{ config('system.versioning') }}"></script>

<!--EVENTS-->
<script src="/public/js/core/events.js?v={{ config('system.versioning') }}"></script>

<!--CORE-->
<script src="/public/js/core/app.js?v={{ config('system.versioning') }}"></script>

<!--BILLING-->
<script src="/public/js/core/billing.js?v={{ config('system.versioning') }}"></script>

<!--GMAPS-->
<script src="/public/js/core/gmap.js?v={{ config('system.versioning') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



{{-- <script
    src="/hrms/skin/hrsale_assets/theme_assets/bower_components/datatables.net/js/jquery.dataTables.min.js">
</script>
<script
    src="/hrms/skin/hrsale_assets/theme_assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js">
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
<script type="text/javascript" src="/hrms/skin/hrsale_assets/js/dataTables.buttons.min.js"></script> --}}


<!--project page charts-->
@if (@config('visibility.projects_d3_vendor'))
    <script src="/public/vendor/js/d3/d3.min.js?v={{ config('system.versioning') }}"></script>
    <script src="/public/vendor/js/c3-master/c3.min.js?v={{ config('system.versioning') }}"></script>
@endif

<!--stripe payments js-->
@if (@config('visibility.stripe_js'))
    <script src="https:/js.stripe.com/v3/"></script>
@endif
