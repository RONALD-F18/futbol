<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Jugadores - <?= CLIENT_NAME ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">  	<link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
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
    <?php include APP . "navbar.php"; ?>
    <div id="app" class="container-fluid pt-3">
        <h3>Jugadores</h3>
        <p>Jugadores matriculados y preinscritos.</p>
        <div class="toolbar bg-light">
            <div class="btn-group" style="width: 100%" role="group" aria-label="Basic example">
                <button type="button" class="btn btn-light" tooltip="tooltip" data-toggle="modal" data-target="#nuevoJugadorModal" data-placement="top" title="Agregar nuevo jugador" @click="resetForm(1)"><i class="fas fa-plus"></i></button>
                <input type="text" ref="search" class="search" placeholder="Buscar... " v-on:keyup.enter="submitSearch()" v-model.trim="q" v-if="search">
                <button type="button" class="btn" v-bind:class="{ 'btn-light btn-ml': search==false, 'btn-dark': search }" @click="find()" tooltip="tooltip" data-placement="top" title="Mostrar o ocultar barra de busqueda"><span class="fa" v-bind:class="{ 'fa-search': search==false, 'fa-times': search }"></span></button>
                <select class="toolbar-select-btn bg-light" v-model="q1">
                    <optgroup label="Estado">
                        <option value="1">Matriculados</option>
                        <option value="0">Preinscritos</option>
                    </optgroup>
                </select>
                <select class="toolbar-select-btn bg-light" v-model="q2">
                    <optgroup label="Categoría">
                        <option value="all">Todas las categorías</option>
                        <option value="Indefinido">Indefinida</option>
                        <option v-for="item in categorias" v-bind:value="item.nom">{{item.nom}}</option>
                    </optgroup>
                </select>
                <select class="toolbar-select-btn bg-light" v-model="q3">
                    <optgroup label="Sede">
                        <option value="all">Todas las sedes</option>
                        <option v-for="item in sedes_global" v-bind:value="item.id">{{item.nom}}</option>
                    </optgroup>
                </select>
                <div class="toolbar-info">{{jugadores.length}} {{toolbarInfo}}</div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th scope="col">N°</th>
                        <th scope="col">Documento</th>
                        <th scope="col" style="min-width: 130px">Nombres</th>
                        <th scope="col" style="min-width: 140px">Apellidos</th>
                        <th scope="col">G</th>
                        <th scope="col">E</th>
                        <th scope="col">Celular</th>
                        <th scope="col">J</th>
                        <th scope="col">EPS</th>
                        <th scope="col" style="min-width: 100px">Categoria</th>
                        <th scope="col">P</th>
                        <th scope="col">Perfil</th>
                        <th class="col-btn"></th>
                        <th class="col-btn"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in jugadores">
                        <td>{{item.num}}</td>
                        <td><a v-bind:href="'<?= HOST . "ficha/" ?>' + item.doc" title="Ver ficha del jugador">{{item.doc}}</a></td>
                        <td>{{item.nom}}</td>
                        <td>{{item.ape}}</td>
                        <td>{{item.gen}}</td>
                        <td>{{item.eda}}</td>
                        <td><a v-bind:href="'tel:' + item.tel">{{item.tel}}</a></td>
                        <td>{{item.jor}}</td>
                        <td>{{item.eps}}</td>
                        <td>{{item.cat}}</td>
                        <td>{{item.pos}}</td>
                        <td>{{item.per}}</td>
                        <td><button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editarJugadorModal" @click="buscarJugador(item.id)"><span class="fa fa-edit"></span></button></td>
                        <td><button class="btn btn-danger btn-sm" @click="eliminarJugador(item.id, item.acu)"><span class="fa fa-trash"></span></button></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Modal -->
        <?php include "inc/nuevoJugadorModal.php"; ?>
        <?php include "inc/editarJugadorModal.php"; ?>
    </div>

    <!-- JavaScript -->
    <script src="<?= LIB ?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?= LIB ?>bootstrap/js/bootstrap.min.js"></script>
    <script src="<?= WWW ?>js/main.js<?=SCRIPT_VERSION?>"></script>
    <script src="<?= WWW ?>js/jugadores.js<?=SCRIPT_VERSION?>"></script>
</body>

</html>