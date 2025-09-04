<?php

include "../back-end/db.class.php";
$db = new db('leituraptqa');

$dados = $db->all();
?><!-- Trocar para where() 
where([
    'nome' => 'Maria',
    'idade' => 25
]);
--><?php
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Qualidade do Ar</title>
</head>

<body>
    <div class="row mt-4">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th scope="col">Dataleitura</th>
                    <th scope="col">Horaleitura</th>
                    <th scope="col">Pressão</th>
                    <th scope="col">Temperatura</th>
                    <th scope="col">Eco2</th>
                    <th scope="col">Tvoc</th>
                    <th scope="col">Umidade</th>
                    <th scope="col">Aqi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($dados as $item) {
                    echo "
                        <tr>
                            <th scope='row'>$item->dataleitura</th>
                            <td>$item->horaleitura</td>
                            <td>$item->pressao</td>
                            <td>$item->temperatura</td>
                            <td>$item->eco2</td>
                            <td>$item->tvoc</td>
                            <td>$item->umidade</td>
                            <td>$item->aqi</td>
                        </tr>
                    ";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>

</html>