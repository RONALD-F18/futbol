<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Asistencia - <?= CLIENT_NAME ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= WWW ?>img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= WWW ?>img/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?= HOST ?>site.webmanifest">
    <!-- CSS -->
    <link rel="stylesheet" href="<?= LIB ?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <link rel="stylesheet" href="<?= WWW ?>css/main.css<?= SCRIPT_VERSION ?>">
    <script src="<?= LIB ?>vue/vue.min.js"></script>
    <style>
        th {
            min-width: 28px !important;
            text-align: center;
        }
    </style>
    <script>
        var rol = <?=$_SESSION['user_rol']?>;
    </script>
</head>

<body>
    <?php include APP . "navbar.php"; ?>
    <div id="app" class="container pt-3">
        <h3>Asistencia</h3>
        <p>Gestión de asistencias por dias.</p>
        <div class="toolbar bg-light">
            <div class="btn-group" style="width: 100%" role="group">
                <select class="toolbar-select-btn bg-light" v-model="categoria" @change="actualizarTabla()">
                    <option value="">-- Categoría --</option>
                    <option v-for="(item,i) in list_categorias" v-bind:value="item.id">{{item.nom}}</option>
                </select>
                <select class="toolbar-select-btn bg-light w-1" v-model="dia" @change="actualizarTabla()">
                    <optgroup label="Dia">
                        <option v-for="item in list_dias" v-bind:value="item">{{item}}</option>
                    </optgroup>
                </select>
                <select class="toolbar-select-btn bg-light" v-model="mes" @change="actualizarTabla()">
                    <optgroup label="Mes">
                        <option v-for="item in list_meses" v-bind:value="item.id">{{item.nom}}</option>
                    </optgroup>
                </select>
                <select class="toolbar-select-btn bg-light w-2" v-model="anio" @change="actualizarTabla()">
                    <optgroup label="Año">
                        <option v-for="item in list_anios" v-bind:value="item.id">{{item.nom}}</option>
                    </optgroup>
                </select>
                <select class="toolbar-select-btn bg-light w-2" v-model="global_sede" @change="actualizarTabla()">
                    <optgroup label="Sede de formación">
                        <option value="" v-if="rol!=2&&rol!=4">Sede de formación</option>
                        <option v-for="item in sedes_global" v-bind:value="item.id">{{item.nom}}</option>
                    </optgroup>
                </select>
                <div class="toolbar-info">{{list_jugadores.length}} {{toolbarInfo}}</div>
            </div>
        </div>
        <form @submit="guardarAsistencia">
            <div class="table-responsive resp">
                <table class="table table-sm table-hover table-bordered">
                    <thead>
                        <tr>
                            <th class="col-btn">N°</th>
                            <th>Apellidos</th>
                            <th>Nombres</th>
                            <th class="col-btn"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(item,i) in list_jugadores">
                            <th>{{item.num}}</th>
                            <td>{{item.ape}}</td>
                            <td>{{item.nom}}</td> 
                            <td>
                                <select style="width: 39px;" v-model="list_asistencias[i].val" required>
                                    <option v-for="item in list_tipoasistencia" :value="item.id">{{item.tag}} - {{item.nom}}</option>
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row pb-3" v-if="list_jugadores.length>0">
                <div class="col-auto">
                    <label class="mr-sm-2">Sede de asistencia</label>
                    <select class="custom-select mr-sm-2" v-model="sede" required>
                        <option value="">Seleccione...</option>
                        <option v-for="item in list_sedes" :value="item.id">{{item.nom}}</option>
                    </select>
                    <button type="submit" class="btn btn-primary mt-4">Guardar asistencia</button>
                </div>
            </div>
        </form>
    </div>

    <!-- JavaScript -->
    <script src="<?= LIB ?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?= LIB ?>bootstrap/js/bootstrap.min.js"></script>
    <script src="<?= WWW ?>js/main.js"></script>
    <script src="<?= WWW ?>js/asistencia.js<?= SCRIPT_VERSION ?>"></script>
</body>

</html>