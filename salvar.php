<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli(
    "sql306.infinityfree.com",
    "if0_41457521",
    "1234",
    "if0_41457521_lavajato"
);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$nome = $_POST['nome'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$data = $_POST['data'] ?? '';
$hora = $_POST['hora'] ?? '';

if ($nome == '' || $telefone == '' || $data == '' || $hora == '') {
    die("Preencha todos os campos.");
}

$sql = "INSERT INTO agendamentos (nome, telefone, data, hora)
VALUES ('$nome', '$telefone', '$data', '$hora')";

if ($conn->query($sql) === TRUE) {
    echo "Agendamento realizado com sucesso!";
} else {
    echo "Erro: " . $conn->error;
}
?>