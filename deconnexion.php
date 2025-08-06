<?php
session_start();
session_destroy();
header("Location: loginprof.php");
exit;
