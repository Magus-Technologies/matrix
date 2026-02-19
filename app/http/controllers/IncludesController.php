<?php

class IncludesController extends Controller
{
    public function analisisActual(){
        $file = fopen("resources/views/includes/analisis-actua.php", "w");

        fwrite($file, $_POST['dom']);

        fclose($file);
        return json_encode(["status"=>true]);
    }
    public function reunionAnual(){
        $file = fopen("resources/views/includes/reunion-anual.php", "w");

        fwrite($file, $_POST['dom']);

        fclose($file);
        return json_encode(["status"=>true]);
    }
    public function reunionTrimes(){
        $file = fopen("resources/views/includes/reunion-trimestral.php", "w");

        fwrite($file, $_POST['dom']);

        fclose($file);
        return json_encode(["status"=>true]);
    }
    public function programaBasico(){
        $file = fopen("resources/views/includes/programa-basico.php", "w");

        fwrite($file, $_POST['dom']);

        fclose($file);
        return json_encode(["status"=>true]);
    }
    public function asesoramiento(){
        $file = fopen("resources/views/includes/acesoramiento.php", "w");

        fwrite($file, $_POST['dom']);

        fclose($file);
        return json_encode(["status"=>true]);
    }
    public function index(){
        $file = fopen("resources/views/fragments/inicio-inc.php", "w");

        fwrite($file, $_POST['data']);
        fclose($file);
        return json_encode(["status"=>true]);
    }
    public function nosotros(){
        $file = fopen("resources/views/fragments/nosotros-inc.php", "w");

        fwrite($file, $_POST['data']);

        fclose($file);
        return json_encode(["status"=>true]);
    }
}