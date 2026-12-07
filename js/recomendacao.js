
const formRecomendacao = document.getElementById('form-recomendacao');
const erroTamanho = document.getElementById('erro-tamanho');

const resultadoRecomendacao = document.getElementById('resultado-recomendacao');
const recServico = document.getElementById('rec-servico');
const recPreco = document.getElementById('rec-preco');
const recDetalhes = document.getElementById('rec-detalhes');
const botaoUsarRecomendacao = document.getElementById('usar-recomendacao');
const avisoRecomendacao = document.getElementById('aviso-recomendacao');

let ultimaRecomendacao = null;

/* validação */

function tamanhoEscolhido() {
  return formRecomendacao.querySelector('input[name="tamanho"]:checked');
}

function validarRecomendacao() {
  if (!tamanhoEscolhido()) {
    erroTamanho.classList.remove('hidden');
    formRecomendacao.querySelector('input[name="tamanho"]').focus();
    return false;
  }
  erroTamanho.classList.add('hidden');
  return true;
}

/* cálculo da recomendação */

function calcularRecomendacao() {
  const tamanho = tamanhoEscolhido().value;
  const regra = recomendacoesPorTamanho[tamanho];

  const tipo = tiposServico[regra.tipo];
  const veiculo = veiculos[regra.veiculo];

  // Extras marcados nas respostas
  const idsExtras = [];
  const listaExtras = [];
  for (const caixa of formRecomendacao.querySelectorAll('input[name="rec-extras"]:checked')) {
    idsExtras.push(caixa.value);
    listaExtras.push(extras[caixa.value]);
  }

  // Preço mínimo: serviço + veículo na distância mínima + extras
  let precoMinimo = tipo.precoBase + veiculo.precoFixo + DISTANCIA_MINIMA_KM * veiculo.precoKm;
  for (const extra of listaExtras) {
    precoMinimo += extra.preco;
  }

  return {
    idTipo: regra.tipo,
    idVeiculo: regra.veiculo,
    idsExtras,
    tipo,
    veiculo,
    listaExtras,
    caixas: regra.caixas,
    trabalhadores: regra.trabalhadores,
    precoMinimo: Math.round(precoMinimo)
  };
}

/* resultado */

function mostrarRecomendacao(rec) {
  recServico.textContent = rec.tipo.nome;
  recPreco.textContent = formatoEuros.format(rec.precoMinimo);

  let linhas = '';
  linhas += linhaResultado('Veículo', `${rec.veiculo.nome} (${rec.veiculo.capacidade})`);
  linhas += linhaResultado('Caixas aconselhadas', `${rec.caixas} caixas`);
  linhas += linhaResultado('Equipa', `${rec.trabalhadores} trabalhadores`);

  if (rec.listaExtras.length > 0) {
    const nomes = rec.listaExtras.map((extra) => extra.nome).join(', ');
    linhas += linhaResultado('Serviços extra', nomes);
  }

  recDetalhes.innerHTML = linhas;

  resultadoRecomendacao.hidden = false;
  resultadoRecomendacao.focus(); // leva a página até ao resultado
}

/* eventos */

formRecomendacao.addEventListener('submit', (evento) => {
  evento.preventDefault(); // impede a página de recarregar

  if (validarRecomendacao()) {
    ultimaRecomendacao = calcularRecomendacao();
    mostrarRecomendacao(ultimaRecomendacao);
  }
});

// A mensagem de erro desaparece quando se escolhe um tamanho
formRecomendacao.addEventListener('change', (evento) => {
  if (evento.target.name === 'tamanho') erroTamanho.classList.add('hidden');
});

/* passar a recomendação para o separador do orçamento */

function usarRecomendacao() {
  if (!ultimaRecomendacao) return;
  const rec = ultimaRecomendacao;

  // Tipo de serviço
  const opcaoTipo = formOrcamento.querySelector(`input[name="tipo"][value="${rec.idTipo}"]`);
  if (opcaoTipo) opcaoTipo.checked = true;
  erroTipo.classList.add('hidden');

  // Veículo
  campoVeiculo.value = rec.idVeiculo;

  // Serviços extra: marca os recomendados e desmarca os outros
  for (const caixa of formOrcamento.querySelectorAll('input[name="extras"]')) {
    caixa.checked = rec.idsExtras.includes(caixa.value);
  }

  // Muda para o separador do orçamento (funções do js/separadores.js)
  const separadorOrcamento = document.getElementById('tab-orcamento');
  ativarSeparador(separadorOrcamento);
  atualizarEndereco(separadorOrcamento);

  // Mostra o aviso e atualiza o resultado, se já tiver sido calculado antes
  avisoRecomendacao.hidden = false;
  atualizarResumo();

  // Leva o cursor ao que falta preencher
  if (campoOrigem.value === '') {
    campoOrigem.focus();
  } else if (campoDestino.value === '') {
    campoDestino.focus();
  } else {
    formOrcamento.querySelector('button[type="submit"]').focus();
  }
}

botaoUsarRecomendacao.addEventListener('click', usarRecomendacao);