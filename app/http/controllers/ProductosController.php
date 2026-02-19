<?php

require_once "utils/lib/exel/vendor/autoload.php";

class ProductosController extends Controller
{
    private $conexion;

    public function __construct()
    {
        $this->conexion = (new Conexion())->getConexion();
    }

    public function informacionPorCodigo()
    {
        $respuesta = ["res" => false];
        $sql = "SELECT * FROM productos 
where id_producto='{$_POST['code']}'  
  and sucursal='{$_SESSION['sucursal']}' and estado='1'";


        if ($row = $this->conexion->query($sql)->fetch_assoc()) {
            $respuesta["res"] = true;
            $respuesta["data"] = $row;
        }
        return json_encode($respuesta);
    }

    public function agregarPorLista()
    {
        $lista = json_decode($_POST['lista'], true);
        //var_dump($lista);
        $respuesta = ["res" => true];
        foreach ($lista as $item) {
            $afect = $item['afecto'] ? '1' : '0';
            $sql = "insert into productos set descripcion='{$item['descripcicon']}',
  precio='{$item['precio']}',
  costo='{$item['costo']}',
  cantidad='{$item['cantidad']}',
  iscbp='$afect',
  id_empresa='{$_SESSION['id_empresa']}',
  ultima_salida='1000-01-01',
                          sucursal='{$_SESSION['sucursal']}',
  codsunat='{$item['codSunat']}'";

            if (!$this->conexion->query($sql)) {
                $respuesta["res"] = false;
            }
        }
        return json_encode($respuesta);
    }

    public function importarExel()
    {
        $respuesta = ["res" => false];
        $filename = $_FILES['file']['name'];

        $path_parts = pathinfo($filename, PATHINFO_EXTENSION);
        $newName = Tools::getToken(80);
        /* Location */
        $loc_ruta = "files/temp";
        if (!file_exists($loc_ruta)) {
            mkdir($loc_ruta, 0777, true);
        }
        $location = $loc_ruta . "/" . $newName . '.' . $path_parts;
        if (move_uploaded_file($_FILES['file']['tmp_name'], $location)) {
            $nombre_logo = $newName . "." . $path_parts;

            $respuesta["res"] = true;
            $type = $path_parts;

            if ($type == "xlsx") {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            } elseif ($type == "xls") {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
            } elseif ($type == "csv") {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
            }

            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load("files/temp/" . $nombre_logo);

            $schdeules = $spreadsheet->getActiveSheet()->toArray();
            // array_shift($schdeules);
            $respuesta["data"] = $schdeules;

            unlink($location);
            //return $schdeules;
        }

        return json_encode($respuesta);
    }

    public function restock()
    {
        $respuesta = ["res" => false];
        $sql = "update productos set cantidad=cantidad+{$_POST['cantidad']} where id_producto='{$_POST['cod']}'";
        //echo $sql;
        if ($this->conexion->query($sql)) {
            $respuesta["res"] = true;
        }
        return json_encode($respuesta);
    }

    public function informacion()
    {
        $respuesta = ["res" => false];
        $sql = "SELECT
                    productos.*,
                    unidad.nombre as unidad
                FROM
                    productos
                    LEFT JOIN unidad ON unidad.id = productos.unidad_id 
                WHERE
                    id_producto = '{$_POST['cod']}'";
        if ($row = $this->conexion->query($sql)->fetch_assoc()) {
            $respuesta["res"] = true;
            $respuesta["data"] = $row;
        }
        return json_encode($respuesta);
    }
    public function actualizar()
    {
        $respuesta = ["res" => false];
        $unidadNombre = $_POST['unidad'];
        // 1. Buscar unidad
        $sqlUnidad = "SELECT id FROM unidad WHERE nombre = '{$unidadNombre}' AND id_empresa = '{$_SESSION['id_empresa']}' LIMIT 1";
        $resUnidad = $this->conexion->query($sqlUnidad);
        $idUnidad = null;

        if ($resUnidad && $resUnidad->num_rows > 0) {
            $fila = $resUnidad->fetch_assoc();
            $idUnidad = $fila['id'];
        } else {
            // 2. Insertar unidad si no existe
            $sqlInsertUnidad = "INSERT INTO unidad (nombre, estado, id_empresa) VALUES ('{$unidadNombre}', 1, '{$_SESSION['id_empresa']}')";
            if ($this->conexion->query($sqlInsertUnidad)) {
                $idUnidad = $this->conexion->insert_id;
            } else {
                $respuesta['error'] = "No se pudo registrar la unidad";
                return json_encode($respuesta);
            }
        }

        $sql = "update productos set descripcion='{$_POST['descripcicon']}',
                     cod_barra='',
                     usar_barra='{$_POST['usar_barra']}',
                    precio='{$_POST['precio']}',
                    costo='{$_POST['costo']}',
                    iscbp='{$_POST['afecto']}',
                    codsunat='{$_POST['codSunat']}',precio_mayor={$_POST['precioMayor']},precio_menor={$_POST['precioMenor']},razon_social='{$_POST['razon']}',ruc='{$_POST['ruc']}', unidad_id = '{$idUnidad}' where id_producto='{$_POST['cod']}'";

        if ($this->conexion->query($sql)) {
            $respuesta["res"] = true;
        }
        return json_encode($respuesta);
    }

