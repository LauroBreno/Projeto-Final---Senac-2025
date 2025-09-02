/*JavaScript adicionado para rolagem seta em "midias"*/

    function toggleInfo(infoId, setaId) {
  const info = document.getElementById(infoId);
  const seta = document.getElementById(setaId);

  info.classList.toggle("visible");
  seta.classList.toggle("girada");
}



/* MOdal para imagens em "Mídias" */
  var modal = document.getElementById("myModal");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");

    // Para todas as imagens com a classe modal-trigger
    var images = document.querySelectorAll(".modal-trigger");

    images.forEach(function(img) {
      img.addEventListener("click", function() {
        modal.style.display = "block";
        modalImg.src = this.src;
        captionText.innerHTML = this.alt;
      });
    });

    // Fecha o modal ao clicar no X
    var span = document.getElementsByClassName("close")[0];
    span.onclick = function() {
      modal.style.display = "none";
    }

    // Fecha o modal ao clicar no X
    document.addEventListener("keydown", function(event) {
    if (event.key === "Escape") {
    modal.style.display = "none";
    }
    });
    // Fecha o modal ao clicar fora da imagem
    window.onclick = function(event) {
      if (event.target == modal) {
        modal.style.display = "none";
      }
    }

    

  // Simulando o nome do usuário autenticado
const nomeUsuarioAutenticado = "UsuárioLogado";

// Lista de palavras proibidas
const palavrasProibidas = ["idiota", "idiotas", "burro", "burros", "merda", "caralho", "porra"];

// Verifica se o texto contém alguma palavra ofensiva
function contemPalavraProibida(texto) {
  const regex = new RegExp(`\\b(${palavrasProibidas.join("|")})\\b`, "i");
  return regex.test(texto);
}

// Mostra o formulário de comentário
function mostrarFormulario() {
  document.getElementById("formularioComentario").style.display = "block";
  document.querySelector(".btn-comentar").style.display = "none";
  document.getElementById("mensagemComentario").focus();
}

// Lida com o envio do comentário
document.getElementById("formularioComentario").addEventListener("submit", function(e) {
  e.preventDefault();
  const mensagem = document.getElementById("mensagemComentario").value.trim();

  if (mensagem) {
    if (contemPalavraProibida(mensagem)) {
      alert("Seu comentário contém palavras ofensivas e não pode ser enviado.");
      return;
    }

    const agora = new Date();
    const data = agora.toLocaleDateString("pt-BR");
    const hora = agora.toLocaleTimeString("pt-BR", { hour: "2-digit", minute: "2-digit" });

  const dataHoraAtual = `${data} ${hora}`;


    const novoComentario = document.createElement("div");
    novoComentario.className = "pi-comment";
    novoComentario.innerHTML = `
      <img class="pi-avatar" src="/Img/pg_pi/avatar1.webp" alt="Avatar">
      <div class="pi-comentario-conteudo">
        <strong>${nomeUsuarioAutenticado}:</strong> ${mensagem}
        <span class="pi-data">${dataHoraAtual}</span>
      </div>
    `;

    document.querySelector(".pi-comments").insertBefore(
      novoComentario,
      document.querySelector(".btn-comentar")
    );

    this.reset();
    document.getElementById("formularioComentario").style.display = "none";
    document.querySelector(".btn-comentar").style.display = "inline-block";
  }
});