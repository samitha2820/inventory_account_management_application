<?php
session_start();
session_destroy();
header("Location: ../login.php"); // Redirects to IMS/login.php
exit();
