<?php

class ViewDashboardController extends Controller
{
    public function home(){
        return $this->view("dashboard/index");
    }
    public function noSuscripcionDash(){
        return $this->view("dashboard/noSucripcion");
    }
    public function gruposDash(){
        return $this->view("dashboard/grupos");
    }
    public function asesoramientoTributario(){
        return $this->view("dashboard/asesoramiento-truibutario");
    }
    public function programaBasico(){
        return $this->view("dashboard/programa-basico");
    }
    public function programaIntermedio(){
        return $this->view("dashboard/programaintermedio");
    }
    public function programaAvanzado(){
        return $this->view("dashboard/programa-avanzado");
    }
    public function programaAvanzadoDetalle($programa){
        return $this->view("dashboard/programa-avanzado-detalle",["programa"=>$programa]);
    }
    public function programaBasicoDetalle($programa){
        return $this->view("dashboard/programa-basico-detalle",["programa"=>$programa]);
    }
    public function programaIntermedioDetalle($programa){
        return $this->view("dashboard/programaIntermedioDetalle",["programa"=>$programa]);
    }
    public function asesoramientoCoril(){
        return $this->view("dashboard/asesoramiento-coril");
    }
    public function asesoramientoAmeritrade(){
        return $this->view("dashboard/asesoramiento-amritrade");
    }
    public function midcursosDash(){
        return $this->view("dashboard/miscursosdash");
    }
    public function preselccionDash(){
        return $this->view("dashboard/pre-seleccion");
    }
    public function analisisActualisado(){
        return $this->view("dashboard/analisis-actualizado");
    }
    public function perfil(){
        return $this->view("dashboard/perfil");
    }
    public function reunionExclu(){
        return $this->view("dashboard/reunion-exclusiva");
    }
    public function miCursoDetalle($curso){
        return $this->view("dashboard/curso-detalle-dash",["cursoe"=>$curso]);
    }
    public function misCursos(){
        return $this->view("dashboard/mis-cursos");
    }
    public function login(){
        return $this->view("dashboard/login");
    }
    public function asesoramiento($cod){
        return $this->view("dashboard/asesoramiento",["codigo"=>$cod]);
    }
    public function reporDiario(){
        return $this->view("dashboard/reporte-diario");
    }
    public function reporEmpres(){
        return $this->view("dashboard/reporte-empresa");
    }
    public function reporEmpresLocal(){
        return $this->view("dashboard/reporte-empresa-local");
    }
    public function reporEmpresExtranjera(){
        return $this->view("dashboard/reporte-empresa-extranjera");
    }
    
    public function reporCoyunt(){
        return $this->view("dashboard/reporte-coyuntura");
    }
    public function materialFormativo(){
        return $this->view("dashboard/material-formativo");
    }
}