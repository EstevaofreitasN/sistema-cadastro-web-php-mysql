<!DOCTYPE html>
<!-- Parte 3: formulário (HTML) + aparência (CSS) + validação (JavaScript) -->
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Cadastro — projeto de estudo</title>
<style>
  body{font-family:Arial,sans-serif;background:#f0f4f8;margin:0}
  main{max-width:420px;margin:48px auto;background:#fff;padding:28px;border-radius:12px}
  label{display:block;margin-top:14px}
  input{width:100%;padding:10px;margin-top:6px;box-sizing:border-box}
  button{width:100%;margin-top:20px;padding:12px;background:#0969da;color:#fff;border:0;border-radius:8px;cursor:pointer}
  #erro{color:#b00020}
</style>
</head>
<body>
<main>
  <h1>Cadastro de usuário</h1>
  <p>Projeto de estudo avançado — reproduzir aprendendo.</p>
  <form id="form" action="salvar.php" method="post">
    <label>Nome <input name="nome" required></label>
    <label>E-mail <input name="email" type="email" required></label>
    <label>Senha <input name="senha" type="password" minlength="6" required></label>
    <p id="erro"></p>
    <button type="submit">Cadastrar</button>
  </form>
</main>
<script>
  // JavaScript: confere antes de enviar (o PHP confere de novo)
  document.getElementById("form").addEventListener("submit", function (e) {
    const senha = this.senha.value;
    if (senha.length < 6) {
      e.preventDefault();
      document.getElementById("erro").textContent = "A senha precisa de pelo menos 6 caracteres.";
    }
  });
</script>
</body>
</html>
