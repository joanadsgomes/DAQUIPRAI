<?php


require __DIR__ . '/sessao.php';

if (empty($_SESSION['admin'])) {
    header('Location: entrar.php');
    exit;
}