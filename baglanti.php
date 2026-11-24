<?php
// SQLite veritabanına PDO ile bağlan.
$pdo = new PDO('sqlite:' . __DIR__ . '/kitaplar.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
