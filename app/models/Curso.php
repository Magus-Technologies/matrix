<?php

class Curso
{
    private $curso_id;
    private $id_categoria;
    private $img;
    private $precio;
    private $nombre;
    private $incio;
    private $modalidad;
    private $duracion;
    private $horario;
    private $descripcion;
    private $descripcion_larga;
    private $link_video;
    private $paraqienes;
    private $incluye;
    private $docente;


    private $contenido;
    private $estado;

    private $conteDel1;
    private $conteDel2;

    private $conexion;

    public function __construct()
    {
        $this->conexion=(new Conexion())->getConexion();
    }

    public function actualizar(){
        $sql = "update cursos set img=?,precio=?,nombre=?,incio=?,
                       modalidad=?,duracion=?,horario=?,descripcion=?,
                       descripcion_larga=?,id_categoria=?,link_video=?,
                        paquienes=?,incluye=?,docente=? where curso_id =?";
        $stmt = $this->conexion->prepare($sql);

        $cursoId= $this->curso_id;

        $img=$this->img;
        $precio=$this->precio;
        $nombre=$this->nombre;
        $incio=$this->incio;
        $docente=$this->docente;
        $modalidad=$this->modalidad;
        $duracion=$this->duracion;
        $horario=$this->horario;
        $catego=$this->id_categoria;
        $descripcion=$this->descripcion;
        $paraqienes=$this->paraqienes;
        $incluye=$this->incluye;
        $link=$this->link_video;
        $descripcion_larga=$this->descripcion_larga;

        $stmt->bind_param("sssssssssssssss", $img,
            $precio, $nombre, $incio,
            $modalidad, $duracion, $horario, $descripcion,
            $descripcion_larga,$catego,$link,$paraqienes,$incluye,$docente,$cursoId);
        if ($stmt->execute()){

            foreach($this->contenido as $cont){
                if (isset($cont['id'])){
                    $sql = "update curso_contenido set nombre='{$cont['nombre']}' where curso_contenido_id='{$cont['id']}' ";
                    $this->conexion->query($sql);

                    foreach ($cont['detalles'] as $det){
                        if (isset($det['id'])){
                            $sql="update curso_conte_detalle set  detalle='{$det['nombre']}' where detalle_id = '{$det['id']}' ";
                            $this->conexion->query($sql);
                        }else{
                            $sql="insert into curso_conte_detalle set id_contenido='{$cont['id']}', detalle='{$det['nombre']}' ";
                            $this->conexion->query($sql);
                        }
                    }
                }else{
                    $sql = "insert into curso_contenido set id_curso='$cursoId',nombre='{$cont['nombre']}', estado=1";
                    if ($this->conexion->query($sql)){
                        $idconte=$this->conexion->insert_id;
                        foreach ($cont['detalles'] as $det){
                            $sql="insert into curso_conte_detalle set id_contenido='$idconte', detalle='{$det['nombre']}' ";
                            $this->conexion->query($sql);
                        }
                    }
                }
            }

            foreach($this->conteDel1 as $contd){
                $sql ="DELETE FROM curso_contenido WHERE curso_contenido_id = '$contd'";
                $this->conexion->query($sql);
            }
            foreach($this->conteDel2 as $contd){
                $sql ="DELETE FROM curso_conte_detalle WHERE detalle_id = '$contd'";
                $this->conexion->query($sql);
            }

            return true;
        }
        return false;
    }

    public function informacion($cupon=null){
        $sql="select * from cursos where curso_id='$this->curso_id'";
        $respuesta=["res"=>false];
        if ($row=$this->conexion->query($sql)->fetch_assoc()){
            $row["contenido"]=[];
            $sql="select * from curso_contenido where id_curso='$this->curso_id'";
            $listRes1=$this->conexion->query($sql);

            foreach ($listRes1 as $item1){


                $sql="select * from curso_conte_detalle where id_contenido='{$item1['curso_contenido_id']}'";
                $listRes2=$this->conexion->query($sql);
                $listaTemp=[];
                foreach ($listRes2 as $item2){
                    $listaTemp[]=["nombre"=>$item2['detalle'],"id"=>$item2['detalle_id']];
                }
                $row["contenido"][]=["id"=>$item1['curso_contenido_id'],
                    "nombre"=>$item1['nombre'],"detalles"=>$listaTemp];
            }
            $row['iscupon']=false;
            if ($cupon){
                if (strlen($cupon)>0){
                    $sql = "select * from cupones where cupon='$cupon' and estado ='1'";
                    if ($rrr = $this->conexion->query($sql)->fetch_assoc()){
                        $row['iscupon']=true;
                        if ($rrr['tipo']=='p'){
                            $row['precio']=$row['precio']-(($row['precio']*$rrr['monto'])/100);
                        }else{
                            $row['precio']=$row['precio']-$rrr['monto'];
                        }
                    }
                }
            }
            $respuesta['res']=true;
            $respuesta['data']=$row;

        }
        return $respuesta;
    }

