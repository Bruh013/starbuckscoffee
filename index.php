<?php
include "database.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Starbuckscoffee</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar">
    <div class="left">
        <div class="menu">
            <a href="#">Explore nossos produtos</a>
            <a href="#">Faça em casa</a>
            <a href="#">Aprenda sobre cafés</a>
        </div>
    </div>
    <div class="center">
        <img src="logo.png" alt="logo">
        <h1>Starbucks Coffee</h1>
    </div>
    <div class="right">
        <button class="btn-login">Entrar</button>
        <button class="btn-carri">Carrinho</button>
    </div>

</nav>
<section class="banner">
    <div class="banner-text">
        <h2>Descubra seu café Ideal</h2>
        <h1>Starbucks®</h1>
        <p>coffee at</p>
        <p>home</p>
        <span>Curta o café Starbucks® que você tanto adora.</span>
    </div>
</section>
<section class="banner2">
    <div class="banner-text2">
        <h3>SOBRE A STARBUCKS®</h3>
        <h2>Sobre nós</h2>
        <p>Descubra o que torna a Starbucks tão única: o nosso</p>
        <p>as nossas cafeterias acolhedoras e os cafés deliciosos</p>
        <span>para desfrutar em casa.</span>
    </div>
</section>
<br>
<h4 class="title">Produtos</h4>
<br>
<h2 class="cat-title">Café Torrado e Moído</h2>

<div class="grid categoria-verde">

<?php
$result = mysqli_query($conexao,
"SELECT * FROM produtos WHERE id_categorias = 1 LIMIT 4");

while ($row = mysqli_fetch_assoc($result)) {
    ?>


    <div class="card">
    
        <div class="img-box">
            <img src="data:image/jpeg;base64,<?= base64_encode($row['imagem']) ?>">
        </div>

        <h3><?= $row['nome_produtos'] ?></h3>

        <p class="desc"><?= $row['descricao'] ?></p>

        <span class="price">R$ <?= number_format($row['preco'], 2, ',', '.') ?></span>

        <button class="btn-comprar">
        Comprar
        </button> 

    </div>

<?php } ?>
</div>

<h2 class="cat-title">Pronto para Beber</h2>

<div class="grid categoria-normal">

<?php
$result = mysqli_query($conexao,
"SELECT * FROM produtos WHERE id_categorias = 2 LIMIT 4");

while ($row = mysqli_fetch_assoc($result)) {
    ?>


    <div class="card card-verde">
    
        <div class="img-box">
            <img src="data:image/jpeg;base64,<?= base64_encode($row['imagem']) ?>">
        </div>

        <h3><?= $row['nome_produtos'] ?></h3>

        <p class="desc"><?= $row['descricao'] ?></p>

        <span class="price">R$ <?= number_format($row['preco'], 2, ',', '.') ?></span>

        <button class="btn-comprar">
        Comprar
        </button> 

    </div>

<?php } ?>
</div>

<h2 class="cat-title">Starbucks® by NESCAFÉ® Dolce Gusto®</h2>

<div class="grid categoria-verde">

<?php
$result = mysqli_query($conexao,
"SELECT * FROM produtos WHERE id_categorias = 3 LIMIT 4");

while ($row = mysqli_fetch_assoc($result)) {
    ?>


    <div class="card">
    
        <div class="img-box">
            <img src="data:image/jpeg;base64,<?= base64_encode($row['imagem']) ?>">
        </div>

        <h3><?= $row['nome_produtos'] ?></h3>

        <p class="desc"><?= $row['descricao'] ?></p>

        <span class="price">R$ <?= number_format($row['preco'], 2, ',', '.') ?></span>

        <button class="btn-comprar">
        Comprar
        </button> 

    </div>

<?php } ?>
</div>

<h2 class="cat-title">Starbucks® by Nespresso®</h2>

<div class="grid categoria-normal">

<?php
$result = mysqli_query($conexao,
"SELECT * FROM produtos WHERE id_categorias = 4 LIMIT 4");

while ($row = mysqli_fetch_assoc($result)) {
    ?>


    <div class="card card-verde">
    
        <div class="img-box">
            <img src="data:image/jpeg;base64,<?= base64_encode($row['imagem']) ?>">
        </div>

        <h3><?= $row['nome_produtos'] ?></h3>

        <p class="desc"><?= $row['descricao'] ?></p>

        <span class="price">R$ <?= number_format($row['preco'], 2, ',', '.') ?></span>

        <button class="btn-comprar">
        Comprar
        </button>  

    </div>

<?php } ?>
</div>

<footer class="footer">
    <div class="container">

    <div class="logo">
        <img src="https://www.nicepng.com/maxp/u2q8a9e6w7r5t4w7/#google_vignette" alt="Logo">
    </div>

    <div class="footer-grid">

        <div class="col">
            <a href="#">Cookies</a>
            <a href="#">Política de Privacidade</a>
            <a href="#">Termos e Condições</a>
            <a href="#">FAQ</a>
    </div>
    <div class="language">
    <i class="fa-solid fa-globe"></i>
    </div>


</div>

<div class="social">
    <a href="#"><i>Instagram</i><a>
    <a href="#"><i>Facebook</i><a>
</div>

<p class="copy">
    © 2026 Starbucks Corporation.
</p>

</p>

</div>
</footer>

</body>
</html>
