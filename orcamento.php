<?php

$paginaAtual = 'orcamento'; 

date_default_timezone_set('Europe/Lisbon'); 
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erros = [];

    // --- 1. Ler os dados (trim tira os espaços das pontas) ---
    $nome          = trim($_POST['nome'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $telefone      = str_replace(' ', '', $_POST['telefone'] ?? '');
    $data          = $_POST['data'] ?? '';
    $observacoes   = trim($_POST['observacoes'] ?? '');
    $origem        = trim($_POST['origem'] ?? '');
    $destino       = trim($_POST['destino'] ?? '');
    $distancia     = filter_var($_POST['distancia_km'] ?? '', FILTER_VALIDATE_INT,
                                ['options' => ['min_range' => 1, 'max_range' => 2000]]);
    $codigoTipo    = $_POST['tipo'] ?? '';
    $codigoVeiculo = $_POST['veiculo'] ?? '';
    $codigosExtras = $_POST['extras'] ?? []; // vem como lista, porque o campo se chama extras[]

    if (!is_array($codigosExtras)) {
        $codigosExtras = [];
    }

    // --- Validar (as mesmas regras do js/pedido.js) ---
    if (mb_strlen($nome) < 2 || mb_strlen($nome) > 100) {
        $erros[] = 'Indique o nome (entre 2 e 100 caracteres).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Indique um email válido.';
    }
    if (!preg_match('/^[29]\d{8}$/', $telefone)) {
        $erros[] = 'Indique um número de telefone português com 9 dígitos.';
    }
    $dataLida = DateTime::createFromFormat('Y-m-d', $data);
    if ($dataLida === false || $dataLida->format('Y-m-d') !== $data || $data < date('Y-m-d')) {
        $erros[] = 'Indique uma data pretendida a partir de hoje.';
    }
    if (mb_strlen($observacoes) > 500) {
        $erros[] = 'As observações têm no máximo 500 caracteres.';
    }
    if ($origem === '' || $destino === '' || mb_strlen($origem) > 40 || mb_strlen($destino) > 40 || $distancia === false) {
        $erros[] = 'Calcule o orçamento (origem e destino) antes de enviar o pedido.';
    }

    // --- Procurar os preços, calcular e gravar ---
    if (count($erros) === 0) {
        try {
            require __DIR__ . '/bd/ligacao.php';

            // Tipo de serviço e veículo: procurados pelo código ('residencial', 'camiao', ...)
            $consulta = $bd->prepare('SELECT id, preco_base FROM tipos_servico WHERE codigo = :codigo');
            $consulta->execute(['codigo' => $codigoTipo]);
            $tipo = $consulta->fetch(); // false se não existir

            $consulta = $bd->prepare('SELECT id, preco_fixo, preco_km FROM veiculos WHERE codigo = :codigo');
            $consulta->execute(['codigo' => $codigoVeiculo]);
            $veiculo = $consulta->fetch();

            // Extras: a chave do array é o id, assim o mesmo extra não entra duas vezes
            $extrasEscolhidos = [];
            $consulta = $bd->prepare('SELECT id, preco FROM extras WHERE codigo = :codigo');
            foreach ($codigosExtras as $codigoExtra) {
                $consulta->execute(['codigo' => $codigoExtra]);
                $extra = $consulta->fetch();
                if ($extra !== false) {
                    $extrasEscolhidos[$extra['id']] = $extra;
                }
            }

            if ($tipo === false || $veiculo === false || count($extrasEscolhidos) !== count(array_unique($codigosExtras))) {
                $erros[] = 'O tipo de serviço, o veículo ou os serviços adicionais não são válidos.';
            } else {
                // 3. Valor com os preços da base (a mesma fórmula do js/orcamento.js)
                $valor = $tipo['preco_base'] + $veiculo['preco_fixo'] + $distancia * $veiculo['preco_km'];
                foreach ($extrasEscolhidos as $extra) {
                    $valor += $extra['preco'];
                }
                $valor = round($valor);

                //Gravar o pedido e os extras numa transação
                $bd->beginTransaction();

                $consulta = $bd->prepare(
                    'INSERT INTO pedidos (nome, email, telefone, origem, destino, distancia_km,
                                          tipo_servico_id, veiculo_id, data_pretendida, observacoes, valor_estimado)
                     VALUES (:nome, :email, :telefone, :origem, :destino, :distancia,
                             :tipo, :veiculo, :data, :observacoes, :valor)'
                );
                $consulta->execute([
                    'nome'        => $nome,
                    'email'       => $email,
                    'telefone'    => $telefone,
                    'origem'      => $origem,
                    'destino'     => $destino,
                    'distancia'   => $distancia,
                    'tipo'        => $tipo['id'],
                    'veiculo'     => $veiculo['id'],
                    'data'        => $data,
                    'observacoes' => $observacoes === '' ? null : $observacoes, // vazio → NULL na base
                    'valor'       => $valor,
                ]);
                $idPedido = (int) $bd->lastInsertId(); // o id que a base deu ao pedido novo

                $consulta = $bd->prepare('INSERT INTO pedido_extras (pedido_id, extra_id) VALUES (:pedido, :extra)');
                foreach ($extrasEscolhidos as $idExtra => $extra) {
                    $consulta->execute(['pedido' => $idPedido, 'extra' => $idExtra]);
                }

                $bd->commit();

                // Mensagem para mostrar uma vez, depois do redirecionamento
                $_SESSION['pedido_enviado'] = [
                    'id'    => $idPedido,
                    'nome'  => $nome,
                    'email' => $email,
                    'valor' => $valor,
                ];
            }
        } catch (RuntimeException $e) {
            // Apagar a base de dados se não existir, ou se não tiver sido criada corretamente
            if (isset($bd) && $bd->inTransaction()) {
                $bd->rollBack(); // desfaz o que já tinha sido gravado
            }
            $erros[] = 'Não foi possível gravar o pedido. Tente novamente mais tarde.';
        }
    }

    if (count($erros) > 0) {
        $_SESSION['pedido_erros'] = $erros;
    }

   
    header('Location: orcamento.php#mensagem-pedido');
    exit;
}

