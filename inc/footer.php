<?php

?>
<footer class="bg-slate-900 text-slate-300">
  <div class="px-4 sm:px-8 lg:px-16 py-10 flex flex-col items-center gap-8 md:grid md:grid-cols-[auto_1fr_auto] md:items-center">
    
    <a href="index.php" class="md:justify-self-start">
      <img
        src="imagens/logo_branco1.png"
        alt="DAQUI PRAÍ Mudanças, página inicial"
        width="552"
        height="206"
        loading="lazy"
        class="h-14 w-auto"
      />
    </a>

    <!-- Links do rodapé -->
    <nav aria-label="Rodapé" class="md:justify-self-center">
      <ul class="flex flex-wrap justify-center gap-x-6 gap-y-2 text-sm">
        <?php foreach ($paginasMenu as $chave => [$endereco, $texto]): ?>
          <li>
            <?php if ($chave === $paginaAtual): ?>
              <a href="<?= $endereco ?>" aria-current="page" class="font-medium text-acento-claro"><?= $texto ?></a>
            <?php else: ?>
              <a href="<?= $endereco ?>" class="hover:text-white"><?= $texto ?></a>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    
    <div class="flex items-center gap-4 md:justify-self-end">
      <a
        href="#"
        aria-label="Facebook da DAQUI PRAÍ"
        class="flex rounded hover:opacity-80 focus:outline-none focus-visible:ring-2 focus-visible:ring-acento-claro"
      >
        <span aria-hidden="true" class="bi--facebook text-3xl"></span>
      </a>
      <a
        href="#"
        aria-label="Instagram da DAQUI PRAÍ"
        class="flex rounded hover:opacity-80 focus:outline-none focus-visible:ring-2 focus-visible:ring-acento-claro"
      >
        <span aria-hidden="true" class="basil--instagram-outline text-3xl"></span>
      </a>
    </div>
  </div>

    
    
  <div class="border-t border-slate-700">
    <div class="relative px-4 sm:px-8 lg:px-16 py-4 flex flex-col items-center gap-2 text-xs text-slate-400">
      <p class="text-center">© 2026 DAQUI PRAÍ. Todos os direitos reservados.</p>
      <a
        href="admin/"
        class="rounded hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-acento-claro sm:absolute sm:right-8 sm:top-1/2 sm:-translate-y-1/2 lg:right-16"
      >
        Área reservada
      </a>
    </div>
  </div>
</footer>