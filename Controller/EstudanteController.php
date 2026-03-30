<?php
require_once  './Model/Estudante.php';

class EstudanteController {
    public function index() {

        $model = new Estudante();
        $alunos = $model-> encontrarTudo();

        require_once './View/lista.php';
    }
}

?>