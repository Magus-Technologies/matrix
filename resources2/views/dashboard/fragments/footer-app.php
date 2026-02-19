<!-- Core Vendors JS -->

<script src="<?= URL::to('public/dashboard/assets/libs/jquery/jquery.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/metismenu/metisMenu.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/simplebar/simplebar.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/node-waves/waves.min.js') ?>"></script>


<script src="<?= URL::to('public/dashboard/assets/libs/peity/jquery.peity.min.js') ?>"></script>

<script src="<?= URL::to('public/dashboard/assets/libs/chart.js/Chart.bundle.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/chartist/chartist.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/chartist-plugin-tooltips/chartist-plugin-tooltip.min.js') ?>"></script>

<!-- Required datatable js -->
<script src="<?= URL::to('public/dashboard/assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/jszip/jszip.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/pdfmake/build/pdfmake.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/pdfmake/build/vfs_fonts.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/datatables.net-buttons/js/buttons.html5.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/datatables.net-buttons/js/buttons.print.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') ?>"></script>
<script src="<?= URL::to('public/dashboard/assets/js/app.js') ?>"></script>


<script src="https://cdn.jsdelivr.net/npm/vue@2.5.16/dist/vue.js"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="<?=URL::to('public/js/tools.js')?>"></script>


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
