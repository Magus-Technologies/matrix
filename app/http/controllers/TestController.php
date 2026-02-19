<?php

class TestController extends Controller
{
    private $conexion;

    public function __construct(){
        $this->conexion=(new Conexion())->getConexion();
    }

    public function pruba(){
        $datos = file_get_contents('php://input');
        $obj = json_decode($datos,true);
        $infor = json_decode($obj["data"],true);

        echo json_encode($infor);
/*
        if ($infor['metadata']['tipoCompra']=="curso"){
            $sql = "update compra_curso set estado='1' where compra_id='{$infor['metadata']['id_compra']}'";
            $this->conexion->query($sql);
        }*/
      //  return json_encode(["status"=>true]);

        //return json_encode($_POST);
    }
}