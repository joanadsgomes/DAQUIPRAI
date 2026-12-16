<?php

$paginaAtual = 'contactos';

date_default_timezone_set('Europe/Lisbon');
session_start();

// Assuntos do formulário: o código fica na base de dados, o texto aparece na lista
$assuntos = [
    'informacoes' => 'Pedido de informações',
    'orcamento'   => 'Dúvida sobre um orçamento',
    'servicos'    => 'Serviços e disponibilidade',
    'sugestao'    => 'Sugestão ou reclamação',
    'outro'       => 'Outro assunto',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erros = [];

    // --- 1. Ler os dados (trim tira os espaços das pontas) ---
    $nome     = trim($_POST['nome'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $assunto  = $_POST['assunto'] ?? '';
    $mensagem = trim($_POST['mensagem'] ?? '');

    // --- 2. Validar (as mesmas regras do js/contactos.js) ---
    if (mb_strlen($nome) < 2 || mb_strlen($nome) > 100) {
        $erros[] = 'Indique o nome (entre 2 e 100 caracteres).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Indique um email válido.';
    }
    if (!isset($assuntos[$assunto])) {
        $erros[] = 'Escolha um assunto da lista.';
    }
    if (mb_strlen($mensagem) < 10 || mb_strlen($mensagem) > 1000) {
        $erros[] = 'Escreva uma mensagem entre 10 e 1000 caracteres.';
    }

    // --- 3. Gravar a mensagem ---
    if (count($erros) === 0) {
        try {
            require __DIR__ . '/bd/ligacao.php';

            $consulta = $bd->prepare(
                'INSERT INTO mensagens (nome, email, assunto, mensagem)
                 VALUES (:nome, :email, :assunto, :mensagem)'
            );
            $consulta->execute([
                'nome'     => $nome,
                'email'    => $email,
                'assunto'  => $assunto,
                'mensagem' => $mensagem,
            ]);

            // Mensagem para mostrar uma vez, depois do redirecionamento
            $_SESSION['contacto_enviado'] = [
                'nome'  => $nome,
                'email' => $email,
            ];
        } catch (RuntimeException $e) {
            $erros[] = 'Não foi possível enviar a mensagem. Tente novamente mais tarde.';
        }
    }

    if (count($erros) > 0) {
        $_SESSION['contacto_erros'] = $erros;
    }

    // Volta à página com um GET, para o navegador não reenviar o formulário ao atualizar
    header('Location: contactos.php#mensagem-contacto');
    exit;
}

// mensagens deixadas pelo POST
$contactoEnviado = $_SESSION['contacto_enviado'] ?? null;
$contactoErros   = $_SESSION['contacto_erros'] ?? [];
unset($_SESSION['contacto_enviado'], $_SESSION['contacto_erros']);

// Classes dos campos do formulário (iguais às do formulário do orçamento)
$classeCampo = 'rounded-lg border border-slate-300 bg-white p-3 text-slate-800 focus:border-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-600/30';
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contactos · DAQUI PRAÍ</title>


    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
    />


    <link rel="stylesheet" href="css/icones.css" />


    <script src="https://cdn.tailwindcss.com/3.4.17"></script>


    <script src="js/menu.js" defer></script>


    <script src="js/contactos.js" defer></script>
  </head>

  <body class="bg-white text-slate-900 font-['Inter',sans-serif] antialiased">

    <?php require __DIR__ . '/inc/header.php'; ?>

    <main>

      <!-- Imagem de abertura -->
      <section aria-labelledby="t-contactos" class="relative overflow-hidden bg-sky-950">

        <img
          src="imagens/coimbra_topo.png"
          alt=""
          class="absolute inset-0 h-full w-full object-cover object-center"
        />


        <div
          aria-hidden="true"
          class="absolute inset-0 bg-gradient-to-r from-sky-950/90 via-sky-950/50 to-sky-950/20"
        ></div>


        <div class="relative px-4 sm:px-8 lg:px-16 py-14 md:py-20 text-white">
          <h1 id="t-contactos" class="mb-3 text-4xl md:text-5xl font-bold">
            Contacte-nos
          </h1>

          <p class="max-w-md text-base md:text-lg">
            Estamos aqui para ajudar. Envie-nos a sua mensagem ou fale connosco
            através dos nossos contactos.
          </p>
        </div>
      </section>


      <section class="px-4 sm:px-8 lg:px-16 py-10 md:py-12">

        <!-- Mensagem depois de enviar o formulário -->
        <?php if ($contactoEnviado !== null): ?>
          <div id="mensagem-contacto" role="status" class="mb-8 rounded-2xl border border-emerald-300 bg-emerald-50 p-5 text-emerald-900">
            <p class="font-semibold">Mensagem enviada.</p>
            <p class="mt-1 text-sm">
              Obrigado, <?= htmlspecialchars($contactoEnviado['nome']) ?>.
              Vamos responder em breve para <?= htmlspecialchars($contactoEnviado['email']) ?>.
            </p>
          </div>
        <?php endif; ?>

        <?php if (count($contactoErros) > 0): ?>
          <div id="mensagem-contacto" role="alert" class="mb-8 rounded-2xl border border-red-300 bg-red-50 p-5 text-red-900">
            <p class="font-semibold">A mensagem não foi enviada.</p>
            <ul class="mt-1 list-disc pl-5 text-sm">
              <?php foreach ($contactoErros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>


        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-[1fr_1.3fr_1.2fr]">

          <!-- Contactos da empresa -->
          <div>
            <h2 class="sr-only">Os nossos contactos</h2>

            <ul class="flex flex-col gap-7">

              <!-- Morada -->
              <li class="flex items-start gap-4">
                <span aria-hidden="true" class="clarity--map-marker-line shrink-0 text-3xl"></span>
                <div>
                  <h3 class="mb-1 font-bold text-sky-950">Morada</h3>
                  <address class="not-italic text-sm text-slate-600">
                    Rua da Alegria, 123<br />
                    3000-001 Coimbra
                  </address>
                </div>
              </li>

              <!-- Telefone -->
              <li class="flex items-start gap-4">
                <svg
                  class="size-[1.875rem] shrink-0 text-sky-950"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.7"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"></path>
                </svg>
                <div>
                  <h3 class="mb-1 font-bold text-sky-950">Telefone</h3>
                  <a href="tel:+351239123456" class="text-sm text-slate-600 hover:text-orange-600">
                    +351 239 123 456
                  </a>
                </div>
              </li>

              <!-- Email -->
              <li class="flex items-start gap-4">
                <svg
                  class="size-[1.875rem] shrink-0 text-sky-950"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.7"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                  <path d="m2 7 10 6 10-6"></path>
                </svg>
                <div>
                  <h3 class="mb-1 font-bold text-sky-950">Email</h3>
                  <a href="mailto:geral@daquiprai.pt" class="text-sm text-slate-600 hover:text-orange-600">
                    geral@daquiprai.pt
                  </a>
                </div>
              </li>

              <!-- Horário -->
              <li class="flex items-start gap-4">
                <span aria-hidden="true" class="akar-icons--clock shrink-0 text-3xl"></span>
                <div>
                  <h3 class="mb-1 font-bold text-sky-950">Horário de funcionamento</h3>
                  <p class="text-sm text-slate-600">
                    Segunda a sexta: 8h00 – 19h00<br />
                    Sábados: 9h00 – 13h00
                  </p>
                </div>
              </li>

            </ul>
          </div>


          <!-- Formulário de contacto -->
          <div class="rounded-lg border border-slate-100 bg-white p-6 shadow-md">
            <h2 class="text-xl font-bold text-sky-950">
              Envie-nos uma mensagem
            </h2>

            <form id="form-contacto" action="contactos.php" method="post" novalidate class="mt-5 flex flex-col gap-5">

              <!-- Nome -->
              <div class="flex flex-col gap-1">
                <label for="contacto-nome" class="text-sm font-semibold text-sky-950">
                  Nome <span class="text-red-700" aria-hidden="true">*</span>
                </label>
                <input
                  id="contacto-nome"
                  name="nome"
                  type="text"
                  required
                  maxlength="100"
                  autocomplete="name"
                  placeholder="Ana Silva"
                  aria-describedby="erro-contacto-nome"
                  class="<?= $classeCampo ?>"
                />
                <p id="erro-contacto-nome" class="hidden text-sm text-red-700">Escreva o seu nome.</p>
              </div>

              <!-- Email -->
              <div class="flex flex-col gap-1">
                <label for="contacto-email" class="text-sm font-semibold text-sky-950">
                  Email <span class="text-red-700" aria-hidden="true">*</span>
                </label>
                <input
                  id="contacto-email"
                  name="email"
                  type="email"
                  required
                  autocomplete="email"
                  placeholder="nome@exemplo.pt"
                  aria-describedby="erro-contacto-email"
                  class="<?= $classeCampo ?>"
                />
                <p id="erro-contacto-email" class="hidden text-sm text-red-700">Escreva um email válido.</p>
              </div>

              <!-- Assunto -->
              <div class="flex flex-col gap-1">
                <label for="contacto-assunto" class="text-sm font-semibold text-sky-950">
                  Assunto <span class="text-red-700" aria-hidden="true">*</span>
                </label>
                <select
                  id="contacto-assunto"
                  name="assunto"
                  required
                  aria-describedby="erro-contacto-assunto"
                  class="<?= $classeCampo ?>"
                >
                  <option value="">Selecione uma opção</option>
                  <?php foreach ($assuntos as $codigo => $texto): ?>
                    <option value="<?= $codigo ?>"><?= $texto ?></option>
                  <?php endforeach; ?>
                </select>
                <p id="erro-contacto-assunto" class="hidden text-sm text-red-700">Escolha um assunto.</p>
              </div>

              <!-- Mensagem -->
              <div class="flex flex-col gap-1">
                <label for="contacto-mensagem" class="text-sm font-semibold text-sky-950">
                  Mensagem <span class="text-red-700" aria-hidden="true">*</span>
                </label>
                <textarea
                  id="contacto-mensagem"
                  name="mensagem"
                  rows="4"
                  required
                  maxlength="1000"
                  placeholder="Escreva a sua mensagem"
                  aria-describedby="erro-contacto-mensagem"
                  class="<?= $classeCampo ?>"
                ></textarea>
                <p id="erro-contacto-mensagem" class="hidden text-sm text-red-700">
                  Escreva uma mensagem com pelo menos 10 caracteres.
                </p>
              </div>

              <!-- Botão -->
              <button
                type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-sky-950 px-8 py-3.5 font-semibold text-white shadow-md hover:bg-sky-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-950 focus-visible:ring-offset-2"
              >
                Enviar mensagem <span aria-hidden="true">→</span>
              </button>
            </form>
          </div>


          <!-- Mapa (OpenStreetMap, sem bibliotecas: só um iframe) -->
          <div class="min-h-80 overflow-hidden rounded-lg border border-slate-100 shadow-md md:col-span-2 lg:col-span-1">
            <iframe
              src="https://www.openstreetmap.org/export/embed.html?bbox=-8.4400%2C40.1950%2C-8.3990%2C40.2160&amp;layer=mapnik&amp;marker=40.2056%2C-8.4195"
              title="Mapa com a localização da DAQUI PRAÍ em Coimbra"
              loading="lazy"
              class="h-full min-h-80 w-full border-0"
            ></iframe>
          </div>

        </div>
      </section>

    </main>

    <?php require __DIR__ . '/inc/footer.php'; ?>
  </body>
</html>