    public function agregar()
    {
        $respuesta = ["res" => false];
        $unidadNombre = $_POST['unidad']; // Supón que te están enviando el nombre de la unidad

        // 1. Buscar unidad
        $sqlUnidad = "SELECT id FROM unidad WHERE nombre = '{$unidadNombre}' AND id_empresa = '{$_SESSION['id_empresa']}' LIMIT 1";
        $resUnidad = $this->conexion->query($sqlUnidad);
        $idUnidad = null;

        if ($resUnidad && $resUnidad->num_rows > 0) {
            $fila = $resUnidad->fetch_assoc();
            $idUnidad = $fila['id'];
        } else {
            // 2. Insertar unidad si no existe
            $sqlInsertUnidad = "INSERT INTO unidad (nombre, estado, id_empresa) VALUES ('{$unidadNombre}', 1, '{$_SESSION['id_empresa']}')";
            if ($this->conexion->query($sqlInsertUnidad)) {
                $idUnidad = $this->conexion->insert_id;
            } else {
                $respuesta['error'] = "No se pudo registrar la unidad";
                return json_encode($respuesta);
            }
        }

        // 3. Insertar producto usando idUnidad
        $sql = "INSERT INTO productos SET 
        descripcion = '{$_POST['descripcicon']}',
        precio = '{$_POST['precio']}',
        costo = '{$_POST['costo']}',
        cantidad = '{$_POST['cantidad']}',
        iscbp = '{$_POST['afecto']}',
        sucursal = '{$_SESSION['sucursal']}',
        id_empresa = '{$_SESSION['id_empresa']}',
        ultima_salida = '1000-01-01',
        codsunat = '{$_POST['codSunat']}',
        precio_mayor = {$_POST['precioMayor']},
        precio_menor = {$_POST['precioMenor']},
        razon_social = '{$_POST['razon']}',
        ruc = '{$_POST['ruc']}',
        unidad_id = '{$idUnidad}'"; // Asegúrate que la columna exista

        if ($this->conexion->query($sql)) {
            $respuesta["res"] = true;
        } else {
            $respuesta["error"] = "Error al guardar el producto";
        }

        return json_encode($respuesta);
    }

    public function delete()
    {
        $respuesta["res"] = true;
        $respuesta["data"] = $_POST;
        $sql = '';
        foreach ($respuesta["data"]['arrayId'] as $ids) {
            /*   $sql .= $ids; */

            $sql = "UPDATE   productos set estado=0 where id_producto = '{$ids['id']}'";
            if ($this->conexion->query($sql)) {
                $respuesta["res"] = true;
            }
        }
        return json_encode($respuesta);
    }


    public function buscarUnidad()
    {
        $respuesta = ["res" => false];

        $nombre = $_POST['query'];
        $sql = "SELECT * FROM unidad where nombre like '%{$nombre}%' and id_empresa = '{$_SESSION['id_empresa']}'";
        $resultado = $this->conexion->query($sql);

        if ($resultado && $resultado->num_rows > 0) {
            $respuesta["res"] = true;
            $respuesta["data"] = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return json_encode($respuesta);
    }
}
