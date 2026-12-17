<?php

require __DIR__ . '/inc/so-admin.php';
require __DIR__ . '/inc/estados.php';
$paginaAtual = 'painel';

$erroBd   = false;
$contagem = [];   // ex.: ['novo' => 2, 'contactado' => 1]
$ultimos  = [];

try {
    require __DIR__ . '/../bd/ligacao.php';

    // Quantos pedidos há em cada estado (GROUP BY junta as linhas com o mesmo estado)
    $consulta = $bd->query('SELECT estado, COUNT(*) AS total FROM pedidos GROUP BY estado');
    foreach ($consulta->fetchAll() as $linha) {
        $contagem[$linha['estado']] = $linha['total'];
    }

    // pedidos mais recentes, com o nome do tipo de serviço (JOIN com tipos_servico)
    $ultimos = $bd->query(
        'SELECT p.id, p.nome, p.origem, p.destino, p.valor_estimado, p.estado, p.criado_em,
                t.nome AS tipo
           FROM pedidos p
           JOIN tipos_servico t ON t.id = p.tipo_servico_id
          ORDER BY p.criado_em DESC
          LIMIT 5'
    )->fetchAll();
} catch (RuntimeException $e) {
    $erroBd = true;
}

$totalPedidos = array_sum($contagem);
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel · DAQUI PRAÍ Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>  <script src="../js/tailwind-config.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 font-sans antialiased min-h-screen grid grid-cols-[15rem_1fr]">
  <?php require __DIR__ . '/inc/menu.php'; ?>

  <main class="px-10 py-10">
    <div class="max-w-6xl">
      <h1 class="text-3xl font-extrabold tracking-tight text-primaria">Painel</h1>
      <p class="mt-1 text-slate-600">Resumo dos pedidos de orçamento recebidos pelo site.</p>

      <?php if ($erroBd): ?>
        <p class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800" role="alert">
          Não foi possível ler a base de dados. Confirme que correu <code>php bd/criar-bd.php</code>.
        </p>
      <?php else: ?>

        <!-- Um cartão por estado -->
        <h2 class="sr-only">Pedidos por estado</h2>
        <ul class="mt-8 grid grid-cols-4 gap-4">
          <?php foreach ($estados as $codigo => $estado): ?>
            <li>
              <a href="pedidos.php?estado=<?= $codigo ?>"
                 class="block rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-orange-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-acento">
                <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold <?= $estado['cor'] ?>">
                  <?= $estado['nome'] ?>
                </span>
                <span class="mt-3 block text-4xl font-extrabold text-primaria"><?= $contagem[$codigo] ?? 0 ?></span>
                <span class="block text-sm text-slate-500">pedidos</span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>

        <!-- Últimos pedidos -->
        <section class="mt-10" aria-labelledby="t-ultimos">
          <div class="flex items-baseline justify-between">
            <h2 id="t-ultimos" class="text-xl font-bold text-primaria">Últimos pedidos</h2>
            <a href="pedidos.php" class="text-sm font-semibold text-acento-escuro hover:underline">
              Ver todos (<?= $totalPedidos ?>) →
            </a>
          </div>

          <?php if (count($ultimos) === 0): ?>
            <p class="mt-4 text-slate-500">Ainda não há pedidos.</p>
          <?php else: ?>
            <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
              <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                  <tr>
                    <th scope="col" class="px-4 py-3">N.º</th>
                    <th scope="col" class="px-4 py-3">Recebido</th>
                    <th scope="col" class="px-4 py-3">Cliente</th>
                    <th scope="col" class="px-4 py-3">Serviço</th>
                    <th scope="col" class="px-4 py-3">Percurso</th>
                    <th scope="col" class="px-4 py-3 text-right">Valor</th>
                    <th scope="col" class="px-4 py-3">Estado</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  <?php foreach ($ultimos as $pedido): ?>
                    <tr>
                      <td class="px-4 py-3">
                        <a href="pedido.php?id=<?= $pedido['id'] ?>" class="font-semibold text-acento-escuro hover:underline">
                          #<?= $pedido['id'] ?>
                        </a>
                      </td>
                      <td class="px-4 py-3 text-slate-600"><?= date('d/m/Y H:i', strtotime($pedido['criado_em'])) ?></td>
                      <td class="px-4 py-3"><?= htmlspecialchars($pedido['nome']) ?></td>
                      <td class="px-4 py-3"><?= htmlspecialchars($pedido['tipo']) ?></td>
                      <td class="px-4 py-3"><?= htmlspecialchars($pedido['origem']) ?> → <?= htmlspecialchars($pedido['destino']) ?></td>
                      <td class="px-4 py-3 text-right font-semibold"><?= number_format($pedido['valor_estimado'], 2, ',', ' ') ?> €</td>
                      <td class="px-4 py-3">
                        <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold <?= $estados[$pedido['estado']]['cor'] ?>">
                          <?= $estados[$pedido['estado']]['nome'] ?>
                        </span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </section>

      <?php endif; ?>
    </div>
  </main>
</body>
</html>