    document.getElementById("formEsqueciSenha").addEventListener("submit", function(e) {
      e.preventDefault();

      const email = document.getElementById("email").value.trim();
      const btnEnviar = document.getElementById("btnEnviar");

      if (!email) {
        Swal.fire({
          icon: 'error',
          title: 'Campo vazio',
          text: 'Por favor, informe seu e-mail.'
        });
        return;
      }

      if (!email.endsWith('.com')) {
        Swal.fire({
          icon: 'error',
          title: 'Email inválido',
          text: 'O email deve terminar com .com'
        });
        return;
      }

      // Mudar aparência do botão durante envio
      btnEnviar.style.backgroundColor = '#ccc';
      btnEnviar.disabled = true;

      Swal.fire({
        title: 'Enviando...',
        text: 'Estamos processando seu pedido.',
        timer: 3000,
        timerProgressBar: true,
        didOpen: () => Swal.showLoading()
      }).then(() => {
        Swal.fire({
          icon: 'success',
          title: 'Link enviado!',
          text: 'Verifique sua caixa de entrada.',
        });

        // Feedback no botão
        btnEnviar.textContent = "Enviado";
        btnEnviar.style.backgroundColor = '#4CAF50';
      });
    });