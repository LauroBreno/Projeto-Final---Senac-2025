<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal do SENAC</title>
    @vite(['resources/css/login.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <img src="/Img/logo_colorida_senac.png" alt="SENAC Logo">
        </div>

        <h4 class="h4-pag">Seja bem-vindo!</h4>
        <h4 class="h4-1-pag">Faça o login para ter acesso à sua conta.</h4>
     @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
        <form id="loginForm" action="/login" method="POST">
            @csrf
            <div class="form-group input-wrapper">
                <label for="username"><i class="fas fa-user"></i> Usuário</label>
                <input type="text" id="username" placeholder="Digite seu CPF ou e-mail *" required name="email">
                <span class="clear-btn" onclick="document.getElementById('username').value = ''">&times;</span>
            </div>

            <div class="form-group input-wrapper">
                <label for="password"><i class="fas fa-lock"></i> Senha</label>
                <input type="password" id="password" name="password" placeholder="Digite sua senha *" required>
                <span class="toggle-password" onclick="togglePasswordVisibility()">
                    <i id="eyeIcon" class="fas fa-eye"></i>
                </span>
                <!-- <span class="clear-btn" onclick="document.getElementById('password').value = ''">&times;</span> -->
            </div>

            <div class="form-group lembrar-senha">
                <input type="checkbox" id="lembrarSenha" name="lembrarSenha">
                <label class="lab-lembrar-senha" for="lembrarSenha">Lembrar minha senha</label>
            </div>

            <button class="botao-entrar" type="submit">Entrar</button>
        </form>

        <div class="links">
            <a href="/Pages/pg_esqueceu.html">Esqueci minha senha</a>
            <a href="/resources/login/login">Primeiro acesso</a>
        </div>

        <div class="footer">
            © 2025 SENAC - Todos os direitos reservados
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>

      @Vite(['resources/js/login.js'])

</body>
</html>