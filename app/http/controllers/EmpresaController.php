<?php

class EmpresaController extends Controller
{
    private $conexion;

    public function __construct(){
        $this->conexion=(new Conexion())->getConexion();
    }

    public function actualizarIgvEmpresa() {
        $resultado = ["res" => false];
        $id_empresa = $_SESSION['id_empresa'];
        $igv = $_POST['igv'];
        
        $sql = "UPDATE empresas SET igv = $igv WHERE id_empresa = $id_empresa";
        
        if ($this->conexion->query($sql)) {
            $resultado['res'] = true;
            $resultado['igv'] = $igv;
        }
        
        return json_encode($resultado);
    }

    public function guardarInformacionSunat(){
        $sql="update empresa set ruc=?,
  razon_social=?,direccion=?,user_sol=?,clave_sol=?,distrito=?,
                   provincia=?,departamento=?,ubigeo=?  where empresa_id=1 ";
        $stmt= $this->conexion->prepare($sql);
        $ruc=$_POST['ruc'];
  $razon_social=$_POST['razon_social'];
  $direccion=$_POST['direccion'];
  $user_sol=$_POST['user_sol'];
  $clave_sol=$_POST['clave_sol'];
  $distrito=$_POST['distrito'];
  $provincia=$_POST['provincia'];
  $departamento=$_POST['departamento'];
  $ubigeo=$_POST['ubigeo'];

        $stmt->bind_param("sssssssss",$ruc,
            $razon_social,
            $direccion,
            $user_sol,
            $clave_sol,
            $distrito,
            $provincia,
            $departamento,
            $ubigeo);
        $respuesta=["res"=>false];
        if ($stmt->execute()){
            $respuesta['res']=true;
        }
        return json_encode($respuesta);

    }
    public function guardarInformacion(){
        $sql = "update empresa set tiktok=?,instagram=?,num_princ=?,email_princ=?,linkedin=?,facebook=?,whatsapp=?,youtube=?, terminos_condiciones=?,proteccion_datos=? where empresa_id=1 ";
        $stmt= $this->conexion->prepare($sql);

        $num_princ=$_POST['num-cel'];
        $email_princ=$_POST['email'];
        $linkedin=$_POST['linkedin'];
        $facebook=$_POST['linkface'];
        $whatsapp=$_POST['linkwhats'];
        $youtube= $_POST['linkyoutube'];
        $instagram= $_POST['linkinstagram'];
        $tiktok= $_POST['linktiktok'];
        $terminos_condiciones=$_POST['terminosC'];
        $proteccion_datos=$_POST['proteccion_datos'];

        $stmt->bind_param("ssssssssss", $tiktok,$instagram,$num_princ,
            $email_princ, $linkedin,$facebook,
            $whatsapp,$youtube,$terminos_condiciones,$proteccion_datos);

        $respuesta=["res"=>false];
        if ($stmt->execute()){
            $respuesta['res']=true;
        }
        return json_encode($respuesta);
    }

}