<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "arquivo abriu<br>";

$conn = new mysqli(
    'sql306.infinityfree.com',
    'if0_41457521',
    'SUA_SENHA_REAL',
    'if0_41457521_lavajato'
);

if ($conn->connect_error) {
    die('erro na conexão: ' . $conn->connect_error);
}

echo "conectou no banco com sucesso";
?>