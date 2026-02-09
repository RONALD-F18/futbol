<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="<?= HOST ?>">Inicio</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
            <?php if ($_SESSION['user_rol'] == 1) : ?>
                <li class="nav-item">
                    <a class="nav-link <?=Main::isActive('jugadores')?>" href="<?= HOST . "jugadores/" ?>">Jugadores</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?=Main::isActive('funcionarios')?>" href="<?= HOST . "funcionarios/" ?>">Funcionarios</a>
                </li>
                <!--<li class="nav-item dropdown ">-->
                <!--    <a class="nav-link" href="#" id="navbarDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">-->
                <!--        Cobros-->
                <!--    </a>-->
                <!--    <div class="dropdown-menu dropdown-menu-left" aria-labelledby="navbarDropdown">-->
                <!--        <a class="dropdown-item <?=Main::isActive('cobros')?>" href="<?= HOST . "cobros/" ?>">Gestión de cobros</a>-->
                <!--        <a class="dropdown-item <?=Main::isActive('inf-cobros')?>" href="<?= HOST . "inf-cobros/" ?>">Informes de cobros</a>-->
                <!--    </div>-->
                <!--</li>-->
                <li class="nav-item dropdown ">
                    <a class="nav-link" href="#" id="navbarDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Contabilidad
                    </a>
                    <div class="dropdown-menu dropdown-menu-left" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item <?=Main::isActive('cobros')?>" href="<?= HOST . "cobros/" ?>">Gestión de cobros</a>
                        <a class="dropdown-item <?=Main::isActive('inf-cobros')?>" href="<?= HOST . "inf-cobros/" ?>">Informes de cobros</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item <?=Main::isActive('egresos')?>" href="<?= HOST . "egresos/" ?>">Gestión de egresos</a>
                        <a class="dropdown-item <?=Main::isActive('inf-egresos')?>" href="<?= HOST . "inf-egresos/" ?>">Informes de egresos</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item <?=Main::isActive('consolidado')?>" href="<?= HOST . "consolidado/" ?>">Consolidado</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?=Main::isActive('asistencia')?>" href="<?= HOST . "asistencia/" ?>">Asistencia</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?=Main::isActive('partidos')?>" href="<?= HOST . "partidos/" ?>">Partidos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?=Main::isActive('evaluaciones')?>" href="<?= HOST . "evaluaciones/" ?>">Evaluaciones</a>
                </li>
                <li class="nav-item dropdown ">
                    <a class="nav-link" href="#" id="navbarDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Entrenamientos
                    </a>
                    <div class="dropdown-menu dropdown-menu-left" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item <?=Main::isActive('informes-entrenamientos')?>" href="<?= HOST . "informes-entrenamientos/" ?>">Informes de entrenamientos</a>
                    </div>
                </li>
            <?php endif ?>
            <?php if ($_SESSION['user_rol'] == 2 || $_SESSION['user_rol'] == 4) : ?>
                <li class="nav-item">
                    <a class="nav-link <?=Main::isActive('asistencia')?>" href="<?= HOST . "asistencia/" ?>">Asistencia</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?=Main::isActive('evaluaciones')?>" href="<?= HOST . "evaluaciones/" ?>">Evaluaciones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?=Main::isActive('partidos')?>" href="<?= HOST . "partidos/" ?>">Partidos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?=Main::isActive('entrenamientos')?>" href="<?= HOST . "entrenamientos/" ?>">Entrenamientos</a>
                </li>
            <?php endif ?>
            <?php if ($_SESSION['user_rol'] == 4) : ?>
                <li class="nav-item dropdown ">
                    <a class="nav-link" href="#" id="navbarDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Informes
                    </a>
                    <div class="dropdown-menu dropdown-menu-left" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item <?=Main::isActive('informes-entrenamientos')?>" href="<?= HOST . "informes-entrenamientos/" ?>">Entrenamientos</a>
                    </div>
                </li>
            <?php endif ?>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" id="navbarDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-user"></i> <?= $_SESSION['user_name'][3] . " " . $_SESSION['user_name'][4] ?>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                    <?php if ($_SESSION['user_rol'] == 1 || $_SESSION['user_rol'] == 2 || $_SESSION['user_rol'] == 4) : ?>
                        <a class="dropdown-item <?=Main::isActive('perfil')?>" href="<?= HOST . "perfil/" ?>">Mi perfil</a>
                        <?php if ($_SESSION['user_rol'] == 1) : ?>
                            <a class="dropdown-item <?=Main::isActive('configuracion')?>" href="<?= HOST . "configuracion/" ?>">Configuración</a>
                        <?php endif ?>
                    <?php endif ?>
                    <a class="dropdown-item" href="<?= HOST . "logout/" ?>">Cerrar sesión</a>
                </div>
            </li>
        </ul>
    </div>
</nav>