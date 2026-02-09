<!DOCTYPE html>
<html lang="es">

<head><meta http-equiv="Content-Type" content="text/html; charset=gb18030">
	
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Cobros - <?= CLIENT_NAME ?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= WWW ?>img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= WWW ?>img/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?= HOST ?>site.webmanifest">
	<!-- CSS -->
	<link rel="stylesheet" href="<?= LIB ?>bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
	<link rel="stylesheet" href="<?= WWW ?>css/main.css">
	<script src="<?= LIB ?>vue/vue.min.js"></script>
</head>

<body>
	<?php include APP . "navbar.php" ?>
	<div id="app" class="container pt-3">
		<h3>Gestión de cobros</h3>
		<p>Cree y administre los cobros mensuales a los jugadores de su academia.</p>
		<div class="info-bar bg-dark text-light">
			<div class="btn-group" style="width: 100%" role="group">
				<span>Estimado ${{price(resumen.total)}}</span>
				<span>Total pendiente ${{price(resumen.total_pen)}}</span>
				<span>Total pagado ${{price(resumen.total_pag)}}</span>
				<span>Cobros {{resumen.cobros}}</span>
				<span>Pagados {{resumen.pagados}}</span>
				<span>Pendientes {{resumen.pendientes}}</span>
				<span>Omitidos {{resumen.omitidos}}</span>
			</div>
		</div>
		<div class="toolbar btn-light">
			<div class="btn-group" style="width: 100%" role="group">
				<button type="button" class="btn btn-light" tooltip="tooltip" data-toggle="modal" data-target="#nuevoCobroModal" data-placement="top" title="Agregar nuevo empleado"><i class="fas fa-plus"></i></button>
				<select class="toolbar-select-btn bg-light" v-model="q2" @change="cargarCobros">
					<option v-for="item in list_meses" v-bind:value="item.id">{{item.nom}}</option>
				</select>
				<select class="toolbar-select-btn bg-light" v-model="q1" @change="cargarCobros">
					<option v-for="item in list_años" v-bind:value="item.id">{{item.nom}}</option>
				</select>
				<select class="toolbar-select-btn bg-light" v-model="q3" @change="cargarCobros">
					<option value="">Todos</option>
					<option value="nuevos">Nuevos</option>
				</select>
				<select class="toolbar-select-btn bg-light" v-model="q4" @change="cargarCobros">
					<option value="">Categoria</option>
					<option v-for="item in list_categorias" v-bind:value="item.id">{{item.nom}}</option>
				</select>
				<select class="toolbar-select-btn bg-light" v-model="q5" @change="cargarCobros">
					<option value="">Sede</option>
					<option v-for="item in list_sedes" v-bind:value="item.id">{{item.nom}}</option>
				</select>
				<div class="toolbar-info">{{tab_cobros.length}} cobros</div>
			</div>
		</div>
		<div class="table-responsive">
			<table class="table table-sm table-hover">
				<thead>
					<tr>
						<th scope="col">Documento</th>
						<th scope="col" style="min-width: 160px">Nombres</th>
						<th scope="col" style="min-width: 160px">Apellidos</th>
						<th scope="col" style="min-width: 110px">Inscripción</th>
						<th scope="col">Clasificación</th>
						<th scope="col">Total</th>
						<th scope="col"></th>
						<th class="col-btn"></th>
						<th class="col-btn"></th>
					</tr>
				</thead>
				<tbody>
					<tr v-for="(item, index) in tab_cobros" v-bind:class="{ gris: item.hab == 0 }">
						<td>{{item.doc}}</td>
						<td>{{item.nom}}</td>
						<td>{{item.ape}}</td>
						<td>{{fecha(item.reg)}}</td>
						<td>{{item.cla}}</td>
						<td>${{price(item.tot)}}</td>
						<td v-bind:class="{ 'amarillo': item.est=='Pendiente', 'verde': item.est=='Pagado'  }">{{item.est}}</td>
						<td><button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editarFacturaModal" @click="cargarFactura(item.id, index)"><span class="fa fa-edit"></span></button></td>
						<td><button class="btn btn-danger btn-sm" v- @click="eliminarFactura(item.id)"><span class="fa fa-trash"></span></button></td>
					</tr>
				</tbody>
			</table>
		</div>

		<!-- Modal -->
		<?php include "inc/nuevoCobroModal.php"; ?>
		<?php include "inc/editarFacturaModal.php"; ?>
	</div>


	<!-- JavaScript -->
	<script src="<?= LIB ?>jquery/jquery-3.3.1.min.js"></script>
	<script src="<?= LIB ?>bootstrap/js/bootstrap.min.js"></script>
	<script src="<?= WWW ?>js/main.js<?= SCRIPT_VERSION ?>"></script>
	<script src="<?= WWW ?>js/cobros.js<?= SCRIPT_VERSION ?>"></script>
</body>

</html>