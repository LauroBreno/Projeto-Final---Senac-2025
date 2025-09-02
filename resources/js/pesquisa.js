// Seleciona todas as linhas da tabela dentro do tbody
const linhas = Array.from(document.querySelectorAll('table tbody tr'));

// Quantidade de linhas por página
const linhasPorPagina = 6;

// Página atual
let paginaAtual = 1;

// Botões e elemento de texto da página atual
const btnAnterior = document.getElementById('anteriorBtn');
const btnProximo = document.getElementById('proximoBtn');
const textoPagina = document.getElementById('paginaAtual');

// Função que mostra só as linhas da página atual
function mostrarPagina(pagina) {
  const inicio = (pagina - 1) * linhasPorPagina;
  const fim = inicio + linhasPorPagina;

  // Esconde todas as linhas
  linhas.forEach(linha => linha.style.display = 'none');

  // Mostra só as linhas da página atual
  linhas.slice(inicio, fim).forEach(linha => linha.style.display = '');

  // Atualiza o texto da página
  textoPagina.textContent = `Página ${pagina}`;

  // Desabilita/ habilita botões conforme página
  btnAnterior.disabled = pagina === 1;
  btnProximo.disabled = fim >= linhas.length;
}

// Evento do botão anterior
btnAnterior.addEventListener('click', () => {
  if (paginaAtual > 1) {
    paginaAtual--;
    mostrarPagina(paginaAtual);
  }
});

// Evento do botão próximo
btnProximo.addEventListener('click', () => {
  if ((paginaAtual * linhasPorPagina) < linhas.length) {
    paginaAtual++;
    mostrarPagina(paginaAtual);
  }
});

// Mostra a primeira página ao carregar a página
mostrarPagina(paginaAtual);

// Função de busca
document.getElementById('buscarBtn').addEventListener('click', () => {
  // Captura os valores dos campos de busca
  const termoBusca = document.querySelector('.hero input[type="text"]').value.toLowerCase();
  const tipoCurso = document.getElementById('tipoCurso').value.toLowerCase();
  const areaCurso = document.getElementById('areaCurso').value.toLowerCase();
  const rede = document.getElementById('rede').value.toLowerCase();
 
  // Seleciona todas as linhas da tabela (tr dentro de tbody)
  const linhas = document.querySelectorAll('table tbody tr');
  // Para cada linha, verifica se corresponde aos critérios de busca
  linhas.forEach(linha => {
    const texto = linha.innerText.toLowerCase();
    // Verifica se a linha contém todos os termos de busca que foram preenchidos
    let corresponde = true;
    if (termoBusca && !texto.includes(termoBusca)) {
      corresponde = false;
    }
    if (tipoCurso && tipoCurso !== "selecione" && !texto.includes(tipoCurso)) {
      corresponde = false;
    }
    if (areaCurso && areaCurso !== "selecione" && !texto.includes(areaCurso)) {
      corresponde = false;
    }
    if (rede && !texto.includes(rede)) {
      corresponde = false;
    }
    // Mostra ou esconde a linha baseado no resultado
    linha.style.display = corresponde ? '' : 'none';
  });
});
 
// Resetar filtros
document.getElementById('resetButton').addEventListener('click', () => {
  // Limpa todos os campos do formulário
  document.querySelectorAll('input, select').forEach(el => el.value = '');
  // Mostra todas as linhas da tabela
  document.querySelectorAll('.linhas-table tr').forEach(linha => {
    linha.style.display = '';
  });
});


// Executa após o carregamento do DOM
document.addEventListener('DOMContentLoaded', () => {
  const tipoCursoSelect = document.getElementById('tipoCurso');
  const cursoSelect = document.getElementById('rede');

  // Define os cursos disponíveis para cada tipo de curso
  const cursosPorTipo = {
    'Qualificação Profissional': [
      'Programador Full Stack',
      'Designer Gráfico',
      'Resíduos Sólidos',
      'Programador Web',
      'Cozinheiro',
      'Bartender',
      'Programador de Dispositivos Móveis'
    ],
    'Técnico': [
      'Técnico em Desenvolvimento de Sistemas',
      'Cozinheiro'
    ]
  };

  // Evento de mudança no tipo de curso
  tipoCursoSelect.addEventListener('change', () => {
    const tipoSelecionado = tipoCursoSelect.value;

    // Limpa opções atuais
    cursoSelect.innerHTML = '<option value="">Selecione</option>';

    // Adiciona novas opções de cursos conforme o tipo
    if (cursosPorTipo[tipoSelecionado]) {
      cursosPorTipo[tipoSelecionado].forEach(curso => {
        const option = document.createElement('option');
        option.value = curso.toLowerCase(); // para compatibilidade com filtro
        option.textContent = curso;
        cursoSelect.appendChild(option);
      });
    }
  });
});