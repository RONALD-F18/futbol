<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Mi perfil -
        <?=CLIENT_NAME?>
    </title>
    <meta name="theme-color" content="<?=CLIENT_THEMECOLOR?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">  	<link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="<?= WWW ?>img/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="<?= WWW ?>img/favicon/favicon-16x16.png">
	<link rel="manifest" href="<?= HOST ?>site.webmanifest">
    <!-- CSS -->
    <link rel="stylesheet" href="<?=LIB?>bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <link rel="stylesheet" href="<?=WWW?>css/main.css">
    <script src="<?=LIB?>vue/vue.min.js"></script>
</head>

<body>
    <?php include APP . "navbar.php";?>


    <div id="app" class="container pt-3">

        <h3>Mi perfil</h3>
        <div>
        <span class="fas fa-user mt-4 gris mb-2" style="font-size: 110px;"></span>
        <p class="mb-5"><b><?=$_SESSION['user_name'][3] . " " . $_SESSION['user_name'][4]?></b> <br> <span class="gris">{{f1_rol}}</span></p>
        </div>
        

        <form id="form" @submit="actualizarUsuario" autocomplete="off">
            <div class="row mb-4">
                <div class="form-group col-xs-12 col-sm-6">
                    <label>Nombres *</label>
                    <input type="text" class="form-control" v-model="f1_nom" autocomplete="off" disabled>
                </div>
                <div class="form-group col-xs-12 col-sm-6">
                    <label>Apellidos *</label>
                    <input type="text" class="form-control" v-model="f1_ape" autocomplete="off" disabled>
                </div>
                <div class="form-group col-xs-12 col-sm-6">
                    <label>Correo electrónico *</label>
                    <input type="mail" class="form-control" v-model="f1_ema" autocomplete="off" required>
                </div>
                <div class="form-group col-xs-12 col-sm-6">
                    <label>Contraseña actual *</label>
                    <input id="pw1" type="password" class="form-control" autocomplete="off" minlength="6" v-model="f1_pw1" required>
                </div>
                <div class="form-group col-xs-12 col-sm-6">
                    <label>Contraseña nueva <small>(Solo si deseas asignar una nueva)</small></label>
                    <input id="pw2" type="password" class="form-control" autocomplete="off" minlength="6" v-model="f1_pw2">
                </div>
            </div>

            <button type="submit" name="submit" class="btn btn-primary mb-4 mt-2">Actualizar información</button>
        </form>
    </div>

    <!-- JavaScript -->
    <script src="<?=LIB?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?=LIB?>bootstrap/js/bootstrap.min.js"></script>
    <script src="<?=WWW?>js/main.js"></script>
    <script src="<?=WWW?>js/perfil.js"></script>
</body>

</html>