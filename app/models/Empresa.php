<?php

class Empresa
{
    private $empresa_id;
    private $logo;
    private $nombre_empresa;
    private $descrip_empresa;
    private $num_princ;
    private $email_princ;
    private $linkedin;
    private $facebook;
    private $whatsapp;
    private $youtube;
    private $whapp_show;

    private $conexion;

    public function __construct()
    {
        $this->conexion=(new Conexion())->getConexion();
    }

    public function empresaInformacion(){
        $sql="select * from empresa where empresa_id=1";
        $resultado = $this->conexion->query($sql);

        return $resultado->fetch_assoc();
    }

    /**
     * @return mixed
     */
    public function getEmpresaId()
    {
        return $this->empresa_id;
    }

    /**
     * @param mixed $empresa_id
     */
    public function setEmpresaId($empresa_id): void
    {
        $this->empresa_id = $empresa_id;
    }

    /**
     * @return mixed
     */
    public function getLogo()
    {
        return $this->logo;
    }

    /**
     * @param mixed $logo
     */
    public function setLogo($logo): void
    {
        $this->logo = $logo;
    }

    /**
     * @return mixed
     */
    public function getNombreEmpresa()
    {
        return $this->nombre_empresa;
    }

    /**
     * @param mixed $nombre_empresa
     */
    public function setNombreEmpresa($nombre_empresa): void
    {
        $this->nombre_empresa = $nombre_empresa;
    }

    /**
     * @return mixed
     */
    public function getDescripEmpresa()
    {
        return $this->descrip_empresa;
    }

    /**
     * @param mixed $descrip_empresa
     */
    public function setDescripEmpresa($descrip_empresa): void
    {
        $this->descrip_empresa = $descrip_empresa;
    }

    /**
     * @return mixed
     */
    public function getNumPrinc()
    {
        return $this->num_princ;
    }

    /**
     * @param mixed $num_princ
     */
    public function setNumPrinc($num_princ): void
    {
        $this->num_princ = $num_princ;
    }

    /**
     * @return mixed
     */
    public function getEmailPrinc()
    {
        return $this->email_princ;
    }

    /**
     * @param mixed $email_princ
     */
    public function setEmailPrinc($email_princ): void
    {
        $this->email_princ = $email_princ;
    }

    /**
     * @return mixed
     */
    public function getLinkedin()
    {
        return $this->linkedin;
    }

    /**
     * @param mixed $linkedin
     */
    public function setLinkedin($linkedin): void
    {
        $this->linkedin = $linkedin;
    }

    /**
     * @return mixed
     */
    public function getFacebook()
    {
        return $this->facebook;
    }

    /**
     * @param mixed $facebook
     */
    public function setFacebook($facebook): void
    {
        $this->facebook = $facebook;
    }

    /**
     * @return mixed
     */
    public function getWhatsapp()
    {
        return $this->whatsapp;
    }

    /**
     * @param mixed $whatsapp
     */
    public function setWhatsapp($whatsapp): void
    {
        $this->whatsapp = $whatsapp;
    }

    /**
     * @return mixed
     */
    public function getYoutube()
    {
        return $this->youtube;
    }

    /**
     * @param mixed $youtube
     */
    public function setYoutube($youtube): void
    {
        $this->youtube = $youtube;
    }

    /**
     * @return mixed
     */
    public function getWhappShow()
    {
        return $this->whapp_show;
    }

    /**
     * @param mixed $whapp_show
     */
    public function setWhappShow($whapp_show): void
    {
        $this->whapp_show = $whapp_show;
    }




}