// Máscara para CPF
        document.getElementById("cpf").addEventListener("input", function(e) {
            let v = e.target.value.replace(/\D/g, '');
            if (v.length > 11) v = v.slice(0, 11);
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
            e.target.value = v;
        });

        // Função para alternar visibilidade da senha
        function togglePasswordVisibility(fieldId) {
            const field = document.getElementById(fieldId);
            const eyeIcon = document.getElementById(`eyeIcon${fieldId.charAt(0).toUpperCase() + fieldId.slice(1)}`);
            
            if (field.type === 'password') {
                field.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        document.getElementById("cadastroForm").addEventListener("submit", function(e) {
            e.preventDefault();

            const nome = document.getElementById("nome").value;
            const email = document.getElementById("email").value;
            const cpf = document.getElementById("cpf").value.replace(/[^\d]/g, '');
            const senha = document.getElementById("senha").value;
            const confirmar = document.getElementById("confirmarSenha").value;

             // Validação de senha
    if (senha !== confirmar) {
         Swal.fire({
          icon: 'error',
          title: 'As senhas não coincidem!',
          text: 'Tente novamente.'
        });
        return;
    }

  // Validação de CPF
if (cpf.length !== 11) {
    Swal.fire({
        icon: 'error',
        title: 'CPF inválido!',
        text: 'O CPF deve conter 11 dígitos.'
    });
    return;
}

// Primeiro alerta de carregamento
Swal.fire({
    title: 'Cadastrando...',
    timer: 2000,
    didOpen: () => Swal.showLoading()
}).then(() => {
    // Alerta de sucesso após o carregamento
    Swal.fire({
        icon: 'success',
        title: 'Cadastro realizado com sucesso!',
        text: 'Você será redirecionado para a tela de login.'
    }).then(() => {
        // Redireciona após o usuário confirmar o alerta
        window.location.href = "pg_login.html";
    });
});
        });

        // Adiciona botão de limpar campos
document.addEventListener("DOMContentLoaded", function () {
  const inputs = document.querySelectorAll(".input-wrapper input[type='text'], .input-wrapper input[type='email'], .input-wrapper input[type='password']");

  inputs.forEach(input => {
    const clearBtn = document.createElement("span");
    clearBtn.innerHTML = "&times;";
    clearBtn.classList.add("clear-btn");

    clearBtn.onclick = () => input.value = "";

    input.parentNode.appendChild(clearBtn);
  });
});