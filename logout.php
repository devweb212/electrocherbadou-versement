<?php 
session_start();
require_once('templates/inc/functions/functions.php');
session_destroy();
header("Location: index.php");
?>