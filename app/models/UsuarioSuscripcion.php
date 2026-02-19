<?php

class UsuarioSuscripcion
{
    private $user_sus_id;
    private $id_usuario;
    private $id_suscripcion;
    private $precio;
    private $fecha_compra;
    private $fecha_confirmacion;
    private $estado;
    private $tipo_pago;
    private $documento;
    private $nombre_rs;
    private $direccion;
    private $cod_referido;

    private $conexion;

    public function registrar(){
        $sql="insert into usuario_suscripcion set id_usuario='$this->id_usuario', tipo_pago='$this->tipo_pago',
         documento='$this->documento',nombre_rs='$this->nombre_rs',direccion='$this->direccion',
  id_suscripcion='$this->id_suscripcion', precio='$this->precio', estado='$this->estado', cod_referido ='$this->cod_referido'";
        if ($this->conexion->query($sql)){
            $this->setUserSusId($this->conexion->insert_id);
            return true;
        }
        return false;
    }

    public function __construct()
    {
        $this->conexion=(new Conexion())->getConexion();
    }

    /**
     * @return mixed
     */
    public function getTipoPago()
    {
        return $this->tipo_pago;
    }

    /**
     * @param mixed $tipo_pago
     */
    public function setTipoPago($tipo_pago): void
    {
        $this->tipo_pago = $tipo_pago;
    }

    /**
     * @return mixed
     */
    public function getDocumento()
    {
        return $this->documento;
    }

    /**
     * @param mixed $documento
     */
    public function setDocumento($documento): void
    {
        $this->documento = $documento;
    }
    public function getReferido()
    {
        return $this->cod_referido;
    }

    /**
     * @param mixed $documento
     */
    public function setReferido($cod_referido): void
    {
        $this->cod_referido = $cod_referido;
    }

    /**
     * @return mixed
     */
    public function getNombreRs()
    {
        return $this->nombre_rs;
    }

    /**
     * @param mixed $nombre_rs
     */
    public function setNombreRs($nombre_rs): void
    {
        $this->nombre_rs = $nombre_rs;
    }

    /**
     * @return mixed
     */
    public function getDireccion()
    {
        return $this->direccion;
    }

    /**
     * @param mixed $direccion
     */
    public function setDireccion($direccion): void
    {
        $this->direccion = $direccion;
    }



    /**
     * @return mixed
     */
    public function getUserSusId()
    {
        return $this->user_sus_id;
    }

    /**
     * @param mixed $user_sus_id
     */
    public function setUserSusId($user_sus_id): void
    {
        $this->user_sus_id = $user_sus_id;
    }

    /**
     * @return mixed
     */
    public function getIdUsuario()
    {
        return $this->id_usuario;
    }

    /**
     * @param mixed $id_usuario
     */
    public function setIdUsuario($id_usuario): void
    {
        $this->id_usuario = $id_usuario;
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
    public function getFechaCompra()
    {
        return $this->fecha_compra;
    }

    /**
     * @param mixed $fecha_compra
     */
    public function setFechaCompra($fecha_compra): void
    {
        $this->fecha_compra = $fecha_compra;
    }

    /**
     * @return mixed
     */
    public function getFechaConfirmacion()
    {
        return $this->fecha_confirmacion;
    }

    /**
     * @param mixed $fecha_confirmacion
     */
    public function setFechaConfirmacion($fecha_confirmacion): void
    {
        $this->fecha_confirmacion = $fecha_confirmacion;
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