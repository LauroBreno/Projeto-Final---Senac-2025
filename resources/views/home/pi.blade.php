<x-layout>
  <div class="wrapper">

!--O código da pagina de PI começa aqui-->
    <main class="pi-main">

  <div class="pi-container">
 
    <!-- Título + estrelas -->

<div class="volta-container">
  <h1>Armazenamento de PI</h1>
  <a href="/pesquisar" class="nav-button">
          <span class="icon-text"><i class="bi bi-arrow-return-left"></i>Voltar</span>
        </a>
</div>
<div class="position-absolute top-0 end-0 estrelas">
  <!-- Conteúdo das estrelas -->
</div>
 
    <!-- Cards Descrição do PI-->
    <div class="pi-cards">
      <div class="pi-card descricao-card">
        <h5>{{$pi->titulo_pi}}</h5>
        <p>{{$pi->descricao_pi}}</p>
      </div>
     
      <!-- Card de Alunos Estilizado -->
      <div class="pi-card alunos-card">
        <h5>Alunos Envolvidos no PI</h5>
        <div class="alunos-lista">
          <div class="aluno-item">
          <div class="aluno-avatar">AJ</div>
            Alexandro Jesus 
          </div>
          <div class="aluno-item">
            <div class="aluno-avatar">DO</div>
            Davi Oliveira
          </div>
          <div class="aluno-item">
            <div class="aluno-avatar">EP</div>
            Emerson Pereira
          </div>
          <div class="aluno-item">
          <div class="aluno-avatar">ES</div>
            Evaristo dos S. 
          </div>
          <div class="aluno-item">
            <div class="aluno-avatar">HM</div>
            Heitor Miranda 
          </div>
          <div class="aluno-item">
            <div class="aluno-avatar">JP</div>
            João Pedro
          </div>
          <div class="aluno-item">
            <div class="aluno-avatar">JD</div>
            Jorge Damasceno 
          </div>
          <div class="aluno-item">
            <div class="aluno-avatar">LB</div>
            Lauro Breno 
          </div>
          <div class="aluno-item">
            <div class="aluno-avatar">PV</div>
            Paulo Victor
          </div>
          <div class="aluno-item">
            <div class="aluno-avatar">SA</div>
            Samile Abreu
          </div>
          <div class="aluno-item">
            <div class="aluno-avatar">VS</div>
            Valter Silva
          </div>
          <div class="aluno-item">
            <div class="aluno-avatar">VK</div>
            Vanessa Kathleen
          </div>
        </div>
      </div>
          <!-- Card de Informações da Turma Estilizado -->
      <div class="descricao-card pi-card infos">
        <h5>Informações da Turma</h5>
        <p><b>Curso: </b> Programador Full Stack</p>
        <p><b>Turma: </b> 2025.26.36</p>
        <p><b>C.H: </b>240</p>
        <P><b>Período: </b>17/02/2025 à 04/06/2025</P>
      </div>
            <!-- Card de Docentes Estilizado -->
      <div class="docentes-card pi-card docens">
        <h5>Docentes Envolvidos</h5>
        <div class="docentes-lista">
        <div class="docente-item">
            <div class="docente-avatar">AN</div>
            André Nascimento&nbsp;<b>Principal Orientador</b>
          </div>
          <div class="docente-item">
            <div class="docente-avatar">M</div>
            Mauricio Farias&nbsp;<b>Orientador</b>
          </div>
             <div class="docente-item">
            <div class="docente-avatar">AD</div>
            André Dias&nbsp;<b>Orientador</b>
          </div>
        </div>
      </div>

    </div>

    <!-- Mídias toggle -->
    <div class="pi-toggle" onclick="toggleInfo('info4', 'seta4')">
      Mídias <span id="seta4" class="seta">▶</span>
    </div>

    <div id="info4" class="info-bloco">
    <!-- Adicionar nova imagem, somente copiar e colar código e mudar o src -->
<img class="modal-trigger" src="/Img/pg_pi/turma1.jpg" alt="Alunos em visita tecnica a área de TI do TJ-BA." style="width:100%;max-width:100px">
<img class="modal-trigger" src="/Img/pg_pi/turma2.jpg" alt="Alunos presentes no Bahia Connect 25." style="width:100%;max-width:100px">
<img class="modal-trigger" src="/Img/pg_pi/turma3.jpg" alt="Foto de todos os alunos da turma com o docente." style="width:100%;max-width:100px">
<a href="/PDF/2730269_sign.pdf" target="_blank"><i class="bi bi-file-earmark-pdf fs-10 icone-pdf"></i></a>
<!-- O  Modal -->
<div id="myModal" class="modal">
    <span class="close">&times;</span>
    <img class="modal-content" id="img01">
    <div id="caption"></div>
  </div>
    </div>
    
    <!-- Comentários -->
    <h1>O que as pessoas estão dizendo sobre o projeto...</h1>
    <br>
<div class="pi-comments">
  <div class="pi-comment">
    <img class="pi-avatar" src="/Img/pg_pi/avatar2.avif" alt="Avatar">
    <div class="pi-comentario-conteudo">
      <strong>André Nascimento: </strong> Vocês brilharam, parabéns pela entrega!!
      <span class="pi-data">17/05/2025 11:23</span>
    </div>
  </div>

 
  <button class="btn-comentar" onclick="mostrarFormulario()">Comentar</button>


  <form id="formularioComentario">
    <textarea id="mensagemComentario" placeholder="Digite seu comentário" required></textarea><br>
    <button type="submit" class="btn-enviar">Enviar</button>
  </form>
  </div>
</div>
  <br>
  
</main>
  </div>

<!-- ===================== ⚠ ===================== -->


    <!-- SEU CÓDIGO COMEÇA A PARTIR DAQUI -->
  <!-- CONTEÚDO DO MAIN (Código 2 adaptado) -->

<!-- ===================== ⚠ ===================== -->
</x-layout>
  <!-- FOOTER -->
  <!-- <footer class="footer">
  <div class="footer-container">
    <div class="footer-links">
      <a href="https://cursos.ba.senac.br/">Cursos</a>
      <a href="https://cursos.ba.senac.br/faq">FAQ</a>
      <a href="https://www.ba.senac.br/Institucional/Sobre">Sobre</a>
    </div>
    <div class="footer-social">
      <a href="https://www.instagram.com/senacbahia/" target="_blank"><i class="bi bi-instagram"></i></a>
      <a href="https://www.linkedin.com/school/senac-bahia" target="_blank"><i class="bi bi-linkedin"></i></a>
      <a href="https://www.youtube.com/senacbahia" target="_blank"><i class="bi bi-youtube"></i></a>
    </div>
  </div>
  <div class="footer-bottom">
    © 2025 Senac. Todos os direitos reservados.
  </div>
  <a href="#" class="back-to-top botaoTopo custom-top-button" title="Voltar ao topo">
    <i class="bi bi-arrow-up"></i>
  </a>
</footer> -->

     <!-- BOTÃO WHATSAPP -->
  <a href="https://wa.me/557131864000" class="whatsapp-btn" target="_blank" title="Fale conosco pelo WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>



</body>
</html>
