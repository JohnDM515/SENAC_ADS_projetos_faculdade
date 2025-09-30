<?PHP 

    include "header.php";

   
     $pagina = $_GET['p']  ?? "home";

    include "conteudo/".$pagina.".php";

   
    include "footer.php";


?>