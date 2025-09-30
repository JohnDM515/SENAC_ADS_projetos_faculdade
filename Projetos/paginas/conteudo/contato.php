<h2>Contato</h2>

<div class="mb-3 row">
  <label for="staticEmail" class="col-sm-2 col-form-label">Email</label>
  <div class="col-sm-10">
    <input type="text" readonly class="form-control-plaintext" id="staticEmail" value="email@example.com">
  </div>
</div>
<div class="mb-3 row">
  <label for="inputPassword" class="col-sm-2 col-form-label">Password</label>
  <div class="col-sm-10">
    <input type="password" class="form-control" id="inputPassword">
  </div>
</div>
<div class= "Contato-telefone">
  <label for="Input-numerotelfone" class="col-sm-2 col-form-label"></label>
</div>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Formulário Contato</title>
<style>
  body{font-family:Arial, sans-serif; background:#f5f7fb; padding:20px;}
  .form-box{background:#fff; padding:20px; max-width:400px; margin:auto; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1);}
  label{display:block; margin-top:12px; font-weight:bold;}
  input{width:100%; padding:8px; margin-top:5px; border:1px solid #ccc; border-radius:6px;}
  button{margin-top:16px; padding:10px; width:100%; background:#2563eb; color:#fff; border:none; border-radius:8px; cursor:pointer; font-weight:bold;}
</style>
</head>
<body>

<div class="form-box">
  <h2>Contato</h2>
  <form method="post" action="">
    <!-- Número de telefone -->
    <label for="telefone">Número de telefone</label>
    <input id="telefone" name="telefone" type="tel" placeholder="(11) 91234-5678" 
           pattern="^\(?\d{2}\)?\s?\d{4,5}-?\d{4}$" required>

    <!-- Redes sociais -->
    <label for="facebook">Facebook</label>
    <input id="facebook" name="facebook" type="url" placeholder="https://facebook.com/seuPerfil">

    <label for="instagram">Instagram</label>
    <input id="instagram" name="instagram" type="url" placeholder="https://instagram.com/seuPerfil">

    <label for="twitter">Twitter</label>
    <input id="twitter" name="twitter" type="url" placeholder="https://twitter.com/seuPerfil">

    <button type="submit">Enviar</button>
  </form>
</div>

</body>
</html>

