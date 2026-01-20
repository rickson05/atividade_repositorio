<?php

    $nome = $_POST['nome'];
    $tarefa = $_POST['tarefa'];
    $atraso = $_POST['atraso'];
    $setor = $_POST['setor'];

    if($tarefa >= 20 || $atraso == 0){
        echo "desempenho excelente do funcionário no setor $setor";
    }elseif($tarefa >= 10 && $tarefa <= 19 && $atraso <= 3){
        echo "desempenho regular do funcionario no setor $setor";
    }else{
        echo "desempenho insastifatório do funcionario no setor $setor";
    }

?>