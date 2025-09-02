    document.getElementById("formCodigo").addEventListener("submit", function(e) {
      e.preventDefault();

      const codigo = document.getElementById("codigo").value.trim();

      if (codigo.length !== 6 || isNaN(codigo)) {
        Swal.fire({
          icon: 'error',
          title: 'Código inválido!',
          text: 'Insira um código numérico de 6 dígitos.'
        });
        return;
      }

      Swal.fire({
        title: 'Verificando...',
        text: 'Aguarde um momento',
        timer: 2000,
        didOpen: () => Swal.showLoading()
      }).then(() => {
        Swal.fire({
          icon: 'success',
          title: 'Código aceito!',
          text: 'Você será redirecionado para redefinir sua senha.'
        }).then(() => {
          window.location.href = "pg_redefinir.html";
        });
      });
    });