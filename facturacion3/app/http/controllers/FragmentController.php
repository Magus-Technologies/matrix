<?php

class FragmentController extends Controller
{
    public function home(){
        return $this->view("fragment-views/cliente/home");
    }
    public function ventas(){
        return $this->view("fragment-views/cliente/ventas");
    }
    public function notaElectronicaLista(){
        return $this->view("fragment-views/cliente/nota-electronica-lista");
    }
    public function notaElectronica(){
        return $this->view("fragment-views/cliente/nota-electronica");
    }
    public function ventasProductos(){
        return $this->view("fragment-views/cliente/ventas-productos");
    }
    public function ventasServicios(){
        return $this->view("fragment-views/cliente/ventas-servicios");
    }
    public function calendarioCliente(){
        return $this->view("fragment-views/cliente/calendario");
    }
    public function guiaRemision(){
        return $this->view("fragment-views/cliente/guia-remision");
    }
    public function guiaRemisionAdd(){
        return $this->view("fragment-views/cliente/guia-remision-add");
    }
    public function almacenProductos(){
        return $this->view("fragment-views/cliente/almacen-productos");
    }
    public function clientesLista(){
        return $this->view("fragment-views/cliente/clientes");
    }
    public function productoAdd(){
        return $this->view("fragment-views/cliente/add-producto");
    }
    public function tes(){
        return "hola";
    }

}