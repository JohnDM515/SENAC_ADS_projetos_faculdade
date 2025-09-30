<?php
// Array com as notícias
$noticias = [
  [
    'praia'  => 'Jericoacoara',
    'titulo' => 'Jericoacoara recebe novo mirante turístico',
    'texto'  => 'A famosa Duna do Pôr do Sol em Jericoacoara agora conta com um novo mirante para visitantes apreciarem a vista.',
    'img'    => 'https://upload.wikimedia.org/wikipedia/commons/6/6c/Jericoacoara_%283%29.png'
  ],
  [
    'praia'  => 'Canoa Quebrada',
    'titulo' => 'Festival de esportes em Canoa Quebrada',
    'texto'  => 'Canoa Quebrada sediará em outubro um grande festival de kitesurf, reunindo atletas de todo o Brasil.',
    'img'    => 'https://upload.wikimedia.org/wikipedia/commons/3/3a/Canoa_Quebrada%2C_Brazil.jpg'
  ],
  [
    'praia'  => 'Morro Branco',
    'titulo' => 'Falésias de Morro Branco reabertas para trilhas',
    'texto'  => 'Após meses de interdição, as trilhas guiadas pelas falésias coloridas de Morro Branco estão novamente disponíveis.',
    'img'    => 'https://upload.wikimedia.org/wikipedia/commons/0/05/Morro_Branco_Brazil.jpg'
  ]
];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Notícias das Praias de Nordeste</title>
  <style>
    body {font-family: Arial, sans-serif; background:#f5f7fb; margin:20px;}
    .noticia {
      display:flex; gap:16px; background:#fff; padding:14px; border-radius:10px;
      margin-bottom:14px; box-shadow:0 4px 12px rgba(0,0,0,.1);
    }
    .noticia img {
      width:160px; height:110px; object-fit:cover; border-radius:8px;
    }
    .noticia h3 {margin:0 0 6px; color:#0a2540;}
    .noticia p {margin:0; font-size:14px; color:#333;}
  </style>
</head>
<body>

  <h1>Notícias das Praias do Ceará</h1>

  <?php foreach ($noticias as $n): ?>
    <div class="noticia">
      <img src="<?= htmlspecialchars($n['img']) ?>" alt="<?= htmlspecialchars($n['praia']) ?>">
      <div>
        <h3><?= htmlspecialchars($n['titulo']) ?></h3>
        <p><?= htmlspecialchars($n['texto']) ?></p>
      </div>
    </div>
  <?php endforeach; ?>

</body>
</html>
