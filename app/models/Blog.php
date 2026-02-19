<?php

class Blog
{
    private $blog_id;
    private $id_usuario;
    private $img_destacado;
    private $fecha;
    private $titulo;
    private $contenido;
    private $estado;

    private $conexion;

    public function __construct()
    {
        $this->conexion=(new Conexion())->getConexion();
    }

    public function agregar(){

        $sql="insert into blogs set id_usuario='$this->id_usuario',
                img_destacado=?,titulo=?,contenido=?,estado='1'";
        $stmt = $this->conexion->prepare($sql);
        $titulo = $this->titulo;
        $imgDestacado = $this->img_destacado;
        $contenido= $this->contenido;
        $stmt->bind_param("sss", $imgDestacado, $titulo, $contenido);

        if($stmt->execute()){
            return true;
        }
        return false;
    }
    public function updateAll(){

        $sql="update blogs set  img_destacado=?,titulo=?,contenido=? where blog_id='{$this->getBlogId()}'";
        $stmt = $this->conexion->prepare($sql);
        $titulo = $this->titulo;
        $imgDestacado = $this->img_destacado;
        $contenido= $this->contenido;
        $stmt->bind_param("sss", $imgDestacado, $titulo, $contenido);

        if($stmt->execute()){
            return true;
        }
        return false;
    }

    public function eliminar(){
        $sql = "DELETE FROM blogs WHERE blog_id = '{$this->getBlogId()}';";
        if($this->conexion->query($sql)){
            return true;
        }
        return false;
    }

    public function updateNoImg(){

        $sql="update blogs set  titulo=?,contenido=? where blog_id='{$this->getBlogId()}'";
        $stmt = $this->conexion->prepare($sql);
        $titulo = $this->titulo;
        $contenido= $this->contenido;
        $stmt->bind_param("ss",  $titulo, $contenido);

        if($stmt->execute()){
            return true;
        }
        return false;
    }

    /**
     * @return mixed
     */
    public function getBlogId()
    {
        return $this->blog_id;
    }

    /**
     * @param mixed $blog_id
     */
    public function setBlogId($blog_id): void
    {
        $this->blog_id = $blog_id;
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
    public function getImgDestacado()
    {
        return $this->img_destacado;
    }

    /**
     * @param mixed $img_destacado
     */
    public function setImgDestacado($img_destacado): void
    {
        $this->img_destacado = $img_destacado;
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
    public function getTitulo()
    {
        return $this->titulo;
    }

    /**
     * @param mixed $titulo
     */
    public function setTitulo($titulo): void
    {
        $this->titulo = $titulo;
    }

    /**
     * @return mixed
     */
    public function getContenido()
    {
        return $this->contenido;
    }

    /**
     * @param mixed $contenido
     */
    public function setContenido($contenido): void
    {
        $this->contenido = $contenido;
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