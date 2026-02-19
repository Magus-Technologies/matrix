<?php include('fragments/head-app.php') ?>

<?php
$lista = $conexion->query("SELECT * from correos LIMIT 6");
?>
<style>
    #frmCorreo  p{
        margin-bottom: 0;
    }
</style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="<?= URL::to('public/img/' . $empresa['logo']) ?>" alt="AdminLTELogo" height="38" width="130">
        </div>

        <!-- Navbar -->
        <?php include 'fragments/nav-bar.php' ?>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <?php include 'fragments/aside.php' ?>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Correos</h1>

                            <!--  <button type="button" class="btn btn-info" data-toggle=" modal" data-target="#exampleModal">
                                ¿Como llenar?
                            </button> -->
                            <button type="button" class="btn btn-info mt-3" data-toggle="modal" data-target="#exampleModal">
                                ¿Como llenar?
                            </button>



                        </div><!-- /.col -->

                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h3 class="">Lista de Correos Personalizados</h3>
                                        </div>
                                        <div class="col-md-6 text-right">

                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table id="datatable" class="text-center table-sm table table-bordered">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>Tipo</th>
                                                <th>Asunto</th>
                                                <th>Editar</th>

                                            </tr>
                                        </thead>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>

        <!-- Modal -->
        <div id="conten-vue">
            <div class="modal fade" id="modalCorreo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Nuevo Correo</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form id="frmCorreo">
                            <input type="hidden" name="idCorreo" id="idCorreo" value="">
                            <input type="hidden" name="codigo" id="codigo" value="<?= isset($codigo) ? $codigo : '00000' ?>">
                            <div class="modal-body">
                                <div class="summernote" id="summernotee"></div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" id="btnNuevoCorreo" class="btn btn-primary">Guardar</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
            <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Detalle</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <li>Para usar el <label>correo</label> digite <label>${@correo2}</label></li>
                            <li>Para usar el <label>whatsapp</label> digite <label>${@whatsapp}</label></li>
                            <li>Para usar el <label>celular principal</label> digite <label>${@numprincipal}</label></li>
                            <li>Para usar el <label>cliente</label> digite <label>${@cliente}</label></li>
                            <li>Para redireccionar al login <label></label> digite <label>${@login}</label></li>
                            <li>Para usar el <label>rol</label> digite <label>${@rol}</label></li>
                            <li>Para redireccionar al link con boton <label></label> digite <label>${@boton_invitacion}</label></li>
                            <li>Para redireccionar al link con url <label></label> digite <label>${@link_invitacion}</label></li>
                            <li>Para usar los numeros de cuenta <label></label> digite <label>${@imprimirCuentas}</label></li>
                            <li>Para usar el <label>nombre del curso</label> digite <label>${@nombreCurso}</label></li>
                            <li>Para usar el <label></label> digite <label>${@total}</label></li>





                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- /.content-wrapper -->
        <?php include 'fragments/footer.php' ?>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->
    <?php include 'fragments/footer-app.php' ?>
    <script src="<?= URL::to('public/plugin/summernote/summernote.js') ?>"></script>
    <script src="<?= URL::to('public/utf8.js') ?>"></script>

    <script>
        var mensaje_deco=`<table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="color: rgb(34, 34, 34); font-family: Arial, Helvetica, sans-serif; font-size: small;">
        <tbody>
            <tr>
                <td align="center" bgcolor="#00408c" style="font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; margin: 0px;
                padding: 40px 0px 30px;"><img src="https://ci5.googleusercontent.com/proxy/44CEK7Kl3pHOM8SIcmKG9UYzuDe0ObyfDXIl_SZZ4ObGu0_DbpDWPw7aJC95lzhhuxKYgAJttCTgbQ_hmgD0V371UNE=s0-d-e1-ft#https://invalor.pe/public/assets/images/logo4.png" width="300" class="CToWUd" style="display: block; max-width: 166px;"></td>
            </tr>
            <tr>
                <td bgcolor="#ffffff" style="font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; margin: 0px; padding: 40px 30px;">
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                        <tbody>
                            <tr>
                                <td style="margin: 0px; text-align: center; color: black;">
                                    <h2><strong>Te saluda InValor</strong></h2>
                                </td>
                            </tr>
                            <tr>
                                <td height="10" style="margin: 0px; font-size: 0px; line-height: 0;">&nbsp;</td>
                            </tr>
                            <tr>
                                <td style="margin: 0px; color: black;">Gracias por suscribirte a nuestro plan.<br></td>
                            </tr>
                            <tr>
                                <td style="margin: 0px;">&nbsp;<br></td>
                            </tr>
                            <tr>
                                <td style="margin: 0px; padding: 20px 0px 30px; color: black;">Gracias por suscribirte a Club InValor, ahora podrÃ¡s ver informaciÃ³n en nuestra plataforma echa especialmente para ti, puedes escribirnos a nuestro correo&nbsp;<b>
                                ""
                                </b>&nbsp;o hablamos a nuestro WhatsApp "
                                <b></b>".<br><br></td>
                            </tr>
                            <tr>
                                <td style="margin: 0px; text-align: center; color: rgb(255, 255, 255);"></td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr>
                <td bgcolor="#00c1e2" style="font-family: Roboto, RobotoDraft, Helvetica, Arial, sans-serif; margin: 0px; padding: 30px;">
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                        <tbody>
                            <tr>
                                <td width="75%" style="margin: 0px;">Â® In Valor.<br>InscrÃ­bete y usa nuestros servicios</td>
                                <td align="right" style="margin: 0px;"></td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>`


        $(document).ready(function() {



            datatable = $("#datatable").DataTable({
                order: [
                    [1, "asc"]
                ],
                paging: true,
                bFilter: true,
                ordering: true,
                searching: true,
                destroy: true,
                ajax: {
                    url: _URL + "/ajs/correo/render",
                    method: "POST", //usamos el metodo POST
                    dataSrc: "",
                },
                language: {
                    url: "ServerSide/Spanish.json",
                },
                columns: [{
                        data: "correo_id",
                        class: "text-center",
                    },
                    {
                        data: "titulo",
                        class: "text-center",
                    },
                    {
                        data: "mini_desc",
                        class: "text-center",
                    },
                    {
                        data: null,
                        class: "text-center",
                        render: function(data, type, row) {

                            return `<div class="text-center">
            <div class="btn-group"><button class="btn btn-warning btnEditarCorreo" id="btnEditarCorreo" data-id="${Number(
              row.correo_id
            )}" ><i class="fa fa-edit"></i></button></div></div>`;

                        },
                    },

                ],
            });
            /*     $('#btnInfoDetalleCorreo').click(function() {
                    $("#modalDetalleCorreo").modal("show");
                }) */
            $("#datatable").on("click", ".btnEditarCorreo ", function(event) {
                $("#loader-menor").show()
                var table = $("#tabla_clientes").DataTable();
                var trid = $(this).closest("tr").attr("id");
                var id = $(this).data("id");
                $("#modalCorreo").modal("show");
                $("#modalCorreo")
                    .find(".modal-title")
                    .text(`Editar`);
                /*   $(".summernote").remove(); */
                $.ajax({
                    type: 'POST',
                    url: _URL + '/ajs/correo/detalle',
                    data: {
                        id: id
                    },
                    success: function(resp) {
                        let data = JSON.parse(resp)
                        let dataZero = data[0]
                        console.log(data);
                        var mensaje_dec = ''
                        try{
                            mensaje_dec =utf8.decode(dataZero.asunto)
                        }catch (e) {
                            mensaje_dec =dataZero.asunto
                        }
                        $('.summernote').summernote('code',mensaje_dec);
                        $('#idCorreo').val(id);
                        $(".note-editable").attr('style', 'height:300px');

                    },
                })

            })

            $('#btnNuevoCorreo').click(function() {
                let data = $('#frmCorreo').serializeArray()
                var html = $("#summernotee").summernote("code");
                let htmlPush = {
                    name: 'cuerpo',
                    value: html
                }
                data.push(htmlPush)
                console.log(data);
                $.ajax({
                    type: 'POST',
                    url: _URL + '/ajs/correo/editar',
                    data: data,
                    success: function(resp) {
                        let data = JSON.parse(resp)
                        console.log(data);
                        if (data.res) {
                            alertExito('Bien', 'Correo editado')
                        }

                        /*   $('.summernote').summernote('code', dataZero.asunto);
                          $('#idCorreo').val(dataZero.correo_id);
                          $(".note-editable").attr('style', 'height:300px'); */

                    },
                })



            })


            /*   const app = new Vue({
                  el: "#conten-vue",
                  data: {
                      reg: {
                          cupon: '',
                          tipo: '',
                          monto: ''
                      }
                  },
                  methods: {
                      guardarCupon() {
                          const data = {
                              ...this.reg
                          }
                          _ajax("/ajs/cupon/Guardar", "POST",
                              data,
                              function(resp) {
                                  location.reload()
                              }
                          )
                      },
                      onlyNumber($event) {
                          //console.log($event.keyCode); //keyCodes value
                          let keyCode = ($event.keyCode ? $event.keyCode : $event.which);
                          if ((keyCode < 48 || keyCode > 57) && keyCode !== 46) { // 46 is dot
                              $event.preventDefault();
                          }
                      },
                      generarCupon() {
                          _ajax("/ajs/cupon/generardor", "POST", {},
                              function(resp) {
                                  //console.log(resp);
                                  app._data.reg.cupon = resp.cupon
                              }
                          )
                      }
                  },
                  computed: {
                      tipoM() {
                          if (this.reg.tipo == 'p') {
                              return '%'
                          } else if (this.reg.tipo == 'm') {
                              return 'S/. '
                          } else {
                              return '';
                          }
                      }
                  }
              }) */
        })
    </script>
</body>

</html>