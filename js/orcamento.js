// Valida os campos obrigatórios, calcula o valor estimado e mostra o resultado.

const formOrcamento = document.getElementById('form-orcamento');
const campoOrigem = document.getElementById('origem');
const campoDestino = document.getElementById('destino');
const campoVeiculo = document.getElementById('veiculo');
const erroOrigem = document.getElementById('erro-origem');
const erroDestino = document.getElementById('erro-destino');
const erroTipo = document.getElementById('erro-tipo');

const resultado = document.getElementById('resultado-orcamento');
const resultadoLinhas = document.getElementById('resultado-linhas');
const resultadoTotal = document.getElementById('resultado-total');


const formatoEuros = new Intl.NumberFormat('pt-PT', { style: 'currency', currency: 'EUR' });


let jaCalculou = false;

/* validação */

// Mostra a mensagem de erro de um campo e pinta a borda a vermelho
function mostrarErro(campo, erro) {
  erro.classList.remove('hidden');
  campo.setAttribute('aria-invalid', 'true');
  campo.classList.add('border-red-600');
}

// Esconde a mensagem de erro e volta à borda normal
function esconderErro(campo, erro) {
  erro.classList.add('hidden');
  campo.removeAttribute('aria-invalid');
  campo.classList.remove('border-red-600');
}

// Devolve o tipo de serviço escolhido (ou null, se nenhum estiver escolhido)
function tipoEscolhido() {
  return formOrcamento.querySelector('input[name="tipo"]:checked');
}

// Verifica os campos obrigatórios. Devolve true se estiver tudo preenchido.
function validarOrcamento() {
  let primeiroInvalido = null;

  if (campoOrigem.value === '') {
    mostrarErro(campoOrigem, erroOrigem);
    if (!primeiroInvalido) primeiroInvalido = campoOrigem;
  } else {
    esconderErro(campoOrigem, erroOrigem);
  }

  if (campoDestino.value === '') {
    mostrarErro(campoDestino, erroDestino);
    if (!primeiroInvalido) primeiroInvalido = campoDestino;
  } else {
    esconderErro(campoDestino, erroDestino);
  }

  if (!tipoEscolhido()) {
    erroTipo.classList.remove('hidden');
    if (!primeiroInvalido) primeiroInvalido = formOrcamento.querySelector('input[name="tipo"]');
  } else {
    erroTipo.classList.add('hidden');
  }

  if (primeiroInvalido) {
    primeiroInvalido.focus();
    return false;
  }
  return true;
}

/* cálculo */

function grausParaRadianos(graus) {
  return (graus * Math.PI) / 180;
}

// Distância estimada por estrada entre duas capitais de distrito (em km)
// Calcula a distância em linha reta  e multiplica por 1,3
function calcularDistanciaKm(idOrigem, idDestino) {
  const a = distritos[idOrigem];
  const b = distritos[idDestino];
  const raioTerra = 6371; // km

  const dLat = grausParaRadianos(b.lat - a.lat);
  const dLng = grausParaRadianos(b.lng - a.lng);
  const h =
    Math.sin(dLat / 2) ** 2 +
    Math.cos(grausParaRadianos(a.lat)) * Math.cos(grausParaRadianos(b.lat)) * Math.sin(dLng / 2) ** 2;
  const linhaReta = 2 * raioTerra * Math.asin(Math.sqrt(h));

  const porEstrada = Math.round(linhaReta * 1.3);
  return Math.max(DISTANCIA_MINIMA_KM, porEstrada);
}

