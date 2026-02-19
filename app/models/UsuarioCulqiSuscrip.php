<?php

class UsuarioCulqiSuscrip
{
    private $user_culqi_id;
    private $id_usuario;
    private $fecha;
    private $customers_culqi;
    private $cards_culqi;
    private $subscriptions_culqi;

    private $conexion;

    public function registrar(){
        $sql = "insert into usuario_culqi_suscrip set id_usuario='$this->id_usuario',
  customers_culqi=?,
  cards_culqi=?,
  subscriptions_culqi=?";
        $stmt = $this->conexion->prepare($sql);

        $customers_culqi=$this->customers_culqi;
        $cards_culqi=$this->cards_culqi;
        $subscriptions_culqi=$this->subscriptions_culqi;
        $stmt->bind_param("sss", $customers_culqi, $cards_culqi, $subscriptions_culqi);

        if ($stmt->execute()){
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
    public function getUserCulqiId()
    {
        return $this->user_culqi_id;
    }

    /**
     * @param mixed $user_culqi_id
     */
    public function setUserCulqiId($user_culqi_id): void
    {
        $this->user_culqi_id = $user_culqi_id;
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
    public function getFecha()
    {
        return $this->fecha;
    }

    /**
     * @param mixed $fecha
     */
    public function setFecha($fecha): void
    {
        $this->fecha = $fecha;
    }

    /**
     * @return mixed
     */
    public function getCustomersCulqi()
    {
        return $this->customers_culqi;
    }

    /**
     * @param mixed $customers_culqi
     */
    public function setCustomersCulqi($customers_culqi): void
    {
        $this->customers_culqi = $customers_culqi;
    }

    /**
     * @return mixed
     */
    public function getCardsCulqi()
    {
        return $this->cards_culqi;
    }

    /**
     * @param mixed $cards_culqi
     */
    public function setCardsCulqi($cards_culqi): void
    {
        $this->cards_culqi = $cards_culqi;
    }

    /**
     * @return mixed
     */
    public function getSubscriptionsCulqi()
    {
        return $this->subscriptions_culqi;
    }

    /**
     * @param mixed $subscriptions_culqi
     */
    public function setSubscriptionsCulqi($subscriptions_culqi): void
    {
        $this->subscriptions_culqi = $subscriptions_culqi;
    }



}