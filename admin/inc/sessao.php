<?php
// - Nome próprio: o cookie chama-se "daquiprai_admin" (e não "PHPSESSID").
// - samesite Lax: o cookie não é enviado em pedidos vindos de outros sites.

session_name('daquiprai_admin');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();