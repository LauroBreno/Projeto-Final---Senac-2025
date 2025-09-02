<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Recuperação via SMS</title>
    @vite(['resources/css/cadastro.css'])
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

  <div class="login-container">
    <div class="login-box">

      <!-- Logotipo -->
      <div class="logo">
        <img src="/Img/logo_colorida_senac.png" alt="Logo do Senac">
      </div>

      <!-- Título -->
      <h4 class="h4-pag">Recuperação por telefone</h4>
      <h4 class="h4-1-pag">Informe seu número de celular</h4>

      <!-- Formulário -->
      <form id="formSms">
        <div class="form-group">
          <label for="telefone"><i class="fas fa-phone"></i> Celular</label>
          <input type="text" id="telefone" maxlength="15" placeholder="(DDD) 00000-0000">
        </div>
        <button type="submit" class="botao-recuperar">Enviar código por SMS</button>
      </form>

      <!-- Link de retorno -->
      <div class="links">
        <a href="/Pages/pg_esqueceu.html">Voltar</a>
      </div>

    </div>
  </div>

  <!-- Script JS -->
     @Vite(['resources/js/recuperacao.js'])

</body>
</html>