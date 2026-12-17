<?php
$paginaAtual = 'servicos';
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Serviços · DAQUI PRAÍ</title>
    <meta name="description" content="Veja os serviços da DAQUI PRAÍ: mudanças residenciais e de escritório, transporte de peças e outros serviços, com o veículo certo para cada caso." />
    <link rel="icon" href="imagens/favicon.png" type="image/png" />
    <link rel="apple-touch-icon" href="imagens/apple-touch-icon.png" />

   
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
    />

  
    <link rel="stylesheet" href="css/icones.css" />

    
    <link rel="stylesheet" href="css/animacoes.css" />

  
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>    <script src="js/tailwind-config.js"></script>

    
    <script src="js/menu.js" defer></script>
  </head>

  <body class="bg-white text-slate-900 font-sans antialiased">
    
    
    <?php require __DIR__ . '/inc/header.php'; ?>

    <main id="conteudo">
      <!-- Imagem de abertura (igual à das páginas Sobre nós, Orçamento e Contactos) -->
      <section aria-labelledby="t-hero" class="relative flex min-h-[14.75rem] items-center overflow-hidden bg-primaria md:min-h-[19rem]">

        <img
          src="imagens/coimbra_topo.webp"
          alt=""
          width="1650"
          height="620"
          fetchpriority="high"
          class="absolute inset-0 h-full w-full object-cover object-center"
        />


        <div
          aria-hidden="true"
          class="absolute inset-0 bg-gradient-to-r from-primaria/90 via-primaria/50 to-primaria/20"
        ></div>


        <div class="relative w-full px-4 sm:px-8 lg:px-16 py-14 md:py-20 text-white">
          <h1 id="t-hero" class="mb-3 text-4xl md:text-5xl font-bold">
            Os nossos serviços
          </h1>

          <p class="max-w-md text-base md:text-lg">
            Soluções completas para todas as suas necessidades, com a qualidade que nos distingue.
          </p>
        </div>
      </section>
          
      <section aria-labelledby="t-tipos" class="px-4 sm:px-8 lg:px-16 pt-10 md:pt-12 pb-12">
       
        <span aria-hidden="true" class="mb-4 block h-1 w-20 rounded-full bg-acento"></span>
        <h2 id="t-tipos" class="text-3xl sm:text-4xl font-extrabold tracking-tight text-primaria">
          Tipos de serviços
        </h2>
        <p class="mt-2 text-slate-700">Escolha o serviço ideal para si e conte com a nossa equipa.</p>

        <ul class="mt-8 grid gap-6 lg:grid-cols-2">
         
          <li class="flex flex-col sm:flex-row overflow-hidden rounded-xl border border-slate-200 bg-slate-50 shadow-md">
            <img
              src="imagens/02_mudancas_residenciais.jpg"
              alt="Sala com sofá e caixas de mudança"
              width="549"
              height="243"
              loading="lazy"
              class="h-48 w-full object-cover sm:h-auto sm:min-h-[14rem] sm:w-2/5"
            />
            <div class="flex flex-1 flex-col items-start gap-3 p-6">
              
              <span class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-200/70">
                <span aria-hidden="true" class="ant-design--home-outlined text-2xl"></span>
              </span>
              <h3 class="text-lg font-bold text-primaria">Mudanças Residenciais</h3>
              <p class="text-sm text-slate-600">
                A sua casa, em boas mãos. Mudanças seguras e eficientes.
              </p>
              <a
                href="orcamento.php?tipo=residencial"
                class="mt-auto inline-flex items-center gap-2 rounded-full bg-acento px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-acento-escuro focus:outline-none focus-visible:ring-2 focus-visible:ring-acento focus-visible:ring-offset-2"
              >
                Pedir Orçamento<span class="sr-only"> para mudanças residenciais</span>
                <span aria-hidden="true">→</span>
              </a>
            </div>
          </li>

       
          <li class="flex flex-col sm:flex-row overflow-hidden rounded-xl border border-slate-200 bg-slate-50 shadow-md">
            <img
              src="imagens/03_mudancas_escritorio.jpg"
              alt="Escritório com secretárias, cadeiras e caixas"
              width="569"
              height="243"
              loading="lazy"
              class="h-48 w-full object-cover sm:h-auto sm:min-h-[14rem] sm:w-2/5"
            />
            <div class="flex flex-1 flex-col items-start gap-3 p-6">
              <span class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-200/70">
                <span aria-hidden="true" class="andrsrxn--chair-office text-2xl"></span>
              </span>
              <h3 class="text-lg font-bold text-primaria">Mudanças de Escritório</h3>
              <p class="text-sm text-slate-600">
                Minimize o impacto do seu negócio com uma mudança rápida e organizada.
              </p>
              <a
                href="orcamento.php?tipo=escritorio"
                class="mt-auto inline-flex items-center gap-2 rounded-full bg-acento px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-acento-escuro focus:outline-none focus-visible:ring-2 focus-visible:ring-acento focus-visible:ring-offset-2"
              >
                Pedir Orçamento<span class="sr-only"> para mudanças de escritório</span>
                <span aria-hidden="true">→</span>
              </a>
            </div>
          </li>

         
          <li class="flex flex-col sm:flex-row overflow-hidden rounded-xl border border-slate-200 bg-slate-50 shadow-md">
            <img
              src="imagens/quarto.webp"
              alt="Quarto de estudante com secretária e caixas"
              width="388"
              height="242"
              loading="lazy"
              class="h-48 w-full object-cover sm:h-auto sm:min-h-[14rem] sm:w-2/5"
            />
            <div class="flex flex-1 flex-col items-start gap-3 p-6">
              <span class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-200/70">
                <span aria-hidden="true" class="cbi--rooms-bedroom text-2xl"></span>
              </span>
              <h3 class="text-lg font-bold text-primaria">Quartos de Estudantes</h3>
              <p class="text-sm text-slate-600">
                Soluções práticas para mudanças de quartos, com flexibilidade e rapidez.
              </p>
              <a
                href="orcamento.php?tipo=estudantes"
                class="mt-auto inline-flex items-center gap-2 rounded-full bg-acento px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-acento-escuro focus:outline-none focus-visible:ring-2 focus-visible:ring-acento focus-visible:ring-offset-2"
              >
                Pedir Orçamento<span class="sr-only"> para quartos de estudantes</span>
                <span aria-hidden="true">→</span>
              </a>
            </div>
          </li>

          
          <li class="flex flex-col sm:flex-row overflow-hidden rounded-xl border border-slate-200 bg-slate-50 shadow-md">
            <img
              src="imagens/pacotes.webp"
              alt="Caixas de cartão empilhadas junto a uma planta"
              width="380"
              height="255"
              loading="lazy"
              class="h-48 w-full object-cover sm:h-auto sm:min-h-[14rem] sm:w-2/5"
            />
            <div class="flex flex-1 flex-col items-start gap-3 p-6">
              <span class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-200/70">
                <span aria-hidden="true" class="boxicons--package-filled text-2xl"></span>
              </span>
              <h3 class="text-lg font-bold text-primaria">Pequenas Mudanças</h3>
              <p class="text-sm text-slate-600">
                Transportes de poucos itens, com a mesma dedicação e profissionalismo.
              </p>
              <a
                href="orcamento.php?tipo=pequenas"
                class="mt-auto inline-flex items-center gap-2 rounded-full bg-acento px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-acento-escuro focus:outline-none focus-visible:ring-2 focus-visible:ring-acento focus-visible:ring-offset-2"
              >
                Pedir Orçamento<span class="sr-only"> para pequenas mudanças</span>
                <span aria-hidden="true">→</span>
              </a>
            </div>
          </li>
        </ul>
      </section>
                  
      
      <section aria-labelledby="t-complementares" class="px-4 sm:px-8 lg:px-16 pb-12">
        <!-- Título com o traço laranja por baixo -->
        <h2
          id="t-complementares"
          class="inline-block border-b-[3px] border-acento pb-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-primaria"
        >
          Serviços complementares
        </h2>
        <p class="mt-3 font-medium text-primaria">
          Facilitamos ainda mais o seu processo de mudança.
        </p>

        <ul class="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-4">
          
          <li
            class="flex flex-col items-center justify-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-6 text-center shadow-sm"
          >
            <span aria-hidden="true" class="boxicons--package-filled text-4xl"></span>
            <h3 class="text-sm sm:text-base font-semibold text-primaria">Embalamento de bens</h3>
          </li>

          
          <li
            class="flex flex-col items-center justify-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-6 text-center shadow-sm"
          >
            <span aria-hidden="true" class="game-icons--hand-truck text-4xl"></span>
            <h3 class="text-sm sm:text-base font-semibold text-primaria">
              Desmontagem e montagem de móveis
            </h3>
          </li>

          
          <li
            class="flex flex-col items-center justify-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-6 text-center shadow-sm"
          >
            <span aria-hidden="true" class="picon--piano text-4xl"></span>
            <h3 class="text-sm sm:text-base font-semibold text-primaria">
              Transporte de pianos e objetos especiais
            </h3>
          </li>

          
          <li
            class="flex flex-col items-center justify-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-6 text-center shadow-sm"
          >
            <span aria-hidden="true" class="boxicons--package-filled text-4xl"></span>
            <h3 class="text-sm sm:text-base font-semibold text-primaria">Material de embalagem</h3>
          </li>
        </ul>
      </section>

      
      <section aria-labelledby="t-recomendacao" class="px-4 sm:px-8 lg:px-16 pb-12">
        <div class="relative overflow-hidden rounded-2xl bg-primaria shadow-lg">
          
          <img
            src="imagens/coimbra.webp"
            alt=""
            width="1920"
            height="720"
            loading="lazy"
            class="absolute inset-0 h-full w-full object-cover"
          />
          
          <div class="absolute inset-0 bg-gradient-to-r from-primaria/85 via-primaria/50 to-transparent"></div>

          
          <div class="relative flex flex-col gap-6 p-6 sm:p-8 md:flex-row md:items-center">
            <span aria-hidden="true" class="mdi--map-marker-path shrink-0 text-6xl"></span>

           
            <span aria-hidden="true" class="hidden md:block h-16 w-px bg-white/40"></span>

            <div class="flex-1">
              <h2 id="t-recomendacao" class="text-2xl font-bold text-white">
                O serviço certo, para si.
              </h2>
              <p class="mt-2 max-w-2xl text-sm sm:text-base text-white/85">
                Utilize o nosso sistema de recomendação e receba a melhor solução, de acordo com o
                seu tipo de mudança, localização e necessidades.
              </p>
            </div>

            <a
              href="orcamento.php#recomendacao"
              class="inline-flex w-full md:w-auto shrink-0 items-center justify-center gap-2 rounded-full bg-acento px-6 py-3 text-sm font-semibold text-white shadow hover:bg-acento-escuro focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
            >
              Descobrir recomendação <span aria-hidden="true">→</span>
            </a>
          </div>
        </div>
      </section>

            
      <section aria-labelledby="t-vantagens" class="px-4 sm:px-8 lg:px-16 pb-12">
        <!-- Título só para leitores de ecrã -->
        <h2 id="t-vantagens" class="sr-only">As nossas vantagens</h2>

        
        <div
          class="carrossel overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_8%,black_92%,transparent)]"
        >
        
          <div class="carrossel-faixa flex w-max">
            
            <ul class="flex shrink-0">
              <li class="flex items-center gap-3 border-r border-slate-200 px-8">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-100">
                  <span aria-hidden="true" class="bi--shield-check text-2xl"></span>
                </span>
                <p class="text-sm text-primaria whitespace-nowrap">
                  <strong class="block font-semibold">Segurança</strong>
                  em todas as etapas
                </p>
              </li>
              <li class="flex items-center gap-3 border-r border-slate-200 px-8">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-100">
                  <span aria-hidden="true" class="akar-icons--clock text-2xl"></span>
                </span>
                <p class="text-sm text-primaria whitespace-nowrap">
                  <strong class="block font-semibold">Pontualidade</strong>
                  garantida
                </p>
              </li>
              <li class="flex items-center gap-3 border-r border-slate-200 px-8">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-100">
                  <span aria-hidden="true" class="mdi--account-group text-2xl"></span>
                </span>
                <p class="text-sm text-primaria whitespace-nowrap">
                  <strong class="block font-semibold">Equipa especializada</strong>
                  e de confiança
                </p>
              </li>
              <li class="flex items-center gap-3 border-r border-slate-200 px-8">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-100">
                  <span aria-hidden="true" class="akar-icons--star text-2xl"></span>
                </span>
                <p class="text-sm text-primaria whitespace-nowrap">
                  <strong class="block font-semibold">A sua satisfação</strong>
                  é a nossa prioridade
                </p>
              </li>
            </ul>

           
            <ul class="flex shrink-0" aria-hidden="true">
              <li class="flex items-center gap-3 border-r border-slate-200 px-8">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-100">
                  <span class="bi--shield-check text-2xl"></span>
                </span>
                <p class="text-sm text-primaria whitespace-nowrap">
                  <strong class="block font-semibold">Segurança</strong>
                  em todas as etapas
                </p>
              </li>
              <li class="flex items-center gap-3 border-r border-slate-200 px-8">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-100">
                  <span class="akar-icons--clock text-2xl"></span>
                </span>
                <p class="text-sm text-primaria whitespace-nowrap">
                  <strong class="block font-semibold">Pontualidade</strong>
                  garantida
                </p>
              </li>
              <li class="flex items-center gap-3 border-r border-slate-200 px-8">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-100">
                  <span class="mdi--account-group text-2xl"></span>
                </span>
                <p class="text-sm text-primaria whitespace-nowrap">
                  <strong class="block font-semibold">Equipa especializada</strong>
                  e de confiança
                </p>
              </li>
              <li class="flex items-center gap-3 border-r border-slate-200 px-8">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-100">
                  <span class="akar-icons--star text-2xl"></span>
                </span>
                <p class="text-sm text-primaria whitespace-nowrap">
                  <strong class="block font-semibold">A sua satisfação</strong>
                  é a nossa prioridade
                </p>
              </li>
            </ul>
          </div>
        </div>
      </section>

            
      <section aria-labelledby="t-pronto" class="px-4 sm:px-8 lg:px-16 pb-12">
        <div class="flex flex-col md:flex-row md:items-center overflow-hidden rounded-2xl bg-slate-100 shadow-md">
          <!-- Fotografia: em cima no telemóvel, à esquerda no computador -->
          <div class="relative h-40 shrink-0 md:h-auto md:min-h-[10rem] md:self-stretch md:w-1/3">
            <img
              src="imagens/02_mudancas_residenciais.jpg"
              alt=""
              width="549"
              height="243"
              loading="lazy"
              class="absolute inset-0 h-full w-full object-cover"
            />
            
            <div
              class="absolute inset-0 bg-gradient-to-b md:bg-gradient-to-r from-transparent via-transparent to-slate-100"
            ></div>
          </div>

          
          <div class="flex flex-1 flex-col gap-6 p-6 sm:p-8 md:flex-row md:items-center md:justify-between">
            <div>
              <h2 id="t-pronto" class="text-2xl sm:text-3xl font-extrabold tracking-tight text-primaria">
                Pronto para mudar?
              </h2>
              <p class="mt-2 text-slate-700">
                Peça já o seu orçamento gratuito e sem compromisso.
              </p>
            </div>

            <a
              href="orcamento.php"
              class="inline-flex w-full md:w-auto shrink-0 items-center justify-center gap-2 rounded-full bg-acento px-6 py-3 font-semibold text-white shadow-md hover:bg-acento-escuro focus:outline-none focus-visible:ring-2 focus-visible:ring-acento focus-visible:ring-offset-2"
            >
              Pedir Orçamento <span aria-hidden="true"></span>
            </a>
          </div>
        </div>
      </section>
   
      </main>

    <?php require __DIR__ . '/inc/footer.php'; ?>
  </body>
</html>