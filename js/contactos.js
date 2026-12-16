// Formulário de contacto (página Contactos)
// Valida os campos antes de enviar para o PHP (as mesmas regras do contactos.php)


const formContacto = document.getElementById('form-contacto');
const campoNome = document.getElementById('contacto-nome');
const campoEmail = document.getElementById('contacto-email');
const campoAssunto = document.getElementById('contacto-assunto');
const campoMensagem = document.getElementById('contacto-mensagem');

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

function validarContacto() {
  // Lista das verificações: campo, se está válido e o parágrafo do erro
  const verificacoes = [
    { campo: campoNome, valido: campoNome.value.trim().length >= 2, erro: 'erro-contacto-nome' },
    { campo: campoEmail, valido: campoEmail.value !== '' && campoEmail.checkValidity(), erro: 'erro-contacto-email' },
    { campo: campoAssunto, valido: campoAssunto.value !== '', erro: 'erro-contacto-assunto' },
    { campo: campoMensagem, valido: campoMensagem.value.trim().length >= 10, erro: 'erro-contacto-mensagem' }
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

formContacto.addEventListener('submit', (evento) => {
  // Só impede o envio se houver erros; se estiver tudo certo, o formulário segue para o contactos.php
  if (!validarContacto()) {
    evento.preventDefault();
  }
});

// A mensagem de erro de cada campo desaparece quando a pessoa o corrige
for (const campo of [campoNome, campoEmail, campoAssunto, campoMensagem]) {
  campo.addEventListener('input', () => {
    esconderErro(campo, document.getElementById(campo.getAttribute('aria-describedby')));
  });
}
