<!-- Scripts -->
<script src="{{ asset('js/app.js') }}"></script>

<script type="text/javascript" src="/vendor/jquery-slimscroll/js/jquery.slimscroll.js"></script>

<script type="text/javascript" src="/vendor/modernizr/js/modernizr.js"></script>
<script type="text/javascript" src="/vendor/modernizr/js/css-scrollbars.js"></script>

{{-- datatables --}}
<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js
"></script>
<script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js
"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js
"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap4.min.js
"></script>

<script>
$(document).ready(function() {
    $('#datatable').DataTable();
} );
</script>
<!-- sweet alert -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

<script src="/js/pcoded.min.js"></script>
<script src="/js/vartical-layout.min.js"></script>
<script src="/js/jquery.mCustomScrollbar.concat.min.js"></script>
<script type="text/javascript" src="/js/script.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.js"></script>

{{-- all select2 functions --}}
<script src="/vendor/jquery-cloneya/jquery-cloneya.js"></script>

<script type="text/javascript" src="/vendor/select2/js/select2.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9.3.7/dist/sweetalert2.all.min.js"></script>

<script type="text/javascript" src="/vendor/advance-elements/custom.js"></script>

<script type="text/javascript">

    $(function () {
    var url = window.location.href.substr(window.location.href.lastIndexOf("/") + 1);

    $('.pcoded-hasmenu li').removeClass('pcoded-trigger');
    $('[href$="'+url+'"]').addClass("pcoded-trigger");
    $('.pcoded-hasmenu').removeClass('pcoded-trigger');
    $('[href$="'+url+'"]').closest('li.pcoded-hasmenu').addClass("pcoded-trigger");


    });
    </script>
