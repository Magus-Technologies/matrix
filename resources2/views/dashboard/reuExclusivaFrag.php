<?php
$conexion = (new Conexion())->getConexion();
$listaRenta4=$conexion->query("select * from reuniones_exclusivas where bloque='$reu' order by reunione_exclusiva_id desc ");

foreach ($listaRenta4 as $item){  ?>

    <div class="col-md-12">
        <div class="card border-box-card" style="">

            <div class="card-body">
                <div class="row">
                    <div class="col-md-5">
                        <div class="ratio ratio-4x3">
                            <?php
                            //Tools::prettyPrint($item['video']);
                            if (strpos($item['video'], 'youtube') !== false){ ?>

                                <iframe src="<?=$item['video']?>"></iframe>
                                <?php
                            }elseif (strpos($item['video'], 'invalor') !== false){
                                $tempFil = explode("/-*-/",$item['video']);
                                ?>

                                <video
                                        controlslist="nodownload"

                                        class="video-js videojs-bin col-md-12"
                                        controls
                                        preload="auto"
                                        height="300"

                                        data-setup="{}"
                                >
                                    <source src="<?=URL::to("file/multimedia/".$tempFil[1])?>"  />


                                </video>

                                <?php
                            }else{   ?>
                                <?=$item['video']?>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <h2  style="font-weight: bold;"><?=$item['titulo']?></h2>
                        <p><?=$item['descripcion']?></p>
                        <div class="row">
                            <?php
                            if (is_string($item['archivos'])){
                                $archivos= json_decode($item['archivos'],true);
                                foreach($archivos as $archivo){

                                    ?>
                                    <div class="col-lg-6">
                                        <a target="_blank" href="<?=URL::to('file/mifiles/'.$archivo['file'])?>">
                                            <div class="card card-body car-box">
                                                <div class="row">
                                                    <div class="col-3">
                                                        <i class="<?=Tools::tipofile($archivo['tipo'])?>" style="font-size: 68px;"></i>
                                                    </div> <div class="col-9">
                                                        <h4 class="card-title"><?=$archivo['nombre']?></h4>
                                                        <p class="card-text"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>

                                    </div>
                                    <?php
                                }

                            }

                            ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <?php
}
?>