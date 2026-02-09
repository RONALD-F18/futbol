<?php
require_once "src/app/conexion.php";
require_once MOD . "familiar/familiarModel.php";
require_once MOD . "familiar/familiarController.php";
$uri = $this->verificarUri("$_SERVER[REQUEST_URI]");
if (isset($uri[1])) {
    $eva = FamiliarController::cargarEvaluacion($uri[1])[0];
    $test = FamiliarController::cargarTestByEvaluacion($eva[40]);
} else {
    header('location: ' . HOST);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Informe de evaluación - <?= CLIENT_NAME ?></title>
    <link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= WWW ?>img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= WWW ?>img/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?= HOST ?>site.webmanifest">
    <!-- CSS -->
    <link rel="stylesheet" href="<?= LIB ?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <link rel="stylesheet" href="<?= WWW ?>css/main.css<?= STYLE_VERSION ?>">
    <style>
        .table>tbody>tr>td {
            white-space: normal !important;
        }

        .table>thead>tr>th {
            color: white;
            border: none;
            padding: 0;
        }

        .table>thead>tr {
            font-size: 0px;
            line-height: 0px;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="./"><?= CLIENT_NAME ?></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>


        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= HOST ?>">Inicio</a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= HOST . 'logout/' ?>">Cerrar sesión</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container pt-5">
        <h2 class="text-center pb-3">INFORME DE EVALUACIÓN</h2>
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th>xxxxxxxxxxxxxxxxxxxx</th>
                        <th></th>
                        <th></th>
                        <th>xxxxxxxxxxxxxxxxxxxx</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th colspan="1">DEPORTISTA</th>
                        <td colspan="3"><?= $eva[0] . " " . $eva[1] ?></td>
                        <th colspan="1">FECHA DE NACIMIENTO</th>
                        <td colspan="2"><?= $eva[2] ?></td>
                    </tr>
                    <tr>
                        <th colspan="1">FORMADOR</th>
                        <td colspan="3"><?= $eva[3] . " " . $eva[4] ?></td>
                        <th colspan="1">MÓDULO</th>
                        <td colspan="2"><?= $eva[5] ?></td>
                    </tr>
                    <tr>
                        <th colspan="1">FECHA</th>
                        <td colspan="3"><?= $eva[6] ?></td>
                        <th colspan="1">SEDE</th>
                        <td colspan="2"><?= $eva[7] ?></td>
                    </tr>
                    <tr>
                        <th colspan="1">OBJETIVO<br>FORMATIVO DEL<br>TRIMESTRE</th>
                        <td colspan="6"><?= $eva[8] ?></td>
                    </tr>
                    <tr>
                        <th colspan="4">I. EVALUACIÓN FORMATIVA ESPECIFICA</th>
                        <th colspan="3">II. EVALUACIÓN FISIOTERAPIA</th>
                    </tr>
                    <tr>
                        <th>COMPONENTE</th>
                        <th>INDICADOR</th>
                        <th>DESEMPEÑO</th>
                        <th>RECOMENDACIÓN</th>
                        <th>ITEM</th>
                        <th>REGISTRO</th>
                        <th>DESCRIPCIÓN</th>
                    </tr>
                    <tr>
                        <th>COGNITIVO</th>
                        <td><?= FamiliarController::convertirIndicador($eva[9]) ?></td>
                        <td><?= FamiliarController::convertirDesempenio($eva[10]) ?></td>
                        <td class="w-80 br-line"><?= $eva[11] ?></td>
                        <th>TALLA</th>
                        <td><?= $eva[27] ?></td>
                        <td><?= $eva[28] ?></td>
                    </tr>
                    <tr>
                        <th>CONDICIONAL</th>
                        <td><?= FamiliarController::convertirIndicador($eva[12]) ?></td>
                        <td><?= FamiliarController::convertirDesempenio($eva[13]) ?></td>
                        <td class="w-80 br-line"><?= $eva[14] ?></td>
                        <th>PESO</th>
                        <td><?= $eva[29] ?></td>
                        <td class="w-80 br-line"><?= $eva[30] ?></td>
                    </tr>
                    <tr>
                        <th>COORDINATIVO</th>
                        <td class="w-80 br-line"><?= FamiliarController::convertirIndicador($eva[15]) ?></td>
                        <td><?= FamiliarController::convertirDesempenio($eva[16]) ?></td>
                        <td class="w-80 br-line"><?= $eva[17] ?></td>
                        <th>IMC</th>
                        <td><?= $eva[31] ?></td>
                        <td class="w-80 br-line"><?= $eva[32] ?></td>
                    </tr>
                    <tr>
                        <th>EMOCIONAL</th>
                        <td class="w-80 br-line"><?= FamiliarController::convertirIndicador($eva[18]) ?></td>
                        <td><?= FamiliarController::convertirDesempenio($eva[19]) ?></td>
                        <td class="w-80 br-line"><?= $eva[20] ?></td>
                        <th>TEST DE FLEXIBILIDAD</th>
                        <td class="w-80 br-line"><?= $eva[33] ?></td>
                        <td class="w-80 br-line"><?= $eva[34] ?></td>
                    </tr>
                    <tr>
                        <th>SOCIO AFECTIVO</th>
                        <td><?= FamiliarController::convertirIndicador($eva[21]) ?></td>
                        <td><?= FamiliarController::convertirDesempenio($eva[22]) ?></td>
                        <td class="w-80 br-line"><?= $eva[23] ?></td>
                        <th></th>
                        <th rowspan="2">RECOMENDACIÓN</th>
                        <td rowspan="2" class="w-80 br-line"><?= $eva[35] ?></td>
                    </tr>
                    <tr>
                        <th>COMPLEMENTARIO</th>
                        <td><?= FamiliarController::convertirIndicador($eva[24]) ?></td>
                        <td><?= FamiliarController::convertirDesempenio($eva[25]) ?></td>
                        <td><?= $eva[26] ?></td>
                        <th></th>
                    </tr>
                    <tr>
                        <td colspan="7"><b>PUESTO ACADÉMICO</b>&nbsp;<?= $eva[37] ?></td>
                    </tr>
                    <tr>
                        <td colspan="7"><b>OBSERVACIONES</b><br><?= $eva[36] ?></td>
                    </tr>
                    <tr>
                        <td colspan="7">
                            <b>TEST</b><br>
                            <?php
                            foreach ($test as $item) {
                                echo "<a href='" . HOST . "test/" . $item[0] . "'>Test (" . $item[1] . ")</a>";
                            }
                            ?>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <div class="text-center pt-3 pb-5 no-print">
            <a href="<?= HOST ?>">Volver al inicio</a>
            &nbsp;
            <!--<a href="#" onclick="print()">Imprimir</a>-->
        </div>
    </div>


    <!-- JavaScript -->
    <script src="<?= LIB ?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?= LIB ?>bootstrap/js/bootstrap.min.js"></script>
</body>

</html>