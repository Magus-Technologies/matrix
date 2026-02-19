<?php
$conexion = (new Conexion())->getConexion();

$sql = "SELECT ne.*,ds.nombre as 'nota_nombre', c.datos as 'cliente_ne' FROM notas_electronicas ne
join documentos_sunat ds on ne.tido = ds.id_tido
join ventas v on ne.id_venta = v.id_venta
join clientes c on v.id_cliente = c.id_cliente
where ne.id_empresa={$_SESSION['id_empresa']}";

$listaNE = $conexion->query($sql);

?>
<div class="page-title-box">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h6 class="page-title">Ventas</h6>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="javascript: void(0);">Facturacion</a></li>
                <li class="breadcrumb-item"><a href="/ventas" class="button-link">Ventas</a></li>
                <li class="breadcrumb-item active" aria-current="page">Productos</li>
            </ol>
        </div>
        <div class="col-md-4">
            <div class="float-end d-none d-md-block">

            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Venta de Producto</h4>

                <div class="card-title-desc">
                    <a href="/nota/electronica" class="btn btn-success button-link"><i class="fa fa-plus"></i> Agregar Nota Electronica</a>
                </div>

                <table id="tabla-notaselect" class="table table-bordered table-sm text-center">
                    <thead>
                    <tr>
                        <th>Documento</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Sunat</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    foreach ($listaNE as $ne){
                        ?>
                        <tr>
                            <td><a target="_blank" href="<?=URL::to('/nota/electronica/pdf/'.$ne['nota_id'])?>"><?=$ne['nota_nombre']?> | <?=$ne['serie']?>-<?=$ne['numero']?></a></td>
                            <td><?=$ne['fecha']?></td>
                            <td><?=$ne['cliente_ne']?></td>
                            <td><?=$ne['monto']?></td>
                            <td><?=($ne['estado_sunat']==0?'<span class="badge bg-warning">Espera</span>':'<span class="badge bg-success">Enviado</span>')?></td>
                            <td><button onclick="enviarSunat()" class="btn btn-info btn-sm"><i class="far fa-paper-plane"></i></button></td>
                        </tr>
                    <?php
                    }
                    ?>
                    </tbody>
                </table>


            </div>
        </div>
    </div>
</div>

<script>
    function enviarSunat() {
        alertAdvertencia("Aun se debe configurar para enviarlo a la Sunat")
    }
    $(document).ready(function(){
        $("#tabla-notaselect").DataTable({})
    })
</script>