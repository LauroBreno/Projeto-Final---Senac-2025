<x-layout>
  <div class="wrapper">

    <!-- Conteúdo principal -->
    <main>
      <h2>Cadastro de Novo PI</h2>
      @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
      <!-- Formulário para cadastro do PI -->
      <form id="formAdicionarPI" enctype="multipart/form-data" action="/adicionar" method="POST">
        @csrf

        <div class="form-group">
          <label for="curso">Curso:</label>
          <select id="curso" name="curso" required>
            <option value="">Selecione</option>
            @foreach ($tipos as $id => $tipo)
            <option value="{{ $id }}">{{ $tipo }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group" name="tipoCurso">
          <label for="tipo de Curso">Tipo de Curso:</label>
          <select id="tipo de Curso">
            <option value="">Selecione</option>
            <option>Profissional</option>
            <option>Curso Técnico</option>
          </select>
        </div>

        <div class="form-group input-clearable">
          <label for="titulo">Título do PI</label>
          <input type="text" id="titulo" placeholder="Insira aqui o título do PI." name="titulo" required>
          <button type="button" class="clear-button" onclick="clearInput(this)">×</button>
        </div>

        <div class="form-group input-clearable">
          <label for="membros">Membros do PI</label>
          <input type="text" id="membros" name="membros" placeholder="Separe os nomes por vírgula." required>
          <button type="button" class="clear-button" onclick="clearInput(this)">×</button>
        </div>

        <div class="form-group input-clearable">
          <label for="membros">Docente Principal</label>
          <input type="text" id="membros" name="doc01" placeholder="Nome do docente da turma." required>
          <button type="button" class="clear-button" onclick="clearInput(this)">×</button>
        </div>

        <div class="form-group input-clearable">
          <label for="membros">Docentes Secundários</label>
          <input type="text" id="membros" name="doc02" placeholder="Separe os nomes por vírgula.">
          <button type="button" class="clear-button" onclick="clearInput(this)">×</button>
        </div>

        <div class="form-group input-clearable">
          <label for="matriculaProfessor">Matrícula do Professor</label>
          <input type="text" id="matriculaProfessor" name="matriculaProfessor"
            placeholder="Informe a matrícula do professor."
            pattern="[0-9]+" title="Apenas números são permitidos." required>
          <button type="button" class="clear-button" onclick="clearInput(this)">×</button>
        </div>



        <div class="form-group">
          <label for="dataPI">Data do PI</label>
          <input type="date" id="dataPI" name="dataPI" required>
        </div>

        <div class="form-group">
          <label for="arquivos">Upload de Arquivos</label>
          <input type="file" id="arquivos" name="arquivos" multiple required>
        </div>

        <div class="form-group input-clearable">
          <label for="descricao">Descrição do Projeto</label>
          <textarea id="descricao" name="descricao" rows="4" class="testando" placeholder="Fale sobre do que se trata esse PI." required></textarea>
          <button type="button" class="clear-button" onclick="clearInput(this)">×</button>
        </div>

        <div class="form-group">
          <button class="Salvar" type="submit" style="margin-top: 1px;" id="btnSalvar">Publicar PI</button>
        </div>
      </form>
    </main>
  </div>

  <!-- BOTÃO WHATSAPP -->
  <a href="https://wa.me/557131864000" class="whatsapp-btn" target="_blank" title="Fale conosco pelo WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>
  @Vite(['resources/js/adicionar.js', 'resources/js/funcoes.js'])
</x-layout>