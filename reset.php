<?php
session_start();

unset($_SESSION['parkir']);
$_SESSION['pesan'] = "Data session sudah direset.";

header("Location: index.php");
?>
