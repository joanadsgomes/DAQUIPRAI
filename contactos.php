<?php

$paginaAtual = 'contactos'; 

date_default_timezone_set('Europe/Lisbon');
session_start();


$assuntos = [
    'informacoes' => 'Pedido de informações',
    'orcamento'   => 'Dúvida sobre um orçamento',
    'servicos'    => 'Serviços e disponibilidade',
    'sugestao'    => 'Sugestão ou reclamação',
    'outro'       => 'Outro assunto',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erros = [];

    
    $nome     = trim($_POST['nome'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $assunto  = $_POST['assunto'] ?? '';
    $mensagem = trim($_POST['mensagem'] ?? '');

    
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
        
        $_SESSION['contacto_dados'] = [
            'nome'     => $nome,
            'email'    => $email,
            'assunto'  => $assunto,
            'mensagem' => $mensagem,
        ];
    }

    
    header('Location: contactos.php#mensagem-contacto');
    exit;
}

// mensagens deixadas pelo POST
$contactoEnviado = $_SESSION['contacto_enviado'] ?? null;
$contactoErros   = $_SESSION['contacto_erros'] ?? [];
$contactoDados   = $_SESSION['contacto_dados'] ?? ['nome' => '', 'email' => '', 'assunto' => '', 'mensagem' => ''];
unset($_SESSION['contacto_enviado'], $_SESSION['contacto_erros'], $_SESSION['contacto_dados']);


$classeCampo = 'rounded-lg border border-slate-300 bg-white p-3 text-slate-800 focus:border-acento focus:outline-none focus:ring-2 focus:ring-acento/30';
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contactos · DAQUI PRAÍ</title>
    <meta name="description" content="Fale com a DAQUI PRAÍ: morada em Coimbra, telefone, email, horário de funcionamento e formulário para nos enviar a sua mensagem." />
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


    <script src="js/contactos.js" defer></script>
  </head>

  <body class="bg-white text-slate-900 font-sans antialiased">

    <?php require __DIR__ . '/inc/header.php'; ?>

    <main id="conteudo">

   
      <section aria-labelledby="t-contactos" class="relative flex min-h-[14.75rem] items-center overflow-hidden bg-primaria md:min-h-[19rem]">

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

        <!-- mensagem depois de enviar o formulário -->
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

        
          <div>
            <h2 class="sr-only">Os nossos contactos</h2>

            <ul class="flex flex-col gap-7">

         
              <li class="flex items-start gap-4">
                <span aria-hidden="true" class="clarity--map-marker-line shrink-0 text-3xl"></span>
                <div>
                  <h3 class="mb-1 font-bold text-primaria">Morada</h3>
                  <address class="not-italic text-sm text-slate-600">
                    Rua da Alegria, 123<br />
                    3000-001 Coimbra
                  </address>
                </div>
              </li>

            
              <li class="flex items-start gap-4">
                <span aria-hidden="true" class="icone-telefone shrink-0 text-3xl"></span>
                <div>
                  <h3 class="mb-1 font-bold text-primaria">Telefone</h3>
                  <a href="tel:+351239123456" class="text-sm text-slate-600 hover:text-acento">
                    +351 239 123 456
                  </a>
                </div>
              </li>

           
              <li class="flex items-start gap-4">
                <span aria-hidden="true" class="icone-email shrink-0 text-3xl"></span>
                <div>
                  <h3 class="mb-1 font-bold text-primaria">Email</h3>
                  <a href="mailto:geral@daquiprai.pt" class="text-sm text-slate-600 hover:text-acento">
                    geral@daquiprai.pt
                  </a>
                </div>
              </li>

            
              <li class="flex items-start gap-4">
                <span aria-hidden="true" class="akar-icons--clock shrink-0 text-3xl"></span>
                <div>
                  <h3 class="mb-1 font-bold text-primaria">Horário de funcionamento</h3>
                  <p class="text-sm text-slate-600">
                    Segunda a sexta: 8h00 – 19h00<br />
                    Sábados: 9h00 – 13h00
                  </p>
                </div>
              </li>

            </ul>

        
          </div>


        
          <div class="rounded-lg border border-slate-100 bg-white p-6 shadow-md">
            <h2 class="text-xl font-bold text-primaria">
              Envie-nos uma mensagem
            </h2>

            <form id="form-contacto" action="contactos.php" method="post" novalidate class="mt-5 flex flex-col gap-5">

              <!-- nome -->
              <div class="flex flex-col gap-1">
                <label for="contacto-nome" class="text-sm font-semibold text-primaria">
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
                  value="<?= htmlspecialchars($contactoDados['nome']) ?>"
                  aria-describedby="erro-contacto-nome"
                  class="<?= $classeCampo ?>"
                />
                <p id="erro-contacto-nome" class="hidden text-sm text-red-700">Escreva o seu nome.</p>
              </div>

              <!-- email -->
              <div class="flex flex-col gap-1">
                <label for="contacto-email" class="text-sm font-semibold text-primaria">
                  Email <span class="text-red-700" aria-hidden="true">*</span>
                </label>
                <input
                  id="contacto-email"
                  name="email"
                  type="email"
                  required
                  autocomplete="email"
                  placeholder="nome@exemplo.pt"
                  value="<?= htmlspecialchars($contactoDados['email']) ?>"
                  aria-describedby="erro-contacto-email"
                  class="<?= $classeCampo ?>"
                />
                <p id="erro-contacto-email" class="hidden text-sm text-red-700">Escreva um email válido.</p>
              </div>

              <!-- assunto -->
              <div class="flex flex-col gap-1">
                <label for="contacto-assunto" class="text-sm font-semibold text-primaria">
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
                    <option value="<?= $codigo ?>" <?= $contactoDados['assunto'] === $codigo ? 'selected' : '' ?>><?= $texto ?></option>
                  <?php endforeach; ?>
                </select>
                <p id="erro-contacto-assunto" class="hidden text-sm text-red-700">Escolha um assunto.</p>
              </div>

              <!-- mensagem -->
              <div class="flex flex-col gap-1">
                <label for="contacto-mensagem" class="text-sm font-semibold text-primaria">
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
                ><?= htmlspecialchars($contactoDados['mensagem']) ?></textarea>
                <p id="erro-contacto-mensagem" class="hidden text-sm text-red-700">
                  Escreva uma mensagem com pelo menos 10 caracteres.
                </p>
              </div>

            
              <button
                type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-primaria px-8 py-3.5 font-semibold text-white shadow-md hover:bg-primaria-clara focus:outline-none focus-visible:ring-2 focus-visible:ring-primaria focus-visible:ring-offset-2"
              >
                Enviar mensagem <span aria-hidden="true"></span>
              </button>
            </form>
          </div>


          <!-- mapa -->
          <div class="min-h-80 overflow-hidden rounded-lg border border-slate-100 shadow-md md:col-span-2 lg:col-span-1">
            <iframe
              src="https://www.google.com/maps?q=40.2056,-8.4195&amp;z=15&amp;output=embed"
              title="Mapa com a localização da DAQUI PRAÍ em Coimbra"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              class="h-full min-h-80 w-full border-0"
            ></iframe>
          </div>

        </div>
      </section>

    </main>

    <?php require __DIR__ . '/inc/footer.php'; ?>
  </body>
</html>