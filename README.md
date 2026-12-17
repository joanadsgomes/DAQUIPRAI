# DAQUI PRAÍ

Website da DAQUI PRAÍ, uma empresa fictícia de mudanças e transportes com sede em Coimbra.

Projeto da unidade curricular **Desenvolvimento para a Web**, da Licenciatura em Ciência de Dados para a Gestão (Coimbra Business School | ISCAC), ano letivo 2026/2027.

## Grupo

- Artur João Antunes de Paiva Ribeiro 2024140819
- Joana dos Santos Gomes 2024137612

## O projeto

A DAQUI PRAÍ é uma empresa fictícia de mudanças e transporte que trabalha de norte a sul do país, com especial atenção a Coimbra.

O website apresenta a empresa, a sua identidade e os serviços que disponibiliza: mudanças residenciais, mudanças de escritório, mudanças de quartos de estudantes, pequenas mudanças e serviços complementares, como embalamento ou desmontagem e montagem de móveis. Os visitantes podem calcular uma estimativa do custo da sua mudança ou, se não souberem que serviço escolher, usar um sistema de recomendação que sugere a solução mais adequada. Os pedidos de orçamento e as mensagens de contacto ficam guardados numa base de dados e são consultados pela empresa numa área de administração.

## Estrutura do website

O menu principal tem cinco páginas e, nos ecrãs largos, um botão Pedir orçamento destacado.

```
Menu: Início | Sobre nós | Serviços | Orçamento | Contactos   [Pedir orçamento]

Início ............... apresentação da empresa, serviços, recomendação rápida, testemunhos
├── Sobre nós ......... história da empresa, equipa e valores
├── Serviços .......... tipos de mudanças, veículos e serviços complementares
├── Orçamento ......... dois percursos em separadores
│   ├── Orçamento personalizado ... origem e destino, tipo de serviço, veículo e extras
│   └── Recomendação .............. tamanho da mudança, data e serviços extra
└── Contactos ......... contactos, horário, mapa e formulário de contacto

Administração (admin/, com início de sessão; ligação "Área reservada" no rodapé)
├── Painel ............ número de pedidos por estado e últimos pedidos
├── Pedidos ........... lista com filtro por estado; detalhe de cada pedido
└── Mensagens ......... mensagens recebidas pelo formulário de contacto
```

## Funcionalidades

### Básicas

- Navegação entre as páginas do website, com o mesmo cabeçalho e rodapé em todas e a página atual assinalada no menu
- Design responsivo para telemóvel, tablet e computador, com menu próprio para o telemóvel
- Apresentação da empresa, da sua identidade, dos serviços, dos veículos e dos serviços complementares
- Página de orçamento com dois percursos em separadores: orçamento personalizado e sistema de recomendação
- Formulário de orçamento com origem e destino, tipo de serviço, veículo, serviços adicionais e data pretendida
- Cálculo automático do valor estimado, com base na distância e nas opções escolhidas
- Envio do pedido de orçamento com os dados de contacto, guardado na base de dados
- Formulário de contacto, guardado na base de dados

### Extras

- Sistema de recomendação do veículo, do número de caixas e de trabalhadores, com estimativa de preço e botão "Usar esta recomendação", que preenche o formulário de orçamento
- Resumo do orçamento que se atualiza à medida que o utilizador preenche o formulário
- Formulário de orçamento que abre com o serviço já escolhido quando se vem da página Serviços (`orcamento.php?tipo=residencial`)
- Área de administração com início de sessão, onde a empresa consulta os pedidos, muda o estado de cada um (novo, contactado, concluído, cancelado), apaga pedidos e lê e apaga as mensagens de contacto
- Carrosséis contínuos e outras animações

## Estado do projeto

Todas as páginas e funcionalidades descritas acima estão implementadas.

## Como pôr o site a funcionar

O site usa **PHP** e uma base de dados **SQLite**, por isso tem de ser aberto através de um servidor PHP. Abrir o `index.php` com duplo clique não funciona.

### Requisitos

- PHP 8 com as extensões `pdo_sqlite`, `sqlite3` e `mbstring` ativas no `php.ini`. Para confirmar, o comando `php -m` deve mostrar as três na lista.
- Ligação à internet, porque o Tailwind CSS, o tipo de letra e o mapa são carregados a partir da internet.

