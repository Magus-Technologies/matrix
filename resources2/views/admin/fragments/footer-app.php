


<!-- jQuery -->
<script src="<?=URL::to('public/admin/plugins/jquery/jquery.min.js')?>"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?=URL::to('public/admin/plugins/jquery-ui/jquery-ui.min.js')?>"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?=URL::to('public/admin/plugins/bootstrap/js/bootstrap.bundle.min.js')?>"></script>
<!-- ChartJS -->
<script src="<?=URL::to('public/admin/plugins/chart.js/Chart.min.js')?>"></script>
<!-- Sparkline -->
<script src="<?=URL::to('public/admin/plugins/sparklines/sparkline.js')?>"></script>
<!-- JQVMap -->
<script src="<?=URL::to('public/admin/plugins/jqvmap/jquery.vmap.min.js')?>"></script>
<script src="<?=URL::to('public/admin/plugins/jqvmap/maps/jquery.vmap.usa.js')?>"></script>
<!-- jQuery Knob Chart -->
<script src="<?=URL::to('public/admin/plugins/jquery-knob/jquery.knob.min.js')?>"></script>
<!-- daterangepicker -->
<script src="<?=URL::to('public/admin/plugins/moment/moment.min.js')?>"></script>
<script src="<?=URL::to('public/admin/plugins/daterangepicker/daterangepicker.js')?>"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?=URL::to('public/admin/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')?>"></script>
<!-- Summernote -->
<script src="<?=URL::to('public/admin/plugins/summernote/summernote-bs4.min.js')?>"></script>
<!-- overlayScrollbars -->
<script src="<?=URL::to('public/admin/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')?>"></script>
<!-- AdminLTE App -->
<script src="<?=URL::to('public/admin/dist/js/adminlte.js')?>"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?=URL::to('public/admin/dist/js/demo.js')?>"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes)
<script src="<?=URL::to('public/admin/dist/js/pages/dashboard.js')?>"></script> -->

<script src="<?=URL::to('public/admin/plugins/datatables/jquery.dataTables.min.js')?>"></script>
<script src="<?=URL::to('public/admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')?>"></script>
<script src="<?=URL::to('public/admin/plugins/datatables-responsive/js/dataTables.responsive.min.js')?>"></script>
<script src="<?=URL::to('public/admin/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')?>"></script>
<script src="<?=URL::to('public/admin/plugins/datatables-buttons/js/dataTables.buttons.min.js')?>"></script>
<script src="<?=URL::to('public/admin/plugins/datatables-buttons/js/buttons.bootstrap4.min.js')?>"></script>
<script src="<?=URL::to('public/admin/plugins/datatables-buttons/js/buttons.html5.min.js')?>"></script>
<script src="<?=URL::to('public/admin/plugins/datatables-buttons/js/buttons.print.min.js')?>"></script>
<script src="<?=URL::to('public/admin/plugins/datatables-buttons/js/buttons.colVis.min.js')?>"></script>
<script src="<?=URL::to('public/js/tools.js')?>"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.5.16/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.18/js/bootstrap-select.min.js" integrity="sha512-yDlE7vpGDP7o2eftkCiPZ+yuUyEcaBwoJoIhdXv71KZWugFqEphIS3PU60lEkFaz8RxaVsMpSvQxMBaKVwA5xg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>

    $(document).ready(function() {
        (function () {

            $.ajax({
                type: "POST",
                url: _URL+"/ajs/verificado/session",
                data: {token:localStorage.getItem("_token")},
                success: function (resp) {
                    $("#loader-menor").hide()
                    if (isJson(resp)){
                        resp =JSON.parse(resp);
                        console.log(resp);
                        if(resp.show_mensaje){
                            if (resp.remove){
                                localStorage.removeItem("_token")
                            }
                            alertInfo(resp.msg)
                                .then(function () {
                                    if (resp.reload){
                                        location.reload()
                                    }
                                })
                        }else{
                            if (resp.remove){
                                localStorage.removeItem("_token")
                            }
                            if (resp.reload){
                                location.reload()
                            }
                        }
                    }else{
                        console.log(resp)

                    }

                }
            });
        })()
    })

</script>