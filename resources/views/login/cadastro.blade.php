<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar-se</title>
    @vite(['resources/css/cadastro.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .h4-pag, .h4-1-pag { font-size: 18px; }
        .footer { font-size: 14px; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="logo">
                <img src="/Img/logo_colorida_senac.png" alt="SENAC Logo">
            </div>
            
            <h4 class="h4-pag">Faça seu cadastro.</h4>
            <h4 class="h4-1-pag">Preencha os dados para criar sua conta.</h4>
            
            <form id="cadastroForm">
                <div class="form-group input-wrapper">
                    <label for="nome"><i class="fas fa-user"></i> Nome completo</label>
                    <input type="text" id="nome" placeholder="Digite seu nome completo *" required>
                    <span class="clear-btn" onclick="document.getElementById('nome').value = ''">&times;</span>
                </div>
                
                <div class="form-group input-wrapper">
                    <label for="email"><i class="fas fa-envelope"></i> E-mail</label>
                    <input type="email" id="email" placeholder="Digite seu e-mail *" required>
                    <span class="clear-btn" onclick="document.getElementById('email').value = ''">&times;</span>
                </div>
                
                <div class="form-group input-wrapper">
                    <label for="cpf"><i class="fas fa-id-card"></i> CPF</label>
                    <input type="text" id="cpf" placeholder="Digite seu CPF *" required>
                    <span class="clear-btn" onclick="document.getElementById('cpf').value = ''">&times;</span>
                </div>
                
                <div class="form-group">
                    <label for="senha"><i class="fas fa-lock"></i> Senha</label>
                    <input type="password" id="senha" placeholder="Crie uma senha (mínimo 8 caracteres) *" minlength="8" required>
                    <span class="toggle-password" onclick="togglePasswordVisibility('senha')">
                        <i id="eyeIconSenha" class="fas fa-eye"></i>
                    </span>
                    <span class="clear-btn" onclick="document.getElementById('senha').value = ''">&times;</span>
                </div>
                
                <div class="form-group">
                    <label for="confirmarSenha"><i class="fas fa-check-circle"></i> Confirmar senha</label>
                    <input type="password" id="confirmarSenha" placeholder="Confirme sua senha *" required>
                    <span class="toggle-password" onclick="togglePasswordVisibility('confirmarSenha')">
                        <i id="eyeIconConfirmar" class="fas fa-eye"></i>
                    </span>
                    <span class="clear-btn" onclick="document.getElementById('confirmarSenha').value = ''">&times;</span>
                </div>
                
                <div class="form-group lembrar-senha input-wrapper">
                    <input type="checkbox" id="concordarTermos" required>
                    <label class="lab-lembrar-senha" for="concordarTermos">Concordo com os <a href="https://www.sp.senac.br/termos-de-uso">Termos de Uso</a> e <a href="https://www.ba.senac.br/politicadeprivacidade/Index">Política de Privacidade</a></label>
                </div>
                
                <button class="botao-cadastrar" type="submit">Cadastrar</button>
            </form>
            
            <div class="links">
                <a href="/Pages/pg_login.html">Já tenho uma conta</a>
            </div>
            
            <div class="footer">
                © 2025 SENAC - Todos os direitos reservados
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
    
    @Vite(['resources/js/cadastro.js'])

</body>
</html>