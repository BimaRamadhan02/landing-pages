<?php
class Controller {
    // Memanggil file view dan mengirimkan data [cite: 308]
    public function view($view, $data = []) {
        extract($data); // Mengubah array menjadi variabel [cite: 310]
        require_once "views/header.php"; // [cite: 311]
        require_once "views/$view.php";  // [cite: 312]
        require_once "views/footer.php";  // [cite: 313]
    }

    // Memanggil file model dan menginisialisasi class-nya [cite: 314]
    public function model($model) {
        require_once "models/$model.php"; // [cite: 316]
        return new $model; // [cite: 317]
    }
}