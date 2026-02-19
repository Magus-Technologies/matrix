<?php

class MaterialFormativoController extends Controller
{
    private $conexion;

    public function __construct()
    {
        $this->conexion=(new Conexion())->getConexion();
    }

    public function eliminarVideoMaterial(){
        $sql="DELETE FROM material_video WHERE video_id = '{$_POST['id']}';";
        $respuesta =["res"=>false];
        if ($this->conexion->query($sql)){
            $respuesta['res']=true;
        }
        return json_encode($respuesta);
    }
    public function agregarVideoMaterial(){
        $sql="insert into material_video set nombre='{$_POST["titulo"]}',ruta='{$_POST["url"]}'";
        $respuesta =["res"=>false];
        if ($this->conexion->query($sql)){
            $respuesta['res']=true;
        }
        return json_encode($respuesta);
    }

    public function eliminarMaterialGlosario(){
        $sql = "select * from material_glosario where glosario_id='{$_POST['id']}'";
        $respuesta =["res"=>false];
        if ($row=$this->conexion->query($sql)->fetch_assoc()){
            unlink('file/glosarios/'.$row['archivo']);
            $sql="DELETE FROM material_glosario WHERE glosario_id = '{$_POST['id']}';";
            if ($this->conexion->query($sql)){
                $respuesta['res']=true;
            }
        }
        return json_encode($respuesta);
    }
    public function eliminarMaterialLibro(){
        $sql = "select * from material_libros where libro_id='{$_POST['id']}'";
        $respuesta =["res"=>false];
        if ($row=$this->conexion->query($sql)->fetch_assoc()){
            unlink('file/libros/'.$row['archivo']);
            $sql="DELETE FROM material_libros WHERE libro_id = '{$_POST['id']}';";
            if ($this->conexion->query($sql)){
                $respuesta['res']=true;
            }
        }
        return json_encode($respuesta);
    }

