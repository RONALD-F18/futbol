<?php
class FuncionariosController
{
    public static function cargarFuncionarios()
    {
        $funcionarios = FuncionariosModel::cargarFuncionarios();
        echo json_encode($funcionarios);
    }

    public static function cargarCargos()
    {
        $cargos = FuncionariosModel::cargarCargos();
        echo json_encode($cargos);
    }

    public static function guardarFuncionario()
    {
        // File
        include PLU . "filer.php";
        $filer = new Filer();
        $destino = "www/storage/funcionarios/";

        // POST
        $doc = $_POST['doc'];
        $nom = $_POST['nom'];
        $ape = $_POST['ape'];
        $fot = isset($_FILES['url']) ? $_FILES['url'] : null;
        $url = "www/img/default.png";
        $tel = $_POST['tel'];
        $cel = $_POST['cel'];
        $ema = $_POST['cor'];
        $dir = $_POST['dir'];
        $per = $_POST['per'];
        $car = $_POST['car'];
        $eps = $_POST['eps'];
        $log = $_POST['log'];
        $acc = $_POST['acc'];
        $rol = $_POST['rol'];
        $sed = $_POST['sed'];

        // Crear usuario
        importModule('auth');
        $usu = AuthController::crearUsuario($nom, $ape, $ema, $doc, $rol, $acc);

        // Sube foto
        if ($fot != null) {
            $upload = $filer->subirArchivo($fot, $destino);
            if ($upload != false) {
                $url = $upload;
            }
        }

        // Guardar funcionario
        $save = FuncionariosModel::guardarFuncionario($doc, $nom, $ape, $url, $tel, $cel, $ema, $dir, $per, $log, $eps, $car, $usu, $sed);
        if ($save > 0) {
            echo "ok";
        } else {
            echo "error";
        }
    }

    public static function buscarFuncionario()
    {
        $id = $_POST['id'];
        $funcionario = FuncionariosModel::buscarFuncionario($id);
        echo json_encode($funcionario);
    }

    public static function actualizarFuncionario()
    {
        // File
        include PLU . "filer.php";
        $filer = new Filer();
        $destino = "www/storage/funcionarios/";

        // POST
        $id = $_POST['id'];
        $doc = $_POST['doc'];
        $nom = $_POST['nom'];
        $ape = $_POST['ape'];
        $fot = isset($_FILES['url']) ? $_FILES['url'] : null;
        $url = "";
        $url_old = $_POST['url_old'];
        $tel = $_POST['tel'];
        $cel = $_POST['cel'];
        $ema = $_POST['cor'];
        $dir = $_POST['dir'];
        $per = $_POST['per'];
        $car = $_POST['car'];
        $eps = $_POST['eps'];
        $log = $_POST['log'];
        $acc = $_POST['acc'];
        $rol = $_POST['rol'];
        $usu = $_POST['usu'];
        $sed = $_POST['sed'];

        // Actualiza usuario
        importModule('auth');
        $up1 = AuthController::actualizaUsuario($usu, $nom, $ape, $ema, $rol, $acc);

        // Sube foto
        if ($fot != null) {
            $upload = $filer->subirArchivo($fot, $destino);
            if ($upload != false) {
                // Elimina foto anterior
                if ($url_old != $url) {
                    //echo $url_old . "@" . $url;
                    $filer->eliminarArchivo($url_old);
                }
                $url = $upload;
            }
        } else {
            $url = $url_old;
        }

        // Actualiza funcionario
        $save = FuncionariosModel::actualizarFuncionario($id, $doc, $nom, $ape, $url, $tel, $cel, $ema, $dir, $per, $log, $eps, $car, $sed);
        if ($save > 0 || $up1 > 0) {
            echo "ok";
        } else {
            echo "error";
        }
    }

    public static function eliminarFuncionario()
    {
        // POST
        $id = $_POST['id'];
        $usu = $_POST['usu'];
        $fot = $_POST['fot'];

        // Verifica dependecias y asigna "indefinido"
        importModule('global');
        $ver = GlobalModel::verificarDependencia('jugadores', 'Jug_entrenador', $id);
        if ($ver > 0) {
            // asigna indefinido en dependencias
            GlobalModel::asignarIndefinido('jugadores', 'Jug_entrenador', $id);
            // desabilita funcionario
            GlobalModel::desabilitarRegistro('funcionarios', 'Fun_habilitado', 'Fun_id', $id);
            // desabilita usuario correspondiente
            GlobalModel::desabilitarRegistro('usuarios', 'Usu_habilitado', 'Usu_id', $usu);
            echo "ok";
        } else {
            // elimina definitivamente funcionario
            GlobalModel::eliminarRegistro('funcionarios', 'Fun_id', $id);
            // elimina definitivamente usuario
            GlobalModel::eliminarRegistro('usuarios', 'Usu_id', $usu);
            // elimina archivo de foto
            include PLU . "filer.php";
            $filer = new Filer();
            $filer->eliminarArchivo($fot);
            echo "ok";
        }
    }
}
