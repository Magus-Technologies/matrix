<?php

class AdminDataController extends Controller
{
    private $conexion;

    public function __construct()
    {
        $this->conexion=(new Conexion())->getConexion();
    }

    public function guardarEstado(){
        $resultado=["res"=>false];
        $sql = "update usuarios set estado='{$_POST['estado']}', mensaje='{$_POST['mensaje']}' where usuario_id='{$_POST['cod']}'";
        if ($this->conexion->query($sql)){
            $resultado['res']=true;
        }
        return json_encode($resultado);
    }

    public function infoCliemt(){
        $resultado=["res"=>false];
        $sql="select * from usuarios u
join empresas e on e.id_empresa = u.id_empresa
where u.usuario_id = '{$_POST['usr']}'";
        if ($row = $this->conexion->query($sql)->fetch_assoc()){
            $resultado['res']=true;
            $resultado['data']=$row;
        }
        return json_encode($resultado);
    }

    public function actualizarCliente(){

        $data = json_decode($_POST['data'],true);

        $nombre_logo=$data['logo'];
        $nombre_certi="";

        if (isset($_FILES['file1'])){
            $filename = $_FILES['file1']['name'];

            $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
            $newName =Tools::getToken(80);
            /* Location */
            $loc_ruta="files/logos";
            if (!file_exists($loc_ruta)) {
                mkdir($loc_ruta, 0777, true);
            }
            $location = $loc_ruta."/" . $newName .'.'. $path_parts;
            if (move_uploaded_file($_FILES['file1']['tmp_name'], $location)){
                $nombre_logo= $newName.".".$path_parts;
            }
        }
        if (isset($_FILES['file2'])){
            $filename = $_FILES['file2']['name'];

            $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
            $newName =$data['ruc'].'-cert';
            /* Location */
            $loc_ruta="files/facturacion/certificados";
            if (!file_exists($loc_ruta)) {
                mkdir($loc_ruta, 0777, true);
            }
            $location = $loc_ruta."/" . $newName .'.'. $path_parts;
            if (move_uploaded_file($_FILES['file2']['tmp_name'], $location)){
                $nombre_certi= $newName.".".$path_parts;
            }
        }

        $respuesta=["res"=>false];

        $sql = "update empresas set 
  ruc='{$data['ruc']}',
  razon_social='{$data['razon']}',
  comercial='{$data['razon']}',
  direccion='{$data['direccion']}',
  email='{$data['email']}',
  telefono='{$data['telefono']}',
  user_sol='{$data['usuario_sol']}',
  clave_sol='{$data['clave_sol']}',
  logo='$nombre_logo',
  ubigeo='{$data['ubigeo']}',
  distrito='{$data['distrito']}',
  provincia='{$data['provincia']}',
  departamento='{$data['departamento']}' where id_empresa='{$data['codemp']}'";

        //echo  $sql;
        if ($this->conexion->query($sql)){

            if (strlen($data['clave'])>0){
                $sql = "update usuarios set 
  num_doc='{$data['documento']}',
  usuario='{$data['usuario']}',
  clave=sha1('{$data['clave']}'),
  email='{$data['email']}',
  nombres='{$data['nombres']}', 
  rubro='{$data['rubro']}', 
  telefono='{$data['telefono']}' where usuario_id='{$data['codus']}'";
                if ($this->conexion->query($sql)){
                    $respuesta["res"]=true;
                }
            }else{
                $sql = "update usuarios set 
  num_doc='{$data['documento']}',
  usuario='{$data['usuario']}', 
  email='{$data['email']}',
  nombres='{$data['nombres']}', 
  rubro='{$data['rubro']}', 
  telefono='{$data['telefono']}' where usuario_id='{$data['codus']}' ";
                if ($this->conexion->query($sql)){
                    $respuesta["res"]=true;
                }
            }

        }

        return json_encode($respuesta);

    }
    public function agregarCliente(){

        $data = json_decode($_POST['data'],true);

        $nombre_logo="";
        $nombre_certi="";

        if (isset($_FILES['file1'])){
            $filename = $_FILES['file1']['name'];

            $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
            $newName =Tools::getToken(80);
            /* Location */
            $loc_ruta="files/logos";
            if (!file_exists($loc_ruta)) {
                mkdir($loc_ruta, 0777, true);
            }
            $location = $loc_ruta."/" . $newName .'.'. $path_parts;
            if (move_uploaded_file($_FILES['file1']['tmp_name'], $location)){
                $nombre_logo= $newName.".".$path_parts;
            }
        }
        if (isset($_FILES['file2'])){
            $filename = $_FILES['file2']['name'];

            $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
            $newName =$data['ruc'].'-cert';
            /* Location */
            $loc_ruta="files/facturacion/certificados";
            if (!file_exists($loc_ruta)) {
                mkdir($loc_ruta, 0777, true);
            }
            $location = $loc_ruta."/" . $newName .'.'. $path_parts;
            if (move_uploaded_file($_FILES['file2']['tmp_name'], $location)){
                $nombre_certi= $newName.".".$path_parts;
            }
        }

        $respuesta=["res"=>false];

        $sql = "insert into empresas set 
  ruc='{$data['ruc']}',
  razon_social='{$data['razon']}',
  comercial='{$data['razon']}',
  direccion='{$data['direccion']}',
  email='{$data['email']}',
  telefono='{$data['telefono']}',
  estado='1',
  user_sol='{$data['usuario_sol']}',
  clave_sol='{$data['clave_sol']}',
  logo='$nombre_logo',
  ubigeo='{$data['ubigeo']}',
  distrito='{$data['distrito']}',
  provincia='{$data['provincia']}',
  departamento='{$data['departamento']}'";

        //echo  $sql;
        if ($this->conexion->query($sql)){
            $idEmpresa = $this->conexion->insert_id;

            $sql = "insert into usuarios set 
  id_empresa='$idEmpresa',
  id_rol='2',
  num_doc='{$data['documento']}',
  usuario='{$data['usuario']}',
  clave=sha1('{$data['clave']}'),
  email='{$data['email']}',
  nombres='{$data['nombres']}', 
  rubro='{$data['rubro']}',
    estado='1',
  telefono='{$data['telefono']}'";
            if ($this->conexion->query($sql)){
                $respuesta["res"]=true;
            }
        }

        return json_encode($respuesta);

    }

}