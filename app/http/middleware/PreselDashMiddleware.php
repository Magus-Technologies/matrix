<?php

class PreselDashMiddleware extends Middleware
{
    private $dash;

    public function valid()
    {
        //Tools::prettyPrint($_SESSION);
        if (isset($_SESSION['dash'])){
            $this->dash = $_SESSION['dash'];
            return true;
        }
        return false;
    }
    public function is_true()
    {
        if ($this->dash=='curso'){
            header('Location:'.URL::to('/dashboard/miscursos'));
            die();
        }elseif($this->dash=='suscrip'){
            header('Location:'.URL::to('/dashboard/'));
            die();
        }
    }
}