<?php


$ficheiroBD = __DIR__ . '/daquiprai.sqlite';

try {
    // Se o ficheiro não existir, o SQLite cria-o
    $bd = new PDO('sqlite:' . $ficheiroBD);
    $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $bd->exec('PRAGMA foreign_keys = ON');  // o SQLite só verifica as FOREIGN KEY se lho pedirmos

    // exec() aceita vários comandos SQL separados por ponto e vírgula
    $bd->exec(file_get_contents(__DIR__ . '/esquema.sql'));
    $bd->exec(file_get_contents(__DIR__ . '/dados.sql'));

    // Contar o que ficou em cada tabela, para confirmar
    $tipos    = $bd->query('SELECT COUNT(*) FROM tipos_servico')->fetchColumn();
    $veiculos = $bd->query('SELECT COUNT(*) FROM veiculos')->fetchColumn();
    $extras   = $bd->query('SELECT COUNT(*) FROM extras')->fetchColumn();
    $pedidos  = $bd->query('SELECT COUNT(*) FROM pedidos')->fetchColumn();
    $mensagens = $bd->query('SELECT COUNT(*) FROM mensagens')->fetchColumn();

    $mensagem = "Base de dados criada: $tipos tipos de serviço, $veiculos veículos, "
              . "$extras extras, $pedidos pedidos e $mensagens mensagens de exemplo.";
} catch (PDOException $erro) {
    $mensagem = 'Erro ao criar a base de dados: ' . $erro->getMessage();
}

echo $mensagem . PHP_EOL;