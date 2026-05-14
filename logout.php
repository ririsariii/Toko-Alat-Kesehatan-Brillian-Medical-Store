<?php
session_start();
session_unset();     // Hapus semua data sesi
session_destroy();   // Hancurkan sesi

// Mengarahkan ke halaman index public
header("Location: public/index.php");
exit();
