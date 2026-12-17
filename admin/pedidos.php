<?php
// Mostra todos os pedidos, do mais recente para o mais antigo.
// Filtro por estado no endereço: pedidos.php?estado=novo (sem ?estado= mostra todos).


require __DIR__ . '/inc/so-admin.php';
require __DIR__ . '/inc/estados.php';
$paginaAtual = 'pedidos';

// Mensagem "flash" deixada por outra página 
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Filtro: só aceita um dos quatro estados; qualquer outro valor é ignorado
$filtro = $_GET['estado'] ?? '';
if (!array_key_exists($filtro, $estados)) {
    $filtro = '';
}

$erroBd   = false;
$pedidos  = [];
$contagem = [];

try {
    require __DIR__ . '/../bd/ligacao.php';

    // Contagem por estado, para os números nos separadores do filtro
    foreach ($bd->query('SELECT estado, COUNT(*) AS total FROM pedidos GROUP BY estado') as $linha) {
        $contagem[$linha['estado']] = $linha['total'];
    }

    // Lista: a mesma consulta, com ou sem o WHERE do filtro
    $sql = 'SELECT p.id, p.nome, p.email, p.origem, p.destino, p.data_pretendida,
                   p.valor_estimado, p.estado, p.criado_em,
                   t.nome AS tipo
              FROM pedidos p
              JOIN tipos_servico t ON t.id = p.tipo_servico_id';
    $parametros = [];

    if ($filtro !== '') {
        $sql .= ' WHERE p.estado = :estado';
        $parametros['estado'] = $filtro;
    }
    $sql .= ' ORDER BY p.criado_em DESC';

    $consulta = $bd->prepare($sql);
    $consulta->execute($parametros);
    $pedidos = $consulta->fetchAll();
} catch (RuntimeException $e) {
    $erroBd = true;
}

// Classes dos separadores do filtro
$classeFiltroAtivo  = 'bg-primaria text-white';
$classeFiltroNormal = 'bg-white text-slate-700 border border-slate-200 hover:border-orange-300';
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pedidos · DAQUI PRAÍ Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>  <script src="../js/tailwind-config.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 font-sans antialiased min-h-screen grid grid-cols-[15rem_1fr]">
  <?php require __DIR__ . '/inc/menu.php'; ?>

  <main class="px-10 py-10">
    <div class="max-w-6xl">
      <h1 class="text-3xl font-extrabold tracking-tight text-primaria">Pedidos de orçamento</h1>
      <p class="mt-1 text-slate-600">Pedidos enviados pelo formulário da página Orçamento.</p>

      <?php if ($flash !== null): ?>
        <p class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800" role="status">
          <?= htmlspecialchars($flash) ?>
        </p>
      <?php endif; ?>

      <?php if ($erroBd): ?>
        <p class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800" role="alert">
          Não foi possível ler a base de dados. Confirme que correu <code>php bd/criar-bd.php</code>.
        </p>
      <?php else: ?>

        <!-- Filtro por estado: ligações (o filtro fica no endereço e pode ser guardado ou partilhado) -->
        <nav aria-label="Filtrar por estado" class="mt-8">
          <ul class="flex flex-wrap gap-2 text-sm font-semibold">
            <li>
              <a href="pedidos.php"
                 class="inline-block rounded-full px-4 py-2 <?= $filtro === '' ? $classeFiltroAtivo : $classeFiltroNormal ?>"
                 <?= $filtro === '' ? 'aria-current="page"' : '' ?>>
                Todos (<?= array_sum($contagem) ?>)
              </a>
            </li>
            <?php foreach ($estados as $codigo => $estado): ?>
              <li>
                <a href="pedidos.php?estado=<?= $codigo ?>"
                   class="inline-block rounded-full px-4 py-2 <?= $filtro === $codigo ? $classeFiltroAtivo : $classeFiltroNormal ?>"
                   <?= $filtro === $codigo ? 'aria-current="page"' : '' ?>>
                  <?= $estado['nome'] ?> (<?= $contagem[$codigo] ?? 0 ?>)
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </nav>

        <?php if (count($pedidos) === 0): ?>
          <p class="mt-6 rounded-2xl border border-slate-200 bg-white px-4 py-6 text-center text-slate-500">
            Não há pedidos<?= $filtro !== '' ? ' com o estado "' . $estados[$filtro]['nome'] . '"' : '' ?>.
          </p>
        <?php else: ?>
          <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
              <caption class="sr-only">
                Lista de pedidos<?= $filtro !== '' ? ' com o estado ' . $estados[$filtro]['nome'] : '' ?>
              </caption>
              <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                  <th scope="col" class="px-4 py-3">N.º</th>
                  <th scope="col" class="px-4 py-3">Recebido</th>
                  <th scope="col" class="px-4 py-3">Cliente</th>
                  <th scope="col" class="px-4 py-3">Serviço</th>
                  <th scope="col" class="px-4 py-3">Percurso</th>
                  <th scope="col" class="px-4 py-3">Data pretendida</th>
                  <th scope="col" class="px-4 py-3 text-right">Valor</th>
                  <th scope="col" class="px-4 py-3">Estado</th>
                  <th scope="col" class="px-4 py-3"><span class="sr-only">Ações</span></th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <?php foreach ($pedidos as $pedido): ?>
                  <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-semibold text-primaria">#<?= $pedido['id'] ?></td>
                    <td class="px-4 py-3 text-slate-600"><?= date('d/m/Y H:i', strtotime($pedido['criado_em'])) ?></td>
                    <td class="px-4 py-3">
                      <span class="block font-medium"><?= htmlspecialchars($pedido['nome']) ?></span>
                      <span class="block text-xs text-slate-500"><?= htmlspecialchars($pedido['email']) ?></span>
                    </td>
                    <td class="px-4 py-3"><?= htmlspecialchars($pedido['tipo']) ?></td>
                    <td class="px-4 py-3"><?= htmlspecialchars($pedido['origem']) ?> → <?= htmlspecialchars($pedido['destino']) ?></td>
                    <td class="px-4 py-3"><?= date('d/m/Y', strtotime($pedido['data_pretendida'])) ?></td>
                    <td class="px-4 py-3 text-right font-semibold"><?= number_format($pedido['valor_estimado'], 2, ',', ' ') ?> €</td>
                    <td class="px-4 py-3">
                      <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold <?= $estados[$pedido['estado']]['cor'] ?>">
                        <?= $estados[$pedido['estado']]['nome'] ?>
                      </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                      <a href="pedido.php?id=<?= $pedido['id'] ?>" class="font-semibold text-acento-escuro hover:underline">
                        Ver<span class="sr-only"> o pedido n.º <?= $pedido['id'] ?></span> →
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>

      <?php endif; ?>
    </div>
  </main>
</body>
</html>