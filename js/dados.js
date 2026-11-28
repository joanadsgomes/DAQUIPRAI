// Distritos com as coordenadas para calcular a distância
// O "id" é igual ao value das opções da Origem e do Destino no html
const distritos = {
  'aveiro':           { nome: 'Aveiro',           lat: 40.64, lng: -8.65 },
  'beja':             { nome: 'Beja',             lat: 38.02, lng: -7.86 },
  'braga':            { nome: 'Braga',            lat: 41.55, lng: -8.42 },
  'braganca':         { nome: 'Bragança',         lat: 41.81, lng: -6.76 },
  'castelo-branco':   { nome: 'Castelo Branco',   lat: 39.82, lng: -7.49 },
  'coimbra':          { nome: 'Coimbra',          lat: 40.21, lng: -8.43 },
  'evora':            { nome: 'Évora',            lat: 38.57, lng: -7.91 },
  'faro':             { nome: 'Faro',             lat: 37.02, lng: -7.93 },
  'guarda':           { nome: 'Guarda',           lat: 40.54, lng: -7.27 },
  'leiria':           { nome: 'Leiria',           lat: 39.74, lng: -8.81 },
  'lisboa':           { nome: 'Lisboa',           lat: 38.72, lng: -9.14 },
  'portalegre':       { nome: 'Portalegre',       lat: 39.29, lng: -7.43 },
  'porto':            { nome: 'Porto',            lat: 41.15, lng: -8.61 },
  'santarem':         { nome: 'Santarém',         lat: 39.24, lng: -8.69 },
  'setubal':          { nome: 'Setúbal',          lat: 38.52, lng: -8.89 },
  'viana-do-castelo': { nome: 'Viana do Castelo', lat: 41.69, lng: -8.83 },
  'vila-real':        { nome: 'Vila Real',        lat: 41.30, lng: -7.74 },
  'viseu':            { nome: 'Viseu',            lat: 40.66, lng: -7.91 }
};

// Tipos de serviço, preço base (mão de obra e preparação)
// e veículo sugerido quando a pessoa escolhe "Ainda não sei"
const tiposServico = {
  'residencial': { nome: 'Mudança residencial',   precoBase: 150, veiculoSugerido: 'carrinha-media' },
  'escritorio':  { nome: 'Mudança de escritório', precoBase: 250, veiculoSugerido: 'camiao' },
  'estudantes':  { nome: 'Quartos de estudantes', precoBase: 80,  veiculoSugerido: 'carrinha-pequena' },
  'pequenas':    { nome: 'Pequenas mudanças',     precoBase: 60,  veiculoSugerido: 'carrinha-pequena' }
};

// Veículos: preço fixo de utilização e preço por quilómetro
const veiculos = {
  'carrinha-pequena': { nome: 'Carrinha pequena', capacidade: '10 m³', precoFixo: 40,  precoKm: 0.60 },
  'carrinha-media':   { nome: 'Carrinha média',   capacidade: '20 m³', precoFixo: 70,  precoKm: 0.80 },
  'camiao':           { nome: 'Camião',           capacidade: '40 m³', precoFixo: 120, precoKm: 1.20 }
};

// Serviços adicionais 
const extras = {
  'embalamento':       { nome: 'Embalamento',                              preco: 60 },
  'montagem':          { nome: 'Desmontagem e montagem de móveis',         preco: 80 },
  'objetos-especiais': { nome: 'Transporte de pianos e objetos especiais', preco: 120 }
};

// Recomendação- o que sugerimos para cada tamanho de mudança
const recomendacoesPorTamanho = {
  'pequena': { veiculo: 'carrinha-pequena', caixas: 10, trabalhadores: 2, tipo: 'pequenas' },
  'media':   { veiculo: 'carrinha-media',   caixas: 30, trabalhadores: 3, tipo: 'residencial' },
  'grande':  { veiculo: 'camiao',           caixas: 60, trabalhadores: 4, tipo: 'residencial' }
};

// Distância mínima considerada (mudanças dentro do mesmo distrito)
const DISTANCIA_MINIMA_KM = 15;