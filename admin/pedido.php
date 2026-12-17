<?php
// Mostra todos os dados do pedido 

require __DIR__ . '/inc/so-admin.php';
require __DIR__ . '/inc/estados.php';
$paginaAtual = 'pedidos';

// O id tem de ser um número inteiro positivo; senão fica false
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

$erroBd  = false;
$erro    = '';
$pedido  = false;
$extras  = [];

try {
    require __DIR__ . '/../bd/ligacao.php';

  
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id !== false) {
        $acao = $_POST['acao'] ?? '';

        if ($acao === 'estado') {
            $novoEstado = $_POST['estado'] ?? '';

            if (!array_key_exists($novoEstado, $estados)) {
                $erro = 'Escolha um estado válido.';
            } else {
                $consulta = $bd->prepare('UPDATE pedidos SET estado = :estado WHERE id = :id');
                $consulta->execute(['estado' => $novoEstado, 'id' => $id]);

                $_SESSION['flash'] = 'Estado alterado para "' . $estados[$novoEstado]['nome'] . '".';
                header('Location: pedido.php?id=' . $id);
                exit;
            }
        } elseif ($acao === 'apagar') {
            if (empty($_POST['confirmar'])) {
                $erro = 'Para apagar, marque a caixa de confirmação.';
            } else {
                $consulta = $bd->prepare('DELETE FROM pedidos WHERE id = :id');
                $consulta->execute(['id' => $id]);

                $_SESSION['flash'] = 'Pedido n.º ' . $id . ' apagado.';
                header('Location: pedidos.php');
                exit;
            }
        }
    }


    if ($id !== false) {
        // O pedido com o nome do tipo de serviço e os dados do veículo (dois JOIN)
        $consulta = $bd->prepare(
            'SELECT p.*,
                    t.nome AS tipo,
                    v.nome AS veiculo, v.capacidade_m3
               FROM pedidos p
               JOIN tipos_servico t ON t.id = p.tipo_servico_id
               JOIN veiculos v      ON v.id = p.veiculo_id
              WHERE p.id = :id'
        );
        $consulta->execute(['id' => $id]);
        $pedido = $consulta->fetch(); // false se não existir

        // Os extras deste pedido, passam pela tabela de ligação pedido_extras
        $consulta = $bd->prepare(
            'SELECT e.nome, e.preco
               FROM pedido_extras pe
               JOIN extras e ON e.id = pe.extra_id
              WHERE pe.pedido_id = :id
              ORDER BY e.nome'
        );
        $consulta->execute(['id' => $id]);
        $extras = $consulta->fetchAll();
    }
} catch (RuntimeException $e) {
    $erroBd = true;
}

