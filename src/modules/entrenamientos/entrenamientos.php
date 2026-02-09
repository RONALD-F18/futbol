<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Entrenamientos -
        <?=CLIENT_NAME?>
    </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= WWW ?>img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= WWW ?>img/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?= HOST ?>site.webmanifest">
    <!-- CSS -->
    <link rel="stylesheet" href="<?=LIB?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <link rel="stylesheet" href="<?=WWW?>css/main.css">
    <script src="<?=LIB?>vue/vue.min.js"></script>
    <script>
        var rol = <?=$_SESSION['user_rol']?>;
    </script>
</head>

<body>
    <?php include APP . "navbar.php";?>
    <div id="app" class="container pt-3">
        <h3>Entrenamientos </h3>
        <p>Listado de informes.</p>
        <div class="toolbar bg-light">
            <div class="btn-group" style="width: 100%" role="group">
                <button type="button" class="btn btn-light" tooltip="tooltip" data-toggle="modal" data-target="#nuevoInformeModal"
                    data-placement="top" title="Agregar nuevo informe" @click="resetForm"><i class="fas fa-plus"></i></button>
                <select class="toolbar-select-btn bg-light" v-model="anio">
                    <option value="2019">2019</option>
                    <option value="2020">2020</option>
                    <option value="2021">2021</option>
                    <option value="2022">2022</option>
                    <option value="2023">2023</option>
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                </select>
                <select class="toolbar-select-btn bg-light w-2" v-model="global_sede" @change="cargarInformes()">
                    <optgroup label="Sede de formación">
                        <option value="" v-if="rol!=2&&rol!=4">Sede de formación</option>
                        <option v-for="item in sedes_global" v-bind:value="item.id">{{item.nom}}</option>
                    </optgroup>
                </select>
                <div class="toolbar-info">{{informes.length}} informes</div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col" style="min-width: 100px;">Categoria</th>
                        <th scope="col" style="min-width: 100px;">Semana</th>
                        <th scope="col" style="min-width: 100px;">Fecha</th>
                        <th scope="col" style="min-width: 100px;">Estado</th>
                        <th class="col-btn"></th>
                        <th class="col-btn"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in informes">
                        <td>{{item.id}}</td>
                        <td>{{item.cat}}</td>
                        <td>Semana {{item.sem}}</td>
                        <td>{{item.fec}}</td>
                        <td v-bind:class="{'verde': item.est=='Aprobado', 'amarillo': item.est!='Aprobado' }">{{item.est}}</td>
                        <td><button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editarInformeModal" @click="cargarInforme(item.id)"><span class="fa fa-edit"></span></button></td>
                        <td><button class="btn btn-danger btn-sm" @click="eliminarInforme(item.id)"><span class="fa fa-trash"></span></button></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!--Modal-->
        <?php include("inc/nuevoInformeModal.php"); ?>
        <?php include("inc/editarInformeModal.php"); ?>
    </div>


    <!-- JavaScript -->
    <script src="<?=LIB?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?=LIB?>bootstrap/js/bootstrap.min.js"></script>
    <script src="<?=WWW?>js/main.js"></script>
    <script src="<?=WWW?>js/entrenamientos.js?v=199"></script>

</body>

</html>