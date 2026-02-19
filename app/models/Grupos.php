<?php

class Grupos
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = (new Conexion())->getConexion();
    }

    public function getAll()
    {
        $sql = "SELECT * from grupos";
        $temp = [];
        foreach ($this->conexion->query($sql) as $row){
            $temp[] = $row;
        }
        return $temp;

    }
    public function getAllEspecificosById()
    {
        $idGrupo = $_SESSION['idGrupo_Usuario'];
        $sql = "SELECT u.*,CONCAT(p.nombres, ' ' , p.apellidos) AS persona, grupos_usuarios.*
        FROM usuarios AS u INNER JOIN personas AS p 
        ON p.persona_id = u.id_persona 
        INNER JOIN grupos_usuarios ON u.usuario_id=grupos_usuarios.usuario_id WHERE grupo_id =  '$idGrupo'";
        $temp = [];
        foreach ($this->conexion->query($sql) as $row){
            $temp[] = $row;
        }
        return $temp;

    }
    public function detalleGrupo($id)
    {
        $sql = "SELECT * FROM grupos WHERE grupo_id = '$id'" ;
        $temp = [];
        foreach ($this->conexion->query($sql) as $row){
            $temp[] = $row;
        }
        return $temp;
    }
    public function delete($id)
    {
        $sql = "DELETE FROM grupos WHERE grupo_id = '$id'" ;
        $temp = [];
        foreach ($this->conexion->query($sql) as $row){
            $temp[] = $row;
        }
        return $temp;
    }
}
