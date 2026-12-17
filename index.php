<?php
$paginaAtual = 'inicio';
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Início · DAQUI PRAÍ</title>
    <meta name="description" content="Mudanças residenciais e de escritório em Coimbra e em todo o país. Peça online um orçamento rápido e sem compromisso à DAQUI PRAÍ." />
    <link rel="icon" href="imagens/favicon.png" type="image/png" />
    <link rel="apple-touch-icon" href="imagens/apple-touch-icon.png" />

    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
    />
    
    <!-- Ícones -->
    <link rel="stylesheet" href="css/icones.css" />

    <!-- Animações -->
    <link rel="stylesheet" href="css/animacoes.css" />
    
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>    <script src="js/tailwind-config.js"></script>

    
    <script src="js/menu.js" defer></script>
  </head>

  <body class="bg-white text-slate-900 font-sans antialiased">
    
    <?php require __DIR__ . '/inc/header.php'; ?>


    <main id="conteudo">

  
  <section
    aria-labelledby="t-hero"
    class="relative overflow-hidden bg-primaria"
  >

    <img
      src="imagens/img_servicos.webp"
      alt=""
      width="1672"
      height="941"
      fetchpriority="high"
      class="absolute inset-0 h-full w-full object-cover object-[center_70%]"
    >

    
    <div
      aria-hidden="true"
      class="absolute inset-0 bg-gradient-to-r from-primaria/95 via-primaria/65 to-primaria/10"
    ></div>

    <div class="relative mx-auto max-w-7xl px-4 pb-24 pt-14 sm:px-8 sm:pt-20 lg:px-16 lg:pb-28 lg:pt-24">

      <div class="max-w-2xl">

        <h1
          id="t-hero"
          class="text-4xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl"
        >
          A sua mudança,
          <span class="block text-acento-claro">
            o nosso compromisso.
          </span>
        </h1>

        <p class="mt-5 max-w-lg text-base leading-relaxed text-white sm:text-lg">
          Soluções completas para todas as suas necessidades,
          com a qualidade que nos distingue.
        </p>

        <a
          href="servicos.php"
          class="mt-7 inline-flex items-center justify-center rounded-2xl bg-acento px-7 py-3 font-semibold text-white shadow-md transition hover:bg-acento-escuro focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
        >
          Ver serviços 
        </a>

      </div>
    </div>

   
    <svg
      viewBox="0 0 1440 90"
      preserveAspectRatio="none"
      aria-hidden="true"
      class="absolute bottom-0 left-0 h-12 w-full sm:h-16"
    >
      <path
        fill="#f97316"
        d="M0,5 C220,35 370,90 700,65 C1000,45 1200,70 1440,35 L1440,90 L0,90 Z"
      ></path>

      <path
        fill="#ffffff"
        d="M0,30 C300,70 650,100 1000,65 C1200,45 1300,55 1440,35 L1440,90 L0,90 Z"
      ></path>
    </svg>

  </section>


  <section
    aria-labelledby="t-vantagens"
    class="mx-auto max-w-7xl px-4 py-8 sm:px-8 lg:px-16"
  >

    <h2 id="t-vantagens" class="sr-only">
      As nossas vantagens
    </h2>

    <ul class="grid grid-cols-2 gap-x-4 gap-y-8 text-center md:grid-cols-4">

      <li class="flex flex-col items-center gap-3 px-2">
        <span
          aria-hidden="true"
          class="flex h-10 w-10 items-center justify-center rounded-full bg-primaria text-lg font-bold text-white"
        >✓</span>
        <h3 class="font-bold text-primaria">
          Segurança
        </h3>
        <p class="text-sm text-slate-600">
          Os seus bens em boas mãos.
        </p>
      </li>

      <li class="flex flex-col items-center gap-3 px-2 md:border-l md:border-slate-200">
        <span
          aria-hidden="true"
          class="flex h-10 w-10 items-center justify-center rounded-full bg-primaria text-lg font-bold text-white"
        >✓</span>
        <h3 class="font-bold text-primaria">
          Pontualidade
        </h3>
        <p class="text-sm text-slate-600">
          Cumprimos os prazos.
        </p>
      </li>

      <li class="flex flex-col items-center gap-3 px-2 md:border-l md:border-slate-200">
        <span
          aria-hidden="true"
          class="flex h-10 w-10 items-center justify-center rounded-full bg-primaria text-lg font-bold text-white"
        >✓</span>
        <h3 class="font-bold text-primaria">
          Equipa especializada
        </h3>
        <p class="text-sm text-slate-600">
          Profissionais de confiança.
        </p>
      </li>

      <li class="flex flex-col items-center gap-3 px-2 md:border-l md:border-slate-200">
        <span
          aria-hidden="true"
          class="flex h-10 w-10 items-center justify-center rounded-full bg-primaria text-lg font-bold text-white"
        >✓</span>
        <h3 class="font-bold text-primaria">
          A sua satisfação
        </h3>
        <p class="text-sm text-slate-600">
          É a nossa prioridade.
        </p>
      </li>

    </ul>
  </section>

   
  <section
    aria-labelledby="t-servicos"
    class="mx-auto max-w-7xl px-4 py-8 sm:px-8 lg:px-16"
  >

    <div class="grid gap-7 xl:grid-cols-[200px_1fr] xl:items-center">

     
      <div>

        <div
          aria-hidden="true"
          class="mb-3 h-1 w-12 bg-acento-claro"
        ></div>

        <h2
          id="t-servicos"
          class="text-3xl font-extrabold leading-tight text-primaria"
        >
          Os nossos serviços
        </h2>

        <p class="mt-4 text-slate-600">
          Soluções flexíveis, adaptadas às suas necessidades.
        </p>

        <a
          href="servicos.php"
          class="mt-5 inline-flex rounded-full border-2 border-acento px-4 py-2 text-sm font-semibold text-acento-escuro transition hover:bg-acento hover:text-white"
        >
          Conheça os serviços →
        </a>

      </div>

      <!-- Quatro cartões -->
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">

        <!-- Residenciais -->
        <article class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition duration-200 hover:shadow-lg motion-safe:hover:-translate-y-1">

          <img
            src="imagens/destaques1.jpeg"
            alt="Caixas de mudança numa sala"
            width="1024"
            height="576"
            loading="lazy"
            class="aspect-[4/3] w-full object-cover"
          >

          <div class="p-5 text-center">
            <h3 class="font-bold leading-tight text-primaria">
              Mudanças residenciais
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-slate-600">
              Deixe a sua mudança connosco, com todo o cuidado
              e atenção.
            </p>
          </div>

        </article>

        <!-- Escritórios -->
        <article class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition duration-200 hover:shadow-lg motion-safe:hover:-translate-y-1">

          <img
            src="imagens/destaques2.jpeg"
            alt="Escritório com mesa de reuniões e cadeiras"
            width="1024"
            height="576"
            loading="lazy"
            class="aspect-[4/3] w-full object-cover"
          >

          <div class="p-5 text-center">
            <h3 class="font-bold leading-tight text-primaria">
              Mudanças de escritório
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-slate-600">
              Planeamos a sua mudança para reduzir o impacto
              no trabalho.
            </p>
          </div>

        </article>

        <!-- Transportes -->
        <article class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition duration-200 hover:shadow-lg motion-safe:hover:-translate-y-1">



          <img
            src="imagens/destaques3.webp"
            alt="Veículo de transporte de equipamento"
            width="1200"
            height="675"
            loading="lazy"
            class="aspect-[4/3] w-full object-cover"
          >

          <div class="p-5 text-center">
            <h3 class="font-bold leading-tight text-primaria">
              Transportes e pequenas mudanças
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-slate-600">
              Transportamos o que precisa, com toda a segurança.
            </p>
          </div>

        </article>

        <!-- Embalamento -->
        <article class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition duration-200 hover:shadow-lg motion-safe:hover:-translate-y-1">

          <img
            src="imagens/destaques1.jpeg"
            alt="Caixas para proteger os bens durante a mudança"
            width="1024"
            height="576"
            loading="lazy"
            class="aspect-[4/3] w-full object-cover"
          >

          <div class="p-5 text-center">
            <h3 class="font-bold leading-tight text-primaria">
              Embalamento e montagem
            </h3>

            <p class="mt-3 text-sm leading-relaxed text-slate-600">
              Deixe o trabalho connosco: embalamos e montamos.
            </p>
          </div>

        </article>

      </div>
    </div>
  </section>


  
  <section
    aria-labelledby="t-recomendacao"
    class="mx-auto max-w-7xl px-4 py-5 sm:px-8 lg:px-16"
  >

    <div class="rounded-3xl bg-gradient-to-br from-sky-100 to-blue-200 p-6 sm:p-8">

      <h2
        id="t-recomendacao"
        class="text-2xl font-extrabold text-primaria sm:text-3xl"
      >
        Não sabe que serviço escolher?
      </h2>

      <p class="mt-3 max-w-xl text-primaria">
        Responda a uma pergunta e descubra uma solução
        para a sua mudança.
      </p>

      
      <details class="mt-5">

        <summary class="w-fit cursor-pointer rounded-2xl bg-acento px-6 py-3 font-semibold text-white hover:bg-acento-escuro">
          Descobrir recomendação
        </summary>

        <div class="mt-5 max-w-xl rounded-2xl bg-white p-5">

          <label
            for="necessidade"
            class="mb-3 block font-semibold text-primaria"
          >
            O que precisa de fazer?
          </label>

          <select
            id="necessidade"
            class="w-full rounded-lg border border-slate-300 bg-white p-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-acento-claro"
          >
            <option value="">Escolha uma opção</option>
            <option value="casa">Mudar de casa</option>
            <option value="escritorio">Mudar de escritório</option>
            <option value="transporte">Transportar poucos objetos</option>
            <option value="embalar">Embalar ou montar mobiliário</option>
            <option value="outra">Outra</option>
          </select>

          <p
            id="resposta-servico"
            aria-live="polite"
            class="mt-4 leading-relaxed text-slate-700"
          ></p>

          <a
            id="pedir-servico"
            href="orcamento.php"
            class="mt-4 hidden font-semibold text-acento-escuro underline"
          >
            Pedir orçamento →
          </a>
          
           
          <div id="outra-recomendacao" class="mt-4 hidden">
            <p class="mt-2 text-sm text-slate-600">
              Experimente o nosso sistema de recomendação.
            </p>
            <a
              href="orcamento.php#recomendacao"
              class="font-semibold text-acento-escuro underline"
            >
              Descobrir recomendação →
            </a>
          </div>
        </div>
      </details>

    </div>
  </section>



