<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Redefinir Senha</title>
    @vite(['resources/css/cadastro.css'])
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    /* Aumentar fonte */
    .h4-pag, .h4-1-pag {
      font-size: 18px;
    }
    .footer {
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-box">
      <div class="logo">
        <img src="/Img/logo_colorida_senac.png" alt="Logo do Senac">
      </div>

      <h4 class="h4-pag">Nova senha</h4>
      <h4 class="h4-1-pag">Escolha uma senha segura</h4>

      <form id="formNovaSenha">
        <div class="form-group input-wrapper">
          <label for="senha">Nova senha</label>
          <input type="password" id="senha" placeholder="Mínimo 8 caracteres." required>
          <div class="olhinho">
          <span class="toggle-password" onclick="togglePasswordVisibility('senha')">
            <i class="fas fa-eye"></i>
          </span>
          </div>
        </div>

        <div class="form-group input-wrapper">
          <label for="confirmar">Confirmar nova senha</label>
          <input type="password" id="confirmar" placeholder="Repita a senha." required>
          <span class="toggle-password" onclick="togglePasswordVisibility('confirmar')">
            <i class="fas fa-eye"></i>
          </span>
        </div>

        <button type="submit" class="botao-recuperar">Redefinir senha</button>
      </form>

      <div class="links">
        <a href="/Pages/pg_esqueceu.html">Cancelar</a>
      </div>
    </div>
  </div>

    @Vite(['resources/js/redefinir.js'])

</body>
</html>