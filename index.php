<?php
$conn = new mysqli("localhost", "root", "1234", "lavajato");

$dataHoje = date("Y-m-d");

$horarios = [];
$inicio = strtotime("08:00");
$fim = strtotime("21:00");

while ($inicio <= $fim) {
    $horarios[] = date("H:i:s", $inicio);
    $inicio += 20 * 60;
}

$sql = "SELECT hora FROM agendamentos WHERE data = '$dataHoje'";
$result = $conn->query($sql);

$ocupados = [];
while ($row = $result->fetch_assoc()) {
    $ocupados[] = $row['hora'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Garagem 062</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Agenda do dia - <?php echo date("d/m/Y"); ?></h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>Horário</th>
            <th>Status</th>
        </tr>

        <?php foreach ($horarios as $hora) { ?>
            <tr>
                <td><?php echo date("H:i", strtotime($hora)); ?></td>
                <td>
                    <?php
                    if (in_array($hora, $ocupados)) {
                        echo "Ocupado";
                    } else {
                        echo "Disponível";
                    }
                    ?>
                </td>
            </tr>
        <?php } ?>
    </table>

</body>
</html>