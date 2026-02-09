<?php
require_once "src/app/conexion.php";
require_once MOD . "familiar/familiarModel.php";
require_once MOD . "familiar/familiarController.php";
require_once MOD . "entrenamientos/entrenamientosModel.php";
$data = FamiliarController::cargarDatos()[0];
$pagos = FamiliarController::cargarPagos();
$est = FamiliarController::cargarEstadisticas()[0];
$eva = FamiliarController::cargarEvaluaciones();
$anios = FamiliarController::obtenerAnios();
$anios2 = array(0=>[2025], 1=>[2024], 2=>[2023], 3 => [2022], 4 => [2021], 5 => [2020], 6 => [2019]);
$asuntos = FamiliarController::obtenerAsuntos();
$tipos = FamiliarController::obtenerTipos();
$partidos = FamiliarController::obtenerPartidos();
$informes = EntrenamientosModel::cargarInformesByEntrenador($data[14], "");
?>
<!DOCTYPE html>
<html lang="es">

<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bienvenido - <?= CLIENT_NAME ?></title>
    <link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= WWW ?>img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= WWW ?>img/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?= HOST ?>site.webmanifest">
    <!-- CSS -->
    <link rel="stylesheet" href="<?= LIB ?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <link rel="stylesheet" href="<?= WWW ?>css/main.css<?= STYLE_VERSION ?>">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="./"><?= CLIENT_NAME ?></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item <?= Main::isActive('inicio') ?> <?= Main::isActive('familiar') ?>">
                    <a class="nav-link" href="./">Inicio</a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= HOST . 'logout/' ?>">Cerrar sesión</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container pt-5 pb-5">
        <div class="row">
            <div class="col-xs-12 col-md-3"></div>
            <div class="col-xs-12 col-md-6">
                <h4>Ficha de jugador</h4>
            </div>
        </div>

        <div class="row mb-4 mt-2 pt-2">
            <div class="col-xs-12 col-md-3"></div>
            <div class="col-xs-12 col-md-3 mb-2">
                <img id="img-player" src="<?= HOST . $data[2] ?>">
            </div>
            <div class="col-xs-12 col-md-3 mb-2">
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th>Nombres</th>
                            <td>&nbsp;</td>
                            <td><?= $data[0] ?></td>
                        </tr>
                        <tr>
                            <th>Apellidos</th>
                            <td>&nbsp;</td>
                            <td><?= $data[1] ?></td>
                        </tr>
                        <tr>
                            <th>Categoría</th>
                            <td>&nbsp;</td>
                            <td><?= $data[3] ?></td>
                        </tr>
                        <tr>
                            <th>Formador</th>
                            <td>&nbsp;</td>
                            <td><?= explode(" ", $data[6])[0] . " " . explode(" ", $data[7])[0] ?></td>
                        </tr>
                        <tr>
                            <th>Fecha Nac.</th>
                            <td>&nbsp;</td>
                            <td><?= $data[8] ?></td>
                        </tr>
                        <tr>
                            <th>Registro</th>
                            <td>&nbsp;</td>
                            <td><?= $data[4] ?></td>
                        </tr>
                        <tr>
                            <th>Club anterior</th>
                            <td>&nbsp;</td>
                            <td><?= $data[9] ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" href="#tab1" role="tab" data-toggle="tab">Información deportiva</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#tab2" role="tab" data-toggle="tab">Pagos</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#tab3" role="tab" data-toggle="tab">Evaluaciones</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#tab4" role="tab" data-toggle="tab">Asistencia</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#tab5" role="tab" data-toggle="tab">Partidos</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#tab6" role="tab" data-toggle="tab">Entrenamientos</a>
            </li>
        </ul>
        <div class="tab-content pb-5">
            <div role="tabpanel" class="tab-pane fade in active show pt-3" id="tab1">
                <div class="row">
                    <div class="col-xs-12 col-md-3 mb-2">
                        <img id="img-pos" src="<?= HOST ?>www\img\posiciones\<?= $data[12] ?>.png">
                    </div>
                    <div class="col-xs-12 col-md-6 mb-2">
                        <div class="table-responsive">
                            <table style="margin-top: 2px;" class="table table-sm table-hover table-borderless">
                                <tr>
                                    <td>Número de camiseta </td>
                                    <td class="pl-4"><?= $data[13] ?></td>
                                </tr>
                                <tr>
                                    <td>Posición </td>
                                    <td class="pl-4"><?= $data[11] ?> (<?= $data[12] ?>)</td>
                                </tr>
                                <tr>
                                    <td>Perfil </td>
                                    <td class="pl-4"><?= $data[10] ?></td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-user-check"></i> Convocado </td>
                                    <td class="pl-4"><?= $est[0] ?></td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-user"></i> Titular </td>
                                    <td class="pl-4"><?= $est[1] ?></td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-user" style="color: gray;"></i> Suplente </td>
                                    <td class="pl-4"><?= $est[2] ?></td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-stopwatch"></i> Minutos </td>
                                    <td class="pl-4"><?= $est[3] ?>min.</td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-futbol"></i> Goles </td>
                                    <td class="pl-4"><?= $est[4] ?></td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-file" style="color: #ffe000;"></i> Tarj. Amarillas </td>
                                    <td class="pl-4"><?= $est[5] ?></td>
                                </tr>
                                <tr>
                                    <td><i class="fas fa-file" style="color: red;"></i> Tarj. Rojas </td>
                                    <td class="pl-4"><?= $est[6] ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div role="tabpanel" class="tab-pane fade" id="tab2">
                <div class="table table-responsive">
                    <table class="table table-sm table-hover table-bordered">
                        <?php
                        if (count($anios) > 0) {
                            foreach ($anios as $anio) {
                                echo "<thead class='bg-dark'>
                                <tr>
                                    <th colspan='13' class='text-center'>$anio[0]</th>
                                    </tr>
                                ";
                                echo '
                                    <tr>
                                        <th>Asunto</th>
                                        <th>Enero</th>
                                        <th>Febrero</th>
                                        <th>Marzo</th>
                                        <th>Abril</th>
                                        <th>Mayo</th>
                                        <th>Junio</th>
                                        <th>Julio</th>
                                        <th>Agosto</th>
                                        <th>Septiembre</th>
                                        <th>Octubre</th>
                                        <th>Noviembre</th>
                                        <th>Diciembre</th>
                                    </tr>
                                    </thead>
                                ';
                                echo "<tbody>";
                                if (count($asuntos) > 0) {
                                    foreach ($asuntos as $asu) {
                                        echo '<tr>';
                                        echo "<td>$asu[1]</td>";
                                        for ($i = 1; $i <= 12; $i++) {
                                            $tmp = FamiliarController::obtenerPago($asu[0], $i, $anio[0])[0];
                                            $tmp = ($tmp[0] != "") ? "$" . number_format($tmp[0]) : "";
                                            echo "<td>$tmp</td>";
                                        }
                                        echo '</tr>';
                                    }
                                }
                                echo "</tbody>";
                            }
                        }
                        ?>
                    </table>
                </div>
            </div>
            <div role="tabpanel" class="tab-pane fade" id="tab3">
                <div class="table table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class='bg-dark'>
                            <tr>
                                <th>Trimestre</th>
                                <th>Fecha</th>
                                <th>Modulo</th>
                                <th>Sede</th>
                                <th>Puesto académico</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (count($eva) > 0) {
                                foreach ($eva as $item) {
                                    echo "<tr>";
                                    echo "<td class='num-rom'>" . $item[1] . "</td>";
                                    echo "<td>" . $item[2] . "</td>";
                                    echo "<td>" . $item[3] . "</td>";
                                    echo "<td>" . $item[4] . "</td>";
                                    echo "<td>" . $item[5] . "</td>";
                                    echo '<td><a href="' . HOST . 'evaluacion/' . $item[0] . '/">Ver evaluación</a></td>';
                                    echo "</tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div role="tabpanel" class="tab-pane fade" id="tab4">
                <div class="table table-responsive">
                    <table class="table table-sm table-hover table-bordered">
                        <?php
                        if (count($anios2) > 0) {
                            foreach ($anios2 as $anio) {
                                echo "<thead class='bg-dark'>
                                <tr>
                                    <th colspan='13' class='text-center'>$anio[0]</th>
                                    </tr>
                                ";
                                echo '
                                    <tr>
                                        <th>Tipo</th>
                                        <th>Enero</th>
                                        <th>Febrero</th>
                                        <th>Marzo</th>
                                        <th>Abril</th>
                                        <th>Mayo</th>
                                        <th>Junio</th>
                                        <th>Julio</th>
                                        <th>Agosto</th>
                                        <th>Septiembre</th>
                                        <th>Octubre</th>
                                        <th>Noviembre</th>
                                        <th>Diciembre</th>
                                    </tr>
                                    </thead>
                                ';
                                echo "<tbody>";
                                if (count($tipos) > 0) {
                                    foreach ($tipos as $tip) {
                                        echo '<tr>';
                                        echo "<td>$tip[1]</td>";
                                        for ($i = 1; $i <= 12; $i++) {
                                            $tmp = FamiliarController::obtenerAsistencia($tip[0], $i, $anio[0])[0];
                                            $tmp = ($tmp[0] != "0") ? $tmp[0] : "";
                                            echo "<td>$tmp</td>";
                                        }
                                        echo '</tr>';
                                    }
                                }
                                echo "</tbody>";
                            }
                        }
                        ?>
                    </table>
                </div>
            </div>
            <div role="tabpanel" class="tab-pane fade" id="tab5">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="bg-dark">
                            <tr>
                                <th>Fecha</th>
                                <th>VS</th>
                                <th>Marcador</th>
                                <th>Goles</th>
                                <th>T. Amarillas</th>
                                <th>T. Rojas</th>
                                <th>Min.</th>
                                <th>Observaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if (count($partidos) > 0) {
                                    foreach ($partidos as $item) {
                                        echo "<tr>";
                                        echo "<td>" . $item[0] . "</td>";
                                        echo "<td>" . $item[1] . "</td>";
                                        echo "<td>" . $item[2] . " - " . $item[3]. "</td>";
                                        echo "<td>" . $item[4] . "</td>";
                                        echo "<td>" . $item[5] . "</td>";
                                        echo "<td>" . $item[6] . "</td>";
                                        echo "<td>" . $item[7] . "</td>";
                                        echo "<td>" . $item[8] . "</td>";
                                        echo "</tr>";
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div role="tabpanel" class="tab-pane fade" id="tab6">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="bg-dark">
                            <tr>
                                <th>ID</th>
                                <th>Categoria</th>
                                <th>Semana</th>
                                <th>Fecha</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if (count($informes) > 0) {
                                    foreach ($informes as $item) {
                                        echo "<tr>";
                                        echo "<td>" . $item[0] . "</td>";
                                        echo "<td>" . $item[1] . "</td>";
                                        echo "<td>" . $item[6] . "</td>";
                                        echo "<td>" . $item[5] . "</td>";
                                        echo "<td><a href='https://futbolcloud.zizufc.com/informes-entrenamientos/" . $item[0] . "'>Ver informe</a></td>";
                                        echo "</tr>";
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="<?= LIB ?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?= LIB ?>bootstrap/js/bootstrap.min.js"></script>
</body>

</html>