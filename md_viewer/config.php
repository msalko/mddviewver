<?php
// config.php
session_start();

$default_directory = 'c:/md_knowledge/';
$_SESSION['active_dir']=  $_SESSION['active_dir']  ??  $default_directory ;
?>