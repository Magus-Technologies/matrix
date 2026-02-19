<?php

class DashSuscripMiddleware extends Middleware
{
    private $dash;

    public function valid(){
        if (isset($_SESSION['dash'])){
            $this->dash = $_SESSION['dash'];
            return true;
        }
        return false;
    }

    public function is_false()
    {
        header('Location:'.URL::to('/dashboard/preseleccion'));
        die();
    }
    public function is_true()
    {
        if ($this->dash=='curso'){
            header('Location:'.URL::to('/dashboard/miscursos'));
            die();
        }
    }
}