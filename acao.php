<?php
session_start();


if(!isset($_SESSION['lista_tarefas_novas'])){
    $_SESSION['lista_tarefas_novas'] = [];
}

switch ($_GET['a']) {
    case 'cadastrar':
            // Fluxo de criação de tarefas

            if(isset($_POST['tarefa'])){

                $_SESSION['lista_tarefas_novas'][] = $_POST['tarefa'];
            }
            echo '<pre>';
            print_r($_SESSION['lista_tarefas_novas']);

            header("Location: /crud/index.php ");
            exit; 
        break;
    case 'deletar':
        
        $qual = $_GET['id'];
        unset($_SESSION['lista_tarefas_novas'][$qual]);
        header("Location: /crud/index.php ");

        break;
    
    default:
        # code...
        break;
}


