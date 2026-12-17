<?php
// Se estiverem certos, guarda na sessão que o admin entrou e segue para o painel (index.php).

require __DIR__ . '/config.php';
require __DIR__ . '/inc/sessao.php';

// Já tem sessão iniciada? Vai diretamente para o painel.
if (!empty($_SESSION['admin'])) {
    header('Location: index.php');
    exit;
}

$email = '';
$erro  = '';
$aviso = isset($_GET['saiu']) ? 'Sessão terminada.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $passe = $_POST['palavra_passe'] ?? ''; // a palavra-passe não leva trim

    if ($email === '' || $passe === '') {
        $erro = 'Preencha o email e a palavra-passe.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Indique um email válido.';
    } elseif (strtolower($email) !== ADMIN_EMAIL || !password_verify($passe, ADMIN_PASSE)) {
        // A mesma mensagem para os dois casos: não revela se o email existe.
        $erro = 'Email ou palavra-passe incorretos.';
    } else {
        // Credenciais certas: login feito.
        session_regenerate_id(true); // novo id de sessão ao mudar de privilégio
        $_SESSION['admin'] = true;
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Entrar · DAQUI PRAÍ Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>  <script src="../js/tailwind-config.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 font-sans antialiased min-h-screen flex flex-col">

  <header class="bg-primaria text-white">
    <div class="px-6 py-4 flex items-baseline gap-2">
      <span class="text-2xl font-extrabold tracking-tight">DAQUI PRAÍ</span>
      <span class="text-xs uppercase tracking-widest text-sky-200">administração</span>
    </div>
  </header>

  <main class="flex-1 px-4 py-12 flex items-start justify-center">
    <div class="w-full max-w-sm flex flex-col gap-6">

      <div class="text-center">
        <h1 class="text-3xl font-extrabold tracking-tight text-primaria">Administração</h1>
        <p class="mt-1 text-slate-500">Acesso reservado</p>
      </div>

      <?php if ($aviso !== ''): ?>
        <p class="rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-sm text-sky-800" role="status">
          <?= htmlspecialchars($aviso) ?>
        </p>
      <?php endif; ?>

      <?php if ($erro !== ''): ?>
        <p class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">
          <?= htmlspecialchars($erro) ?>
        </p>
      <?php endif; ?>

      <form action="entrar.php" method="post" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex flex-col gap-4">
        <div class="flex flex-col gap-1">
          <label for="email" class="text-sm font-semibold text-primaria">Email</label>
          <input type="email" id="email" name="email" required autocomplete="username"
                 value="<?= htmlspecialchars($email) ?>"
                 class="rounded-lg border border-slate-300 px-3 py-2 focus:border-acento focus:outline-none focus:ring-2 focus:ring-acento/30">
        </div>

        <div class="flex flex-col gap-1">
          <label for="palavra_passe" class="text-sm font-semibold text-primaria">Palavra-passe</label>
          <input type="password" id="palavra_passe" name="palavra_passe" required autocomplete="current-password"
                 class="rounded-lg border border-slate-300 px-3 py-2 focus:border-acento focus:outline-none focus:ring-2 focus:ring-acento/30">
        </div>

        <button type="submit"
                class="rounded-full bg-acento py-2.5 font-semibold text-white hover:bg-acento-escuro focus:outline-none focus-visible:ring-2 focus-visible:ring-acento focus-visible:ring-offset-2">
          Entrar
        </button>
      </form>

      <p class="text-center text-sm">
        <a href="../index.php" class="text-slate-600 hover:underline">← Voltar ao site</a>
      </p>
    </div>
  </main>
</body>
</html>