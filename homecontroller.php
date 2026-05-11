<?php
class HomeController extends Controller {
    public function index() {
        // Mengambil data dari Model Menu [cite: 300]
        $menuModel = $this->model("Menu");
        $data["menu"] = $menuModel->getMenu(); // [cite: 301]
        
        // Mengirim data ke view 'home' [cite: 302]
        $this->view("home", $data);
    }
}