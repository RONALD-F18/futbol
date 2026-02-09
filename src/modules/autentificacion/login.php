<?php
$error = array(
	"existe" => false,
	"descripcion" => ""
);
$email = "";
$focus = true;
if (isset($_SESSION['login-error'])) {
	if ($_SESSION['login-error'] == 1) {
		$error['existe'] = true;
		$error['descripcion'] = "Datos vacios";
	} else if ($_SESSION['login-error'] == 2) {
		$email = $_SESSION['login-email'];
		$error['existe'] = true;
		$error['descripcion'] = "Su identificación o contraseña son incorrectos";
		$focus = false;
	}
	unset($_SESSION['login-error']);
	unset($_SESSION['login-email']);
}
?>
<!doctype html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="<?= WWW ?>img/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="<?= WWW ?>img/favicon/favicon-16x16.png">
	<link rel="manifest" href="<?= HOST ?>site.webmanifest">
	<title>Iniciar sesión - <?= CLIENT_NAME ?></title>
	<meta property="og:description" content="<?= APP_NAME ?> - <?= APP_DESCRIPTION ?>" />
	<!-- CSS -->
	<link rel="stylesheet" href="<?= LIB ?>bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
	<link rel="stylesheet" href="<?= WWW ?>css/main.css?v=10">
	<link rel="stylesheet" href="<?= WWW ?>css/login.css?v=10">
</head>

<body class="text-center">

	<form class="form-signin text-white " method="post">
		<h1><img class="img-fluid logo" src="<?= CLIENT_LOGO ?>" alt="Logo <?=CLIENT_NAME?>"></h1>
		<h1 class="h3 mb-3 font-weight-normal">Iniciar sesión</h1>
		<input type="text" name="inputUser" class="form-control" placeholder="Identificación" value="<?= $email ?>" maxlength="250" <?= ($focus) ? 'autofocus' : '' ?> required>
		<input type="password" name="inputPassword" class="form-control" placeholder="Contraseña" minlength="6" <?= (!$focus) ? 'autofocus' : '' ?> autocomplete required>
		<?php if ($error['existe'] == true) : ?>
			<div class="alert alert-warning" role="alert">
				<?= $error['descripcion'] ?>
			</div>
		<?php endif ?><button class="btn btn-lg btn-primary btn-block" type="submit" name="submit">Acceder</button>
		<p class="mt-3"><a href="<?= HOST . 'recover/' ?>">He olvidado mi contraseña</a></p>
		<a href="https://www.tecnovec.com/futbolcloud/" target="_blank" class="text-decoration-none">
			<p class="mt-2 mb-0 text-muted"><?= APP_NAME ?></p>
		</a>
		<p class="mt-0 mb-3 text-muted">Versión <?= APP_VERSION ?> &copy; 2019</p>
	</form>

	<?php if (isset($_POST['submit'])) include PHP . "auth.php"; ?>

</body>

</html>