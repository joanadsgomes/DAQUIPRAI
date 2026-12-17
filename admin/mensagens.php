<?php


require __DIR__ . '/inc/so-admin.php';
$paginaAtual = 'mensagens';


$assuntos = [
    'informacoes' => 'Pedido de informações',
    'orcamento'   => 'Dúvida sobre um orçamento',
    'servicos'    => 'Serviços e disponibilidade',
    'sugestao'    => 'Sugestão ou reclamação',
    'outro'       => 'Outro assunto',
];

$erroBd    = false;
$mensagens = [];

try {
    require __DIR__ . '/../bd/ligacao.php';

    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int) ($_POST['id'] ?? 0);

        $consulta = $bd->prepare('DELETE FROM mensagens WHERE id = :id');
        $consulta->execute(['id' => $id]);

      
        if ($consulta->rowCount() === 1) {
            $_SESSION['flash'] = 'Mensagem n.º ' . $id . ' apagada.';
        }

        
        header('Location: mensagens.php');
        exit;
    }

   
    $mensagens = $bd->query(
        'SELECT id, nome, email, assunto, mensagem, criado_em
           FROM mensagens
          ORDER BY criado_em DESC'
    )->fetchAll();
} catch (RuntimeException $e) {
    $erroBd = true;
}

// mensagem flash
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mensagens · DAQUI PRAÍ Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>  <script src="../js/tailwind-config.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 font-sans antialiased min-h-screen grid grid-cols-[15rem_1fr]">
  <?php require __DIR__ . '/inc/menu.php'; ?>

  <main class="px-10 py-10">
    <div class="max-w-4xl">
      <h1 class="text-3xl font-extrabold tracking-tight text-primaria">Mensagens</h1>
      <p class="mt-1 text-slate-600">Mensagens enviadas pelo formulário da página Contactos.</p>

      <?php if ($flash !== null): ?>
        <p class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800" role="status">
          <?= htmlspecialchars($flash) ?>
        </p>
      <?php endif; ?>

      <?php if ($erroBd): ?>
        <p class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800" role="alert">
          Não foi possível ler a base de dados. Confirme que correu <code>php bd/criar-bd.php</code>.
        </p>
      <?php elseif (count($mensagens) === 0): ?>
        <p class="mt-8 rounded-2xl border border-slate-200 bg-white px-4 py-6 text-center text-slate-500">
          Ainda não há mensagens.
        </p>
      <?php else: ?>

        <p class="mt-8 text-sm text-slate-500"><?= count($mensagens) ?> <?= count($mensagens) === 1 ? 'mensagem' : 'mensagens' ?></p>

        
        <ul class="mt-3 flex flex-col gap-4">
          <?php foreach ($mensagens as $m): ?>
            <li>
              <article aria-labelledby="t-mensagem-<?= $m['id'] ?>" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="flex flex-wrap items-start justify-between gap-2">
                  <div>
                    <h2 id="t-mensagem-<?= $m['id'] ?>" class="font-bold text-primaria">
                      <?= htmlspecialchars($m['nome']) ?>
                    </h2>
                    <a href="mailto:<?= htmlspecialchars($m['email']) ?>" class="text-sm text-acento-escuro hover:underline">
                      <?= htmlspecialchars($m['email']) ?>
                    </a>
                  </div>
                  <p class="text-sm text-slate-500">
                    #<?= $m['id'] ?> · <?= date('d/m/Y H:i', strtotime($m['criado_em'])) ?>
                  </p>
                </div>

                <p class="mt-3">
                  <span class="inline-block rounded-full bg-sky-100 px-2.5 py-0.5 text-xs font-semibold text-primaria-clara">
                    <?= $assuntos[$m['assunto']] ?? htmlspecialchars($m['assunto']) ?>
                  </span>
                </p>

                <!-- nl2br mantém as mudanças de linha que a pessoa escreveu -->
                <p class="mt-3 text-slate-700"><?= nl2br(htmlspecialchars($m['mensagem'])) ?></p>

              
                <details class="mt-4 text-sm">
                  <summary class="cursor-pointer font-semibold text-red-700 hover:underline">
                    Apagar<span class="sr-only"> a mensagem de <?= htmlspecialchars($m['nome']) ?></span>
                  </summary>
                  <form action="mensagens.php" method="post" class="mt-3 flex items-center gap-3">
                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                    <span class="text-slate-600">Esta ação não pode ser desfeita.</span>
                    <button type="submit" class="rounded-full bg-red-700 px-4 py-2 font-semibold text-white hover:bg-red-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-700 focus-visible:ring-offset-2">
                      Confirmar e apagar
                    </button>
                  </form>
                </details>

              </article>
            </li>
          <?php endforeach; ?>
        </ul>

      <?php endif; ?>
    </div>
  </main>
</body>
</html>