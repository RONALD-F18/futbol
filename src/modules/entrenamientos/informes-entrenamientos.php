<?php
$uri = $this->verificarUri("$_SERVER[REQUEST_URI]");
$id = isset($uri[1]) ? $uri[1] : null;
?>
<!DOCTYPE html>
<html lang="es">

<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Informes de entrenamientos -
        <?=CLIENT_NAME?>
    </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= WWW ?>img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= WWW ?>img/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?= HOST ?>site.webmanifest">
    <!-- CSS -->
    <link rel="stylesheet" href="<?=LIB?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/"
        crossorigin="anonymous">
    <link rel="stylesheet" href="<?=WWW?>css/main.css">
    <script src="<?=LIB?>vue/vue.min.js"></script>
    <script>
        var rol = <?=$_SESSION['user_rol']?>;
    </script>
</head>

<body>
    <?php include APP . "navbar.php";?>
    <?php if (!isset($id)): ?>
    <div id="app" class="container pt-2">
        <h3>Entrenamientos <?php echo $id;?></h3>
        <p>Informes de entrenamientos por formador.</p>
        <div class="toolbar btn-light">
            <div class="btn-group" style="width: 100%" role="group">
                <select class="toolbar-select-btn bg-light" @change="cargarInformes" v-model="ent">
                    <option value="">-- Formador -- </option>
                    <option v-for="item in list_entrenadores" v-bind:value="item.id">{{item.nom}} {{item.ape}}</option>
                </select>
                <select class="toolbar-select-btn bg-light" v-model="anio">
                    <option value="2019">2019</option>
                    <option value="2020">2020</option>
                    <option value="2021">2021</option>
                    <option value="2022">2022</option>
                    <option value="2023">2023</option>
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                </select>
                <select class="toolbar-select-btn bg-light w-2" v-model="global_sede" @change="cargarInformes">
                    <optgroup label="Sede de formación">
                        <option value="" v-if="rol!=2&&rol!=4">Sede de formación</option>
                        <option v-for="item in sedes_global" v-bind:value="item.id">{{item.nom}}</option>
                    </optgroup>
                </select>
                <div class="toolbar-info">{{tab_informes.length}} informes</div>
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
                        <th style="min-width: 130px;"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in informes">
                        <td>{{item.id}}</td>
                        <td>{{item.cat}}</td>
                        <td>Semana {{item.sem}}</td>
                        <td>{{item.fec}}</td>
                        <td v-bind:class="{'verde': item.est=='Aprobado', 'amarillo': item.est!='Aprobado' }">{{item.est}}</td>
                        <td class="text-right"><a v-bind:href="'<?=HOST?>informes-entrenamientos/' + item.id + '/'">Ver informe</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif?>
    <?php if (isset($id)): ?>
    <script>
        var idi = <?=isset($id) ? $id : 0?>;
    </script>
    <div id="app" class="container pt-3">
        <!--<nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?=HOST?>informes-entrenamientos/">Entrenamientos</a></li>
                <li class="breadcrumb-item active" aria-current="page">informe</li>
            </ol>
        </nav>-->
        <h3>Informe de entrenamiento</h3>
        <p class="mb-0"><b>Informe #</b>{{idi}} <br><b>Formador:</b> <a href="<?=HOST?>informes-entrenamientos/">{{ent}}</a></p>
        <div class="row ">
            <div class="col-6">
                <p><b>Categoria:</b> {{cat}}
                    <br><b>Semana:</b> {{sem}}
                    <br><b>Fecha:</b> {{fec}}</p>
            </div>
            <div class="col-6">
                <p><b>Ficha:</b> {{fic}}
                    <br><b>Ciclo:</b> {{cic}}
                    <br><b>Periodo:</b> {{per}}</p>
            </div>
        </div>
        <p><b>Objetivo preferente: </b>{{obj}}</p>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <th>Fase</th>
                    <th style="min-width: 250px">Actividad</th>
                    <th>Tiempo</th>
                    <th>%</th>
                    <th style="min-width: 150px">URL del video</th>
                </thead>
                <tbody>
                    <tr v-for="item in componentes">
                        <td><b>{{item.nom}}</b></td>
                        <td class="br-line">{{item.act}}</td>
                        <td>{{item.tie}}</td>
                        <td>{{item.por}}</td>
                        <td><a v-bind:href="item.url" target="_blank">{{item.url}}</a></td>
                    </tr>
                    <tr>
                        <td colspan="5" class="br-line"> 
                            <b>Observaciones:</b>
                            <p>{{obs}}</p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5">
                            <b>Materiales:</b>
                            <p>{{materiales}}</p>
                        </td>
                    </tr>
                    <tr v-if="url!=''&&url!=_host">
                        <td colspan="5">
                            <b>Archivo adjunto 1:</b>
                            <p><a v-bind:href="url" target="_blank">Abrir archivo</a></p>
                        </td>
                    </tr>
                    <tr v-if="url2!=''&&url2!=_host">
                        <td colspan="5">
                            <b>Archivo adjunto 2:</b>
                            <p><a v-bind:href="url2" target="_blank">Abrir archivo</a></p>
                        </td>
                    </tr>
                    <?php if ($_SESSION['user_rol'] == 4 || $_SESSION['user_rol'] == 1): ?>
                    <tr>
                        <td colspan="5">
                        <b>Revisión del informe:</b>
                        <div class="form-group">
                            <select v-model="est" @change="cambiarEstadoInforme()">
                                <option value="0">Pendiente de revisión</option>
                                <option value="1">Aprobado</option>
                            </select>
                        </div>
                        </td>
                    </tr>
                    <?php endif?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif?>

    <!-- JavaScript -->
    <script src="<?=LIB?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?=LIB?>bootstrap/js/bootstrap.min.js"></script>
    <script src="<?=WWW?>js/main.js"></script>
    <?php if (!isset($id)): ?>
    <script src="<?=WWW?>js/informes-entrenamientos.js?v=100"></script>
    <?php endif?>
    <?php if (isset($id)): ?>
    <script src="<?=WWW?>js/informes.js?v=100"></script>
    <?php endif?>
</body>

</html>