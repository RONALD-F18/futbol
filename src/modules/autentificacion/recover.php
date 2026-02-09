<?php
$token = (isset($_GET['token'])) ? $_GET['token'] : null;

$user = "";
$ok = false;
$send = false;
$error = array(
  "existe" => false,
  "descripcion" => "",
);
if (isset($_SESSION['recover-msg'])) {
  if ($_SESSION['recover-msg'] == 1) {
    $error['existe'] = true;
    $error['descripcion'] = "Identificación vacia";
  } else if ($_SESSION['recover-msg'] == 2) {
    $error['existe'] = true;
    $error['descripcion'] = "Su identificación no pudo ser encontrada en el sistema.";
    $user = $_SESSION['recover-user'];
  } else if ($_SESSION['recover-msg'] == 3) {
    $error['existe'] = true;
    $error['descripcion'] = "Se han enviado las instrucciones de recuperación de contraseña a su dirección correo electronico.";
    $user = $_SESSION['recover-user'];
    $send = true;
  } else if ($_SESSION['recover-msg'] == 4) {
    $error['existe'] = true;
    $error['descripcion'] = "Hubo un error.";
    $user = $_SESSION['recover-user'];
  } else if ($_SESSION['recover-msg'] == 5) {
    $error['existe'] = true;
    $error['descripcion'] = "Su contraseña de ha cambiado exitosamente, por favor inicie sesión.";
    $token = "ok";
    $user = null;
    $ok = true;
  }
  unset($_SESSION['recover-msg']);
}
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Recuperar contraseña - <?= CLIENT_NAME ?></title>
  <meta property="og:description" content="<?= APP_NAME ?> - Software para academias, escuelas y clubes deportivos" />
  <link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= WWW ?>img/favicon/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="<?= WWW ?>img/favicon/favicon-16x16.png">
  <link rel="manifest" href="<?= HOST ?>site.webmanifest">
  <!-- CSS -->
  <link rel="stylesheet" href="<?= LIB ?>bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= LIB ?>fontawesome/css/all.css">
  <link rel="stylesheet" href="<?= WWW ?>css/main.css">
  <link rel="stylesheet" href="<?= WWW ?>css/login.css">
</head>

<body class="text-center">

  <?php if ($token == null) : ?>
  <form class="form-signin" action="" method="post">
    <h1><img class="img-fluid logo" src="<?= CLIENT_LOGO ?>" alt="Logo <?=CLIENT_NAME?>"></h1>
    <h1 class="h3 mb-3 font-weight-normal">Recuperar contraseña</h1>
    <?php if ($send == false) : ?>
    <p class="gris">Para recuperar tu contraseña escribe tu identificación (Solo para funcionarios)</p>
    <input type="text" name="inputUser" class="form-control mb-10" placeholder="Identificación" value="<?= $user ?>" maxlength="250" required>
    <?php endif ?>
    <?php if ($error['existe'] == true) : ?>
    <div class="alert alert-warning" role="alert">
      <?= $error['descripcion'] ?>
    </div>
    <?php endif ?>
    <?php if ($send == false) : ?>
    <button class="btn btn-lg btn-primary btn-block" type="submit" name="submit">Recuperar</button>
    <?php endif ?>
    <p class="mt-3"><a href="<?= HOST . 'login/' ?>">Volver al inicio de sesión</a></p>
    <a href="https://www.tecnovec.com/futbolcloud/" target="_blank" class="text-decoration-none">
      <p class="mt-2 mb-0 text-muted"><?= APP_NAME ?></p>
    </a>
    <p class="mt-0 mb-3 text-muted">Versión <?= APP_VERSION ?> &copy; 2019</p>
  </form>
  <?php endif ?>

  <?php if ($token != null) : ?>

  <?php
    require_once "src/app/conexion.php";
    require_once MOD . "autentificacion/authController.php";
    require_once MOD . "autentificacion/authModel.php";
    //Check token in personal
    $id = AuthController::checkToken($token);
    if ($id != "error") {
      $_SESSION['recover-id'] = $id;
    }
    ?>

  <form class="form-signin" action="" method="post">
    <h1><img class="img-fluid logo" src="<?= CLIENT_LOGO ?>" alt="Logo <?=CLIENT_NAME?>"></h1>
    <h1 class="h3 mb-3 font-weight-normal">Recuperar contraseña</h1>
    <?php if ($id != "error") : ?>
    <p class="gris">Por favor asigna una nueva contraseña</p>
    <input type="password" name="inputPass" class="form-control mb-10" placeholder="Contraseña" value="" minlength="6" required>

    <button class="btn btn-lg btn-primary btn-block" type="submit" name="submit">Cambiar contraseña</button>
    <?php endif ?>

    <?php if ($id == "error" && $ok == false) : ?>
    <div class="alert alert-danger">
      Este enlace es invalido o ha caducado.
    </div>
    <?php endif ?>

    <?php if ($ok) : ?>
    <div class="alert alert-success">
      Su contraseña de ha cambiado exitosamente, por favor inicie sesión nuevamente.
    </div>
    <?php endif ?>

    <p class="mt-3"><a href="<?= HOST . 'login/' ?>">Volver al inicio de sesión</a></p>
    <a href="https://www.tecnovec.com/futbolcloud/" target="_blank" class="text-decoration-none">
      <p class="mt-2 mb-0 text-muted"><?= APP_NAME ?></p>
    </a>
    <p class="mt-0 mb-3 text-muted">Versión <?= APP_VERSION ?> &copy; 2019</p>
  </form>

  <?php endif ?>

  <?php if (isset($_POST['submit'])) include PHP . "recover.php"; ?>

</body>

</html>