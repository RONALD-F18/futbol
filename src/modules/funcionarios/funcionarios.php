<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Funcionarios -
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
		<h3>Funcionarios</h3>
		<p>Funcionarios administrativos y deportivos</p>
		<!-- Toolbar -->
		<div class="toolbar bg-light">
			<div class="btn-group" style="width: 100%" role="group" aria-label="Basic example">
				<button type="button" class="btn btn-light" tooltip="tooltip" data-toggle="modal" data-target="#nuevoFuncionarioModal"
				 data-placement="top" title="Nuevo" @click="resetForm(1)"><i class="fas fa-plus"></i></button>
				<select class="toolbar-select bg-light" v-if="filter" v-model="search">
					<option value="" disabled>Área</option>
					<option v-for="item in listas" v-bind:value="item[1]">{{item[1]}}</option>
				</select>
				<button type="button" class="btn" v-bind:class="{ 'btn-light btn-ml': filter==false, 'btn-dark': filter }" tooltip="tooltip"
				 data-toggle="modal" data-placement="top" title="Filtrar" @click="changeFilter()"><span class="fa" v-bind:class="{ 'fa-filter': filter==false, 'fa-times': filter }"></span></button>
				<div class="toolbar-info">{{funcionarios.length}} {{toolbarInfo}}</div>
			</div>
		</div>
		<!-- Tabla -->
		<div class="table-responsive">
			<table class="table table-sm table-hover">
				<thead>
					<tr>
						<th scope="col">Documento</th>
						<th scope="col" style="min-width: 130px">Nombres</th>
						<th scope="col" style="min-width: 160px">Apellidos</th>
						<th scope="col">Celular</th>
						<th scope="col" style="min-width: 180px">Correo electrónico</th>
						<th scope="col" style="min-width: 180px">Cargo</th>
						<th scope="col">Área</th>
						<th class="col-btn"></th>
						<th class="col-btn"></th>
					</tr>
				</thead>
				<tbody>
					<tr v-for="item in funcionarios">
						<td>{{item.doc}}</td>
						<td>{{item.nom}}</td>
						<td>{{item.ape}}</td>
						<td><a v-bind:href="'tel:' + item.cel">{{item.cel}}</a></td>
						<td><a v-bind:href="'mailto:' + item.ema">{{item.ema}}</a></td>
						<td>{{item.car}}</td>
						<td>{{item.are}}</td>
						<td><button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editarFuncionarioModal" @click="buscarFuncionario(item.id)"><span
								 class="fa fa-edit"></span></button></td>
						<td><button class="btn btn-danger btn-sm" @click="eliminarFuncionario(item.id, item.usu, item.fot)"><span class="fa fa-trash"></span></button></td>
					</tr>
				</tbody>
			</table>
		</div>

		<!-- Modal -->
		<?php include "inc/nuevoFuncionarioModal.php";?>
		<?php include "inc/editarFuncionarioModal.php";?>
		
	</div>

	<!-- JavaScript -->
	<script src="<?=LIB?>jquery/jquery-3.3.1.min.js"></script>
	<script src="<?=LIB?>bootstrap/js/bootstrap.min.js"></script>
	<script src="<?=WWW?>js/main.js"></script>
	<script src="<?=WWW?>js/funcionarios.js<?=SCRIPT_VERSION?>"></script>
</body>

</html>