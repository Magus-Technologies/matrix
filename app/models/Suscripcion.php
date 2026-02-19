<?php

class Suscripcion
{
    private $suscripcion_id;
    private $nombre;
    private $sub_nombre;
    private $periodo;
    private $precio;
    private $estado;

    private $conexion;

    public function __construct()
    {
        $this->conexion=(new Conexion())->getConexion();
    }

    public function informacion(){
        $respuesta=["res"=>false];
        $sql = "SELECT * FROM suscripciones where suscripcion_id ='$this->suscripcion_id'";

        if ($row = $this->conexion->query($sql)->fetch_assoc()){
            $respuesta['res']=true;
            $row["detalles"]=[];
            $sql = "select * from suscripcion_detalles where id_suscripcion='$this->suscripcion_id'";
            foreach($this->conexion->query($sql) as $deta){
                $row["detalles"][]=["nombre"=>$deta['detalle']];
            }
            $respuesta["data"]=$row;
        }

        return $respuesta;
    }

    public function eliminar(){
        $sql = "update suscripciones set estado=0 where suscripcion_id='$this->suscripcion_id'";
        if ($this->conexion->query($sql)){
            return true;
        }
        return false;
    }
    public function actualizar(){
        $sql = "update suscripciones set nombre='$this->nombre',
                              sub_nombre='$this->sub_nombre',periodo='$this->periodo',
                              precio='$this->precio' where suscripcion_id='$this->suscripcion_id'";

        if ($this->conexion->query($sql)){
            return true;
        }
        return false;
    }

    public function register(){
        $sql = "insert into suscripciones set nombre='$this->nombre',
                              sub_nombre='$this->sub_nombre',periodo='$this->periodo',
                              precio='$this->precio',estado=1";

        if ($this->conexion->query($sql)){
            $this->suscripcion_id=$this->conexion->insert_id;
            return true;
        }
        return false;
    }
    public function exeSql($sql){
        return $this->conexion->query($sql);
    }


    /**
     * @return mixed
     */
    public function getSuscripcionId()
    {
        return $this->suscripcion_id;
    }

    /**
     * @param mixed $suscripcion_id
     */
    public function setSuscripcionId($suscripcion_id): void
    {
        $this->suscripcion_id = $suscripcion_id;
    }

    /**
     * @return mixed
     */
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * @param mixed $nombre
     */
    public function setNombre($nombre): void
    {
        $this->nombre = $nombre;
    }

    /**
     * @return mixed
     */
    public function getSubNombre()
    {
        return $this->sub_nombre;
    }

    /**
     * @param mixed $sub_nombre
     */
    public function setSubNombre($sub_nombre): void
    {
        $this->sub_nombre = $sub_nombre;
    }

    /**
     * @return mixed
     */
    public function getPeriodo()
    {
        return $this->periodo;
    }

    /**
     * @param mixed $periodo
     */
    public function setPeriodo($periodo): void
    {
        $this->periodo = $periodo;
    }

    /**
     * @return mixed
     */
    public function getPrecio()
    {
        return $this->precio;
    }

    /**
     * @param mixed $precio
     */
    public function setPrecio($precio): void
    {
        $this->precio = $precio;
    }

    /**
     * @return mixed
     */
    public function getEstado()
    {
        return $this->estado;
    }

    /**
     * @param mixed $estado
     */
    public function setEstado($estado): void
    {
        $this->estado = $estado;
    }





}