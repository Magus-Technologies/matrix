<?php

require_once "app/clases/SendURL.php";

class FacturacionController extends Controller
{
    private $conexion;

    public function __construct()
    {
        $this->conexion=(new Conexion())->getConexion();
    }
    public function registroNotaCredito(){
        $empresa = $this->conexion->query("select * from empresa where empresa_id=1")->fetch_assoc();

        $sql = "SELECT * FROM documentos_empresas WHERE id_tido='{$_POST['tidoc']}' AND id_empresa='1'";
        $doc_sunat = $this->conexion->query($sql)->fetch_assoc();
        $nuevo_numero = $doc_sunat['numero']+1;
        $sql = "update documentos_empresas set numero='$nuevo_numero' where doc_empr_id='{$doc_sunat['doc_empr_id']}' ";
        $this->conexion->query($sql);

        $sql = "insert into nota_electronica set id_usuario='{$_SESSION['usuario-inv']}',id_asig='{$_POST['id_c']}',
   tipo_asig='{$_POST['tipo_c']}',tipo_nota='{$_POST['tidoc']}',sm_relacionado='{$_POST['sn_re']}',
    monto='{$_POST['monto']}',motivo='{$_POST['motivo']}' ,serie='{$doc_sunat['serie']}',numero='$nuevo_numero',
     documento='{$_POST['documento']}',nombre_rs='{$_POST['nombre']}',direccion='{$_POST['direcion']}'";
        $respuesta=["res"=>false];

        if($this->conexion->query($sql)){
            $respuesta["res"]=true;
            $dataSend=[];

            if($_POST['tidocR']=='1'){
                $dataSend['tip_doc_afectado']='03';
            }elseif($_POST['tidocR']=='2'){
                $dataSend['tip_doc_afectado']='01';
            }


            $dataSend['productos']=[];

            $idNota=$this->conexion->insert_id;
            $listaP=json_decode($_POST['lista'],true);
            foreach($listaP as $item){
                $sql="insert into nota_electronica_detalle set id_nota='$idNota',
                detalle='{$item['descrip']}',unidad='{$item['und']}',cnt='{$item['cnt']}',precio='{$item['precio']}'";
                $this->conexion->query($sql);
                $dataSend['productos'][]=
                    [ "precio"=>$item['precio'],
                        "cantidad"=>1,
                        "cod_pro"=>$this->conexion->insert_id,
                        "cod_sunat"=>"",
                        "descripcion"=>"{$item['descrip']}"
                    ];
            }

            $dataSend["certGlobal"]=false;
            $dataSend["endpoints"]=END_POINTD_SUNAT;
            $dataSend['cliente']=json_encode([
                'doc_num'=>$_POST['documento'],
                'nom_RS'=>$_POST['nombre'],
                'direccion'=>$_POST['direcion'],
            ]);

            $dataSend['total']=$_POST['monto'];
            $dataSend['serie']=$doc_sunat['serie'];

            $dataSend['sn_afectado']=$_POST['sn_re'];
            $dataSend['cod_motivo']=$_POST['motivo'];
            $dataSend['des_motivo']=$_POST['motivodes'];
            $dataSend['numero']=$nuevo_numero;
            $dataSend['fecha']=date("Y-m-d");
            $dataSend['moneda']="PEN";
            $dataSend['empresa']=json_encode([
                'ruc'=>$empresa['ruc'],
                'razon_social'=>$empresa['razon_social'],
                'direccion'=>$empresa['direccion'],
                'ubigeo'=>$empresa['ubigeo'],
                'distrito'=>$empresa['distrito'],
                'provincia'=>$empresa['provincia'],
                'departamento'=>$empresa['departamento'],
                'clave_sol'=>$empresa['clave_sol'],
                'usuario_sol'=>$empresa['user_sol']
            ]);

            $dataSend['productos']=json_encode($dataSend['productos']);
            $respCURL =SendURL::SendComprobante($dataSend,'notacredito');
            $respCURL = json_decode($respCURL,true);

            $dataResp= $respCURL["data"];

            $rutaFileXML="file/xml/";
            if (!file_exists($rutaFileXML)){
                mkdir($rutaFileXML, 0777, true);
            }

            $myfile = fopen($rutaFileXML.'/'.$dataResp['nombre_archivo'].".xml", "w");
            fwrite($myfile,$dataResp['consten_XML']);
            fclose($myfile);

            $sql = "insert into ventas_sunat set id_asig='$idNota', tipo_asig='4',
                             hash_v='{$dataResp['hash']}',nombre_file='{$dataResp['nombre_archivo']}',qr_data='{$dataResp['qr']}'";
            $this->conexion->query($sql);


        }
        return json_encode($respuesta);
    }

}