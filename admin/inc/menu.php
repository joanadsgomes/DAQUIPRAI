<?php

$paginaAtual = $paginaAtual ?? '';

$classeAtiva  = 'bg-primaria-clara text-white font-semibold';
$classeNormal = 'text-sky-100 hover:bg-primaria-clara hover:text-white';
?>
<aside class="sticky top-0 h-screen bg-primaria text-white flex flex-col">

  <div class="px-5 py-5 border-b border-primaria-clara">
    <span class="block text-2xl font-extrabold tracking-tight">DAQUI PRAÍ</span>
    <span class="block text-xs uppercase tracking-widest text-sky-300">administração</span>
  </div>

  <nav aria-label="Administração" class="flex-1 px-3 py-4">
    <ul class="flex flex-col gap-1 text-sm">
      <li>
        <a href="index.php"
           class="block rounded-lg px-3 py-2 <?= $paginaAtual === 'painel' ? $classeAtiva : $classeNormal ?>"
           <?= $paginaAtual === 'painel' ? 'aria-current="page"' : '' ?>>Painel</a>
      </li>
      <li>
        <a href="pedidos.php"
           class="block rounded-lg px-3 py-2 <?= $paginaAtual === 'pedidos' ? $classeAtiva : $classeNormal ?>"
           <?= $paginaAtual === 'pedidos' ? 'aria-current="page"' : '' ?>>Pedidos de orçamento</a>
      </li>

      <li>
        <a href="mensagens.php"
           class="block rounded-lg px-3 py-2 <?= $paginaAtual === 'mensagens' ? $classeAtiva : $classeNormal ?>"
           <?= $paginaAtual === 'mensagens' ? 'aria-current="page"' : '' ?>>Mensagens</a>
      </li>

      <li class="mt-3 border-t border-primaria-clara pt-3">
        <a href="../index.php" class="block rounded-lg px-3 py-2 <?= $classeNormal ?>">Ver o site ↗</a>
      </li>
    </ul>
  </nav>

  <!-- Terminar sessão é uma alteração: vai por POST, não por link -->
  <form action="sair.php" method="post" class="px-3 py-4 border-t border-primaria-clara">
    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm text-sky-100 hover:bg-primaria-clara hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-acento-claro">
      Terminar sessão
    </button>
  </form>

</aside>