    public function agregar(){
        $sql = "insert into cursos set img=?,precio=?,nombre=?,incio=?,
                       modalidad=?,duracion=?,horario=?,descripcion=?,
                       descripcion_larga=?,id_categoria=?,estado=1,extra='[]',link_video=?,paquienes=?,incluye=?,docente=?";
        $stmt = $this->conexion->prepare($sql);

        $img=$this->img;
        $precio=$this->precio;
        $nombre=$this->nombre;
        $incio=$this->incio;
        $modalidad=$this->modalidad;
        $duracion=$this->duracion;
        $horario=$this->horario;
        $catego=$this->id_categoria;
        $descripcion=$this->descripcion;
        $incluye=$this->incluye;
        $docente=$this->docente;
        $descripcion_larga=$this->descripcion_larga;

        $paraqienes=$this->paraqienes;
        $link=$this->link_video;

        $stmt->bind_param("sssssssssssssss", $img,
            $precio, $nombre, $incio,
            $modalidad, $duracion, $horario, $descripcion,
            $descripcion_larga,$catego,$link,$paraqienes,$incluye,$docente);
        if ($stmt->execute()){
            $cursoid=$stmt->insert_id;

            foreach($this->contenido as $cont){
                $sql = "insert into curso_contenido set id_curso='$cursoid',nombre='{$cont['nombre']}', estado=1";
                if ($this->conexion->query($sql)){
                    $idconte=$this->conexion->insert_id;
                    foreach ($cont['detalles'] as $det){
                        $sql="insert into curso_conte_detalle set id_contenido='$idconte', detalle='{$det['nombre']}' ";
                        $this->conexion->query($sql);
                    }
                    ;
                }
            }

            return true;
        }
        return false;
    }

    public function eliminar(){
        $sql="update cursos set estado=0 where curso_id='$this->curso_id'";
        if ($this->conexion->query($sql)){
            return true;
        }
        return false;
    }

    /**
     * @return mixed
     */
    public function getIdCategoria()
    {
        return $this->id_categoria;
    }

    /**
     * @param mixed $id_categoria
     */
    public function setIdCategoria($id_categoria): void
    {
        $this->id_categoria = $id_categoria;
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
    public function getCursoId()
    {
        return $this->curso_id;
    }

    /**
     * @param mixed $curso_id
     */
    public function setCursoId($curso_id): void
    {
        $this->curso_id = $curso_id;
    }

    /**
     * @return mixed
     */
    public function getImg()
    {
        return $this->img;
    }

    /**
     * @param mixed $img
     */
    public function setImg($img): void
    {
        $this->img = $img;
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
    public function getIncio()
    {
        return $this->incio;
    }

    /**
     * @param mixed $incio
     */
    public function setIncio($incio): void
    {
        $this->incio = $incio;
    }

    /**
     * @return mixed
     */
    public function getModalidad()
    {
        return $this->modalidad;
    }

    /**
     * @param mixed $modalidad
     */
    public function setModalidad($modalidad): void
    {
        $this->modalidad = $modalidad;
    }

    /**
     * @return mixed
     */
    public function getDuracion()
    {
        return $this->duracion;
    }

    /**
     * @param mixed $duracion
     */
    public function setDuracion($duracion): void
    {
        $this->duracion = $duracion;
    }

    /**
     * @return mixed
     */
    public function getHorario()
    {
        return $this->horario;
    }

    /**
     * @param mixed $horario
     */
    public function setHorario($horario): void
    {
        $this->horario = $horario;
    }

    /**
     * @return mixed
     */
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * @param mixed $descripcion
     */
    public function setDescripcion($descripcion): void
    {
        $this->descripcion = $descripcion;
    }

    /**
     * @return mixed
     */
    public function getDescripcionLarga()
    {
        return $this->descripcion_larga;
    }

    /**
     * @param mixed $descripcion_larga
     */
    public function setDescripcionLarga($descripcion_larga): void
    {
        $this->descripcion_larga = $descripcion_larga;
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

    /**
     * @return mixed
     */
    public function getConteDel1()
    {
        return $this->conteDel1;
    }

    /**
     * @param mixed $conteDel1
     */
    public function setConteDel1($conteDel1): void
    {
        $this->conteDel1 = $conteDel1;
    }

    /**
     * @return mixed
     */
    public function getConteDel2()
    {
        return $this->conteDel2;
    }

    /**
     * @param mixed $conteDel2
     */
    public function setConteDel2($conteDel2): void
    {
        $this->conteDel2 = $conteDel2;
    }

    /**
     * @return mixed
     */
    public function getLinkVideo()
    {
        return $this->link_video;
    }

    /**
     * @param mixed $link_video
     */
    public function setLinkVideo($link_video): void
    {
        $this->link_video = $link_video;
    }

    /**
     * @return mixed
     */
    public function getParaqienes()
    {
        return $this->paraqienes;
    }

    /**
     * @param mixed $paraqienes
     */
    public function setParaqienes($paraqienes): void
    {
        $this->paraqienes = $paraqienes;
    }

    /**
     * @return mixed
     */
    public function getIncluye()
    {
        return $this->incluye;
    }

    /**
     * @param mixed $incluye
     */
    public function setIncluye($incluye): void
    {
        $this->incluye = $incluye;
    }

    /**
     * @return mixed
     */
    public function getDocente()
    {
        return $this->docente;
    }

    /**
     * @param mixed $docente
     */
    public function setDocente($docente): void
    {
        $this->docente = $docente;
    }



}