    public function fileUploadMaterialGlosario(){

        $filename = $_FILES['file']['name'];

        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName = date('Y').date("m").Tools::getToken(120);

        $location = "file/glosarios/" ;

        if (!file_exists($location)) {
            mkdir($location, 0777, true);
        }

        $location = "file/glosarios/" . $newName .'.'. $path_parts;
        $completeFileName=$newName .'.'. $path_parts;

        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $arr['res']=true;
            $sql="insert into material_glosario set nombre='{$_POST['titulo']}',
                      archivo='$completeFileName', tipo='$path_parts'";
            if (!$this->conexion->query($sql)){
                $arr['res']=false;
            }

        }
        return json_encode($arr);
    }
    public function fileUploadMaterialLibros(){

        $filename = $_FILES['file']['name'];

        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName = date('Y').date("m").Tools::getToken(120);

        $location = "file/libros/" ;

        if (!file_exists($location)) {
            mkdir($location, 0777, true);
        }

        $location = "file/libros/" . $newName .'.'. $path_parts;
        $completeFileName=$newName .'.'. $path_parts;

        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $arr['res']=true;
            $sql="insert into material_libros set nombre='{$_POST['titulo']}',
                      archivo='$completeFileName', tipo='$path_parts'";
            if (!$this->conexion->query($sql)){
                $arr['res']=false;
            }

        }
        return json_encode($arr);
    }

    public function viewsReporCoyuntura(){
        $sql = "SELECT rdu.*,u.img, concat(p.nombres,' ',p.apellidos) as user_name FROM reporte_coyun_user rdu 
                join usuarios u on u.usuario_id = rdu.id_usuario
                join personas p on u.id_persona = p.persona_id
                where rdu.id_reporte_coyun='{$_POST['reporte']}'";
        $lista=[];
        foreach($this->conexion->query($sql) as $libro){
            $lista[]=$libro;
        }
        return json_encode($lista);
    }
    public function viewsReporEmpresa(){
        $sql = "SELECT rdu.*,u.img, concat(p.nombres,' ',p.apellidos) as user_name FROM reporte_empr_user rdu 
                join usuarios u on u.usuario_id = rdu.id_usuario
                join personas p on u.id_persona = p.persona_id
                where rdu.id_reporte_empre='{$_POST['reporte']}'";
        $lista=[];
        foreach($this->conexion->query($sql) as $libro){
            $lista[]=$libro;
        }
        return json_encode($lista);
    }
    public function viewsReporDiario(){
        $sql = "SELECT rdu.*,u.img, concat(p.nombres,' ',p.apellidos) as user_name FROM reporte_diario_usuario rdu 
                join usuarios u on u.usuario_id = rdu.id_usuario
                join personas p on u.id_persona = p.persona_id
                where rdu.id_reporte_diario='{$_POST['reporte']}'";
        $lista=[];
        foreach($this->conexion->query($sql) as $libro){
            $lista[]=$libro;
        }
        return json_encode($lista);
    }
    public function eliminarReporEmpresa(){
        $sql = "select * from reportes_empresas where reporte_empr_id='{$_POST['reporte']}'";
        $respuesta =["res"=>false];
        if ($row=$this->conexion->query($sql)->fetch_assoc()){
            unlink('file/reporteempresas/'.$row['archivo']);
            $sql="DELETE FROM reportes_empresas WHERE reporte_empr_id = '{$_POST['reporte']}';";
            if ($this->conexion->query($sql)){
                $respuesta['res']=true;
            }
        }
        return json_encode($respuesta);
    }
    public function eliminarReporDiario(){
        $sql = "select * from reportes_diarios where reporte_d_idi='{$_POST['reporte']}'";
        $respuesta =["res"=>false];
        if ($row=$this->conexion->query($sql)->fetch_assoc()){
            unlink('file/reportediario/'.$row['archivo']);
            $sql="DELETE FROM reportes_diarios WHERE reporte_d_idi = '{$_POST['reporte']}';";
            if ($this->conexion->query($sql)){
                $respuesta['res']=true;
            }
        }
        return json_encode($respuesta);
    }
    public function eliminarReporCoyuntura(){
        $sql = "select * from reportes_coyuntura where report_coyun_id='{$_POST['reporte']}'";
        $respuesta =["res"=>false];
        if ($row=$this->conexion->query($sql)->fetch_assoc()){
            unlink('file/reportecoyuntura/'.$row['archivo']);
            $sql="DELETE FROM reportes_coyuntura WHERE report_coyun_id = '{$_POST['reporte']}';";
            if ($this->conexion->query($sql)){
                $respuesta['res']=true;
            }
        }
        return json_encode($respuesta);
    }

    public function fileUploadReporteCoyuntura(){

        $filename = $_FILES['file']['name'];

        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName = date('Y').date("m").Tools::getToken(120);

        $location = "file/reportecoyuntura/" ;

        if (!file_exists($location)) {
         mkdir($location, 0777, true);
        }

        $location = "file/reportecoyuntura/" . $newName .'.'. $path_parts;
        $completeFileName=$newName .'.'. $path_parts;

        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $arr['res']=true;
            $sql="insert into reportes_coyuntura set titulo='{$_POST['titulo']}',
                     descrip='{$_POST['descrip']}',  archivo='$completeFileName', tipo='$path_parts'";
            if (!$this->conexion->query($sql)){
                $arr['res']=false;
            }

        }
        return json_encode($arr);
    }
    public function fileUploadReporteDiario(){

        $filename = $_FILES['file']['name'];

        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName = date('Y').date("m").Tools::getToken(120);

        $location = "file/reportediario/" ;

        if (!file_exists($location)) {
         mkdir($location, 0777, true);
        }

        $location = "file/reportediario/" . $newName .'.'. $path_parts;
        $completeFileName=$newName .'.'. $path_parts;

        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $arr['res']=true;
            $sql="insert into reportes_diarios set titulo='{$_POST['titulo']}',
                     decrip='{$_POST['descrip']}',  archivo='$completeFileName', tipo='$path_parts'";
            if (!$this->conexion->query($sql)){
                $arr['res']=false;
            }

        }
        return json_encode($arr);
    }
    public function fileUploadReporteEmpresa(){

        $filename = $_FILES['file']['name'];

        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName = date('Y').date("m").Tools::getToken(120);

        $location = "file/reporteempresas/" ;

        if (!file_exists($location)) {
         mkdir($location, 0777, true);
        }

        $location = "file/reporteempresas/" . $newName .'.'. $path_parts;
        $completeFileName=$newName .'.'. $path_parts;

        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $arr['res']=true;
            $sql="insert into reportes_empresas set titulo='{$_POST['titulo']}',
                                  etiqueta='{$_POST['etiqueta']}',
                     descrip='{$_POST['descrip']}',  archivo='$completeFileName', tipo='$path_parts', ubicacion='{$_POST['ubi']}',anio='{$_POST['anio']}', semestre='{$_POST['semestre']}'";
            if (!$this->conexion->query($sql)){
                $arr['res']=false;
            }

        }
        return json_encode($arr);
    }

    public function listaVideos(){
        $sql = "SELECT * FROM material_video order by video_id desc";
        $lista=[];
        foreach($this->conexion->query($sql) as $libro){
            $lista[]=$libro;
        }

        return json_encode($lista);
    }
    public function listaGlosario(){
        $sql = "SELECT * FROM material_glosario order by glosario_id desc";
        $lista=[];
        foreach($this->conexion->query($sql) as $libro){
            $lista[]=$libro;
        }

        return json_encode($lista);
    }
    public function listaLibros(){
        $sql = "SELECT * FROM material_libros order by libro_id desc";
        $listaLibros=[];
        foreach($this->conexion->query($sql) as $libro){
            $listaLibros[]=$libro;
        }

        return json_encode($listaLibros);
    }

}