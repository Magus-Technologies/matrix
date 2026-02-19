<?php

class Consultas
{
    private $conectar;

    public function __construct()
    {
        $this->conectar = (new Conexion())->getConexion();
    }

    /**
     * @return mysqli
     */
    public function getConectar(): mysqli
    {
        return $this->conectar;
    }
    public function exeSQL($sql){
        return $this->conectar->query($sql);
    }
    public function buscarClientes($termino,$empres)
    {
        $sql = "select * from clientes 
        where id_empresa = '$empres' and (datos like '%$termino%' or documento like '%$termino%') 
        order by datos asc";
        return $this->conectar->query($sql);
    }

    function buscarProducto($id_empresa,$term){
        $sql = "select * from productos 
        where id_empresa = '$id_empresa' and descripcion like '%$term%' 
        order by descripcion asc";
        return $this->conectar->query($sql);
    }
    function buscarSNdoc($empresa,$doc){
        $sql="select * from documentos_empresas where id_empresa='$empresa' and id_tido='$doc'";
        $resp = $this->conectar->query($sql);
        $result=["serie"=>"","numero"=>"",];
        if ($row=$resp->fetch_assoc()) {
            $result["serie"] = $row["serie"];
            $result["numero"] = $row["numero"];
        }
        return $result;
    }

}