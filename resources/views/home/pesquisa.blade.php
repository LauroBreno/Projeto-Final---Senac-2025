<x-layout>
  <div class="wrapper">

    <!-- HERO -->
    <div class="hero">
      <h1 class="pi-busca">Projetos Integradores <span class="sub">Busca</span></h1>
      <input type="text" placeholder="O que você procura?" />
    </div>
    <form id="formAdicionarPI" enctype="multipart/form-data" action="/pesquisa/filtro" method="POST">
      @csrf
      <!-- FILTROS -->
      <div class="form-section">
        <h3>Filtros</h3>
        <div class="form-box">
          <label for="tipoCurso">Tipo de Curso:</label>
          <select id="tipoCurso" name="tipoCurso">
            <option value="">--</option>
            <option value=1>Qualificação Profissional</option>
            <option value=2>Técnico</option>
          </select>

          <div class="button-row">
            <button id="buscarBtn">Buscar | Redefinir</button>
            <button id="resetButton">×</button>
          </div>
        </div>
      </div>
    </form>
    <!-- TABELA -->
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Área</th>
          <th>Título do Projeto</th>
          <th>Descricao</th>
          <th>Acessar</th>
        </tr>
      </thead>
      <tbody>
      <tbody>
        @foreach($pis as $pi)
        <tr>
          <th scope="row">{{$pi->id}}</th>
          <td>{{$pi->id_pi_pk}}</td>
          <td>{{$pi->titulo_pi}}</td>
          <td>{{$pi->descricao_pi}}</td>
          <td><a href="/pi/{{$pi->id_pi_pk}}"><button>Ver</button></a></td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <!-- CONTROLES DE PAGINAÇÃO -->
    <div class="paginacao" style="text-align: center; margin-top: 20px;">
      <button id="anteriorBtn">Anterior</button>
      <span id="paginaAtual">Página 1</span>
      <button id="proximoBtn">Próximo</button>
    </div>

  </div> <!-- Fim da wrapper -->

  <!-- BOTÃO WHATSAPP -->
  <a href="https://wa.me/557131864000" class="whatsapp-btn" target="_blank" title="Fale conosco pelo WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>
</x-layout>