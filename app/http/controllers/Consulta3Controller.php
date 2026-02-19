<?php

class Consulta3Controller extends Controller
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = (new Conexion())->getConexion();
    }

    public function eliminarArchivoMultimedia(){
        $sql = "select * from multimedia where multimedia_id='{$_POST['cod']}'";
        $data = $this->conexion->query($sql)->fetch_assoc();
        $location = "file/multimedia/".$data["archivo"];
        unlink($location);
        $sql = "DELETE from multimedia where multimedia_id='{$_POST['cod']}'";
        $this->conexion->query($sql);
        $respuesta=["res"=>true];

        return json_encode($respuesta);

    }

    public function addFileMultimedia(){
        $filename = $_FILES['file']['name'];
        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName =date("Y").date('m').Tools::getToken(150);
        $location = "file/multimedia/";
        if (!file_exists($location)){
            mkdir($location, 0777, true);
        }
        $location = "file/multimedia/" . $newName .'.'. $path_parts;
        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $archivonom= $newName .'.'. $path_parts;
            $arr['res']=true;
            $arr['file']=$archivonom;
            $sql = "insert into multimedia set nombre = '$filename', tipo='$path_parts',archivo='$archivonom', fecha=now() ";
            $this->conexion->query($sql);
        }
        echo json_encode($arr);
    }

    public function edtRespuestaPregunta(){
        $sql = "UPDATE perfil_invers_detalle set 
            respuesta='{$_POST['respuesta']}' where detalle_id ='{$_POST['cod']}'";
        $respuesta=["res"=>false];
        if ($this->conexion->query($sql)){
            $respuesta['res']=true;
        }
        return json_encode($respuesta);
    }
    public function delRespuestaPregunta(){
        $sql = "DELETE FROM perfil_invers_detalle WHERE detalle_id ='{$_POST['cod']}'";
        $respuesta=["res"=>false];
        if ($this->conexion->query($sql)){
            $respuesta['res']=true;
        }
        return json_encode($respuesta);
    }

    public function addRespuestaPregunta(){
        $sql = "INSERT INTO perfil_invers_detalle set respuesta='{$_POST['respuesta']}', id_pregunta='{$_POST['cod']}'";
        $respuesta=["res"=>false];
        if ($this->conexion->query($sql)){
            $respuesta['res']=true;
        }
        return json_encode($respuesta);
    }

    public function listRespuestasPreg(){
        $sql = "select * from perfil_invers_detalle where id_pregunta ='{$_POST['cod']}'";
        $respuesta=[];
        foreach($this->conexion->query($sql) as $row){
            $respuesta[]=$row;
        }
        return json_encode($respuesta);
    }

    public function delPreguntaInver(){
        $sql = "DELETE FROM perfil_invers WHERE perfil_id = '{$_POST['cod']}'";
        $respuesta=["res"=>false];
        if ($this->conexion->query($sql)){
            $respuesta['res']=true;
        }
        return json_encode($respuesta);
    }

    public function edtPreguntaInver(){
        $sql = "update perfil_invers set detalle ='{$_POST['pregunta']}' where  perfil_id='{$_POST['cod']}'";
        $respuesta=["res"=>false];
        if ($this->conexion->query($sql)){
            $respuesta['res']=true;
        }
        return json_encode($respuesta);

    }

    public function addPreguntaInver(){
        $sql = "INSERT INTO perfil_invers set detalle ='{$_POST['pregunta']}', estado='1' ";
        $respuesta=["res"=>false];
        if ($this->conexion->query($sql)){
            $respuesta['res']=true;
        }
        return json_encode($respuesta);

    }

}