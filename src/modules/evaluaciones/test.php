<?php
require_once "src/app/conexion.php";
require_once MOD . "familiar/familiarModel.php";
require_once MOD . "familiar/familiarController.php";
$uri = $this->verificarUri("$_SERVER[REQUEST_URI]");
if (isset($uri[1])) { 
    $tes = FamiliarController::cargarTest($uri[1])[0];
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
    <title>Test - <?= CLIENT_NAME ?></title>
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
        <h2 class="text-center pb-3">TEST</h2>
        <div class="table-responsive">
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th colspan="2">FECHA DE APLICACIÓN</th>
                        <td colspan="4"><?=$tes[0]?></td>
                    </tr>
                    <tr>
                        <th colspan="2">PAR-Q</th>
                        <td colspan="4"><?=$tes[1]?></td>
                    </tr>
                    <tr>
                        <th colspan="1">NOMBRES</th>
                        <td colspan="5"><?=$tes[2]?></td>
                    </tr>
                    <tr>
                        <th colspan="1">APELLIDOS</th>
                        <td colspan="5"><?=$tes[3]?></td>
                    </tr>
                    <tr>
                        <th colspan="1">FECHA DE NACIMIENTO</th>
                        <td colspan="3"><?=$tes[4]?></td>
                        <th colspan="1">GÉNERO</th>
                        <td colspan="1"><?=$tes[5]?></td>
                    </tr>
                    <tr>
                        <th colspan="1">CATEGORÍA</th>
                        <td colspan="2"><?=$tes[6]?></td>
                        <th colspan="1">FORMADOR</th>
                        <td colspan="2"><?=$tes[7]?> <?=$tes[8]?></td>
                    </tr>
                    <tr>
                        <th>PESO (Kg)</th>
                        <td><?=$tes[9]?></td>
                        <th>EDAD (Años)</th>
                        <td><?=$tes[10]?></td>
                        <th>TALLA (Cm)</th>
                        <td><?=$tes[11]?></td>
                    </tr>
                    <tr>
                        <th>IMC</th>
                        <td><?=$tes[12]?></td>
                        <th>PESO IDEAL</th>
                        <td><?=$tes[13]?></td>
                        <th>CLASIFICACIÓN</th>
                        <td><?=$tes[14]?></td>
                    </tr>
                    <tr>
                        <th rowspan="2">PERIMETRO CINTURA (Cm)</th>
                        <th>TOMA 1</th>
                        <th>TOMA 2</th>
                        <th>MEDIA</th>
                        <th colspan="2" rowspan="2"></th>
                    </tr>
                    <tr>
                        <td><?=$tes[15]?></td>
                        <td><?=$tes[16]?></td>
                        <td><?=$tes[17]?></td>
                    </tr>
                    <tr>
                        <th>F.C.R.</th>
                        <td><?=$tes[18]?></td>
                        <th>F.C.M.</th>
                        <td colspan="3"><?=$tes[19]?></td>
                    </tr>
                    <tr>
                        <th colspan="6" class="text-center">TEST FISICOS DÍA 1</th>
                    </tr>
                    <tr>
                        <th colspan="2" rowspan="2">CAPACIDAD FISICA</th>
                        <th colspan="2" rowspan="2">TEST</th>
                        <th colspan="2">RESULTADOS</th>
                    </tr>
                    <tr>
                        <th>TOMA 1</th>
                        <th>TOMA 2</th>
                    </tr>
                    <tr>
                        <td colspan="2">EQUILIBRIO</td>
                        <td colspan="2">En forma de "T" o balanza</td>
                        <td><?=$tes[20]?> Puntos</td>
                        <td><?=$tes[21]?> Puntos</td>
                    </tr>
                    <tr>
                        <td colspan="2">VELOCIDAD</td>
                        <td colspan="2">Velocidad agilidad 4x10m</td>
                        <td><?=$tes[22]?> Seg.</td>
                        <td><?=$tes[23]?> Seg.</td>
                    </tr>
                    <tr>
                        <td colspan="2">VELOCIDAD</td>
                        <td colspan="2">Velocidad 30 mt. </td>
                        <td><?=$tes[24]?> Seg.</td>
                        <td><?=$tes[25]?> Seg.</td>
                    </tr>
                    <tr>
                        <td colspan="2">AGILIDAD</td>
                        <td colspan="2">Test de illinois</td>
                        <td><?=$tes[26]?> Seg.</td>
                        <td><?=$tes[27]?> Seg.</td>
                    </tr>
                    <tr>
                        <td colspan="2">FUERZA</td>
                        <td colspan="2">Abdominales 30"</td>
                        <td><?=$tes[28]?> </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="2">RESISTENCIA AEROBICA</td>
                        <td colspan="2">Ida y vuelta de 20 m (Legger)</td>
                        <td><?=$tes[29]?> Nivel</td>
                        <td><?=$tes[30]?> Seg.</td>
                    </tr>
                    <tr>
                        <td colspan="2" rowspan="2">RESISTENCIA AEROBICA</td>
                        <td colspan="2" rowspan="2">Test de Ruffier</td>
                        <td>PPM. (P1)<?=$tes[31]?> </td>
                        <td>PPM. (P2)<?=$tes[32]?> </td>
                    </tr>
                    <tr>
                        <td colspan="4">(P0 + P1 + P2 - 200) / 10 = <?=$tes[33]?> </td>
                    </tr>
                    <tr>
                        <th colspan="6" class="text-center">TEST FISICOS DÍA 2</th>
                    </tr>
                    <tr>
                        <td colspan="2">EQUILIBRIO</td>
                        <td colspan="2">Estatico: Flamenco</td>
                        <td><?=$tes[34]?> Intentos</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="2">VELOCIDAD</td>
                        <td colspan="2">10X5 mt.</td>
                        <td><?=$tes[35]?> Seg.</td>
                        <td><?=$tes[36]?> Seg.</td>
                    </tr>
                    <tr>
                        <td colspan="2">FLEXIBILIDAD</td>
                        <td colspan="2">Wells</td>
                        <td><?=$tes[37]?> Cm.</td>
                        <td><?=$tes[38]?> Cm.</td>
                    </tr>
                    <tr>
                        <td colspan="2">FUERZA</td>
                        <td colspan="2">Flex. Brazos 30"</td>
                        <td><?=$tes[39]?> </td>
                        <td><?=$tes[40]?> </td>
                    </tr>
                    <tr>
                        <td colspan="2">FUERZA</td>
                        <td colspan="2">Salto de longitud a pies juntos</td>
                        <td><?=$tes[41]?> Cm.</td>
                        <td><?=$tes[42]?> Cm.</td>
                    </tr>
                    <tr>
                        <td colspan="2" rowspan="4">RESISTENCIA AEROBICA</td>
                        <td colspan="2" rowspan="4">Test de Sprint Bangsbo</td>
                        <td><?=$tes[43]?> Seg.</td>
                        <td><?=$tes[44]?> Seg.</td>
                    </tr>
                    <tr>
                        <td><?=$tes[45]?> Seg.</td>
                        <td><?=$tes[46]?> Seg.</td>
                    </tr>
                    <td><?=$tes[47]?> Seg.</td>
                        <td><?=$tes[48]?> Seg.</td>
                    </tr>
                    <td><?=$tes[49]?> Seg.</td>
                        <td><?=$tes[50]?> Seg.</td>
                    </tr>
                    <tr>
                        <td colspan="2">RESISTENCIA ANAEROBICA</td>
                        <td colspan="2">Test de Burpees</td>
                        <td><?=$tes[51]?> </td>
                        <td><?=$tes[52]?> </td>
                    </tr>
                    <tr>
                        <td colspan="2">RESISTENCIA AEROBICA</td>
                        <td colspan="2">Test de Cooper</td>
                        <td><?=$tes[53]?> mt.</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="text-center pt-3 pb-5 no-print">
            <a href="#" onclick="history.go(-1);">Volver a la evaluación</a>
            &nbsp;
            <!--<a href="#" onclick="print()">Imprimir</a>-->
        </div>
    </div>


    <!-- JavaScript -->
    <script src="<?= LIB ?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?= LIB ?>bootstrap/js/bootstrap.min.js"></script>
</body>

</html>