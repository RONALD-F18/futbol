<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Informes - <?=CLIENT_NAME?></title>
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
    <div id="app" class="container pt-2">
		<h3>Informe de egresos</h3>
        <p>Informe mensual de egresos.</p>
        <div class="toolbar bg-light">
            <div class="btn-group" style="width: 100%" role="group">
                <select class="toolbar-select-btn bg-light" @change="cargarInforme" v-model="mes">
                    <option value="">-- Mes -- </option>
                    <option v-for="item in list_meses" v-bind:value="item.id">{{item.nom}}</option>
                </select>
                <select class="toolbar-select-btn bg-light" @change="cargarInforme" v-model="año">
                    <option value="">-- Año -- </option>
                    <option v-for="item in list_años" v-bind:value="item.id">{{item.nom}}</option> 
                </select>
                <select class="toolbar-select-btn bg-light" @change="cargarInforme" v-model="sed">
                    <option value="">-- Sede -- </option>
                    <option v-for="item in list_sedes" v-bind:value="item.id">{{item.nom}}</option> 
                </select>
                <div class="toolbar-info">{{tab_resultados.length}} resultados</div>
            </div>
        </div>
        <table class="table  table-sm table-hover">
            <thead>
                <tr>
                    <th>Tipo de detalle</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="item in tab_resultados">
                    <td>{{item.nombre}}</td>
                    <td>${{price(item.valor)}}</td>
                <tr>
            </tbody>
        </table>
    </div>

    <!-- JavaScript -->
    <script src="<?=LIB?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?=LIB?>bootstrap/js/bootstrap.min.js"></script>
    <script src="<?=WWW?>js/main.js"></script>
    <script src="<?=WWW?>js/inf-egresos.js<?=SCRIPT_VERSION?>"></script>
</body>
</html>