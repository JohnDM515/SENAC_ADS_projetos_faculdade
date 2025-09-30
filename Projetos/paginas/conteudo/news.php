<?php
// menu-noticias.php
// UTF-8 sem BOM

$noticias = [
  ['praia' => 'Jericoacoara',  'titulo' => 'Novo mirante na Duna do Pôr do Sol',         'url' => '/noticias/novo-mirante-jericoacoara.php'],
  ['praia' => 'Canoa Quebrada','titulo' => 'Festival de kitesurf confirmado para outubro', 'url' => '/noticias/festival-kite-canoa-quebrada.php'],
  ['praia' => 'Morro Branco',   'titulo' => 'Trilhas guiadas pelas falésias reabrem',      'url' => '/noticias/trilhas-morro-branco.php'],
  ['praia' => 'Lagoinha',       'titulo' => 'Projeto de preservação de tartarugas',        'url' => '/noticias/preservacao-tartarugas-lagoinha.php'],
];

// agrupa notícias por praia
$porPraia = [];
foreach ($noticias as $n) {
  $porPraia[$n['praia']][] = $n;
}

$praiaAtiva = $_GET['praia'] ?? null;
?>
<nav class="menu-noticias">
  <a href="/" class="brand">Praias do Ceará</a>

  <ul class="links">
    <?php foreach ($porPraia as $praia => $lista): ?>
      <li class="dropdown <?= $praiaAtiva === $praia ? 'ativo' : '' ?>">
        <a href="?praia=<?= urlencode($praia) ?>" class="drop-toggle">
          <?= htmlspecialchars($praia) ?>
        </a>
        <ul class="dropdown-menu">
          <?php foreach ($lista as $item): ?>
            <li>
              <a href="<?= htmlspecialchars($item['url']) ?>">
                <?= htmlspecialchars($item['titulo']) ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </li>
    <?php endforeach; ?>

    <li class="ultimas"><a href="/noticias">Últimas notícias</a></li>
  </ul>
</nav>

<style>
  .menu-noticias {font-family: system-ui, Arial, sans-serif; background:#0a2540; padding:10px 14px; display:flex; align-items:center; gap:18px;}
  .menu-noticias .brand {color:#fff; font-weight:700; text-decoration:none; white-space:nowrap;}
  .menu-noticias .links {list-style:none; display:flex; gap:16px; margin:0; padding:0;}
  .menu-noticias .links > li {position:relative;}
  .menu-noticias a {color:#e6edf3; text-decoration:none; font-size:14px;}
  .menu-noticias a:hover {text-decoration:underline;}
  .menu-noticias .dropdown-menu {
    position:absolute; top:100%; left:0; min-width:260px; background:#fff; color:#111;
    padding:8px 0; border-radius:12px; box-shadow:0 10px 24px rgba(0,0,0,.15); display:none; z-index:10;
  }
  .menu-noticias .dropdown:hover .dropdown-menu {display:block;}
  .menu-noticias .dropdown-menu li {padding:0;}
  .menu-noticias .dropdown-menu a {display:block; padding:10px 14px; color:#111; text-decoration:none;}
  .menu-noticias .dropdown-menu a:hover {background:#f5f7fb;}
  .menu-noticias .dropdown.ativo > .drop-toggle {text-decoration:underline;}
  .menu-noticias .ultimas a {font-weight:600;}
  /* Responsivo simples */
  @media (max-width:680px){
    .menu-noticias {flex-wrap:wrap; gap:10px;}
    .menu-noticias .links {flex-wrap:wrap}
  }
</style>
