-- Os tipos, veículos e extras são os mesmos do js/dados.js


-- Tipos de serviço
INSERT INTO tipos_servico (id, codigo, nome, preco_base) VALUES
  (1, 'residencial', 'Mudança residencial',   150),
  (2, 'escritorio',  'Mudança de escritório', 250),
  (3, 'estudantes',  'Quartos de estudantes',  80),
  (4, 'pequenas',    'Pequenas mudanças',      60);

-- Veículos
INSERT INTO veiculos (id, codigo, nome, capacidade_m3, preco_fixo, preco_km) VALUES
  (1, 'carrinha-pequena', 'Carrinha pequena', 10,  40, 0.60),
  (2, 'carrinha-media',   'Carrinha média',   20,  70, 0.80),
  (3, 'camiao',           'Camião',           40, 120, 1.20);

-- Serviços adicionais
INSERT INTO extras (id, codigo, nome, preco) VALUES
  (1, 'embalamento',       'Embalamento',                              60),
  (2, 'montagem',          'Desmontagem e montagem de móveis',         80),
  (3, 'objetos-especiais', 'Transporte de pianos e objetos especiais', 120);

-- Pedidos de exemplo (dados fictícios)
INSERT INTO pedidos (id, nome, email, telefone, origem, destino, distancia_km, tipo_servico_id, veiculo_id,
                     data_pretendida, observacoes, valor_estimado, estado, criado_em) VALUES
  (1, 'Ana Silva',     'ana.silva@exemplo.pt',     '912345678', 'Coimbra', 'Lisboa', 231, 1, 2,
      '2027-01-10', '3.º andar sem elevador.', 464, 'novo',       '2026-12-01 10:15:00'),
  (2, 'João Costa',    'joao.costa@exemplo.pt',    '935551234', 'Porto',   'Porto',   15, 2, 3,
      '2026-12-28', NULL,                       388, 'contactado', '2026-12-03 16:40:00'),
  (3, 'Maria Santos',  'maria.santos@exemplo.pt',  '961112233', 'Viseu',   'Coimbra', 103, 3, 1,
      '2027-02-02', 'Só uma secretária e caixas.', 182, 'concluido', '2026-12-05 09:05:00');

-- Extras dos pedidos de exemplo
INSERT INTO pedido_extras (pedido_id, extra_id) VALUES
  (1, 1),   -- Ana Silva: embalamento
  (1, 2),   -- Ana Silva: montagem
  (2, 2);   -- João Costa: montagem

-- Mensagens de exemplo da página Contactos (dados fictícios)
INSERT INTO mensagens (id, nome, email, assunto, mensagem, criado_em) VALUES
  (1, 'Rita Almeida', 'rita.almeida@exemplo.pt', 'informacoes',
      'Fazem mudanças ao fim de semana?', '2026-12-02 18:20:00'),
  (2, 'Pedro Nunes',  'pedro.nunes@exemplo.pt',  'servicos',
      'Gostava de saber se guardam móveis durante alguns dias.', '2026-12-04 11:45:00');
