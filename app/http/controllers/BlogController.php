<?php

require_once "app/models/Blog.php";

class BlogController extends Controller
{
    private $blog;

    public function __construct(){
        $this->blog=new Blog();
    }

    public function delBlog(){
        $arr = array( 'res' => false);
        $this->blog->setBlogId($_POST['cod']);
        if ($this->blog->eliminar()){
            $arr['res']=true;
        }
        return json_encode($arr);
    }
    public function edtBlog(){
        $arr = array( 'res' => false);
        if (isset( $_FILES['file'])){
            $filename = $_FILES['file']['name'];

            $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
            $newName = date('Y').date("m").Tools::getToken(120);

            $location = "file/blogs/" ;

            if (!file_exists($location)) {
                mkdir($location, 0777, true);
            }

            $location = "file/blogs/" . $newName .'.'. $path_parts;
            $completeFileName=$newName .'.'. $path_parts;

            if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
                $arr['res']=true;

                $this->blog->setBlogId($_POST['cod']);
                $this->blog->setContenido($_POST['contenido']);
                $this->blog->setImgDestacado($completeFileName);
                $this->blog->setTitulo($_POST['titulo']);
                if (!$this->blog->updateAll()){
                    $arr['res']=false;
                }
            }
        }else{
            $this->blog->setBlogId($_POST['cod']);
            $this->blog->setContenido($_POST['contenido']);
            $this->blog->setTitulo($_POST['titulo']);
            if ($this->blog->updateNoImg()){
                $arr['res']=true;
            }
        }


        return json_encode($arr);
    }
    public function addBlog(){
        $filename = $_FILES['file']['name'];

        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName = date('Y').date("m").Tools::getToken(120);

        $location = "file/blogs/" ;

        if (!file_exists($location)) {
            mkdir($location, 0777, true);
        }

        $location = "file/blogs/" . $newName .'.'. $path_parts;
        $completeFileName=$newName .'.'. $path_parts;

        $arr = array( 'res' => false);
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $arr['res']=true;

            $this->blog->setIdUsuario($_SESSION['usuario-inv']);
            $this->blog->setEstado(1);
            $this->blog->setContenido($_POST['contenido']);
            $this->blog->setImgDestacado($completeFileName);
            $this->blog->setTitulo($_POST['titulo']);
            if (!$this->blog->agregar()){
                $arr['res']=false;
            }
        }
        return json_encode($arr);
    }
}