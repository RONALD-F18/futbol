<?php
if (isset($_SESSION['user_id'])) { 
    header("location: " . HOST ."inicio/");
} else {
    header("location: " . HOST ."login/");
}
