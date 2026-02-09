<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Configuración - <?= CLIENT_NAME ?></title>
    <meta name="theme-color" content="<?= CLIENT_THEMECOLOR ?>">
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
    <div id="app" class="container pt-3 pb-3">
        <h3>Configuración</h3>
        <p>Configuración general e información del sistema <br>
            <small><a href="#" @click="mostrarInformacion()">Ver advertencia</a></small>
        </p>

        <ul class="nav nav-tabs" role="tablist">
            <!--<li class="nav-item">
                <a class="nav-link" href="#general" role="tab" data-toggle="tab">General</a>
            </li>-->
            <li class="nav-item">
                <a class="nav-link active" href="#listas" role="tab" data-toggle="tab">Listas</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#resumen" role="tab" data-toggle="tab">información</a>
            </li>
            <!--<li class="nav-item">
                <a class="nav-link" href="#acerca" role="tab" data-toggle="tab">Acerca de</a>
            </li>-->
        </ul>

        <!-- Tab panes -->
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane fade pt-2" id="general">
                <h6>Configuración general</h6>

            </div>
            <div role="tabpanel" class="tab-pane fade in active show" id="listas">
                <div class="toolbar bg-light">
                    <div class="btn-group" style="width: 100%" role="group" aria-label="Basic example">
                        <button type="button" class="btn btn-light" tooltip="tooltip" data-toggle="modal" data-target="#nuevoRegistroModal" data-placement="top" title="Agregar nuevo item" @click="resetForm()"><i class="fas fa-plus"></i></button>
                        <select class="toolbar-select-btn bg-light" v-model="lista" @change="listarRegistros" title="Cambiar de lista">
                            <optgroup label="Lista">
                                <option v-for="item in tablas" v-bind:value="item.id">{{item.nom}}</option>
                            </optgroup>
                        </select>
                        <div class="toolbar-info">{{registros.length}} {{toolbarInfo}}</div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th style="width: 38px; text-align: center;">#</th>
                                <th>Nombre</th>
                                <th v-if="code!=''">{{code}}</th>
                                <th v-if="group!=''">{{group}}</th>
                                <th v-if="tag!=''">{{tag}}</th>
                                <th class="col-btn"></th>
                                <th class="col-btn"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in registros" class="fadeIn">
                                <td style="text-align: center;">{{index+1}}</td>
                                <td>{{item.nom}}</td>
                                <td v-if="code!=''">{{item.code}}</td>
                                <td v-if="group!=''">{{item.gru}}</td>
                                <td v-if="tag!=''">{{item.gru}}</td>
                                <td><button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editarRegistroModal" @click="ver(index)"><span class="fa fa-edit"></span></button></td>
                                <td><button class="btn btn-danger btn-sm" @click="eliminar(item.id)"><span class="fa fa-trash"></span></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div role="tabpanel" class="tab-pane fade" id="resumen">
                <div class="table-responsive pt-2">
                    <h6>Resumen del sistema</h6>
                    <table class="table-hover">
                        <thead>
                            <th style="min-width: 200px;"></th>
                            <th></th>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Nombre:</td>
                                <td><?= APP_NAME ?></td>
                            </tr>
                            <tr>
                                <td>Versión:</td>
                                <td><?= APP_VERSION ?></td>
                            </tr>
                            <tr>
                                <td>Instalación:</td>
                                <td><?= APP_INSTALLED ?></td>
                            </tr>
                            <tr>
                                <td>Actualización:</td>
                                <td><?= APP_UPDATED ?></td>
                            </tr>
                            <tr>
                                <td>Versión de PHP:</td>
                                <td><?= phpversion(); ?></td>
                            </tr>
                            <tr>
                                <td>Depuración:</td>
                                <td><?php echo (APP_DEBUG) ? "Habilitada" : "Deshabilitada"; ?></td>
                            </tr>
                            <tr>
                                <td>Cliente: </td>
                                <td><?= CLIENT_NAME ?></td>
                            </tr>
                            <tr>
                                <td>Proveedor:</td>
                                <td>Tecnovec SAS</td>
                            </tr>
                            <tr>
                                <td>Enlace de acceso:</td>
                                <td><a href="<?= HOST ?>"><?= HOST ?></a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div role="tabpanel" class="tab-pane fade pt-2" id="acerca">
                <h5>Acerca de</h5>
                <p>
                Fútbol Cloud <br>
                Versión <?=APP_VERSION?> <br>
                Tecnovec SAS &copy; <?= APP_YEAR ?>   
                </p>
            </div>
        </div>
        <!--Modals-->
        <?php include "inc/nuevoRegistroModal.php"; ?>
        <?php include "inc/editarRegistroModal.php"; ?>
    </div>


    <!-- JavaScript -->
    <script src="<?= LIB ?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?= LIB ?>bootstrap/js/bootstrap.min.js"></script>
    <script src="<?= WWW ?>js/main.js<?= SCRIPT_VERSION ?>"></script>
    <script src="<?= WWW ?>js/configuracion.js<?= SCRIPT_VERSION ?>"></script>
</body>

</html>