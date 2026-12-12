<?php
// Ligação à base de dados, partilhada por todas as páginas PHP do site e da administração.
// Este ficheiro só liga à base

$ficheiroBD = __DIR__ . '/daquiprai.sqlite';

// Sem esta verificação, o PDO criava um ficheiro vazio e o erro só aparecia mais à frente
if (!file_exists($ficheiroBD)) {
    throw new RuntimeException('A base de dados ainda não foi criada. Corra: php bd/criar-bd.php');
}

$bd = new PDO('sqlite:' . $ficheiroBD);
$bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);       // erros SQL viram exceções
$bd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);  // cada linha como ['coluna' => valor]
$bd->exec('PRAGMA foreign_keys = ON');  // o SQLite só verifica as FOREIGN KEY se lho pedirmos