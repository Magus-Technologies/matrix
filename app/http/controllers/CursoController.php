<?php

require_once 'app/models/Curso.php';

class CursoController extends Controller
{
    private $curso;

    public function __construct()
    {
        $this->curso = new Curso();
    }
    public function editar(){
        $this->curso->setCursoId($_POST['cursoD']);
        $this->curso->setImg($_POST['rutaRs']);
        $this->curso->setPrecio($_POST['precio']);
        $this->curso->setNombre($_POST['nombre']);
        $this->curso->setIncio($_POST['inicio']);
        $this->curso->setIdCategoria($_POST['catego']);
        $this->curso->setModalidad($_POST['modalidad']);
        $this->curso->setDuracion($_POST['duracion']);
        $this->curso->setHorario($_POST['horario']);
        $this->curso->setLinkVideo($_POST['link_video']);
        $this->curso->setParaqienes($_POST['paraquienes']);
        $this->curso->setIncluye($_POST['incluye']);
        $this->curso->setDocente($_POST['docente']);
        $this->curso->setDescripcion($_POST['descripcion_corta']);
        $this->curso->setDescripcionLarga($_POST['descripcion_larga']);
        $this->curso->setContenido(json_decode($_POST['contenido'],true));
        $this->curso->setConteDel1(json_decode($_POST['conteDel1'],true));
        $this->curso->setConteDel2(json_decode($_POST['conteDel2'],true));

        return json_encode(["res"=>$this->curso->actualizar()]);
    }
    public function agregar(){

        $this->curso->setImg($_POST['rutaRs']);
        $this->curso->setPrecio($_POST['precio']);
        $this->curso->setNombre($_POST['nombre']);
        $this->curso->setIncio($_POST['inicio']);
        $this->curso->setIncluye($_POST['incluye']);
        $this->curso->setModalidad($_POST['modalidad']);
        $this->curso->setIdCategoria($_POST['catego']);
        $this->curso->setDuracion($_POST['duracion']);
        $this->curso->setLinkVideo($_POST['link_video']);
        $this->curso->setDocente($_POST['docente']);
        $this->curso->setParaqienes($_POST['paraquienes']);
        $this->curso->setHorario($_POST['horario']);
        $this->curso->setDescripcion($_POST['descripcion_corta']);
        $this->curso->setDescripcionLarga($_POST['descripcion_larga']);
        $this->curso->setContenido(json_decode($_POST['contenido'],true));

        return json_encode(["res"=>$this->curso->agregar()]);

    }
    public function eliminar(){
        $this->curso->setCursoId($_POST['dato']);
        return json_encode(["res"=>$this->curso->eliminar()]);
    }
    public function informacion(){
        $this->curso->setCursoId($_POST['dato']);
        return json_encode($this->curso->informacion(isset($_POST['cupon'])?$_POST['cupon']:null));
    }

}