// Lê o formulário e devolve um objeto com todas as parcelas do orçamento
function calcularOrcamento() {
  const idTipo = tipoEscolhido().value;
  const tipo = tiposServico[idTipo];

  // Veículo- o escolhido ou, se "Ainda não sei", o sugerido para o tipo de serviço
  const veiculoFoiSugerido = campoVeiculo.value === '';
  const idVeiculo = veiculoFoiSugerido ? tipo.veiculoSugerido : campoVeiculo.value;
  const veiculo = veiculos[idVeiculo];

  const distancia = calcularDistanciaKm(campoOrigem.value, campoDestino.value);

  // extras marcados
  const extrasMarcados = formOrcamento.querySelectorAll('input[name="extras"]:checked');
  const listaExtras = [];
  for (const caixa of extrasMarcados) {
    listaExtras.push(extras[caixa.value]);
  }

  // parcelas
  const custoServico = tipo.precoBase;
  const custoVeiculo = veiculo.precoFixo + distancia * veiculo.precoKm;
  let custoExtras = 0;
  for (const extra of listaExtras) {
    custoExtras += extra.preco;
  }

  return {
    origem: distritos[campoOrigem.value].nome,
    destino: distritos[campoDestino.value].nome,
    distancia,
    tipo,
    veiculo,
    veiculoFoiSugerido,
    listaExtras,
    custoServico,
    custoVeiculo,
    total: Math.round(custoServico + custoVeiculo + custoExtras)
  };
}

/* resultado */

// Cria uma linha do resultado (rótulo à esquerda, valor à direita)
function linhaResultado(rotulo, valor) {
  return `
    <div class="flex justify-between gap-4 py-2">
      <dt class="text-slate-600">${rotulo}</dt>
      <dd class="text-right font-semibold text-primaria">${valor}</dd>
    </div>
  `;
}

// Mostra o cartão do resultado com todas as parcelas
function mostrarResultado(orcamento, darFoco = true) {
  let linhas = '';

  linhas += linhaResultado('Percurso', `${orcamento.origem} → ${orcamento.destino} (${orcamento.distancia} km)`);
  linhas += linhaResultado(orcamento.tipo.nome, formatoEuros.format(orcamento.custoServico));

  const textoVeiculo = orcamento.veiculoFoiSugerido
    ? `${orcamento.veiculo.nome} (recomendado)`
    : orcamento.veiculo.nome;
  linhas += linhaResultado(`${textoVeiculo}, ${orcamento.veiculo.capacidade}`, formatoEuros.format(orcamento.custoVeiculo));

  for (const extra of orcamento.listaExtras) {
    linhas += linhaResultado(extra.nome, formatoEuros.format(extra.preco));
  }

  resultadoLinhas.innerHTML = linhas;
  resultadoTotal.textContent = formatoEuros.format(orcamento.total);

  resultado.hidden = false;

  // Só leva a página até ao resultado quando a pessoa carrega no botão
  if (darFoco) {
    resultado.focus();
  }
}

/* resumo */

// Os três campos obrigatórios estão preenchidos?
function formularioCompleto() {
  return campoOrigem.value !== '' && campoDestino.value !== '' && tipoEscolhido() !== null;
}

// Recalcula o resultado sempre que o formulário muda
function atualizarResumo() {
  if (!jaCalculou) return;

  if (formularioCompleto()) {
    const orcamento = calcularOrcamento();
    mostrarResultado(orcamento, false); // false: não desloca a página
  } else {
    resultado.hidden = true;
  }
}

/* eventos */

// Ao carregar em "Calcular orçamento"
formOrcamento.addEventListener('submit', (evento) => {
  evento.preventDefault(); // impede a página de recarregar

  if (validarOrcamento()) {
    jaCalculou = true;
    const orcamento = calcularOrcamento();
    mostrarResultado(orcamento);
  }
});

// a mensagem desaparece quando corrigida
campoOrigem.addEventListener('change', () => {
  if (campoOrigem.value !== '') esconderErro(campoOrigem, erroOrigem);
});

campoDestino.addEventListener('change', () => {
  if (campoDestino.value !== '') esconderErro(campoDestino, erroDestino);
});

formOrcamento.addEventListener('change', (evento) => {
  if (evento.target.name === 'tipo') erroTipo.classList.add('hidden');
});

// atualização do resumo dinâmico
formOrcamento.addEventListener('change', atualizarResumo);

/* tipo de serviço vindo do endereço */

function preencherTipoDoEndereco() {
  const parametros = new URLSearchParams(location.search);
  const tipo = parametros.get('tipo');

  // Só aceita os tipos que existem no dados.js (ignora valores inventados no endereço)
  if (!tipo || !tiposServico[tipo]) return;

  const opcao = formOrcamento.querySelector(`input[name="tipo"][value="${tipo}"]`);
  if (opcao) {
    opcao.checked = true;
  }
}

preencherTipoDoEndereco();