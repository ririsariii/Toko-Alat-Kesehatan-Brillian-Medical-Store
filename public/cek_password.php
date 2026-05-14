<?php
$input_password = 'adminbms123';

// Ganti ini dengan nilai hash dari database kamu (copas dari tabel users)
$hashed_password = '$2y$10$sh7qRjxfDyfsZYGVF8u3duQAZphk6VZDbNT.KOtAm0TX/SZ5JvNyy';

if (password_verify($input_password, $hashed_password)) {
    echo "✅ Password cocok!";
} else {
    echo "❌ Password tidak cocok.";
}
?>
