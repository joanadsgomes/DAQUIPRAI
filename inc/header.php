<?php

$paginaAtual = $paginaAtual ?? '';

// As páginas do menu
$paginasMenu = [
    'inicio'    => ['index.php',     'Início'],
    'sobre'     => ['sobre.php',     'Sobre nós'],
    'servicos'  => ['servicos.php',  'Serviços'],
    'orcamento' => ['orcamento.php', 'Orçamento'],
    'contactos' => ['contactos.php', 'Contactos'],
];

// Classes dos links do menu
$classeBase   = 'block px-4 py-3 text-center md:px-1 md:py-2 md:border-b-2';
$classeAtiva  = 'bg-orange-600 text-white md:bg-transparent md:text-sky-950 md:border-orange-600';
$classeNormal = 'bg-sky-950 text-white hover:bg-sky-900 md:bg-transparent md:text-sky-950 md:border-transparent md:hover:bg-transparent md:hover:border-orange-600';
$classeLinha  = 'border-t border-sky-800 md:border-t-0'; // linha entre itens no telemóvel (todos menos o primeiro)
?>

<a
  href="#conteudo"
  class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-orange-600 focus:px-4 focus:py-2 focus:font-semibold focus:text-white"
>
  Saltar para o conteúdo
</a>
<header class="bg-white">
  <div class="relative px-4 sm:px-8 lg:px-16 py-4 flex items-center justify-between gap-4">
    
    <a href="index.php" class="shrink-0">
      <img
        src="imagens/logosemfundo1.png"
        alt="DAQUI PRAÍ Mudanças, página inicial"
        width="527"
        height="213"
        class="h-14 sm:h-16 md:h-20 w-auto"
      />
    </a>

    <!-- Botão do menu: só visível em ecrãs pequenos; o comportamento está em js/menu.js -->
    <button
      type="button"
      id="menu-botao"
      aria-expanded="false"
      aria-controls="menu-principal"
      class="md:hidden flex items-center gap-3 rounded px-2 py-1.5 text-sm font-semibold text-sky-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-600"
    >
      Menu
      <span id="menu-icone" aria-hidden="true" class="text-2xl leading-none">☰</span>
    </button>

    
    <nav
      id="menu-principal"
      aria-label="Principal"
      class="hidden md:block absolute right-4 top-full z-20 w-44 md:static md:w-auto"
    >
      <ul class="flex flex-col md:flex-row md:items-center md:gap-6 overflow-hidden rounded-lg md:rounded-none text-sm font-semibold">
        <?php $primeiro = true; ?>
        <?php foreach ($paginasMenu as $chave => [$endereco, $texto]): ?>
          <?php $ativa = ($chave === $paginaAtual); ?>
          <li>
            <a
              href="<?= $endereco ?>"
              class="<?= $classeBase ?> <?= $ativa ? $classeAtiva : $classeNormal ?> <?= $primeiro ? '' : $classeLinha ?>"
              <?= $ativa ? 'aria-current="page"' : '' ?>
            ><?= $texto ?></a>
          </li>
          <?php $primeiro = false; ?>
        <?php endforeach; ?>
      </ul>
    </nav>

    
    
    <?php if ($paginaAtual !== 'orcamento'): ?>
    <a
      href="orcamento.php"
      class="hidden lg:inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-orange-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 focus-visible:ring-offset-2"
    >
      Pedir orçamento <span aria-hidden="true"></span>
    </a>
    <?php else: ?>
    <!-- Espaço invisível do mesmo tamanho do botão, para o menu ficar no mesmo sítio que nas outras páginas -->
    <span
      aria-hidden="true"
      class="invisible hidden lg:inline-flex shrink-0 items-center justify-center gap-2 rounded-full px-5 py-3 text-sm font-semibold"
    >
      Pedir orçamento <span></span>
    </span>
    <?php endif; ?>
  </div>
</header>