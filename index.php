<?php
require_once("config/auth.php");
header('Location: ' . (esta_logueado() ? 'view/home/' : 'view/login/'));
exit;
