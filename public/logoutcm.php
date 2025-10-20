<?php
session_start();
session_destroy();
header('Location: logincm.php');
exit();