<?php
// auth/logout.php
session_start();
session_unset();
session_destroy();

header("Location: /ASLB/auth/login.php?logout=1");
exit;
