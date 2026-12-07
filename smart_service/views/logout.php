<?php
// DIAGRAM 2 (Logout) - hanya penghapus sesi sederhana agar menu Logout berfungsi
session_start();
session_unset();
session_destroy();
header('Location: login.php');
exit;