<!-- testemunhos -->
<section
  aria-labelledby="t-testemunhos"
  class="mx-auto max-w-7xl px-4 py-8 sm:px-8 lg:px-16"
>

 
  <div aria-hidden="true" class="mb-3 h-1 w-12 bg-acento-claro"></div>

  <h2 id="t-testemunhos" class="text-2xl font-extrabold text-primaria sm:text-3xl">
    O que dizem os nossos clientes?
  </h2>

  <p class="mt-2 text-slate-600">A confiança de quem já mudou connosco.</p>

 

  
  <div
    class="carrossel mt-4 overflow-hidden motion-reduce:overflow-x-auto [mask-image:linear-gradient(to_right,transparent,black_6%,black_94%,transparent)] focus:outline-none focus-visible:ring-2 focus-visible:ring-acento"
    tabindex="0"
    role="region"
    aria-label="Testemunhos de clientes"
  >

    
    <div class="carrossel-faixa flex w-max py-6">

     
      <div class="flex shrink-0">

        <!-- Testemunho 1 -->
        <article class="mr-6 flex w-72 shrink-0 flex-col rounded-2xl border border-slate-100 bg-white p-6 shadow-lg sm:w-80">
          <span aria-hidden="true" class="text-5xl font-extrabold leading-none text-acento-claro">“</span>
          <blockquote class="mt-1 flex-1 text-sm leading-relaxed text-slate-700">
            Serviço impecável! Uma equipa muito profissional e prestável. A mudança correu de
            forma tranquila do início ao fim.
          </blockquote>
          <div class="mt-5 flex items-center gap-3 border-t border-slate-100 pt-4">
            <span aria-hidden="true" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primaria text-sm font-bold text-white">AS</span>
            <div>
              <p class="font-bold text-primaria">Ana Silva</p>
              <p class="text-xs text-slate-500">Mudança residencial</p>
              <p role="img" aria-label="5 de 5 estrelas" class="mt-0.5 text-sm tracking-wide text-acento-claro">★★★★★</p>
            </div>
          </div>
        </article>

        <!-- Testemunho 2 -->
        <article class="mr-6 flex w-72 shrink-0 flex-col rounded-2xl border border-slate-100 bg-white p-6 shadow-lg sm:w-80">
          <span aria-hidden="true" class="text-5xl font-extrabold leading-none text-acento-claro">“</span>
          <blockquote class="mt-1 flex-1 text-sm leading-relaxed text-slate-700">
            Mudança feita com rapidez e cuidado. Conseguimos organizar o novo escritório sem
            complicações. Excelente atendimento!
          </blockquote>
          <div class="mt-5 flex items-center gap-3 border-t border-slate-100 pt-4">
            <span aria-hidden="true" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primaria text-sm font-bold text-white">JC</span>
            <div>
              <p class="font-bold text-primaria">João Costa</p>
              <p class="text-xs text-slate-500">Mudança de escritório</p>
              <p role="img" aria-label="5 de 5 estrelas" class="mt-0.5 text-sm tracking-wide text-acento-claro">★★★★★</p>
            </div>
          </div>
        </article>

        <!-- Testemunho 3 -->
        <article class="mr-6 flex w-72 shrink-0 flex-col rounded-2xl border border-slate-100 bg-white p-6 shadow-lg sm:w-80">
          <span aria-hidden="true" class="text-5xl font-extrabold leading-none text-acento-claro">“</span>
          <blockquote class="mt-1 flex-1 text-sm leading-relaxed text-slate-700">
            Muito satisfeita com a DAQUI PRAÍ! Os meus móveis chegaram bem protegidos e a equipa
            tornou todo o processo muito mais fácil.
          </blockquote>
          <div class="mt-5 flex items-center gap-3 border-t border-slate-100 pt-4">
            <span aria-hidden="true" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primaria text-sm font-bold text-white">MS</span>
            <div>
              <p class="font-bold text-primaria">Maria Santos</p>
              <p class="text-xs text-slate-500">Transporte de mobiliário</p>
              <p role="img" aria-label="5 de 5 estrelas" class="mt-0.5 text-sm tracking-wide text-acento-claro">★★★★★</p>
            </div>
          </div>
        </article>

        <!-- Testemunho 4 -->
        <article class="mr-6 flex w-72 shrink-0 flex-col rounded-2xl border border-slate-100 bg-white p-6 shadow-lg sm:w-80">
          <span aria-hidden="true" class="text-5xl font-extrabold leading-none text-acento-claro">“</span>
          <blockquote class="mt-1 flex-1 text-sm leading-relaxed text-slate-700">
            O serviço de embalamento foi uma grande ajuda. Tudo chegou em boas condições e a
            montagem ficou feita com muito cuidado.
          </blockquote>
          <div class="mt-5 flex items-center gap-3 border-t border-slate-100 pt-4">
            <span aria-hidden="true" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primaria text-sm font-bold text-white">PA</span>
            <div>
              <p class="font-bold text-primaria">Pedro Almeida</p>
              <p class="text-xs text-slate-500">Embalamento e montagem</p>
              <p role="img" aria-label="5 de 5 estrelas" class="mt-0.5 text-sm tracking-wide text-acento-claro">★★★★★</p>
            </div>
          </div>
        </article>

      </div>

      <div class="flex shrink-0 motion-reduce:hidden" aria-hidden="true">

        <article class="mr-6 flex w-72 shrink-0 flex-col rounded-2xl border border-slate-100 bg-white p-6 shadow-lg sm:w-80">
          <span class="text-5xl font-extrabold leading-none text-acento-claro">“</span>
          <blockquote class="mt-1 flex-1 text-sm leading-relaxed text-slate-700">
            Serviço impecável! Uma equipa muito profissional e prestável. A mudança correu de
            forma tranquila do início ao fim.
          </blockquote>
          <div class="mt-5 flex items-center gap-3 border-t border-slate-100 pt-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primaria text-sm font-bold text-white">AS</span>
            <div>
              <p class="font-bold text-primaria">Ana Silva</p>
              <p class="text-xs text-slate-500">Mudança residencial</p>
              <p class="mt-0.5 text-sm tracking-wide text-acento-claro">★★★★★</p>
            </div>
          </div>
        </article>

        <article class="mr-6 flex w-72 shrink-0 flex-col rounded-2xl border border-slate-100 bg-white p-6 shadow-lg sm:w-80">
          <span class="text-5xl font-extrabold leading-none text-acento-claro">“</span>
          <blockquote class="mt-1 flex-1 text-sm leading-relaxed text-slate-700">
            Mudança feita com rapidez e cuidado. Conseguimos organizar o novo escritório sem
            complicações. Excelente atendimento!
          </blockquote>
          <div class="mt-5 flex items-center gap-3 border-t border-slate-100 pt-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primaria text-sm font-bold text-white">JC</span>
            <div>
              <p class="font-bold text-primaria">João Costa</p>
              <p class="text-xs text-slate-500">Mudança de escritório</p>
              <p class="mt-0.5 text-sm tracking-wide text-acento-claro">★★★★★</p>
            </div>
          </div>
        </article>

        <article class="mr-6 flex w-72 shrink-0 flex-col rounded-2xl border border-slate-100 bg-white p-6 shadow-lg sm:w-80">
          <span class="text-5xl font-extrabold leading-none text-acento-claro">“</span>
          <blockquote class="mt-1 flex-1 text-sm leading-relaxed text-slate-700">
            Muito satisfeita com a DAQUI PRAÍ! Os meus móveis chegaram bem protegidos e a equipa
            tornou todo o processo muito mais fácil.
          </blockquote>
          <div class="mt-5 flex items-center gap-3 border-t border-slate-100 pt-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primaria text-sm font-bold text-white">MS</span>
            <div>
              <p class="font-bold text-primaria">Maria Santos</p>
              <p class="text-xs text-slate-500">Transporte de mobiliário</p>
              <p class="mt-0.5 text-sm tracking-wide text-acento-claro">★★★★★</p>
            </div>
          </div>
        </article>

        <article class="mr-6 flex w-72 shrink-0 flex-col rounded-2xl border border-slate-100 bg-white p-6 shadow-lg sm:w-80">
          <span class="text-5xl font-extrabold leading-none text-acento-claro">“</span>
          <blockquote class="mt-1 flex-1 text-sm leading-relaxed text-slate-700">
            O serviço de embalamento foi uma grande ajuda. Tudo chegou em boas condições e a
            montagem ficou feita com muito cuidado.
          </blockquote>
          <div class="mt-5 flex items-center gap-3 border-t border-slate-100 pt-4">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primaria text-sm font-bold text-white">PA</span>
            <div>
              <p class="font-bold text-primaria">Pedro Almeida</p>
              <p class="text-xs text-slate-500">Embalamento e montagem</p>
              <p class="mt-0.5 text-sm tracking-wide text-acento-claro">★★★★★</p>
            </div>
          </div>
        </article>

      </div>
    </div>
  </div>

