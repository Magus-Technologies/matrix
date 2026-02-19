<?php

class Correos
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = (new Conexion())->getConexion();
    }

    public function getAll()
    {
        $sql = "SELECT * from correos WHERE estado = '1'";
        $temp = [];

        foreach ($this->conexion->query($sql) as $row){
            $row['asunto']=utf8_encode($row['asunto']);
            $temp[] = $row;
        }
        return $temp;

    }
    public function detalleCorreo($id)
    {
        $sql = "SELECT * FROM correos WHERE correo_id = '$id'" ;
        $temp = [];
        foreach ($this->conexion->query($sql) as $row){
            $row['asunto']=utf8_encode($row['asunto']);
            $temp[] = $row;
        }
        return $temp;
    }
}
