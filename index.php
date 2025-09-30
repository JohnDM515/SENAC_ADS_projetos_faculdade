<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD - Tarefas </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    
    <h1>Cadastro de Tarefas</h1>
    <div class="container">
        <form action="/crud/acao.php?a=cadastrar" method="post">
            <div class="mb-3">
                <label class="form-label">
                    Nome da tarefa
                </label>
                <input type="text" class="form-control" name="tarefa" 
                 placeholder="Informe a tarefa" required>
                </div>   
                <hr>
                <input type="submit" value="Cadastrar">             
            </div>
            </form>

    </div>
    <hr>
    <div class="container">
        <h2>Lista de tarefas</h2>
        <table class="table">
            <thead>
                <tr>
                <th scope="col">#</th>
                <th scope="col">Nome</th>
                <th>Ações</th>
                </tr>
            </thead>
            <tbody>

                <?php 
                    $tarefas = $_SESSION['lista_tarefas_novas'];
                    foreach ($tarefas as $key => $value) {                        
                ?>
                <tr>
                    <th scope="row"><?php echo $key; ?></th>
                    <td><?php echo $value; ?></td>      
                    <td> 
                        <a href="/crud/acao.php?a=deletar&id=<?php echo $key?>">
                            Deletar
                        </a>
                    </td>             
                </tr>  
                <?php
                    }
                ?>
                
                
            </tbody>
            </table>
    </div>
    

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>