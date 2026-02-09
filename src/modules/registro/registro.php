<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Registro - <?= CLIENT_NAME ?>
    </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= WWW ?>img/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= WWW ?>img/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= WWW ?>img/favicon/favicon-16x16.png">
    <link rel="manifest" href="<?= HOST ?>site.webmanifest">
    <meta name="theme-color" content="<?= CLIENT_THEMECOLOR ?>">
    <!-- CSS -->
    <link rel="stylesheet" href="<?= LIB ?>bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <link rel="stylesheet" href="<?= WWW ?>css/main.css">
    <script src="<?= LIB ?>vue/vue.min.js"></script>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-light">
  <a class="navbar-brand" href="<?=HOST?>"><?=CLIENT_NAME?></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link" href="<?=HOST?>login">Iniciar sesión</a>
      </li>
    </ul>
  </div>
</nav>
    <div id="app" class="container mt-3 pb-4">
        <form id="form1" @submit="guardarJugador">
                <h4>Formulario de inscripción</h4>
                <p class="mb-4 text-muted">Por favor diligencie todos los campos correctamente.</p>
                <div class="row">
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group">
                            <label>Foto del jugador</label>
                            <img id='img-preview' class="sombra" v-if="f1_url" :src="f1_url" />
                            <div class="btn-group btn-dual" role="group" aria-label="Basic example">
                                <input name="foto" type="file" id="upload" style="height: 1px;width: 1px;" accept="image/*"
                                    @change="onFileChange" required>
                                <button type="button" class="btn btn-secondary"
                                    onClick="document.getElementById('upload').click()">Buscar...</button>
                                <button type="button" class="btn btn-dark" @click="restablecer('')">Restablecer</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group">
                            <label>Tipo del documento *</label>
                            <select class="form-control" v-model="f1_tdo" required>
                                <option value="">-- Seleccione --</option>
                                <option v-for="item in tipdoc" v-bind:value="item.id">{{item.nom}}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Documento *</label>
                            <input type="number" min="0" class="form-control" v-model="f1_doc" required>
                        </div>
                        <div class="form-group">
                            <label>Nombres *</label>
                            <input type="text" class="form-control" v-model="f1_nom" required>
                        </div>
                        <div class="form-group">
                            <label>Apellidos *</label>
                            <input type="text" class="form-control" v-model="f1_ape" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group">
                            <label>Fecha de nacimiento *</label>
                            <input type="date" class="form-control" v-model="f1_nac" required>
                        </div>
                        <div class="form-group">
                            <label>Direccion *</label>
                            <input type="text" class="form-control" v-model="f1_dir" required>
                        </div>
                        <div class="form-group">
                            <label>Grupo Sanguíneo *</label>
                            <select class="form-control" v-model="f1_rh" required>
                                <option value="">-- Seleccione --</option>
                                <option v-for="item in rh" v-bind:value="item.id">{{item.nom}}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Genero *</label>
                            <select class="form-control" v-model="f1_gen" required>
                                <option value="">-- Seleccione --</option>
                                <option v-for="item in genero" v-bind:value="item.id">{{item.nom}}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Correo electronico *</label>
                            <input type="email" class="form-control" v-model="f1_cor" required>
                        </div>
                        <div class="form-group">
                            <label>Telefono de contacto *</label>
                            <input type="text" class="form-control" v-model="f1_tel" required>
                        </div>
                        <div class="form-group">
                            <label>Colegio *</label>
                            <input type="text" class="form-control" v-model="f1_col" required>
                        </div>
                        <div class="form-group">
                            <label>Grado *</label>
                            <input type="number" class="form-control" v-model="f1_gra" required>
                        </div>
                        <div class="form-group">
                            <label>Jornada Escolar *</label>
                            <input type="text" class="form-control" v-model="f1_jorEsc" required>
                        </div>
                        <div id="crearEps" class="form-group">
                            <label>EPS * <a  href="#crearEps" @click="crearEps">Agregar otra</a></label>
                            <select class="form-control" v-model="f1_eps" required>
                                <option value="">-- Seleccione --</option>
                                <option v-for="item in eps" v-bind:value="item.id">{{item.nom}}</option>
                            </select>
                        </div>
                        <!--<div class="form-group">-->
                        <!--    <label>Grupo *</label>-->
                        <!--    <select class="form-control" v-model="f1_gru" required>-->
                        <!--        <option value="">-- Seleccione --</option>-->
                        <!--        <option value="0">Inscritos</option>-->
                        <!--        <option value="1">Matriculados</option>-->
                        <!--    </select>-->
                        <!--</div>-->
                        <div class="form-group">
                            <label>Fecha de ingreso *</label>
                            <input type="date" class="form-control" v-model="f1_ing" required>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group">
                            <label>Peso (Kg) *</label>
                            <input type="text" class="form-control" v-model="f1_pes" required>
                        </div>
                        <div class="form-group">
                            <label>Altura (Cm) *</label>
                            <input type="text" class="form-control" v-model="f1_alt" required>
                        </div>
                        <div class="form-group">
                            <label>Talla del uniforme *</label>
                            <input type="text" class="form-control" v-model="f1_tal" required>
                        </div>
                        <div class="form-group">
                            <label>Categoria *</label>
                            <select class="form-control" v-model="f1_cat" required>
                                <option value="">-- Seleccione --</option>
                                <option v-for="item in categorias" v-bind:value="item.id">{{item.nom}}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Posicion *</label>
                            <select class="form-control" v-model="f1_pos" required>
                                <option value="">-- Seleccione --</option>
                                <option v-for="item in posiciones" v-bind:value="item.id">{{item.nom}}</option>
                            </select>
                        </div>
                        <!--<div class="form-group">-->
                        <!--    <label>Numero de camiseta *</label>-->
                        <!--    <input type="number" class="form-control" v-model="f1_num" max="999" required>-->
                        <!--</div>-->
                        <div class="form-group">
                            <label>Perfil *</label>
                            <select class="form-control" v-model="f1_per" required>
                                <option value="">-- Seleccione --</option>
                                <option v-for="item in perfiles" v-bind:value="item.id">{{item.nom}}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Club anterior *</label>
                            <input type="text" class="form-control" v-model="f1_clu" required>
                        </div>
                        <!--<div class="form-group">-->
                        <!--    <label>Estado deportivo *</label>-->
                        <!--    <select class="form-control" v-model="f1_est" required>-->
                        <!--        <option value="">-- Seleccione --</option>-->
                        <!--        <option v-for="item in estados" v-bind:value="item.id">{{item.nom}}</option>-->
                        <!--        <option value="0">Indefinido</option>-->
                        <!--    </select>-->
                        <!--</div>-->
                        <div class="form-group">
                            <label>Dias de entrenamiento *</label>
                            <select class="form-control" v-model="f1_jor" required>
                                <option value="">-- Seleccione --</option>
                                <option v-for="item in jornadas" v-bind:value="item.id">{{item.nom}}</option>
                            </select>
                        </div>
                        <!--<div class="form-group">-->
                        <!--    <label>Formador *</label>-->
                        <!--    <select class="form-control" v-model="f1_ent" required>-->
                        <!--        <option value="">-- Seleccione --</option>-->
                        <!--        <option v-for="item in entrenadores" v-bind:value="item.id">{{item.nom}} {{item.ape}}-->
                        <!--            ({{item.car}})</option>-->
                        <!--    </select>-->
                        <!--</div>-->
                        <!--<div class="form-group">-->
                        <!--    <label>Clasificacion *</label>-->
                        <!--    <select class="form-control" v-model="f1_cla" required>-->
                        <!--        <option value="">-- Seleccione --</option>-->
                        <!--        <option v-for="item in clasificacion" v-bind:value="item.id">{{item.nom}}</option>-->
                        <!--    </select>-->
                        <!--</div>-->
                        <div class="form-group">
                            <label>Sede de formación *</label>
                            <select class="form-control" v-model="f1_sed" required>
                                <option value="">-- Seleccione --</option>
                                <option v-for="item in sedes_global" v-bind:value="item.id">{{item.nom}}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <h4 class="mb-4 mt-4">Acudiente 1</h4>
                <div class="row">
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group">
                            <label>Nombres *</label>
                            <input type="text" class="form-control" v-model="f1_a1_nom" required>
                        </div>
                        <div class="form-group">
                            <label>Apellidos *</label>
                            <input type="text" class="form-control" v-model="f1_a1_ape" required>
                        </div>
                        <div class="form-group">
                            <label>Parentesco *</label>
                            <select class="form-control" v-model="f1_a1_par" required>
                                <option value="">-- Seleccione --</option>
                                <option v-for="item in parentesco" v-bind:value="item.id">{{item.nom}}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Empresa donde labora *</label>
                            <input type="text" class="form-control" v-model="f1_a1_emp" required>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group">
                            <label>Telefono *</label>
                            <input type="text" class="form-control" v-model="f1_a1_tel" required>
                        </div>
                        <div class="form-group">
                            <label>Correo electronico</label>
                            <input type="email" class="form-control" v-model="f1_a1_cor" required>
                        </div>
                        <div class="form-group">
                            <label>Fecha de nacimiento</label>
                            <input type="date" class="form-control" v-model="f1_a1_nac" required>
                        </div>
                        <div class="form-group">
                            <label>Profesion *</label>
                            <input type="text" class="form-control" v-model="f1_a1_pro" required>
                        </div>
                    </div>
                </div>

                <h4 class="mb-4 mt-4">Acudiente 2</h4>
                <div class="row">
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group">
                            <label>Nombres *</label>
                            <input type="text" class="form-control" v-model="f1_a2_nom" required>
                        </div>
                        <div class="form-group">
                            <label>Apellidos *</label>
                            <input type="text" class="form-control" v-model="f1_a2_ape" required>
                        </div>
                        <div class="form-group">
                            <label>Parentesco *</label>
                            <select class="form-control" v-model="f1_a2_par" required>
                                <option value="">-- Seleccione --</option>
                                <option v-for="item in parentesco" v-bind:value="item.id">{{item.nom}}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Empresa donde labora *</label>
                            <input type="text" class="form-control" v-model="f1_a2_emp" required>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6">
                        <div class="form-group">
                            <label>Telefono *</label>
                            <input type="text" class="form-control" v-model="f1_a2_tel" required>
                        </div>
                        <div class="form-group">
                            <label>Correo electronico *</label>
                            <input type="email" class="form-control" v-model="f1_a2_cor" required>
                        </div>
                        <div class="form-group">
                            <label>Fecha de nacimiento *</label>
                            <input type="date" class="form-control" v-model="f1_a2_nac" required>
                        </div>
                        <div class="form-group">
                            <label>Profesion *</label>
                            <input type="text" class="form-control" v-model="f1_a2_pro" required>
                        </div>
                    </div>
                </div>



        <button type="submit" class="btn btn-primary">Realizar inscripción</button>
        </form>
    </div>

    <!-- JavaScript -->
    <script src="<?=LIB?>jquery/jquery-3.3.1.min.js"></script>
    <script src="<?=LIB?>bootstrap/js/bootstrap.min.js"></script>
    <script src="<?=WWW?>js/main.js"></script>
    <script src="<?=WWW?>js/registro.js"></script>
</body>

</html>