// mensagens deixadas pelo POST 
$pedidoEnviado = $_SESSION['pedido_enviado'] ?? null;
$pedidoErros   = $_SESSION['pedido_erros'] ?? [];
unset($_SESSION['pedido_enviado'], $_SESSION['pedido_erros']);
?>
<!doctype html>
<html lang="pt-PT">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Orçamento · DAQUI PRAÍ</title>

   
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
    />

    
    <link rel="stylesheet" href="css/icones.css" />

    
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>

    
    <script src="js/dados.js" defer></script>

    
    <script src="js/orcamento.js" defer></script>

        
    <script src="js/recomendacao.js" defer></script>

      
    <script src="js/pedido.js" defer></script>

    <script src="js/menu.js" defer></script>

    
    <script src="js/separadores.js" defer></script>
  </head>

  <body class="bg-white text-slate-900 font-['Inter',sans-serif] antialiased">
    
    <?php require __DIR__ . '/inc/header.php'; ?> 

    <main>

      <section aria-labelledby="t-hero" class="relative overflow-hidden bg-sky-950">
        
        <img
          src="imagens/img_servicos.png"
          alt=""
          class="absolute inset-0 h-full w-full object-cover object-[center_70%]"
        />

        
        <div
          aria-hidden="true"
          class="absolute inset-0 bg-gradient-to-r from-sky-950/95 via-sky-950/70 to-sky-950/10"
        ></div>

        
        <div class="relative px-4 pb-24 pt-14 sm:px-8 sm:pt-20 lg:px-16 lg:pb-32 lg:pt-24">
          <div class="max-w-2xl">
            <h1
              id="t-hero"
              class="text-4xl font-extrabold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl"
            >
              Orçamentos
              <span class="block text-orange-500">rápidos e à sua medida</span>
            </h1>

            <p class="mt-5 max-w-lg text-base leading-relaxed text-white sm:text-lg">
              Faça o seu orçamento de forma simples ou descubra a melhor opção com o nosso
              sistema de recomendação.
            </p>
          </div>
        </div>

        
        <svg
          viewBox="0 0 1440 90"
          preserveAspectRatio="none"
          aria-hidden="true"
          class="absolute bottom-0 left-0 h-12 w-full sm:h-16"
        >
          <path
            fill="#f97316"
            d="M0,5 C220,35 370,90 700,65 C1000,45 1200,70 1440,35 L1440,90 L0,90 Z"
          ></path>
          <path
            fill="#ffffff"
            d="M0,30 C300,70 650,100 1000,65 C1200,45 1300,55 1440,35 L1440,90 L0,90 Z"
          ></path>
        </svg>
      </section>

      <section aria-labelledby="t-separadores" class="px-4 pt-6 pb-12 sm:px-8 sm:pt-10 lg:px-16">
        
        <h2 id="t-separadores" class="sr-only">Orçamento e recomendação</h2>

        <ol class="mx-auto flex max-w-4xl flex-col gap-5 md:flex-row md:items-center md:gap-4">
          <!-- Passo 1 -->
          <li class="flex items-center gap-3">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-sky-100">
              <span aria-hidden="true" class="ant-design--home-outlined text-2xl"></span>
            </span>
            <span class="text-sm font-semibold text-sky-950">1. Escolha o serviço</span>
          </li>

          <!-- Passo 2 -->
          <li class="flex items-center gap-3 md:flex-1">
            <span aria-hidden="true" class="hidden h-px flex-1 bg-slate-300 md:block"></span>
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-sky-100">
              <span aria-hidden="true" class="clarity--map-marker-line text-2xl"></span>
            </span>
            <span class="text-sm font-semibold text-sky-950">2. Indique os detalhes</span>
          </li>

          <!-- Passo 3 -->
          <li class="flex items-center gap-3 md:flex-1">
            <span aria-hidden="true" class="hidden h-px flex-1 bg-slate-300 md:block"></span>
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-sky-100">
              <span aria-hidden="true" class="energy-icons--calculator-20-bold text-2xl"></span>
            </span>
            <span class="text-sm font-semibold text-sky-950">3. Receba o seu orçamento</span>
          </li>
        </ol>
      
              
      <section aria-labelledby="t-separadores" class="px-4 pb-12 sm:px-8 lg:px-16">
        
        <h2 id="t-separadores" class="sr-only">Orçamento e recomendação</h2>

        <!-- Mensagem depois de enviar o pedido -->
        <?php if ($pedidoEnviado !== null): ?>
          <div id="mensagem-pedido" role="status" class="mx-auto mt-8 max-w-6xl rounded-2xl border border-emerald-300 bg-emerald-50 p-5 text-emerald-900">
            <p class="font-semibold">Pedido de orçamento n.º <?= $pedidoEnviado['id'] ?> enviado.</p>
            <p class="mt-1 text-sm">
              Obrigado, <?= htmlspecialchars($pedidoEnviado['nome']) ?>. Valor estimado:
              <?= number_format($pedidoEnviado['valor'], 2, ',', ' ') ?> €.
              Vamos contactá-lo em breve através de <?= htmlspecialchars($pedidoEnviado['email']) ?>.
            </p>
          </div>
        <?php endif; ?>

        <?php if (count($pedidoErros) > 0): ?>
          <div id="mensagem-pedido" role="alert" class="mx-auto mt-8 max-w-6xl rounded-2xl border border-red-300 bg-red-50 p-5 text-red-900">
            <p class="font-semibold">O pedido não foi enviado.</p>
            <ul class="mt-1 list-disc pl-5 text-sm">
              <?php foreach ($pedidoErros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <div class="mx-auto mt-8 max-w-6xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-lg sm:mt-12">
          
          <div role="tablist" aria-label="Escolha o que pretende fazer" class="grid grid-cols-2 border-b border-slate-200">
            
            <button
              type="button"
              role="tab"
              id="tab-orcamento"
              aria-selected="true"
              aria-controls="painel-orcamento"
              class="flex items-center justify-center gap-3 border-b-4 border-orange-600 bg-white px-4 py-4 text-center text-sm font-bold text-sky-950 sm:text-base focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-orange-600"
            >
              <span aria-hidden="true" class="energy-icons--calculator-20-bold shrink-0 text-2xl"></span>
              <span>Fazer um orçamento<span class="hidden sm:inline"> personalizado</span></span>
            </button>

            
            <button
              type="button"
              role="tab"
              id="tab-recomendacao"
              aria-selected="false"
              aria-controls="painel-recomendacao"
              tabindex="-1"
              class="flex items-center justify-center gap-3 border-b-4 border-transparent bg-slate-100 px-4 py-4 text-center text-sm font-bold text-slate-600 hover:bg-slate-50 sm:text-base focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-orange-600"
            >
              <span aria-hidden="true" class="akar-icons--star shrink-0 text-2xl"></span>
              <span>Descobrir a recomendação<span class="hidden sm:inline"> ideal</span></span>
            </button>
          </div>

          
          <div
            id="painel-orcamento"
            role="tabpanel"
            aria-labelledby="tab-orcamento"
            tabindex="0"
            class="p-6 sm:p-8 focus:outline-none"
          >
            
            <form id="form-orcamento" action="#" novalidate class="flex flex-col gap-8">
              <h3 class="text-xl font-extrabold text-sky-950 sm:text-2xl">
                Conte-nos mais sobre a sua mudança
              </h3>

              <!-- Aviso recomendação -->
              <div
                id="aviso-recomendacao"
                hidden
                role="status"
                class="rounded-xl border border-orange-200 bg-orange-50 p-4 text-sm text-orange-900"
              >
                <p class="font-semibold">Preenchemos o formulário com a nossa recomendação.</p>
                <p class="mt-1">Escolha a origem e o destino e carregue em "Calcular orçamento". Pode alterar qualquer opção.</p>
              </div>

              <!-- origem e destino -->
              <fieldset class="grid gap-5 sm:grid-cols-2">
                <legend class="sr-only">Origem e destino</legend>

                <!-- origem -->
                <div class="flex flex-col gap-1">
                  <label for="origem" class="text-sm font-semibold text-sky-950">
                    Origem <span class="text-red-700" aria-hidden="true">*</span>
                  </label>
                  <div class="relative">
                    <span aria-hidden="true" class="clarity--map-marker-line pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xl"></span>
                    <select
                      id="origem"
                      name="origem"
                      required
                      aria-describedby="erro-origem"
                      class="w-full rounded-lg border border-slate-300 bg-white py-3 pl-10 pr-3 text-slate-800 focus:border-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-600/30"
                    >
                      <option value="">Escolha o distrito</option>
                      <option value="aveiro">Aveiro</option>
                      <option value="beja">Beja</option>
                      <option value="braga">Braga</option>
                      <option value="braganca">Bragança</option>
                      <option value="castelo-branco">Castelo Branco</option>
                      <option value="coimbra">Coimbra</option>
                      <option value="evora">Évora</option>
                      <option value="faro">Faro</option>
                      <option value="guarda">Guarda</option>
                      <option value="leiria">Leiria</option>
                      <option value="lisboa">Lisboa</option>
                      <option value="portalegre">Portalegre</option>
                      <option value="porto">Porto</option>
                      <option value="santarem">Santarém</option>
                      <option value="setubal">Setúbal</option>
                      <option value="viana-do-castelo">Viana do Castelo</option>
                      <option value="vila-real">Vila Real</option>
                      <option value="viseu">Viseu</option>
                    </select>
                  </div>
                  <p id="erro-origem" class="hidden text-sm text-red-700">Escolha o distrito de origem.</p>
                </div>

                <!-- destino -->
                <div class="flex flex-col gap-1">
                  <label for="destino" class="text-sm font-semibold text-sky-950">
                    Destino <span class="text-red-700" aria-hidden="true">*</span>
                  </label>
                  <div class="relative">
                    <span aria-hidden="true" class="clarity--map-marker-line pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xl"></span>
                    <select
                      id="destino"
                      name="destino"
                      required
                      aria-describedby="erro-destino"
                      class="w-full rounded-lg border border-slate-300 bg-white py-3 pl-10 pr-3 text-slate-800 focus:border-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-600/30"
                    >
                      <option value="">Escolha o distrito</option>
                      <option value="aveiro">Aveiro</option>
                      <option value="beja">Beja</option>
                      <option value="braga">Braga</option>
                      <option value="braganca">Bragança</option>
                      <option value="castelo-branco">Castelo Branco</option>
                      <option value="coimbra">Coimbra</option>
                      <option value="evora">Évora</option>
                      <option value="faro">Faro</option>
                      <option value="guarda">Guarda</option>
                      <option value="leiria">Leiria</option>
                      <option value="lisboa">Lisboa</option>
                      <option value="portalegre">Portalegre</option>
                      <option value="porto">Porto</option>
                      <option value="santarem">Santarém</option>
                      <option value="setubal">Setúbal</option>
                      <option value="viana-do-castelo">Viana do Castelo</option>
                      <option value="vila-real">Vila Real</option>
                      <option value="viseu">Viseu</option>
                    </select>
                  </div>
                  <p id="erro-destino" class="hidden text-sm text-red-700">Escolha o distrito de destino.</p>
                </div>
              </fieldset>

              <!-- tipo de serviço -->
              <fieldset aria-describedby="erro-tipo">
                <legend class="mb-3 text-sm font-semibold text-sky-950">
                  Tipo de serviço <span class="text-red-700" aria-hidden="true">*</span>
                </legend>

                <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                  <label class="cursor-pointer">
                    <input type="radio" name="tipo" value="residencial" required class="peer sr-only" />
                    <span class="flex h-full flex-col items-center gap-2 rounded-xl border-2 border-slate-200 p-4 text-center text-sm font-semibold text-sky-950 transition hover:border-orange-300 peer-checked:border-orange-600 peer-checked:bg-orange-50 peer-focus-visible:ring-2 peer-focus-visible:ring-orange-600 peer-focus-visible:ring-offset-2">
                      <span aria-hidden="true" class="ant-design--home-outlined text-3xl"></span>
                      Mudança residencial
                    </span>
                  </label>

                  <label class="cursor-pointer">
                    <input type="radio" name="tipo" value="escritorio" class="peer sr-only" />
                    <span class="flex h-full flex-col items-center gap-2 rounded-xl border-2 border-slate-200 p-4 text-center text-sm font-semibold text-sky-950 transition hover:border-orange-300 peer-checked:border-orange-600 peer-checked:bg-orange-50 peer-focus-visible:ring-2 peer-focus-visible:ring-orange-600 peer-focus-visible:ring-offset-2">
                      <span aria-hidden="true" class="andrsrxn--chair-office text-3xl"></span>
                      Mudança de escritório
                    </span>
                  </label>

                  <label class="cursor-pointer">
                    <input type="radio" name="tipo" value="estudantes" class="peer sr-only" />
                    <span class="flex h-full flex-col items-center gap-2 rounded-xl border-2 border-slate-200 p-4 text-center text-sm font-semibold text-sky-950 transition hover:border-orange-300 peer-checked:border-orange-600 peer-checked:bg-orange-50 peer-focus-visible:ring-2 peer-focus-visible:ring-orange-600 peer-focus-visible:ring-offset-2">
                      <span aria-hidden="true" class="cbi--rooms-bedroom text-3xl"></span>
                      Quartos de estudantes
                    </span>
                  </label>

                  <label class="cursor-pointer">
                    <input type="radio" name="tipo" value="pequenas" class="peer sr-only" />
                    <span class="flex h-full flex-col items-center gap-2 rounded-xl border-2 border-slate-200 p-4 text-center text-sm font-semibold text-sky-950 transition hover:border-orange-300 peer-checked:border-orange-600 peer-checked:bg-orange-50 peer-focus-visible:ring-2 peer-focus-visible:ring-orange-600 peer-focus-visible:ring-offset-2">
                      <span aria-hidden="true" class="boxicons--package-filled text-3xl"></span>
                      Pequenas mudanças
                    </span>
                  </label>
                </div>
                <p id="erro-tipo" class="mt-2 hidden text-sm text-red-700">Escolha o tipo de serviço.</p>
              </fieldset>

              <!-- veículo -->
              <div class="flex flex-col gap-1">
                <label for="veiculo" class="text-sm font-semibold text-sky-950">Selecione o veículo</label>
                <select
                  id="veiculo"
                  name="veiculo"
                  class="w-full rounded-lg border border-slate-300 bg-white p-3 text-slate-800 focus:border-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-600/30"
                >
                  <option value="">Ainda não sei (recomendem-me um)</option>
                  <option value="carrinha-pequena">Carrinha pequena</option>
                  <option value="carrinha-media">Carrinha média</option>
                  <option value="camiao">Camião</option>
                </select>
              </div>

              <!--serviços adicionais -->
              <fieldset>
                <legend class="mb-3 text-sm font-semibold text-sky-950">
                  Serviços adicionais <span class="font-normal text-slate-500">(opcional)</span>
                </legend>
                <div class="flex flex-col gap-3">
                  <label class="flex items-center gap-3 text-slate-700">
                    <input type="checkbox" name="extras" value="embalamento" class="h-5 w-5 accent-orange-600" />
                    Embalamento
                  </label>
                  <label class="flex items-center gap-3 text-slate-700">
                    <input type="checkbox" name="extras" value="montagem" class="h-5 w-5 accent-orange-600" />
                    Desmontagem e montagem de móveis
                  </label>
                  <label class="flex items-center gap-3 text-slate-700">
                    <input type="checkbox" name="extras" value="objetos-especiais" class="h-5 w-5 accent-orange-600" />
                    Transporte de pianos e objetos especiais
                  </label>
                </div>
              </fieldset>

              
              <button
                type="submit"
                class="mx-auto inline-flex w-full items-center justify-center gap-2 rounded-full bg-orange-600 px-8 py-3.5 font-semibold text-white shadow-md hover:bg-orange-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 focus-visible:ring-offset-2 sm:w-auto"
              >
                Calcular orçamento <span aria-hidden="true"></span>
              </button>
            </form>
            
            <!-- resultado do orçamento  -->
            <div
              id="resultado-orcamento"
              hidden
              tabindex="-1"
              aria-live="polite"
              class="mt-8 rounded-2xl border border-sky-100 bg-sky-50 p-6 focus:outline-none sm:p-8"
            >
              <h3 class="text-lg font-extrabold text-sky-950 sm:text-xl">O seu orçamento estimado</h3>

              <!-- Linhas com cada parte do cálculo -->
              <dl id="resultado-linhas" class="mt-4 divide-y divide-sky-100 text-sm"></dl>

              <!-- Total -->
              <div class="mt-4 flex items-baseline justify-between gap-4 border-t-2 border-sky-200 pt-4">
                <span class="font-bold text-sky-950">Total estimado</span>
                <span id="resultado-total" class="text-3xl font-extrabold text-orange-600"></span>
              </div>

              <p class="mt-3 text-xs text-slate-500">
                *Valor indicativo, que pode variar consoante os detalhes da sua mudança.
              </p>
              
              <!-- Pedido de orçamento- dados de contacto -->
              <div id="zona-pedido" class="mt-8 border-t border-sky-200 pt-6">
                <h4 class="text-lg font-extrabold text-sky-950">Gostou deste valor? Peça o seu orçamento</h4>
                <p class="mt-1 text-sm text-slate-600">
                  Deixe os seus contactos e a nossa equipa entra em contacto consigo para confirmar os detalhes.
                </p>

                <form id="form-pedido" action="orcamento.php" method="post" novalidate class="mt-5 grid gap-5 sm:grid-cols-2">
                  <!-- Nome -->
                  <div class="flex flex-col gap-1 sm:col-span-2">
                    <label for="pedido-nome" class="text-sm font-semibold text-sky-950">
                      Nome <span class="text-red-700" aria-hidden="true">*</span>
                    </label>
                    <input
                      id="pedido-nome"
                      name="nome"
                      type="text"
                      required
                      autocomplete="name"
                      placeholder="Ana Silva"
                      aria-describedby="erro-pedido-nome"
                      class="rounded-lg border border-slate-300 bg-white p-3 text-slate-800 focus:border-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-600/30"
                    />
                    <p id="erro-pedido-nome" class="hidden text-sm text-red-700">Escreva o seu nome.</p>
                  </div>

                  <!-- Email -->
                  <div class="flex flex-col gap-1">
                    <label for="pedido-email" class="text-sm font-semibold text-sky-950">
                      Email <span class="text-red-700" aria-hidden="true">*</span>
                    </label>
                    <input
                      id="pedido-email"
                      name="email"
                      type="email"
                      required
                      autocomplete="email"
                      placeholder="nome@exemplo.pt"
                      aria-describedby="erro-pedido-email"
                      class="rounded-lg border border-slate-300 bg-white p-3 text-slate-800 focus:border-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-600/30"
                    />
                    <p id="erro-pedido-email" class="hidden text-sm text-red-700">Escreva um email válido.</p>
                  </div>

                  <!-- Telefone -->
                  <div class="flex flex-col gap-1">
                    <label for="pedido-telefone" class="text-sm font-semibold text-sky-950">
                      Telefone <span class="text-red-700" aria-hidden="true">*</span>
                    </label>
                    <input
                      id="pedido-telefone"
                      name="telefone"
                      type="tel"
                      required
                      autocomplete="tel"
                      placeholder="912 345 678"
                      aria-describedby="erro-pedido-telefone"
                      class="rounded-lg border border-slate-300 bg-white p-3 text-slate-800 focus:border-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-600/30"
                    />
                    <p id="erro-pedido-telefone" class="hidden text-sm text-red-700">
                      Escreva um número português com 9 dígitos.
                    </p>
                  </div>

                  <!-- Data pretendida -->
                  <div class="flex flex-col gap-1">
                    <label for="pedido-data" class="text-sm font-semibold text-sky-950">
                      Data pretendida <span class="text-red-700" aria-hidden="true">*</span>
                    </label>
                    <input
                      id="pedido-data"
                      name="data"
                      type="date"
                      required
                      aria-describedby="erro-pedido-data"
                      class="rounded-lg border border-slate-300 bg-white p-3 text-slate-800 focus:border-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-600/30"
                    />
                    <p id="erro-pedido-data" class="hidden text-sm text-red-700">Escolha uma data a partir de hoje.</p>
                  </div>

                  <!-- Observações -->
                  <div class="flex flex-col gap-1 sm:col-span-2">
                    <label for="pedido-observacoes" class="text-sm font-semibold text-sky-950">
                      Observações <span class="font-normal text-slate-500">(opcional)</span>
                    </label>
                    <textarea
                      id="pedido-observacoes"
                      name="observacoes"
                      rows="3"
                      maxlength="500"
                      placeholder="Ex.: 3.º andar sem elevador"
                      class="rounded-lg border border-slate-300 bg-white p-3 text-slate-800 focus:border-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-600/30"
                    ></textarea>
                  </div>

                  <!-- Botão -->
                  <div class="sm:col-span-2">
                    <button
                      type="submit"
                      class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-sky-950 px-8 py-3.5 font-semibold text-white shadow-md hover:bg-sky-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-950 focus-visible:ring-offset-2 sm:w-auto"
                    >
                      Enviar pedido de orçamento <span aria-hidden="true">→</span>
                    </button>
                  </div>
                </form>
              </div>

                    
              <div
                id="confirmacao-pedido"
                hidden
                role="status"
                tabindex="-1"
                class="mt-8 rounded-xl border border-emerald-300 bg-emerald-50 p-5 text-emerald-900 focus:outline-none"
              >
                <p class="font-semibold">Pedido de orçamento enviado.</p>
                <p id="confirmacao-texto" class="mt-1 text-sm"></p>
              </div>

            </div>
          </div>

          
          <div
            id="painel-recomendacao"
            role="tabpanel"
            aria-labelledby="tab-recomendacao"
            tabindex="0"
            hidden
            class="p-6 sm:p-8 focus:outline-none"
          >
              
            <form id="form-recomendacao" action="#" novalidate class="flex flex-col gap-8">
              
              <div class="flex items-start gap-4 rounded-xl bg-sky-50 p-5">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-white">
                  <span aria-hidden="true" class="akar-icons--star text-2xl"></span>
                </span>
                <div>
                  <h3 class="text-xl font-extrabold text-sky-950 sm:text-2xl">Não tem a certeza?</h3>
                  <p class="mt-1 text-slate-700">
                    Responda a algumas perguntas e deixe-nos recomendar a melhor opção para si.
                  </p>
                </div>
              </div>

              <!-- tamanho da mudança -->
              <fieldset aria-describedby="erro-tamanho">
                <legend class="mb-3 flex items-center gap-2 text-sm font-semibold text-sky-950">
                  <span aria-hidden="true" class="flex h-6 w-6 items-center justify-center rounded-full bg-sky-100 text-xs">1</span>
                  Qual é o tamanho da sua mudança?
                  <span class="text-red-700" aria-hidden="true">*</span>
                </legend>

                <div class="grid gap-3 sm:grid-cols-3">
                  <label class="cursor-pointer">
                    <input type="radio" name="tamanho" value="pequena" required class="peer sr-only" />
                    <span class="flex h-full flex-col items-center gap-1 rounded-xl border-2 border-slate-200 p-4 text-center transition hover:border-orange-300 peer-checked:border-orange-600 peer-checked:bg-orange-50 peer-focus-visible:ring-2 peer-focus-visible:ring-orange-600 peer-focus-visible:ring-offset-2">
                      <span aria-hidden="true" class="boxicons--package-filled text-3xl"></span>
                      <span class="text-sm font-semibold text-sky-950">Pequena</span>
                      <span class="text-xs text-slate-500">Poucos artigos</span>
                    </span>
                  </label>

                  <label class="cursor-pointer">
                    <input type="radio" name="tamanho" value="media" class="peer sr-only" />
                    <span class="flex h-full flex-col items-center gap-1 rounded-xl border-2 border-slate-200 p-4 text-center transition hover:border-orange-300 peer-checked:border-orange-600 peer-checked:bg-orange-50 peer-focus-visible:ring-2 peer-focus-visible:ring-orange-600 peer-focus-visible:ring-offset-2">
                      <span aria-hidden="true" class="cbi--rooms-bedroom text-3xl"></span>
                      <span class="text-sm font-semibold text-sky-950">Média</span>
                      <span class="text-xs text-slate-500">Casa ou apartamento</span>
                    </span>
                  </label>

                  <label class="cursor-pointer">
                    <input type="radio" name="tamanho" value="grande" class="peer sr-only" />
                    <span class="flex h-full flex-col items-center gap-1 rounded-xl border-2 border-slate-200 p-4 text-center transition hover:border-orange-300 peer-checked:border-orange-600 peer-checked:bg-orange-50 peer-focus-visible:ring-2 peer-focus-visible:ring-orange-600 peer-focus-visible:ring-offset-2">
                      <span aria-hidden="true" class="ant-design--home-outlined text-3xl"></span>
                      <span class="text-sm font-semibold text-sky-950">Grande</span>
                      <span class="text-xs text-slate-500">Moradia completa</span>
                    </span>
                  </label>
                </div>
                <p id="erro-tamanho" class="mt-2 hidden text-sm text-red-700">Escolha o tamanho da mudança.</p>
              </fieldset>

              <!--quando -->
              <div class="flex flex-col gap-2">
                <label for="rec-quando" class="flex items-center gap-2 text-sm font-semibold text-sky-950">
                  <span aria-hidden="true" class="flex h-6 w-6 items-center justify-center rounded-full bg-sky-100 text-xs">2</span>
                  Quando pretende realizar a mudança?
                </label>
                <select
                  id="rec-quando"
                  name="quando"
                  class="w-full rounded-lg border border-slate-300 bg-white p-3 text-slate-800 focus:border-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-600/30"
                >
                  <option value="">Selecione uma data aproximada</option>
                  <option value="2-semanas">Nas próximas 2 semanas</option>
                  <option value="1-mes">Dentro de 1 mês</option>
                  <option value="1-3-meses">Dentro de 1 a 3 meses</option>
                  <option value="nao-sei">Ainda não sei</option>
                </select>
              </div>

              <!--Serviços extra -->
              <fieldset>
                <legend class="mb-3 flex items-center gap-2 text-sm font-semibold text-sky-950">
                  <span aria-hidden="true" class="flex h-6 w-6 items-center justify-center rounded-full bg-sky-100 text-xs">3</span>
                  Precisa de algum serviço extra?
                </legend>
                <div class="flex flex-col gap-3 pl-8">
                  <label class="flex items-center gap-3 text-slate-700">
                    <input type="checkbox" name="rec-extras" value="embalamento" class="h-5 w-5 accent-orange-600" />
                    Embalamento
                  </label>
                  <label class="flex items-center gap-3 text-slate-700">
                    <input type="checkbox" name="rec-extras" value="montagem" class="h-5 w-5 accent-orange-600" />
                    Desmontagem e montagem de móveis
                  </label>
                  <label class="flex items-center gap-3 text-slate-700">
                    <input type="checkbox" name="rec-extras" value="objetos-especiais" class="h-5 w-5 accent-orange-600" />
                    Transporte de pianos e objetos especiais
                  </label>
                </div>
              </fieldset>

            
              <button
                type="submit"
                class="mx-auto inline-flex w-full items-center justify-center gap-2 rounded-full bg-sky-950 px-8 py-3.5 font-semibold text-white shadow-md hover:bg-sky-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-950 focus-visible:ring-offset-2 sm:w-auto"
              >
                Obter recomendação <span aria-hidden="true">→</span>
              </button>
            </form>
                        
            <div
              id="resultado-recomendacao"
              hidden
              tabindex="-1"
              aria-live="polite"
              class="mt-8 rounded-2xl border border-sky-100 bg-sky-50 p-6 focus:outline-none sm:p-8"
            >
              <div class="flex items-center gap-3">
                <span aria-hidden="true" class="akar-icons--star text-2xl"></span>
                <h3 class="text-lg font-extrabold text-sky-950 sm:text-xl">O nosso resultado</h3>
              </div>
              <p class="mt-1 text-sm text-slate-600">Com base nas suas respostas, sugerimos:</p>

              <div class="mt-5 grid gap-6 md:grid-cols-[1fr_1.3fr] md:items-start">
                <!-- Serviço recomendado e preço -->
                <div>
                  <span
                    id="rec-servico"
                    class="inline-block rounded-lg bg-sky-950 px-3 py-1.5 text-sm font-semibold text-white"
                  ></span>
                  <p class="mt-3 text-slate-600">
                    desde
                    <span id="rec-preco" class="text-4xl font-extrabold text-sky-950"></span>
                  </p>
                  <p class="mt-2 text-xs text-slate-500">
                    *Valor mínimo, para mudanças até 15 km. O preço inclui a equipa recomendada; o valor
                    exato depende da origem e do destino.
                  </p>
                </div>

                <!-- Detalhes da recomendação -->
                <dl id="rec-detalhes" class="divide-y divide-sky-100 text-sm"></dl>
              </div>

              
              <button
                type="button"
                id="usar-recomendacao"
                class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-orange-600 px-6 py-3 font-semibold text-white shadow-md hover:bg-orange-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-600 focus-visible:ring-offset-2 sm:w-auto"
              >
                Usar esta recomendação <span aria-hidden="true">→</span>
              </button>
            </div>
          </div>
        </div>
      </section>

        
      <section aria-labelledby="t-ajuda" class="px-4 pb-12 sm:px-8 lg:px-16">
        <div
          class="mx-auto flex max-w-6xl flex-col gap-6 rounded-2xl bg-sky-950 p-6 shadow-lg sm:p-8 md:flex-row md:items-center"
        >
          <!-- Ícone branco (a cor vem do text-white) -->
          <span aria-hidden="true" class="coolicons--handshake shrink-0 text-5xl text-white"></span>

          <div class="flex-1">
            <h2 id="t-ajuda" class="text-xl font-bold text-white sm:text-2xl">Precisa de ajuda?</h2>
            <p class="mt-1 text-sm text-white/80 sm:text-base">
              A nossa equipa está disponível para esclarecer todas as suas dúvidas.
            </p>
          </div>

          <!-- Linha vertical a separar o texto do botão (só no computador) -->
          <span aria-hidden="true" class="hidden h-12 w-px bg-white/30 md:block"></span>

          <a
            href="contactos.php"
            class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-full border-2 border-white px-6 py-3 text-sm font-semibold text-white transition hover:bg-white hover:text-sky-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-sky-950 md:w-auto"
          >
            Contacte-nos <span aria-hidden="true">→</span>
          </a>
        </div>
      </section>
    
    </main>

    <?php require __DIR__ . '/inc/footer.php'; ?>

  </body>
</html>