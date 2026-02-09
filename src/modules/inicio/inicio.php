<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Bienvenido - <?= CLIENT_NAME ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= WWW ?>img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= WWW ?>img/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?= HOST ?>site.webmanifest">
    <meta name="theme-color" content="<?= CLIENT_THEMECOLOR ?>">
    <!-- CSS -->
    <link rel="stylesheet" href="<?= LIB ?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <link rel="stylesheet" href="<?= WWW ?>css/main.css">
    <link rel="stylesheet" href="<?= WWW ?>css/inicio.css">
</head>

<body>
    <?php include APP . "navbar.php"; ?>

    <div class="container pb-4">
        <div class="jumbotron bg-white pl-0 pr-0">
            <h1 class="display-4">Bienvenido</h1>
            <p class="lead"><?= $_SESSION['user_name'][3] . " " . $_SESSION['user_name'][4] ?></p>
            <hr class="my-1">
            <p class="gris"><i><?= CLIENT_NAME ?> - <?= CLIENT_ESLOGAN ?></i></p>
        </div>

        <div class="row">
            <div class="col-xs-12 col-sm-4 columna">
                <h5>Accesos rápidos</h5>
                <ul>
                    <?php
                    switch ($_SESSION['user_rol']) {
                        case 1:
                            include "inc/admin.php";
                            break;
                        case 2:
                            include "inc/entrenador.php";
                            break;
                        case 4:
                            include "inc/coordinador.php";
                            break;
                        default:
                            break;
                    }
                    ?>
                </ul>
            </div>
            <div class="col-xs-12 col-sm-4 columna">
                <h5>Más información</h5>
                <ul>
                    <li><a href="mailto:contacto@tecnovec.com?subject=Fútbol Cloud - Soporte técnico">Obtener soporte técnico</a></li>
                    <li><a href="mailto:contacto@tecnovec.com?subject=Fútbol Cloud - Comentarios">Enviar comentarios</a></li>
                    <li><a href="https://www.tecnovec.com" target="_blank">Visitar nuestro sitio web</a></li>
                </ul>
            </div>
            <div class="col-xs-12 col-sm-4 columna">
                <h5>Acerca de</h5>
                <ul class="mt-2">
                    <li><a href="https://www.tecnovec.com/futbolcloud/" target="_blank" class="text-decoration-none">
                            <p class="mt-2 mb-0 text-dark"><?= APP_NAME ?></p>
                        </a></li>
                    <li>Versión <?= APP_VERSION ?></li>
                    <li><a href="https://www.tecnovec.com" target="_blank" class="text-decoration-none"><span class="mt-2 mb-0 text-dark">Tecnovec SAS</span></a> &copy; <?= APP_YEAR ?> </li>
                </ul>
            </div>
        </div>

    </div>

    <!-- JavaScript -->
    <script src="<?= LIB ?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?= LIB ?>bootstrap/js/bootstrap.min.js"></script>
    <script src="<?= WWW ?>js/main.js"></script>
</body>

</html>