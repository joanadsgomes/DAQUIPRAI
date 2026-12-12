// Pedido de orçamento (página Orçamento)
// Valida os contactos, junta-lhes o orçamento calculado e envia tudo para o PHP 


const formPedido = document.getElementById('form-pedido');
const campoNome = document.getElementById('pedido-nome');
const campoEmail = document.getElementById('pedido-email');
const campoTelefone = document.getElementById('pedido-telefone');
const campoData = document.getElementById('pedido-data');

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

/* envio para o PHP */

// Acrescenta ao formulário do pedido um campo escondido (type="hidden")
function campoEscondido(nome, valor) {
  const campo = document.createElement('input');
  campo.type = 'hidden';
  campo.name = nome;
  campo.value = valor;
  campo.className = 'campo-orcamento';
  formPedido.append(campo);
}


function juntarOrcamentoAoPedido() {
  for (const campo of formPedido.querySelectorAll('.campo-orcamento')) {
    campo.remove();
  }

  const orcamento = calcularOrcamento();
  const idTipo = tipoEscolhido().value;
  const idVeiculo = campoVeiculo.value || tiposServico[idTipo].veiculoSugerido; 

  campoEscondido('origem', orcamento.origem);
  campoEscondido('destino', orcamento.destino);
  campoEscondido('distancia_km', orcamento.distancia);
  campoEscondido('tipo', idTipo);
  campoEscondido('veiculo', idVeiculo);

  for (const caixa of formOrcamento.querySelectorAll('input[name="extras"]:checked')) {
    campoEscondido('extras[]', caixa.value); // os [] dizem ao PHP que é uma lista
  }
}

formPedido.addEventListener('submit', (evento) => {
  evento.preventDefault();

  // O orçamento também tem de continuar válido (a pessoa pode ter mudado algo entretanto)
  if (!validarOrcamento()) return;
  if (!validarPedido()) return;

  juntarOrcamentoAoPedido();
  formPedido.submit(); // envia para o orcamento.php (o submit() não volta a disparar este evento)
});

// A mensagem de erro de cada campo desaparece quando a pessoa o corrige
for (const campo of [campoNome, campoEmail, campoTelefone, campoData]) {
  campo.addEventListener('input', () => {
    esconderErro(campo, document.getElementById(campo.getAttribute('aria-describedby')));
  });
}