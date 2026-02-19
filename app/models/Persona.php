<?php

class Persona
{
    private $persona_id;
    private $nombres;
    private $apellidos;
    private $fecha_n;
    private $id_pais;
    private $ciudad;
    private $profesion;
    private $celular;


    private $conexion;

    public function __construct()
    {
        $this->conexion=(new Conexion())->getConexion();
    }


    public function registrar(){
        $sql = "insert into personas set nombres='$this->nombres',apellidos='$this->apellidos',
                         fecha_n='$this->fecha_n', id_pais='$this->id_pais',ciudad='$this->ciudad',
                         profesion='$this->profesion',celular='$this->celular'";
        //echo $sql;
        if($this->conexion->query($sql)){
            $this->persona_id=$this->conexion->insert_id;
            return true;
        }
        return false;
    }



    /**
     * @return mixed
     */
    public function getPersonaId()
    {
        return $this->persona_id;
    }

    /**
     * @param mixed $persona_id
     */
    public function setPersonaId($persona_id): void
    {
        $this->persona_id = $persona_id;
    }

    /**
     * @return mixed
     */
    public function getNombres()
    {
        return $this->nombres;
    }

    /**
     * @param mixed $nombres
     */
    public function setNombres($nombres): void
    {
        $this->nombres = $nombres;
    }

    /**
     * @return mixed
     */
    public function getApellidos()
    {
        return $this->apellidos;
    }

    /**
     * @param mixed $apellidos
     */
    public function setApellidos($apellidos): void
    {
        $this->apellidos = $apellidos;
    }

    /**
     * @return mixed
     */
    public function getFechaN()
    {
        return $this->fecha_n;
    }

    /**
     * @param mixed $fecha_n
     */
    public function setFechaN($fecha_n): void
    {
        $this->fecha_n = $fecha_n;
    }

    /**
     * @return mixed
     */
    public function getIdPais()
    {
        return $this->id_pais;
    }

    /**
     * @param mixed $id_pais
     */
    public function setIdPais($id_pais): void
    {
        $this->id_pais = $id_pais;
    }

    /**
     * @return mixed
     */
    public function getCiudad()
    {
        return $this->ciudad;
    }

    /**
     * @param mixed $ciudad
     */
    public function setCiudad($ciudad): void
    {
        $this->ciudad = $ciudad;
    }

    /**
     * @return mixed
     */
    public function getProfesion()
    {
        return $this->profesion;
    }

    /**
     * @param mixed $profesion
     */
    public function setProfesion($profesion): void
    {
        $this->profesion = $profesion;
    }

    /**
     * @return mixed
     */
    public function getCelular()
    {
        return $this->celular;
    }

    /**
     * @param mixed $celular
     */
    public function setCelular($celular): void
    {
        $this->celular = $celular;
    }



}