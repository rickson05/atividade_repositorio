<?php

    $nome = $_POST['nome'];
    $tarefa = $_POST['tarefa'];
    $atraso = $_POST['atraso'];
    $setor = $_POST['setor'];
    $resultado = 10;
    $data = date("d/m/Y");

    if($tarefa >= 20 && $atraso <= 1){
        echo "desempenho excelente do funcionario no setor $setor, no dia $data, nota $resultado";

    }elseif($tarefa >= 10 && $tarefa <= 19 && $atraso <= 3){
        echo "desempenho regular do funcionário no setor $setor, no dia $data, nota $resultado";

    }else{
        echo "desempenho insastifatório do funcionário no setor $setor, no dia $data, nota $resultado";
    }


?>