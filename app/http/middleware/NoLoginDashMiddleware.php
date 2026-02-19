<?php

class NoLoginDashMiddleware extends Middleware{
    public function valid()
    {
        if (isset($_SESSION['usuario-inv'])){
            return true;
        }
        return false;
    }
    public function is_true()
    {
        header('Location: '.URL::to('/dashboard'));
        die();
    }

}