-- Relações:
--   cada pedido tem UM tipo de serviço e UM veículo   (duas relações 1:N)
--   um pedido pode ter VÁRIOS extras e um extra pode estar em VÁRIOS pedidos
--   (relação N:M, feita com a tabela pedido_extras)
-- As FOREIGN KEY garantem que o tipo, o veículo e os extras existem.

-- Apagar primeiro as tabelas que dependem das outras
DROP TABLE IF EXISTS mensagens;
DROP TABLE IF EXISTS pedido_extras;
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS extras;
DROP TABLE IF EXISTS veiculos;
DROP TABLE IF EXISTS tipos_servico;

CREATE TABLE tipos_servico (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  codigo      TEXT    NOT NULL UNIQUE,   -- igual ao value do formulário e ao js/dados.js: 'residencial'
  nome        TEXT    NOT NULL,
  preco_base  REAL    NOT NULL CHECK (preco_base >= 0)
);

CREATE TABLE veiculos (
  id             INTEGER PRIMARY KEY AUTOINCREMENT,
  codigo         TEXT    NOT NULL UNIQUE,   -- 'carrinha-pequena', 'carrinha-media', 'camiao'
  nome           TEXT    NOT NULL,
  capacidade_m3  INTEGER NOT NULL CHECK (capacidade_m3 > 0),
  preco_fixo     REAL    NOT NULL CHECK (preco_fixo >= 0),
  preco_km       REAL    NOT NULL CHECK (preco_km >= 0)
);

CREATE TABLE extras (
  id      INTEGER PRIMARY KEY AUTOINCREMENT,
  codigo  TEXT    NOT NULL UNIQUE,   -- 'embalamento', 'montagem', 'objetos-especiais'
  nome    TEXT    NOT NULL,
  preco   REAL    NOT NULL CHECK (preco >= 0)
);

CREATE TABLE pedidos (
  id               INTEGER PRIMARY KEY AUTOINCREMENT,
  nome             TEXT    NOT NULL,
  email            TEXT    NOT NULL,
  telefone         TEXT    NOT NULL,
  origem           TEXT    NOT NULL,          -- nome do distrito: 'Coimbra'
  destino          TEXT    NOT NULL,
  distancia_km     INTEGER NOT NULL CHECK (distancia_km > 0),
  tipo_servico_id  INTEGER NOT NULL REFERENCES tipos_servico(id),
  veiculo_id       INTEGER NOT NULL REFERENCES veiculos(id),
  data_pretendida  TEXT    NOT NULL,         
  observacoes      TEXT,                      -- opcional (NULL se ficar vazio)
  valor_estimado   REAL    NOT NULL CHECK (valor_estimado >= 0),
  estado           TEXT    NOT NULL DEFAULT 'novo'
                   CHECK (estado IN ('novo', 'contactado', 'concluido', 'cancelado')),
  criado_em        TEXT    NOT NULL DEFAULT (datetime('now', 'localtime'))
);

CREATE TABLE pedido_extras (
  pedido_id  INTEGER NOT NULL REFERENCES pedidos(id) ON DELETE CASCADE,  -- apagar o pedido apaga as suas linhas
  extra_id   INTEGER NOT NULL REFERENCES extras(id),
  PRIMARY KEY (pedido_id, extra_id)   -- o mesmo extra não pode aparecer duas vezes no mesmo pedido
);

-- Mensagens do formulário da página Contactos (não dependem de nenhuma outra tabela)
CREATE TABLE mensagens (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  nome       TEXT    NOT NULL,
  email      TEXT    NOT NULL,
  assunto    TEXT    NOT NULL
             CHECK (assunto IN ('informacoes', 'orcamento', 'servicos', 'sugestao', 'outro')),
  mensagem   TEXT    NOT NULL,
  criado_em  TEXT    NOT NULL DEFAULT (datetime('now', 'localtime'))
);
