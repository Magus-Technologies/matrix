<?php

class SuscripcionesDetalle
{
    private $sus_detall_id;
    private $id_suscripcion;
    private $detalle;

    private $conexion;

    public function __construct()
    {
        $this->conexion=(new Conexion())->getConexion();
    }

    public function eleminarAll(){
        $sql = "delete from suscripcion_detalles where id_suscripcion='$this->id_suscripcion'";
        if ($this->conexion->query($sql)){
            return true;
        }
        return false;
    }

    public function insert(){
        $sql = "INSERT INTO suscripcion_detalles set id_suscripcion='$this->id_suscripcion',detalle='$this->detalle'";
        if ($this->conexion->query($sql)){
            return true;
        }
        return false;
    }

    /**
     * @return mixed
     */
    public function getSusDetallId()
    {
        return $this->sus_detall_id;
    }

    /**
     * @param mixed $sus_detall_id
     */
    public function setSusDetallId($sus_detall_id): void
    {
        $this->sus_detall_id = $sus_detall_id;
    }

    /**
     * @return mixed
     */
    public function getIdSuscripcion()
    {
        return $this->id_suscripcion;
    }

    /**
     * @param mixed $id_suscripcion
     */
    public function setIdSuscripcion($id_suscripcion): void
    {
        $this->id_suscripcion = $id_suscripcion;
    }

    /**
     * @return mixed
     */
    public function getDetalle()
    {
        return $this->detalle;
    }

    /**
     * @param mixed $detalle
     */
    public function setDetalle($detalle): void
    {
        $this->detalle = $detalle;
    }




}