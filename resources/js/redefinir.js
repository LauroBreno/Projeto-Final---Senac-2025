    function togglePasswordVisibility(fieldId) {
      const field = document.getElementById(fieldId);
      const icon = field.nextElementSibling.querySelector('i');
      
      if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      }
    }

    document.getElementById("formNovaSenha").addEventListener("submit", function(e) {
      e.preventDefault();

      const senha = document.getElementById("senha").value;
      const confirmar = document.getElementById("confirmar").value;

      if (senha.length < 8) {
        Swal.fire({
          icon: 'warning',
          title: 'Senha muito curta!',
          text: 'Use pelo menos 8 caracteres.'
        });
        return;
      }

      if (senha !== confirmar) {
        Swal.fire({
          icon: 'error',
          title: 'As senhas não coincidem!',
          text: 'Tente novamente.'
        });
        return;
      }

      Swal.fire({
        title: 'Salvando nova senha...',
        timer: 2000,
        didOpen: () => Swal.showLoading()
      }).then(() => {
        Swal.fire({
          icon: 'success',
          title: 'Senha redefinida!',
          text: 'Você será redirecionado para a tela de login.'
        }).then(() => {
          window.location.href = "pg_login.html";
        });
      });
    });