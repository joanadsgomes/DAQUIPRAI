// Valida os contactos, junta-os ao orçamento calculado e envia o pedido.

const formPedido = document.getElementById('form-pedido');
const campoNome = document.getElementById('pedido-nome');
const campoEmail = document.getElementById('pedido-email');
const campoTelefone = document.getElementById('pedido-telefone');
const campoData = document.getElementById('pedido-data');
const campoObservacoes = document.getElementById('pedido-observacoes');

const zonaPedido = document.getElementById('zona-pedido');
const confirmacaoPedido = document.getElementById('confirmacao-pedido');
const confirmacaoTexto = document.getElementById('confirmacao-texto');

/* datas */

// Devolve uma data no formato do campo de data (aaaa-mm-dd), daqui a "dias" dias
function dataDaquiA(dias) {
  const data = new Date();
  data.setDate(data.getDate() + dias);
  const ano = data.getFullYear();
  const mes = String(data.getMonth() + 1).padStart(2, '0');
  const dia = String(data.getDate()).padStart(2, '0');
  return `${ano}-${mes}-${dia}`;
}

// Não deixa escolher datas no passado
campoData.min = dataDaquiA(0);

// Preenche uma data aproximada a partir da resposta "Quando pretende mudar?" da recomendação
function preencherDataAproximada(quando) {
  const diasPorResposta = { '2-semanas': 14, '1-mes': 30, '1-3-meses': 60 };
  const dias = diasPorResposta[quando];

  if (dias) {
    campoData.value = dataDaquiA(dias);
  }
}

/* validação */

// Telefone português: 9 dígitos, a começar por 2 (fixo) ou 9 (móvel); os espaços são ignorados
function telefoneValido(texto) {
  const soDigitos = texto.replace(/\s/g, '');
  return /^[29]\d{8}$/.test(soDigitos);
}

function validarPedido() {
  // Lista das verificações: campo, se está válido e o parágrafo do erro
  const verificacoes = [
    { campo: campoNome, valido: campoNome.value.trim().length >= 2, erro: 'erro-pedido-nome' },
    { campo: campoEmail, valido: campoEmail.value !== '' && campoEmail.checkValidity(), erro: 'erro-pedido-email' },
    { campo: campoTelefone, valido: telefoneValido(campoTelefone.value), erro: 'erro-pedido-telefone' },
    { campo: campoData, valido: campoData.value !== '' && campoData.value >= campoData.min, erro: 'erro-pedido-data' }
  ];

  let primeiroInvalido = null;

  for (const v of verificacoes) {
    const erro = document.getElementById(v.erro);
    if (v.valido) {
      esconderErro(v.campo, erro);
    } else {
      mostrarErro(v.campo, erro);
      if (!primeiroInvalido) primeiroInvalido = v.campo;
    }
  }

  if (primeiroInvalido) {
    primeiroInvalido.focus();
    return false;
  }
  return true;
}

/* envio */

// Junta os contactos e o orçamento num só objeto (é isto que mais tarde vai para o Supabase)
function criarPedido() {
  const orcamento = calcularOrcamento();

  return {
    nome: campoNome.value.trim(),
    email: campoEmail.value.trim(),
    telefone: campoTelefone.value.replace(/\s/g, ''),
    data_pretendida: campoData.value,
    observacoes: campoObservacoes.value.trim(),
    origem: orcamento.origem,
    destino: orcamento.destino,
    distancia_km: orcamento.distancia,
    tipo_servico: orcamento.tipo.nome,
    veiculo: orcamento.veiculo.nome,
    extras: orcamento.listaExtras.map((extra) => extra.nome),
    valor_estimado: orcamento.total,
    estado: 'novo'
  };
}

function mostrarConfirmacao(pedido) {
  const data = new Date(pedido.data_pretendida).toLocaleDateString('pt-PT');
  confirmacaoTexto.textContent =
    `Obrigado, ${pedido.nome}. Recebemos o seu pedido (${pedido.origem} → ${pedido.destino}, ` +
    `${formatoEuros.format(pedido.valor_estimado)}) para ${data}. ` +
    `Vamos contactá-lo através de ${pedido.email}. Quando o site estiver ligado à base de dados, o pedido fica gravado.`;

  zonaPedido.hidden = true;
  confirmacaoPedido.hidden = false;
  confirmacaoPedido.focus();
}

formPedido.addEventListener('submit', (evento) => {
  evento.preventDefault();

  // O orçamento também tem de continuar válido (a pessoa pode ter mudado algo entretanto)
  if (!validarOrcamento()) return;
  if (!validarPedido()) return;

  const pedido = criarPedido();
  console.log('Pedido de orçamento:', pedido); // mais tarde: gravar no Supabase
  mostrarConfirmacao(pedido);
  formPedido.reset();
});

// A mensagem de erro de cada campo desaparece quando a pessoa o corrige
for (const campo of [campoNome, campoEmail, campoTelefone, campoData]) {
  campo.addEventListener('input', () => {
    esconderErro(campo, document.getElementById(campo.getAttribute('aria-describedby')));
  });
}