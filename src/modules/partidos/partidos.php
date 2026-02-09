<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Partidos - <?= CLIENT_NAME ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">  	<link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="<?= WWW ?>img/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="<?= WWW ?>img/favicon/favicon-16x16.png">
	<link rel="manifest" href="<?= HOST ?>site.webmanifest">
    <!-- CSS -->
    <link rel="stylesheet" href="<?= LIB ?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <link rel="stylesheet" href="<?= WWW ?>css/main.css<?= SCRIPT_VERSION ?>">
    <script src="<?= LIB ?>vue/vue.min.js"></script>
    <script>
        var rol = <?=$_SESSION['user_rol']?>;
    </script>
</head>

<body>
    <?php include APP . "navbar.php"; ?>
    <div id="app" class="container pt-3">
        <h3>Partidos</h3>
        <p>Control de partidos por categoría.</p>
        <div class="toolbar bg-light">
            <div class="btn-group" style="width: 100%" role="group">
                <button type="button" class="btn btn-light" tooltip="tooltip" data-toggle="modal" data-target="#nuevoPartidoModal" data-placement="top" title="Nuevo" @click="resetForm()"><i class="fas fa-plus"></i></button>
                <select class="toolbar-select-btn bg-light w-2" v-model="global_sede" @change="cargarPartidos()">
                    <optgroup label="Sede de formación">
                        <option value="" v-if="rol!=2&&rol!=4">Sede de formación</option>
                        <option v-for="item in sedes_global" v-bind:value="item.id">{{item.nom}}</option>
                    </optgroup>
                </select>
                <div class="toolbar-info">{{list_partidos.length}} {{toolbarInfo}}</div>
            </div>
        </div>
        <div class="table-responsive resp">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th class="col-btn">#</th>
                        <th>Fecha</th>
                        <th>Categoría</th>
                        <th>Caracter</th>
                        <th>VS</th>
                        <th class="text-center">Resultado</th>
                        <th class="col-btn"></th>
                        <th class="col-btn"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in list_partidos">
                        <td>{{item.id}}</td>
                        <td>{{item.fec}}</td>
                        <td>{{item.cat}}</td>
                        <td>{{item.car}}</td>
                        <td>{{item.vs}}</td>
                        <td class="text-center">{{item.loc}} - {{item.vis}}</td>
                        <td><button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editarPartidoModal" @click="buscarPartido(item.id)"><span class="fa fa-edit"></span></button></td>
                        <td><button class="btn btn-danger btn-sm" @click="eliminarPartido(item.id)"><span class="fa fa-trash"></span></button></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Modal -->
        <?php include "inc/nuevoPartidoModal.php"; ?>
        <?php include "inc/editarPartidoModal.php"; ?>
        
    </div>

    <!-- JavaScript -->
    <script src="<?= LIB ?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?= LIB ?>bootstrap/js/bootstrap.min.js"></script>
    <script src="<?= WWW ?>js/main.js"></script>
    <script src="<?= WWW ?>js/partidos.js<?= SCRIPT_VERSION ?>"></script>
</body>

</html>