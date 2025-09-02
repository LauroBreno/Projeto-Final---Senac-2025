document.getElementById('matriculaProfessor').addEventListener('keypress', function (e) {
        if (e.charCode < 48 || e.charCode > 57) {
          e.preventDefault();
        }
      });
      document.getElementById('matriculaProfessor').addEventListener('paste', function (e) {
        const pasted = (e.clipboardData || window.clipboardData).getData('text');
        if (!/^\d+$/.test(pasted)) {
          e.preventDefault();
        }
      });

       document.getElementById('formAdicionarPI').addEventListener('submit', function(event) {
    event.preventDefault();

    const qualificação = document.getElementById('tipo de Curso').value.trim();
    const curso = document.getElementById('curso').value.trim();
    const titulo = document.getElementById('titulo').value.trim();
    const membros = document.getElementById('membros').value.trim();
    const matriculaProfessor = document.getElementById('matriculaProfessor').value.trim();
    const descricao = document.getElementById('descricao').value.trim();
    const dataPI = document.getElementById('dataPI').value;
    const arquivos = document.getElementById('arquivos').files;

    if (!curso || !titulo || !membros || !matriculaProfessor || !descricao || !dataPI || arquivos.length === 0) {
      alert("Todos os campos são obrigatórios. Por favor, preencha todos eles.");
      return;
    }

    let pis = JSON.parse(localStorage.getItem('pis')) || [];

    const novoPI = {
      curso,
      titulo,
      descricao,
      membros,
      matriculaProfessor,
      dataPI,
      arquivos: arquivos.length 
    };

    pis.push(novoPI);
    localStorage.setItem('pis', JSON.stringify(pis));

    const btnSalvar = document.getElementById("btnSalvar");

    Swal.fire({
      title: 'Enviando...',
      text: 'Estamos processando seu pedido.',
      timer: 3000,
      timerProgressBar: true,
      allowOutsideClick: false,
      didOpen: () => {
        Swal.showLoading();
      }
    }).then(() => {
      Swal.fire({
        icon: 'success',
        title: 'PI enviado!',
        text: 'Seu Projeto Integrador foi cadastrado com sucesso!',
      }).then(() => {
        btnSalvar.textContent = "Enviado ✅";
        btnSalvar.disabled = true;
        window.location.href = "index.html";
      });
    });
  });

  function clearInput(button) {
    const input = button.previousElementSibling;
    input.value = '';
    input.focus();
    button.style.display = 'none';
  }

  document.addEventListener('input', function (e) {
    if (e.target.matches('.input-clearable input, .input-clearable textarea')) {
      const btn = e.target.parentElement.querySelector('.clear-button');
      btn.style.display = e.target.value ? 'inline-block' : 'none';
    }
  });

   // Função para limpar o campo de entrada
   function clearInputField(button) {
  const input = button.previousElementSibling;
  input.value = '';
}

    // Exemplo de manipulação do formulário
    document.getElementById('formAdicionarPI').addEventListener('submit', function (event) {
      event.preventDefault();
      Swal.fire({
        title: 'Sucesso!',
        text: 'PI cadastrado com sucesso!',
        icon: 'success',
        confirmButtonText: 'OK'
      });
    });