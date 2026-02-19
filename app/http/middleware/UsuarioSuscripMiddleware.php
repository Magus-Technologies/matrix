<?php

class UsuarioSuscripMiddleware extends Middleware
{

    public function valid(){
        $conexion = (new Conexion())->getConexion();
        $sql = "select * from usuario_suscripcion 
            where estado='1' and id_usuario='{$_SESSION['usuario-inv']}' ";
        if ($row= $conexion->query($sql)->fetch_assoc()){
            $_SESSION['usuario-suscripcion']=$row['id_suscripcion'];
            return true;
        }
        if (isset($_SESSION['usuario-suscripcion'])){
            unset($_SESSION['usuario-suscripcion']);
        }
        return false;
    }

}