<?php
require_once "utils/lib/vendor/autoload.php";
class FileUploadController extends Controller
{
    private $conexion;

    public function __construct()
    {
        $this->conexion=(new Conexion())->getConexion();
    }

    public function subirImagenPromos(){
        $filename = $_FILES['file']['name'];
        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName =date("Y").date('m').Tools::getToken(80);
        $location = "file/promos/";
        if (!file_exists($location)){
            mkdir($location, 0777, true);
        }
        $location = "file/promos/" . $newName .'.'. $path_parts;
        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {

            $archivonom= $newName .'.'. $path_parts;
            $arr['res']=true;
            $arr['data']=$archivonom;
        }
        echo json_encode($arr);
    }

    public function actualizarNosotrosSED(){
        if (isset($_FILES['file'])){
            $filename = $_FILES['file']['name'];
            $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
            $newName =date("Y").date('m').Tools::getToken(80);
            $location = "public/img/";
            if (!file_exists($location)){
                mkdir($location, 0777, true);
            }
            $location = "public/img/" . $newName .'.'. $path_parts;
            $arr = array( 'res' => false);
            if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {

                $archivonom= $newName .'.'. $path_parts;
                $sql="update nosotros set  titulo='{$_POST['titulo']}',
                        contenido='{$_POST['contenido']}',img='$archivonom' where  nosotros_id='{$_POST['cod']}' ";
                if ($this->conexion->query($sql)){
                    $arr['res']=true;
                }
            }
            echo json_encode($arr);
        }else{
            $arr = array( 'res' => false);
            $sql="update nosotros set  titulo='{$_POST['titulo']}',
                        contenido='{$_POST['contenido']}'   where nosotros_id='{$_POST['cod']}'";
            if ($this->conexion->query($sql)){
                $arr['res']=true;
            }
            //echo $this->conexion->error;
            echo json_encode($arr);
        }
    }

    public function imporExelFileOpera(){
        $filename = $_FILES['file']['name'];
        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName =date("Y").date('m').Tools::getToken(80);
        $location = "file/temp/";
        if (!file_exists($location)){
            mkdir($location, 0777, true);
        }
        $location = "file/temp/" . $newName .'.'. $path_parts;
        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {

            $archivonom= $newName .'.'. $path_parts;
            $xlsx = new SimpleXLSX("file/temp/".$archivonom);

            $arr['res']=true;
            $arr['data']=$xlsx->rows();
            unlink("file/temp/".$archivonom);
        }
        echo json_encode($arr);
    }
    public function actualizarEvento(){
        if (isset($_FILES['file'])){
            $filename = $_FILES['file']['name'];
            $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
            $newName =date("Y").date('m').Tools::getToken(80);
            $location = "file/eventos/";
            if (!file_exists($location)){
                mkdir($location, 0777, true);
            }
            $location = "file/eventos/" . $newName .'.'. $path_parts;
            $arr = array( 'res' => false);
            if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {

                $archivonom= $newName .'.'. $path_parts;
                $sql="update eventos set fecha='{$_POST['fecha']}', titulo='{$_POST['titulo']}',
                        contenido='{$_POST['contenido']}',img='$archivonom' where evento_id='{$_POST['evento']}' ";
                if ($this->conexion->query($sql)){
                    $arr['res']=true;
                }
            }
            echo json_encode($arr);
        }else{
            $arr = array( 'res' => false);
            $sql="update eventos set fecha='{$_POST['fecha']}', titulo='{$_POST['titulo']}',
                        contenido='{$_POST['contenido']}'   where evento_id='{$_POST['evento']}'";
            if ($this->conexion->query($sql)){
                $arr['res']=true;
            }
            echo json_encode($arr);
        }
    }
    public function actualizarNotaPrensa(){
        if (isset($_FILES['file'])){
            $filename = $_FILES['file']['name'];
            $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
            $newName =date("Y").date('m').Tools::getToken(80);
            $location = "file/notasprensa/";
            if (!file_exists($location)){
                mkdir($location, 0777, true);
            }
            $location = "file/notasprensa/" . $newName .'.'. $path_parts;
            $arr = array( 'res' => false);
            if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {

                $archivonom= $newName .'.'. $path_parts;
                $sql="update notas_prensa set titulo='{$_POST['titulo']}',
                        contenido='{$_POST['contenido']}',img='$archivonom' where nota_prensa_id='{$_POST['evento']}' ";
                if ($this->conexion->query($sql)){
                    $arr['res']=true;
                }
            }
            echo json_encode($arr);
        }else{
            $arr = array( 'res' => false);
            $sql="update notas_prensa set titulo='{$_POST['titulo']}', fecha='{$_POST['fecha']}',
                        contenido=?, extra=?   where nota_prensa_id='{$_POST['evento']}'";

            $stmt = $this->conexion->prepare($sql);
            $contenido = $_POST['contenido'];
            $extra = $_POST['extra'];

            $stmt->bind_param("ss", $contenido,$extra);
            if ($stmt->execute()){
                $arr['res']=true;
            }
            //echo $this->conexion->error;
            echo json_encode($arr);
        }
    }
    public function actualizarResponsabilidad(){
        if (isset($_FILES['file'])){
            $filename = $_FILES['file']['name'];
            $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
            $newName =date("Y").date('m').Tools::getToken(80);
            $location = "file/responsabilidadsocial/";
            if (!file_exists($location)){
                mkdir($location, 0777, true);
            }
            $location = "file/responsabilidadsocial/" . $newName .'.'. $path_parts;
            $arr = array( 'res' => false);
            if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {

                $archivonom= $newName .'.'. $path_parts;
                $sql="update responsabilidad_social set titulo='{$_POST['titulo']}',fecha='{$_POST['fecha']}',
                        contenido='{$_POST['contenido']}',img='$archivonom' where responsabilidad_id='{$_POST['evento']}' ";
                if ($this->conexion->query($sql)){
                    $arr['res']=true;
                }
            }
            echo json_encode($arr);
        }else{
            $arr = array( 'res' => false);
            $sql="update responsabilidad_social set titulo='{$_POST['titulo']}',fecha='{$_POST['fecha']}',
                        contenido='{$_POST['contenido']}'   where responsabilidad_id='{$_POST['evento']}'";
            if ($this->conexion->query($sql)){
                $arr['res']=true;
            }
            echo json_encode($arr);
        }
    }