// Mensagem flash
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Pedido inexistente
if (!$erroBd && $pedido === false) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pedido ? 'Pedido n.º ' . $pedido['id'] : 'Pedido' ?> · DAQUI PRAÍ Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>  <script src="../js/tailwind-config.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 font-sans antialiased min-h-screen grid grid-cols-[15rem_1fr]">
  <?php require __DIR__ . '/inc/menu.php'; ?>

  <main class="px-10 py-10">
    <div class="max-w-5xl">
      <a href="pedidos.php" class="text-sm font-semibold text-acento-escuro hover:underline">← Todos os pedidos</a>

      <?php if ($erroBd): ?>
        <p class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800" role="alert">
          Não foi possível ler a base de dados. Confirme que correu <code>php bd/criar-bd.php</code>.
        </p>

      <?php elseif ($pedido === false): ?>
        <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-primaria">Pedido não encontrado</h1>
        <p class="mt-2 text-slate-600">Este pedido não existe ou já foi apagado.</p>

      <?php else: ?>
        <div class="mt-4 flex flex-wrap items-center gap-3">
          <h1 class="text-3xl font-extrabold tracking-tight text-primaria">Pedido n.º <?= $pedido['id'] ?></h1>
          <span class="rounded-full px-3 py-1 text-sm font-semibold <?= $estados[$pedido['estado']]['cor'] ?>">
            <?= $estados[$pedido['estado']]['nome'] ?>
          </span>
        </div>
        <p class="mt-1 text-slate-600">Recebido a <?= date('d/m/Y \à\s H:i', strtotime($pedido['criado_em'])) ?></p>

        <?php if ($flash !== null): ?>
          <p class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800" role="status">
            <?= htmlspecialchars($flash) ?>
          </p>
        <?php endif; ?>

        <?php if ($erro !== ''): ?>
          <p class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800" role="alert">
            <?= htmlspecialchars($erro) ?>
          </p>
        <?php endif; ?>

        <div class="mt-8 grid grid-cols-[1fr_20rem] gap-6 items-start">

          <!-- Dados do pedido -->
          <div class="flex flex-col gap-6">
            <section aria-labelledby="t-cliente" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
              <h2 id="t-cliente" class="text-lg font-bold text-primaria">Cliente</h2>
              <dl class="mt-4 grid grid-cols-[10rem_1fr] gap-y-3 text-sm">
                <dt class="text-slate-500">Nome</dt>
                <dd class="font-medium"><?= htmlspecialchars($pedido['nome']) ?></dd>

                <dt class="text-slate-500">Email</dt>
                <dd>
                  <a href="mailto:<?= htmlspecialchars($pedido['email']) ?>" class="text-acento-escuro hover:underline">
                    <?= htmlspecialchars($pedido['email']) ?>
                  </a>
                </dd>

                <dt class="text-slate-500">Telefone</dt>
                <dd>
                  <a href="tel:+351<?= htmlspecialchars($pedido['telefone']) ?>" class="text-acento-escuro hover:underline">
                    <?= htmlspecialchars($pedido['telefone']) ?>
                  </a>
                </dd>

                <dt class="text-slate-500">Observações</dt>
                <dd><?= $pedido['observacoes'] !== null ? nl2br(htmlspecialchars($pedido['observacoes'])) : '<span class="text-slate-400">Sem observações</span>' ?></dd>
              </dl>
            </section>

            <section aria-labelledby="t-mudanca" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
              <h2 id="t-mudanca" class="text-lg font-bold text-primaria">Mudança</h2>
              <dl class="mt-4 grid grid-cols-[10rem_1fr] gap-y-3 text-sm">
                <dt class="text-slate-500">Serviço</dt>
                <dd class="font-medium"><?= htmlspecialchars($pedido['tipo']) ?></dd>

                <dt class="text-slate-500">Percurso</dt>
                <dd><?= htmlspecialchars($pedido['origem']) ?> → <?= htmlspecialchars($pedido['destino']) ?> (<?= $pedido['distancia_km'] ?> km)</dd>

                <dt class="text-slate-500">Veículo</dt>
                <dd><?= htmlspecialchars($pedido['veiculo']) ?> (<?= $pedido['capacidade_m3'] ?> m³)</dd>

                <dt class="text-slate-500">Data pretendida</dt>
                <dd><?= date('d/m/Y', strtotime($pedido['data_pretendida'])) ?></dd>

                <dt class="text-slate-500">Serviços adicionais</dt>
                <dd>
                  <?php if (count($extras) === 0): ?>
                    <span class="text-slate-400">Nenhum</span>
                  <?php else: ?>
                    <ul class="flex flex-col gap-1">
                      <?php foreach ($extras as $extra): ?>
                        <li><?= htmlspecialchars($extra['nome']) ?> <span class="text-slate-500">(<?= number_format($extra['preco'], 2, ',', ' ') ?> €)</span></li>
                      <?php endforeach; ?>
                    </ul>
                  <?php endif; ?>
                </dd>

                <dt class="text-slate-500">Valor estimado</dt>
                <dd class="text-xl font-extrabold text-acento"><?= number_format($pedido['valor_estimado'], 2, ',', ' ') ?> €</dd>
              </dl>
            </section>
          </div>

          <!-- Ações -->
          <aside class="flex flex-col gap-6" aria-label="Ações">
            <form action="pedido.php?id=<?= $pedido['id'] ?>" method="post"
                  class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm flex flex-col gap-4">
              <input type="hidden" name="acao" value="estado">
              <fieldset>
                <legend class="text-lg font-bold text-primaria">Estado do pedido</legend>
                <div class="mt-3 flex flex-col gap-2">
                  <?php foreach ($estados as $codigo => $estado): ?>
                    <label class="flex items-center gap-3 text-sm">
                      <input type="radio" name="estado" value="<?= $codigo ?>" class="h-4 w-4 accent-acento"
                             <?= $pedido['estado'] === $codigo ? 'checked' : '' ?>>
                      <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold <?= $estado['cor'] ?>"><?= $estado['nome'] ?></span>
                    </label>
                  <?php endforeach; ?>
                </div>
              </fieldset>
              <button type="submit"
                      class="rounded-full bg-primaria px-4 py-2.5 text-sm font-semibold text-white hover:bg-primaria-clara focus:outline-none focus-visible:ring-2 focus-visible:ring-primaria focus-visible:ring-offset-2">
                Guardar estado
              </button>
            </form>

            <form action="pedido.php?id=<?= $pedido['id'] ?>" method="post"
                  class="rounded-2xl border border-red-200 bg-white p-6 shadow-sm flex flex-col gap-4">
              <input type="hidden" name="acao" value="apagar">
              <h2 class="text-lg font-bold text-red-800">Apagar pedido</h2>
              <p class="text-sm text-slate-600">Esta ação não pode ser desfeita.</p>
              <label class="flex items-center gap-3 text-sm">
                <input type="checkbox" name="confirmar" value="1" required class="h-4 w-4 accent-red-600">
                Confirmo que quero apagar este pedido
              </label>
              <button type="submit"
                      class="rounded-full border-2 border-red-600 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-600 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2">
                Apagar pedido
              </button>
            </form>
          </aside>

        </div>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>