</section>
  
 
  <section
    aria-labelledby="t-chamada"
    class="mx-auto max-w-7xl px-4 pb-12 pt-3 sm:px-8 lg:px-16"
  >

    <div class="overflow-hidden rounded-3xl bg-primaria md:grid md:grid-cols-2">

      <div class="px-6 py-9 text-white sm:px-8">

        <h2
          id="t-chamada"
          class="text-3xl font-extrabold"
        >
          Pronto para mudar?
        </h2>

        <p class="mt-3 text-white/90">
          Peça já o seu orçamento gratuito e sem compromisso.
        </p>

        <a
          href="orcamento.php"
          class="mt-6 inline-flex rounded-2xl bg-acento px-6 py-3 font-semibold text-white transition hover:bg-acento-escuro focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
        >
          Pedir orçamento →
        </a>

      </div>

      <div class="relative min-h-[200px] border-t-4 border-acento-claro md:border-l-4 md:border-t-0">

        <img
          src="imagens/destaques1.jpeg"
          alt="Caixas preparadas para uma mudança"
          width="1024"
          height="576"
          loading="lazy"
          class="absolute inset-0 h-full w-full object-cover"
        >

      </div>
    </div>
  </section>

</main>
    <?php require __DIR__ . '/inc/footer.php'; ?>
   
    <script>
      (() => {
        const necessidade = document.getElementById('necessidade');
        const resposta = document.getElementById('resposta-servico');
        const pedirServico = document.getElementById('pedir-servico');
        const outraRecomendacao = document.getElementById('outra-recomendacao');

        const recomendacoes = {
          casa:
            'Recomendamos Mudanças Residenciais: apoio no transporte dos seus móveis e bens para a nova casa.',

          escritorio:
            'Recomendamos Mudanças de Escritório: organização e transporte do mobiliário e equipamento de trabalho.',

          transporte:
            'Recomendamos Transportes e Pequenas Mudanças: uma solução para transportar poucos móveis ou objetos.',

          embalar:
            'Recomendamos Embalamento e Montagem: ajuda a proteger os seus bens e a montar o mobiliário.'
        };

        necessidade.addEventListener('change', function () {
          const escolha = necessidade.value;
          const escolheuOutra = escolha === 'outra';

          // Frase da recomendação (fica vazia na opção "Outra")
          resposta.textContent = recomendacoes[escolha] || '';

          // "Pedir orçamento": nas quatro opções originais
          pedirServico.classList.toggle('hidden', !escolha || escolheuOutra);

          // Botão "Descobrir recomendação" + texto: só na opção "Outra"
          outraRecomendacao.classList.toggle('hidden', !escolheuOutra);
        });
      })();
    </script>

</body>
</html>