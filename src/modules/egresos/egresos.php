<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Egresos -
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
		<h3>Egresos</h3>
		<p>Gestión de egresos</p>
		<!-- Toolbar -->
		<div class="toolbar bg-light">
			<div class="btn-group" style="width: 100%" role="group" aria-label="Basic example">
				<button type="button" class="btn btn-light" tooltip="tooltip" data-toggle="modal" data-target="#nuevoEgresoModal"
				 data-placement="top" title="Nuevo" @click="resetForm(1)"><i class="fas fa-plus"></i></button>
				 <select class="toolbar-select-btn bg-light" @change="cargarEgresos" v-model="mes">
                    <option value="">-- Mes -- </option>
                    <option v-for="item in list_meses" v-bind:value="item.id">{{item.nom}}</option>
                </select>
                <select class="toolbar-select-btn bg-light" @change="cargarEgresos" v-model="año">
                    <option value="">-- Año -- </option>
                    <option v-for="item in list_años" v-bind:value="item.id">{{item.nom}}</option> 
                </select>
                <select class="toolbar-select-btn bg-light" @change="cargarEgresos" v-model="sed">
                    <option value="">-- Sede -- </option>
                    <option v-for="item in sedes_global" v-bind:value="item.id">{{item.nom}}</option> 
                </select>
				 <div class="toolbar-info">{{egresos.length}} {{toolbarInfo}}</div>
			</div>
		</div>
		<!-- Tabla -->
		<div class="table-responsive">
			<table class="table table-sm table-hover">
				<thead>
					<tr>
						<!-- <th scope="col">#</th> -->
						<th scope="col">Fecha</th>
						<th scope="col">Tipo</th>
						<th scope="col">Recibo</th>
						<th scope="col">Descripción</th>
						<th scope="col">Cuenta</th>
						<th scope="col">Gasto</th>
						<th class="col-btn"></th>
						<th class="col-btn"></th>
					</tr>
				</thead>
				<tbody>
					<tr v-for="item in egresos">
						<td>{{item.fec}}</td>
						<td>{{item.tip}}</td>
						<td>{{item.rec}}</td>
						<td>{{item.des}}</td>
						<td>{{item.cue}}</td>
						<td>{{item.gas}}</td>
						<td><button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editarEgresoModal" @click="buscarEgreso(item.id)"><span
								 class="fa fa-edit"></span></button></td>
						<td><button class="btn btn-danger btn-sm" @click="eliminarEgreso(item.id)"><span class="fa fa-trash"></span></button></td>
					</tr>
				</tbody>
			</table>
		</div>

		<!-- Modal -->
		<?php include "inc/nuevoEgresoModal.php";?>
		<?php include "inc/editarEgresoModal.php";?>
		
	</div>

	<!-- JavaScript -->
	<script src="<?=LIB?>jquery/jquery-3.3.1.min.js"></script>
	<script src="<?=LIB?>bootstrap/js/bootstrap.min.js"></script>
	<script src="<?=WWW?>js/main.js"></script>
	<script src="<?=WWW?>js/egresos.js<?=SCRIPT_VERSION?>"></script>
</body>

</html>