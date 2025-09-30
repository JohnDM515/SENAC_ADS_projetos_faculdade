<h2>Sobrenos</h2>
<!-- Dentro do includes/header.php -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">Meu Site</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menuPrincipal">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
        
        <!-- Dropdown Sobre Nós -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="sobreMenu" role="button" data-bs-toggle="dropdown">
            Sobre Nós
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="sobre.php">Quem Somos</a></li>
            <li><a class="dropdown-item" href="missao.php">Missão e Valores</a></li>
            <li><a class="dropdown-item" href="equipe.php">Nossa Equipe</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link" href="contato.php">Contato</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>
