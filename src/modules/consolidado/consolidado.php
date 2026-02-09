<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Consolidado - <?=CLIENT_NAME?></title>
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
		<h3>Consolidado</h3>
        <p>Consolidad de ingresos y egresos.</p>
        <div class="info-bar bg-dark text-light">
			<div class="btn-group" style="width: 100%" role="group">
				<span>Total Ingresos ${{price(total_ingresos)}}</span>
				<span>Total Egresos  ${{price(total_egresos)}}</span>
				<span>Saldo ${{price(saldo)}}</span>
			</div>
		</div>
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
                <input type="text" ref="search" class="search" placeholder="Buscar por cuenta... " v-on:keyup.enter="submitSearch()" v-model.trim="q">

                <div class="toolbar-info">{{tab_resultados.length}} resultados</div>
            </div>
        </div>
        <table class="table  table-sm table-hover">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Origen</th>
                    <th>Tipo</th>
                    <th>Recibo</th>
                    <th>Descripción</th>
                    <th>Cuenta</th>
                    <th>Ingreso</th>
                    <th>Gasto</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="item in resumen">
                    <td>{{item.fecha}}</td>
                    <td>{{item.origen}}</td>
                    <td>{{item.tipo}}</td>
                    <td>{{item.recibo}}</td>
                    <td>{{item.descripcion}}</td>
                    <td>{{item.cuenta}}</td>
                    <td>{{price(item.ingreso)}}</td>
                    <td>{{price(item.gasto)}}</td>
                <tr>
            </tbody>
        </table>
    </div>

    <!-- JavaScript -->
    <script src="<?=LIB?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?=LIB?>bootstrap/js/bootstrap.min.js"></script>
    <script src="<?=WWW?>js/main.js"></script>
    <script src="<?=WWW?>js/consolidado.js<?=SCRIPT_VERSION?>"></script>
</body>
</html>