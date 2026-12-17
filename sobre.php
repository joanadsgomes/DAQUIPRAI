<?php
$paginaAtual = 'sobre';
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sobre nós · DAQUI PRAÍ</title>
    <meta name="description" content="Conheça a DAQUI PRAÍ: a nossa equipa, a forma como trabalhamos e os valores que nos guiam em cada mudança, de Coimbra para todo o país." />
    <link rel="icon" href="imagens/favicon.png" type="image/png" />
    <link rel="apple-touch-icon" href="imagens/apple-touch-icon.png" />

  
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
    />

 
    <link rel="stylesheet" href="css/icones.css" />

    
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>    <script src="js/tailwind-config.js"></script>


    <script src="js/menu.js" defer></script>
  </head>
<body class="bg-white font-sans text-primaria leading-relaxed antialiased">
    <?php require __DIR__ . '/inc/header.php'; ?>
    <main id="conteudo">

  
<section class="relative flex min-h-[14.75rem] items-center overflow-hidden bg-primaria md:min-h-[19rem]">


  <img
    src="imagens/coimbra_topo.webp"
    alt=""
    width="1650"
    height="620"
    fetchpriority="high"
    class="absolute inset-0 h-full w-full object-cover object-center"
  >


  <div
    aria-hidden="true"
    class="absolute inset-0 bg-gradient-to-r from-primaria/90 via-primaria/50 to-primaria/20"
  ></div>

  
  <div class="relative w-full px-4 sm:px-8 lg:px-16 py-14 md:py-20 text-white">

    <h1 class="mb-3 text-4xl md:text-5xl font-bold">
      Sobre nós
    </h1>

    <p class="text-base md:text-lg">
      Mais do que mudanças, são novas histórias.
    </p>

  </div>
</section>
        <section class="px-4 sm:px-8 lg:px-16 pt-10 md:pt-12 pb-8">

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-16 items-center">

      
        <div>
          <h2 class="text-2xl font-bold">
            A nossa história
          </h2>

        
          <div
            aria-hidden="true"
            class="mt-2 mb-5 h-1 w-10 bg-acento"
          ></div>

          <p class="mb-4 text-slate-600">
            A <strong class="text-primaria">DAQUI PRAÍ</strong>
            nasceu com um objetivo: tornar as mudanças mais simples,
            com um serviço de mudanças e transportes próximo,
            cuidado e organizado.
          </p>

          <p class="mb-4 text-slate-600">
            Em Coimbra, queremos fazer parte de cada novo começo.
            Sabemos que uma mudança envolve mais do que transportar
            caixas: envolve memórias, expectativas e os objetos
            que fazem parte da sua vida.
          </p>

          <p class="text-slate-600">
            Por isso, acompanhamos cada etapa com atenção e dedicação,
            para que chegue ao seu novo destino com tranquilidade.
          </p>
        </div>

        
        <img
          src="imagens/equipa.webp"
          alt="Equipa da DAQUI PRAÍ a preparar uma mudança"
          width="1200"
          height="960"
          loading="lazy"
          class="w-full aspect-[4/3] rounded-lg object-cover bg-slate-100"
        >

      </div>
    </section>
        <section class="px-4 sm:px-8 lg:px-16 pt-4 pb-10 md:pb-12">

      <h2 class="text-2xl font-bold">
        A nossa equipa
      </h2>

      <div
        aria-hidden="true"
        class="mt-2 mb-5 h-1 w-10 bg-acento"
      ></div>

      <p class="mb-7 max-w-2xl text-slate-600">
        Uma equipa dedicada e próxima de si, pronta para acompanhar
        todas as etapas da sua mudança.
      </p>

     
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <!-- Cartão 1 -->
        <article class="rounded-lg border border-slate-100 bg-white p-6 text-center shadow-sm transition duration-200 motion-safe:hover:-translate-y-1 hover:shadow-md">

          <svg
            class="mx-auto mb-4 size-10 text-primaria"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.7"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <circle cx="12" cy="7" r="4"></circle>
            <path d="M4 21v-2a8 8 0 0 1 16 0v2Z"></path>
          </svg>

          <h3 class="mb-2 text-base font-bold">
            Profissionais qualificados
          </h3>

          <p class="text-sm text-slate-600">
            Cuidamos dos seus bens em cada etapa da mudança.
          </p>

        </article>

        <!-- Cartão 2 -->
        <article class="rounded-lg border border-slate-100 bg-white p-6 text-center shadow-sm transition duration-200 motion-safe:hover:-translate-y-1 hover:shadow-md">

          <svg
            class="mx-auto mb-4 size-10 text-primaria"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.7"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6Z"></path>
            <path d="m8 12 3 3 5-6"></path>
          </svg>

          <h3 class="mb-2 text-base font-bold">
            Atendimento próximo
          </h3>

          <p class="text-sm text-slate-600">
            Ouvimos as suas necessidades e acompanhamos cada detalhe.
          </p>

        </article>

        <!-- Cartão 3 -->
        <article class="rounded-lg border border-slate-100 bg-white p-6 text-center shadow-sm transition duration-200 motion-safe:hover:-translate-y-1 hover:shadow-md">

          <svg
            class="mx-auto mb-4 size-10 text-primaria"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.7"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <circle cx="12" cy="7" r="3"></circle>
            <path d="M6 21v-3a6 6 0 0 1 12 0v3Z"></path>
            <path d="M5 5a3 3 0 0 0 0 6"></path>
            <path d="M19 5a3 3 0 0 1 0 6"></path>
            <path d="M3 20H1v-3a5 5 0 0 1 4-5"></path>
            <path d="M21 20h2v-3a5 5 0 0 0-4-5"></path>
          </svg>

          <h3 class="mb-2 text-base font-bold">
            Trabalho em equipa
          </h3>

          <p class="text-sm text-slate-600">
            Juntos, tornamos cada mudança mais simples e organizada.
          </p>

        </article>

        <!-- Cartão 4 -->
        <article class="rounded-lg border border-slate-100 bg-white p-6 text-center shadow-sm transition duration-200 motion-safe:hover:-translate-y-1 hover:shadow-md">

          <svg
            class="mx-auto mb-4 size-10 text-primaria"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.7"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path d="m12 2 3 6 7 1-5 5 1 8-6-4-6 4 1-8-5-5 7-1Z"></path>
          </svg>

          <h3 class="mb-2 text-base font-bold">
            Foco no cliente
          </h3>

          <p class="text-sm text-slate-600">
            A sua confiança e satisfação são a nossa prioridade.
          </p>

        </article>

      </div>
    </section>
        <section class="relative mx-4 sm:mx-8 lg:mx-16 mb-10 overflow-hidden rounded-lg bg-primaria">

  <!-- Fotografia de fundo -->
  <img
    src="imagens/coimbra_rodape.webp"
    alt=""
    width="1650"
    height="620"
    loading="lazy"
    class="absolute inset-0 h-full w-full object-cover object-center"
  >

  
  <div
    aria-hidden="true"
    class="absolute inset-0 bg-[linear-gradient(to_right,rgba(8,47,73,0.90),rgba(8,47,73,0.20))]"
  ></div>

 
  <div class="relative px-6 sm:px-10 py-10 md:py-14 text-white">

    <h2 class="mb-2 text-3xl sm:text-4xl font-bold italic">
      DAQUI PRAÍ
    </h2>

    <p class="text-base sm:text-lg">
      Juntos em todas as mudanças.
    </p>

  </div>

</section>

  </main>
        <?php require __DIR__ . '/inc/footer.php'; ?>
  </body>
</html>