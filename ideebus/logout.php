<?php
session_start();
session_destroy();
header("Location: overzicht.php");
exit;
