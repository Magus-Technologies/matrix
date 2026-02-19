<?php

class ViewAdminController extends Controller
{

    public function index()
    {
        if ($_SESSION['usuario_rol']=='6'){
            return $this->view('admin/index-docente');
        }else{
            return $this->view('admin/index');
        }

    }
    public function promociones(){
        return $this->view('admin/promos_lista');
    }
    public function brocureData(){
        return $this->view('admin/brochure-data');
    }
    public function multimedia()
    {

        return $this->view('admin/multimedia');
    }
    public function blogEdtGf($blog)
    {
        return $this->view('admin/blog-edt', ["blog" => $blog]);
    }
    public function nosotroEdtWeb()
    {
        return $this->view('admin/nosotros-edt-web');
    }
    public function cuponesWeb()
    {
        return $this->view('admin/cupones-sistema');
    }
    public function configuracionAmasWeb()
    {
        return $this->view('admin/confiiguracion-mas-web');
    }
    public function asesoramientoTributarioWeb($aseso)
    {
        return $this->view('admin/asesoramiento-tributario-detalle', ["aseso" => $aseso]);
    }
    public function reunionExclusivaDetalle($reunion)
    {
        return $this->view('admin/reunion-exclusiva-detalle', ["reunion" => $reunion]);
    }
    public function programaAvansados()
    {
        return $this->view('admin/programa-avanzado-dash');
    }
    public function programaAvanzadoDetalle($modulo)
    {
        return $this->view('admin/programa-avanzado-detalle', ['modulo' => $modulo]);
    }
    public function programaIntermedioDetalle($modulo)
    {
        return $this->view('admin/programa-intermedio-detalle', ['modulo' => $modulo]);
    }
    public function programaBasicoDetalle($modulo)
    {
        return $this->view('admin/programa-basico-detalle', ['modulo' => $modulo]);
    }
    public function testimonios()
    {
        return $this->view('admin/testimonios');
    }
    public function asesoramientoDetalleAD($aseso)
    {
        return $this->view('admin/asesoramiento-detalle', ["aseso" => $aseso]);
    }
    public function nuestrasoppe()
    {
        return $this->view('admin/nuestras-operaciones');
    }
    public function analisisactual()
    {
        return $this->view('admin/analisisactual');
    }
    public function nuestrasope()
    {
        return $this->view('admin/nuestras-operaciones');
    }
    public function reunionesExclu()
    {
        return $this->view('admin/reuniones-excusivas');
    }
    public function notasPrensa()
    {
        return $this->view('admin/notas-prensa');
    }
    public function responsabilidadSocial()
    {
        return $this->view('admin/responsabilidad-social');
    }
    public function eventos()
    {
        return $this->view('admin/eventos');
    }
    public function perfiladmin()
    {
        return $this->view('admin/perfil-user');
    }
    public function indexedt()
    {
        return $this->view('index-edt');
    }
    public function nosotrosedt()
    {
        return $this->view('nosotros-edt');
    }
    public function bannerWebSite()
    {
        return $this->view('admin/banner-website');
    }
    public function asesoramientoDash()
    {
        return $this->view("admin/acesoramient-dash");
    }
    public function programaBasicoDash()
    {
        return $this->view("admin/programa-basico-dash");
    }
    public function programaintermedio()
    {
        return $this->view("admin/programa-intermedio-dash");
    }

    public function cursosCategorias()
    {
        return $this->view('admin/categorias-curso');
    }
    public function configuracionPrincipal()
    {
        return $this->view('admin/configuracion-principal');
    }
    public function cursoDetalleSelFil($curso)
    {
        return $this->view('admin/curso-deatalle', ["curso" => $curso]);
    }
    public function cursoPreguntas($curso)
    {
        return $this->view('admin/curso-preguntas', ["curso" => $curso]);
    }
    public function detalleContentPregunta($idDetalleContent)
    {
        return $this->view('admin/preguntas-responder', ["idDetalleContent" => $idDetalleContent]);
    }
    public function viewBlogAdd()
    {
        return $this->view('admin/blog-add');
    }
    public function viewNotaCredito()
    {
        return $this->view('admin/notas-creditos');
    }
    public function viewBlog()
    {
        return $this->view('admin/blogs');
    }
    public function viewFacturacion()
    {
        return $this->view('admin/facturacion');
    }
    public function materialFormativo()
    {
        return $this->view('admin/material-formativo');
    }
    public function reporteCoyuntura()
    {
        return $this->view('admin/reporte-coyuntura');
    }

    public function reporteEmpresa()
    {
        return $this->view('admin/reporte-emprersa');
    }
    public function usuarios()
    {
        return $this->view('admin/usuarios');
    }
    public function reporteDiario()
    {
        return $this->view('admin/reporte-diario');
    }
    public function cursos()
    {
        return $this->view('admin/cursos');
    }
    public function cursosCompras()
    {
        return $this->view('admin/cursos-compras');
    }
    public function listaSuscripciones()
    {
        return $this->view('admin/lista-suscripciones');
    }
    public function suscripciones()
    {
        return $this->view('admin/suscripciones');
    }
    public function blog()
    {
        return $this->view('blog');
    }
    public function contactanos()
    {
        return $this->view('contacto');
    }
    public function detalleBlog()
    {
        return $this->view('blog-detalle');
    }
    public function detalleCurso($curso)
    {
        return $this->view('curso-detalle', ['curso' => $curso]);
    }

    public function perfilInversiones()
    {
        return $this->view('admin/perfil-inversor');
    }

    public function crearCorreo()
    {
        return $this->view('admin/correos');
    }
    public function crearGrupos()
    {
        return $this->view('admin/grupos');
    }
    public function agregarGruposUsuarios($idGrupo)
    {
        return $this->view('admin/grupos-usuarios', ['idGrupo' => $idGrupo]);
    }
}