Não é necessário instalar Node.js, npm nem nenhum servidor de base de dados: o SQLite guarda tudo num só ficheiro (`bd/daquiprai.sqlite`).

### Passos

1. Na pasta do projeto, criar (ou recriar) a base de dados com os dados de exemplo:
   ```
   php bd/criar-bd.php
   ```
   Deve aparecer: `Base de dados criada: 4 tipos de serviço, 3 veículos, 3 extras, 3 pedidos e 2 mensagens de exemplo.`
   A base de dados já vem criada no repositório; este passo só é preciso para voltar aos dados iniciais.
2. Arrancar o servidor do PHP:
   ```
   php -S localhost:8000
   ```
3. Abrir no navegador:
   - Site: http://localhost:8000
   - Administração: http://localhost:8000/admin/

### Acesso à administração (dados de demonstração)

- Email: `admin@daquiprai.pt`
- Palavra-passe: `daquiprai2026`

A palavra-passe não está guardada no código: o ficheiro `admin/config.php` guarda apenas o seu *hash*, criado com `password_hash()` e verificado com `password_verify()`.

## Código

### Tecnologias

- **HTML5**: estrutura e conteúdo das páginas.
- **Tailwind CSS 3.4.17**: estilos e layout responsivo, carregado a partir do CDN oficial, tal como nos exemplos das aulas. As cores da marca e o tipo de letra estão definidos num só sítio, em `js/tailwind-config.js` (ver [Cores do site](#cores-do-site)).
- **CSS3**: ícones (do [Iconify](https://icon-sets.iconify.design/), em formato CSS) e animação dos carrosséis.
- **JavaScript**: menu do telemóvel, separadores, cálculo do orçamento, recomendação e validação dos formulários, sem bibliotecas externas.
- **PHP 8**: partes comuns das páginas (cabeçalho e rodapé), validação dos formulários no servidor, ligação à base de dados e área de administração.
- **SQLite**: base de dados, acedida a partir do PHP com PDO.
- **Google Fonts**: tipo de letra Inter.
- **Google Maps**: mapa da página Contactos, incorporado com um `<iframe>` (sem chave de API).

### Estrutura de pastas

```
DAQUIPRAI/
├── index.php           Início
├── sobre.php           Sobre nós
├── servicos.php        Serviços
├── orcamento.php       Orçamento (e gravação do pedido de orçamento)
├── contactos.php       Contactos (e gravação da mensagem)
├── inc/
│   ├── header.php      cabeçalho e menu, comuns a todas as páginas
│   └── footer.php      rodapé, comum a todas as páginas
├── admin/
│   ├── entrar.php      início de sessão
│   ├── sair.php        terminar sessão
│   ├── index.php       painel
│   ├── pedidos.php     lista de pedidos, com filtro por estado
│   ├── pedido.php      detalhe de um pedido: mudar o estado ou apagar
│   ├── mensagens.php   mensagens de contacto: ler e apagar
│   ├── config.php      email e hash da palavra-passe do administrador
│   └── inc/            sessão, proteção das páginas, menu lateral e estados
├── bd/
│   ├── esquema.sql     criação das tabelas
│   ├── dados.sql       dados iniciais e de exemplo
│   ├── criar-bd.php    cria a base de dados a partir dos dois ficheiros .sql
│   ├── ligacao.php     ligação à base de dados (PDO), usada por todas as páginas
│   └── daquiprai.sqlite  a base de dados
├── css/
│   ├── icones.css      ícones do site, organizados por página
│   └── animacoes.css   animação dos carrosséis
├── js/
│   ├── menu.js         menu do telemóvel
│   ├── tailwind-config.js  cores da marca e tipo de letra do Tailwind
│   ├── separadores.js  separadores Orçamento | Recomendação
│   ├── dados.js        distritos, serviços, veículos, extras e preços
│   ├── orcamento.js    validação, cálculo e resumo do orçamento
│   ├── recomendacao.js sistema de recomendação
│   ├── pedido.js       envio do pedido de orçamento
│   └── contactos.js    validação do formulário de contacto
├── imagens/            fotografias (WebP e JPEG), logótipos e favicon
├── mockups/            esquemas feitos no draw.io
└── README.md
```

### Cores do site

As cores da marca estão definidas em `js/tailwind-config.js`, que é carregado em todas as páginas logo a seguir ao Tailwind. Nas páginas usam-se pelo nome, por exemplo `bg-primaria`, `text-acento` ou `hover:bg-primaria-clara`. Para mudar uma cor no site inteiro, basta mudá-la nesse ficheiro.

| Nome | Cor | Onde se usa |
|---|---|---|
| `primaria` | `#082f49` | azul-escuro da marca: títulos, textos, botões principais e fundos escuros |
| `primaria-clara` | `#0c4a6e` | botões principais ao passar o rato, opção ativa na administração |
| `acento` | `#ea580c` | laranja: botões de destaque, página atual no menu, foco |
| `acento-escuro` | `#c2410c` | laranja ao passar o rato e ligações sobre fundo claro |
| `acento-claro` | `#f97316` | laranja sobre fundos escuros (rodapé e faixas azuis) |

O tipo de letra Inter também está definido nesse ficheiro (`font-sans`). Os cinzentos (`slate`) e as cores das mensagens de sucesso e de erro (verde e vermelho) usam a paleta do próprio Tailwind.

### Base de dados

A base de dados tem seis tabelas:

| Tabela | O que guarda |
|---|---|
| `tipos_servico` | os quatro tipos de mudança e o preço base de cada um |
| `veiculos` | os três veículos, a capacidade e os preços (fixo e por km) |
| `extras` | os serviços adicionais e o preço de cada um |
| `pedidos` | os pedidos de orçamento: dados de contacto, percurso, data, valor estimado e estado |
| `pedido_extras` | os extras escolhidos em cada pedido |
| `mensagens` | as mensagens enviadas pelo formulário de contacto |

Relações:

- Cada pedido tem **um** tipo de serviço e **um** veículo (relações 1:N, com `FOREIGN KEY`).
- Um pedido pode ter **vários** extras e um extra pode estar em **vários** pedidos (relação N:M, feita com a tabela `pedido_extras`). Ao apagar um pedido, as suas linhas em `pedido_extras` são apagadas automaticamente (`ON DELETE CASCADE`).
- A tabela `mensagens` é independente das outras.

As regras dos dados estão na própria base de dados: `NOT NULL`, `UNIQUE`, `CHECK` (por exemplo, o estado só pode ser novo, contactado, concluído ou cancelado) e `DEFAULT` (a data de criação é preenchida automaticamente). O esquema relacional completo está no PDF entregue com o projeto.

### Como funcionam os formulários

Os dois formulários seguem o mesmo percurso:

1. **No navegador**, o JavaScript valida os campos e mostra os erros junto de cada um, sem recarregar a página.
2. **No servidor**, o PHP volta a validar tudo, porque a validação do navegador pode ser contornada. No pedido de orçamento, o PHP também volta a calcular o valor com os preços da base de dados, em vez de confiar no valor enviado pelo navegador.
3. Os dados são gravados com **consultas preparadas** (`prepare` e `execute`), que protegem contra injeção de SQL. O pedido de orçamento e os seus extras são gravados numa **transação**: ou fica tudo gravado ou nada.
4. Depois de gravar, a página **redireciona** para si própria (padrão Post/Redirect/Get), para que atualizar a página não envie o formulário outra vez. A mensagem de sucesso ou de erro passa de um pedido para o outro guardada na sessão. Se houver erros no formulário de contacto, o que a pessoa escreveu volta a aparecer nos campos.
5. Tudo o que vem do utilizador é mostrado com `htmlspecialchars()`, para não ser interpretado como HTML.

### Cálculo do orçamento

A distância entre a origem e o destino é calculada a partir das coordenadas das capitais de distrito (fórmula de Haversine), multiplicada por 1,3 para aproximar a distância por estrada, com um mínimo de 15 km para mudanças dentro do mesmo distrito. O valor estimado é a soma do preço base do serviço, do preço fixo do veículo, do preço por km multiplicado pela distância e dos extras escolhidos.

### Área de administração

- Entra-se pela ligação **Área reservada**, no rodapé de todas as páginas, ou diretamente em `/admin/`.
- Só entra quem tem sessão iniciada: todas as páginas começam por `admin/inc/so-admin.php`, que manda para o início de sessão quem não a tem.
- Ao entrar, o identificador da sessão é renovado (`session_regenerate_id`) e o cookie da sessão tem nome próprio, `httponly` e `samesite=Lax`.
- Todas as alterações (mudar o estado, apagar, terminar sessão) são feitas por formulários com o método POST, nunca por ligações. Apagar pede sempre uma confirmação.

### Boas práticas

- Todas as páginas partem do mesmo esqueleto: `lang="pt-PT"`, `viewport`, `<title>` e `meta description` próprios de cada página, favicon e `apple-touch-icon`.
- Imagens em WebP (ou JPEG), com o tamanho adequado ao sítio onde aparecem, e todas com `alt`, `width` e `height`. A imagem do topo de cada página tem `fetchpriority="high"` e as restantes `loading="lazy"`.
- Acessibilidade: link "Saltar para o conteúdo", estrutura com `header`, `nav`, `main` e `footer`, um só `<h1>` por página, `<label>` em todos os campos, foco visível, navegação completa com o teclado e mensagens de erro ligadas aos campos com `aria-describedby`.
- Cores da marca definidas uma só vez, em `js/tailwind-config.js`, e usadas pelo nome (`bg-primaria`, `text-acento`…), em vez de valores soltos repetidos.
- JavaScript em ficheiros separados, carregados com `defer` (exceto o `tailwind-config.js`, que tem de ser lido logo a seguir ao Tailwind).
- Código validado no validador do W3C (0 erros em HTML e CSS).

### Elementos interativos

Feitos com JavaScript:

- Menu do telemóvel: o botão Menu mostra e esconde a navegação, que abre por cima da página. Fecha com a tecla Escape, ao clicar fora do menu e quando a janela passa para ecrã largo (`js/menu.js`).
- Separadores da página Orçamento: funcionam com o rato e com as setas do teclado, e o endereço indica o separador aberto, por isso `orcamento.php#recomendacao` abre diretamente a recomendação (`js/separadores.js`).
- Orçamento, recomendação e envio do pedido (`js/orcamento.js`, `js/recomendacao.js` e `js/pedido.js`, com os dados em `js/dados.js`).
- Validação do formulário de contacto (`js/contactos.js`).
- Recomendação rápida da página inicial (código no fim do `index.php`).

Feitos só com HTML e CSS:

- Caixa da recomendação rápida e confirmação de apagar na administração: elemento `<details>`.
- Carrosséis contínuos das vantagens e dos testemunhos: animação CSS que para quando se passa o rato por cima e fica parada para quem tem a opção de reduzir o movimento ligada no sistema (`css/animacoes.css`).
- Cartões de escolha do tipo de serviço e do tamanho da mudança: botões de opção escondidos e a classe `peer-checked:` do Tailwind.

## Esquemas

Os esquemas foram feitos no [draw.io](https://app.diagrams.net) e estão na pasta [`mockups/`](mockups/): a página inicial e a página Serviços, em telemóvel e em computador. Para os abrir: em app.diagrams.net, escolher Ficheiro › Abrir de › Dispositivo.

Durante o desenvolvimento, o aspeto das páginas evoluiu em relação a estes primeiros esquemas: as cores, o logótipo e a estrutura geral mantêm-se, mas algumas secções foram reorganizadas e acrescentadas.

## Notas

- A empresa, os contactos, os testemunhos e os pedidos e mensagens de exemplo são fictícios e foram criados para este projeto académico.
- O GitHub Pages só serve páginas estáticas e não executa PHP, por isso o site tem de ser visto com o servidor do PHP, como explicado acima.

## Referências

| Website | O que se aproveitou |
|---|---|
| A Melhor Empresa de Mudanças em Portugal | Website de uma empresa de mudanças e transportes nacionais e internacionais, usado como referência para a organização dos serviços e do pedido de orçamento. |
