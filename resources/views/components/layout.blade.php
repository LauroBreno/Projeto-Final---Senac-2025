 <!DOCTYPE html>
 <html lang="pt-br">

 <head>
     <meta charset="UTF-8" />
     <meta name="viewport" content="width=device-width, initial-scale=1.0" />
     <title>Repositório de PIs</title>

     <!-- Google Icons -->
     <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />

     <!-- Swiper -->
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

     <!-- Bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />

     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

     <!-- Estilos do Projeto -->
     @Vite(['resources/css/home.css', 'resources/css/pesquisa.css','resources/css/pi.css', 'resources/css/adicionar.css'])
 </head>

 <body>

     <!-- NAVBAR NOVA -->
     <nav class="navbar">
         <a href="/" class="logo-link">
           <img src="{{ asset('/Img/logo_colorida_senac.png') }}" alt="Logo do Senac" class="logo" />

         </a>
         <button class="hamburger" aria-label="Abrir menu" aria-expanded="false">☰</button>

         <div class="nav-container">
             <a href="/adicionar" class="nav-button">
                 <span class="icon-text"><i class="bi bi-plus-lg"></i> Submeter</span>
             </a>
             <a href="/" class="nav-button active">
                 <span class="icon-text"><i class="bi bi-house-door-fill"></i> Home</span>
             </a>
              @auth
             <a href="/logout" class="nav-button active">
                 <span class="icon-text"><i class="bi bi-box-arrow-left"></i> Logout</span>
             </a>
              @else
                    <a href="/login" class="nav-button active">
                 <span class="icon-text"><i class="bi bi-box-arrow-right"></i> Login</span>
             </a>
            @endauth

             <a href="/pesquisa" nav-button class="nav-button active">
                 <span class="icon-text"><i class="bi bi-search"></i> Pesquisar PI</span>
             </a>
         </div>
     </nav>



     {{$slot}}

     <!-- FOOTER NOVO -->
     <!-- FOOTER NOVO -->
     <footer class="footer">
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
     </footer>

     <!-- SCRIPTS -->
     @Vite(['resources/js/app.js', 'resources/js/pesquisa.js', 'resources/js/funcoes.js', 'resources/js/pi.js', 'resources/js/funcao.js'])

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
     <script src="/Js/pg_home.js"></script>
 </body>

 </html>