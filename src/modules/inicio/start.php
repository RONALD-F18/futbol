<?php
if ($_SESSION['user_rol'] == 1 || $_SESSION['user_rol'] == 2 || $_SESSION['user_rol'] == 4) {
    include MOD . 'inicio/inicio.php';
} else {
    include MOD . 'familiar/familiar.php';
}
