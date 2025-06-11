<?php
session_start();
session_destroy();
header("Location: index.php"); // terug naar homepage na uitloggen
exit;
?>
