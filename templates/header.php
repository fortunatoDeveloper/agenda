<?php
    include_once("config/url.php");
    include_once("config/process.php");

    // if(isset($_SESSION['msg'])) {
    //     $printMsg = $_SESSION['msg'];
    //     $_SESSION['msg'] = '';
    // }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/css/bootstrap.min.css" integrity="sha512-2bBQCjcnw658Lho4nlXJcc6WkV/UxpE/sAokbXPxQNGqmNdQrWqtw26Ns9kFF/yG792pKR1Sx8/Y1Lf1XN4GKA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?= $BASE_URL ?>/css/styles.css">
    <title>Agenda de contatos PHP</title>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="<?= $BASE_URL ?>/index.php">
                    <img src="<?= $BASE_URL ?>/img/logo.svg" alt="Agenda">
                </a>
                <div>
                    <div class="navbar-nav">
                        <a href="<?= $BASE_URL ?>/index.php" id="home-link" class="nav-link active">Agenda</a>
                        <a href="<?= $BASE_URL ?>/create.php" class="nav-link active">Adicionar contato</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>