<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "1234", "lavajato");

$sql = "SELECT * FROM agendamentos ORDER BY data, hora";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Admin</title>
</head>
<body>

    <h1>Administrador</h1>
    <p>Bem-vindo, <?php echo $_SESSION['admin']; ?></p>

    <a href="logout.php">Sair</a>

    <h2>Agendamentos realizados</h2>

    <table border="1" cellpadding="10" class="tabela-agenda">
        <tr>
            <th>Nome</th>
            <th>Telefone</th>
            <th>Data</th>
            <th>Hora</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['nome']; ?></td>
                <td><?php echo $row['telefone']; ?></td>
                <td><?php echo $row['data']; ?></td>
                <td><?php echo substr($row['hora'], 0, 5); ?></td>
                
            </tr>
        <?php } ?>
    </table>

</body>
</html>