    public function agregarNotaPrensa(){
        if (isset($_FILES['file'])){
            $filename = $_FILES['file']['name'];
            $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
            $newName =date("Y").date('m').Tools::getToken(80);
            $location = "file/notasprensa/";
            if (!file_exists($location)){
                mkdir($location, 0777, true);
            }
            $location = "file/notasprensa/" . $newName .'.'. $path_parts;
            $arr = array( 'res' => false);
            if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {

                $archivonom= $newName .'.'. $path_parts;
                 $sql="insert into notas_prensa set fecha=NOW(),titulo='{$_POST['titulo']}',
                        contenido='{$_POST['contenido']}',img='$archivonom' ";
                 if ($this->conexion->query($sql)){
                     $arr['res']=true;
                 }
            }
            echo json_encode($arr);
        }else{
            $arr = array( 'res' => false);
            $sql="insert into notas_prensa set fecha='{$_POST['fecha']}',titulo='{$_POST['titulo']}',
                        contenido=?,extra=? ";
            $stmt = $this->conexion->prepare($sql);
            $conten=$_POST['contenido'];
            $extra=$_POST['extra'];
            $stmt->bind_param("ss", $conten, $extra);
            if ($stmt->execute()){
                $arr['res']=true;
            }
            echo json_encode($arr);
        }
    }
    public function agregarResponsabilidadSocial2(){
        $filename = $_FILES['file']['name'];
        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName =date("Y").date('m').Tools::getToken(80);
        $location = "file/responsabilidadsocial/";
        if (!file_exists($location)){
            mkdir($location, 0777, true);
        }
        $location = "file/responsabilidadsocial/" . $newName .'.'. $path_parts;
        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $archivonom= $newName .'.'. $path_parts;
            $arr['res']=true;
            $arr['file']=$archivonom;
        }
        echo json_encode($arr);
    }

    public function agregarResponsabilidadSocial(){
        if (isset($_FILES['file'])){
            $filename = $_FILES['file']['name'];
            $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
            $newName =date("Y").date('m').Tools::getToken(80);
            $location = "file/responsabilidadsocial/";
            if (!file_exists($location)){
                mkdir($location, 0777, true);
            }
            $location = "file/responsabilidadsocial/" . $newName .'.'. $path_parts;
            $arr = array( 'res' => false);
            if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {

                $archivonom= $newName .'.'. $path_parts;
                 $sql="insert into responsabilidad_social set fecha='{$_POST['fecha']}',titulo='{$_POST['titulo']}',
                        contenido='{$_POST['contenido']}',img='$archivonom', galeria='[]' ";
                 if ($this->conexion->query($sql)){
                     $arr['res']=true;
                 }
            }
            echo json_encode($arr);
        }else{
            $arr = array( 'res' => false);
            $sql="insert into responsabilidad_social set fecha='{$_POST['fecha']}',titulo='{$_POST['titulo']}',
                        contenido='{$_POST['contenido']}',img='', galeria='[]' ";
            if ($this->conexion->query($sql)){
                $arr['res']=true;
            }
            echo json_encode($arr);
        }
    }
    public function agregarEvento(){
        if (isset($_FILES['file'])){
            $filename = $_FILES['file']['name'];
            $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
            $newName =date("Y").date('m').Tools::getToken(80);
            $location = "file/eventos/";
            if (!file_exists($location)){
                mkdir($location, 0777, true);
            }
            $location = "file/eventos/" . $newName .'.'. $path_parts;
            $arr = array( 'res' => false);
            if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {

                $archivonom= $newName .'.'. $path_parts;
                 $sql="insert into eventos set fecha='{$_POST['fecha']}',titulo='{$_POST['titulo']}',
                        contenido='{$_POST['contenido']}',img='$archivonom' ";
                 if ($this->conexion->query($sql)){
                     $arr['res']=true;
                 }
            }
            echo json_encode($arr);
        }else{
            $arr = array( 'res' => false);
            $sql="insert into eventos set fecha='{$_POST['fecha']}',titulo='{$_POST['titulo']}',
                        contenido='{$_POST['contenido']}',img='' ";
            if ($this->conexion->query($sql)){
                $arr['res']=true;
            }
            echo json_encode($arr);
        }
    }

    public function perfilUsuario(){
        $filename = $_FILES['file']['name'];

        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName =date("Y").date('m').Tools::getToken(80);
        /* Location */
        $location = "file/usuarios/";
        if (!file_exists($location)){
            mkdir($location, 0777, true);
        }
        $location = "file/usuarios/" . $newName .'.'. $path_parts;
        /* Upload file */
        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $arr['res']=true;
            $sql="select * from usuarios where usuario_id='{$_SESSION['usuario-inv']}'";
            $usuario = $this->conexion->query($sql)->fetch_assoc();
            if ($usuario['img']!='no-img.png'){
                unlink("file/usuarios/".$usuario['img']);
            }
            $imgT=$newName .'.'. $path_parts;
            $sql="update usuarios set img='$imgT' where usuario_id='{$_SESSION['usuario-inv']}' ";
            $this->conexion->query($sql);
        }
        echo json_encode($arr);
    }
    public function fileUpdMiscursos(){
        $filename = $_FILES['file']['name'];

        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName =date("Y").date('m').Tools::getToken(80);
        /* Location */
        $location = "file/mifiles/";
        if (!file_exists($location)){
            mkdir($location, 0777, true);
        }
        $location = "file/mifiles/" . $newName .'.'. $path_parts;
        /* Upload file */
        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $arr['res']=true;
            $arr['file']=$newName .'.'. $path_parts;
            $arr['tipo']= $path_parts;
        }
        echo json_encode($arr);
    }
    public function categoriaudt(){
        if (isset($_FILES['file'])){
            $filename = $_FILES['file']['name'];

            $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
            $newName =date("Y").date('m').Tools::getToken(80);
            /* Location */
            $location = "file/categorias/";
            if (!file_exists($location)){
                mkdir($location, 0777, true);
            }
            $location = "file/categorias/" . $newName .'.'. $path_parts;
            /* Upload file */
            $arr = array( 'res' => false);
            if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
                $arr['res']=true;
                $newNombre=$newName .'.'. $path_parts;
                $sql="update categorias_productos set img='$newNombre',
              nombre='{$_POST['nombre']}',descripcion='{$_POST['descrip']}' 
                where='{$_POST['cate']}'";
                $this->conexion->query($sql);
                echo $this->conexion->error;
            }
            echo json_encode($arr);
        }else{
            $sql="update categorias_productos set 
              nombre='{$_POST['nombre']}', descripcion='{$_POST['descrip']}' 
                where categoria_id='{$_POST['cate']}'";
            //echo $sql;
            $arr = array( 'res' => false);
            if ($this->conexion->query($sql)){
                $arr['res']=true;
            }
            echo json_encode($arr);
        }


    }
    public function categoria(){
        $filename = $_FILES['file']['name'];

        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName =date("Y").date('m').Tools::getToken(80);
        /* Location */
        $location = "file/categorias/";
        if (!file_exists($location)){
            mkdir($location, 0777, true);
        }
        $location = "file/categorias/" . $newName .'.'. $path_parts;
        /* Upload file */
        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $arr['res']=true;
            $newNombre=$newName .'.'. $path_parts;
            $sql="insert into categorias_productos set img='$newNombre',
              nombre='{$_POST['nombre']}',descripcion='{$_POST['descrip']}'";
            $this->conexion->query($sql);
            echo $this->conexion->error;
        }
        echo json_encode($arr);

    }
    public function imgCurso(){

        $filename = $_FILES['file']['name'];

        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName =date("Y").date('m').Tools::getToken(80);
        /* Location */
        $location = "file/cursos/";
        if (!file_exists($location)){
            mkdir($location, 0777, true);
        }
        $location = "file/cursos/" . $newName .'.'. $path_parts;
        /* Upload file */
        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $arr['res']=true;
            $arr['datos']= $newName.".".$path_parts;
        }
        echo json_encode($arr);
    }


}