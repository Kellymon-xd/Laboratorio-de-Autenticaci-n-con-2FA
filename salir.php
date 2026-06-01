<?php
include("comunes/loginfunciones.php");

session_start();
session_unset();
session_destroy();

redireccionar("login.php");
?>