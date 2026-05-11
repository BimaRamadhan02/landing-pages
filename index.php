<?php
// Memanggil file pendukung [cite: 396]
require_once "core/Controller.php";
require_once "controllers/HomeController.php";

// Menjalankan aplikasi
$home = new HomeController();
$home->index();