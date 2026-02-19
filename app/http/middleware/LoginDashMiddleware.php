<?php

class LoginDashMiddleware extends Middleware
{
    public function valid()
    {
        if (isset($_SESSION['usuario-inv'])){
            return true;
        }
        return false;
    }
    public function is_false()
    {
        header('Location: '.URL::to('/dashboard/login'));
        die();
    }
}