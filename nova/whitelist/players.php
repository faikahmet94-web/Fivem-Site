<?php

$players = [

    "Nova#1337",
    "Shadow",
    "Viper",
    "Razor",
    "Night"

];

?>

<!DOCTYPE html>
<html lang="tr">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Whitelist Oyuncular</title>

<link rel="stylesheet" href="../style.css">

<style>

.container{
    padding:120px 8%;
}

table{
    width:100%;
    border-collapse:collapse;
    background:rgba(255,255,255,.05);
    backdrop-filter:blur(12px);
    border-radius:20px;
    overflow:hidden;
}

th,td{
    padding:20px;
    text-align:left;
}

th{
    background:#7d2cff;
}

tr:nth-child(even){
    background:rgba(255,255,255,.03);
}

</style>

</head>

<body>

<div class="container">

<h1 style="margin-bottom:40px;">Whitelist Oyuncular</h1>

<table>

<tr>
<th>#</th>
<th>Oyuncu Adı</th>
</tr>

<?php foreach($players as $index => $player): ?>

<tr>
<td><?= $index+1 ?></td>
<td><?= $player ?></td>
</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>