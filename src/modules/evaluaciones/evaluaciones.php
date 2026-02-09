<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Evaluaciones - <?= CLIENT_NAME ?>
	</title>
	<meta name="theme-color" content="<?= CLIENT_THEMECOLOR ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="<?= WWW ?>img/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="<?= WWW ?>img/favicon/favicon-16x16.png">
	<link rel="manifest" href="<?= HOST ?>site.webmanifest">
	<!-- CSS -->
	<link rel="stylesheet" href="<?= LIB ?>bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
	<link rel="stylesheet" href="<?= WWW ?>css/main.css<?= STYLE_VERSION ?>">
	<script src="<?= LIB ?>vue/vue.min.js"></script>
	<script>
        var rol = <?=$_SESSION['user_rol']?>;
    </script>
</head>

<body>
	<?php include APP . "navbar.php"; ?>
	<div id="app" class="container pt-3">
		<h3>Evaluaciones</h3>
		<p>Evaluaciones de los jugadores</p>
		<!-- Toolbar -->
		<div class="toolbar bg-light">
			<div class="btn-group" style="width: 100%" role="group" aria-label="Basic example">
				<button type="button" class="btn btn-light" tooltip="tooltip" data-toggle="modal" data-target="#nuevaEvaluacionModal" data-placement="top" title="Nuevo" @click="resetForm(1)"><i class="fas fa-plus"></i></button>
				<select class="toolbar-select-btn bg-light w-2" v-model="global_sede" @change="cargarEvaluaciones()">
                    <optgroup label="Sede de formación">
						<option value="" v-if="rol!=2&&rol!=4">Sede de formación</option>
                        <option v-for="item in sedes_global" v-bind:value="item.id">{{item.nom}}</option>
                    </optgroup>
                </select>
				<div class="toolbar-info">{{tab_evaluaciones.length}} {{toolbarInfo}}</div>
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
						<th scope="col">Fecha</th>
						<th scope="col">Trimestre</th>
						<th scope="col">Sede</th>
						<th class="col-btn"></th>
						<th class="col-btn"></th>
					</tr>
				</thead>
				<tbody>
					<tr v-for="item in tab_evaluaciones">
						<td>{{item.doc}}</td>
						<td>{{item.nom}}</td>
						<td>{{item.ape}}</td>
						<td>{{item.fec}}</td>
						<td class="num-rom">{{item.cat}}</td>
						<td>{{item.sed}}</td>
						<td><button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editarEvaluacionModal" @click="buscarEvaluacion(item.id)"><span class="fa fa-edit"></span></button></td>
						<td><button class="btn btn-danger btn-sm" @click="eliminarEvaluacion(item.id)"><span class="fa fa-trash"></span></button></td>
					</tr>
				</tbody>
			</table>
		</div>

		<!-- Modal -->
		<?php include "inc/nuevaEvaluacionModal.php"; ?>
		<?php include "inc/editarEvaluacionModal.php"; ?>
		<?php include "inc/nuevoTestModal.php"; ?>
		<?php include "inc/editarTestModal.php"; ?>

	</div>

	<!-- JavaScript -->
	<script src="<?= LIB ?>jquery/jquery-3.3.1.min.js"></script>
	<script src="<?= LIB ?>bootstrap/js/bootstrap.min.js"></script>
	<script src="<?= WWW ?>js/main.js"></script>
	<script src="<?= WWW ?>js/evaluaciones.js<?= SCRIPT_VERSION ?>"></script>
	<script>
		$('.modal').on('shown.bs.modal', function(e) {
			let $this = $(this),
				$parentModal = $this.parent().find($this.data('parent-modal') + '.modal');
			if ($parentModal.length) {
				$parentModal.modal('hide');
				$this.on('hidden.bs.modal', function(e) {
					$parentModal.modal('show');
				});
			}
		});
	</script>
</body>

</html>