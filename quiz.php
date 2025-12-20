<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php
        session_start();
        include('perguntas.php');
        if (isset($_POST['nome_usuario'])) {
            $_SESSION['nome'] = $_POST['nome_usuario'];
            $_SESSION['perguntas'] = $perguntas_do_quiz;
    }
    ?>
    <div class="perguntas">
        <h2 class="bemvindo">Bem vindo, <?php echo $_SESSION['nome']; ?>!</h2>
        <form action="resultado.php" method="POST">
            <?php foreach ($_SESSION['perguntas'] as $indice_pergunta => $dados_da_pergunta): ?>
                <p>A pergunta de número <?php echo $indice_pergunta + 1; ?> é:</p>
                <h2> <?php echo $dados_da_pergunta['pergunta']; ?> </h2>
                <?php foreach ($dados_da_pergunta['opcoes'] as $indice_opcao => $texto_opcao): ?>
                    <label>
                        <input type="radio"
                            name="resposta_<?php echo $indice_pergunta; ?>"
                            value="<?php echo $indice_opcao; ?>"
                            required>
                        <?php echo $texto_opcao; ?>
                    </label>
                    <br>
                <?php endforeach; ?>
                <hr>
            <?php endforeach; ?>
            <input class="btnFinalizar" type="submit" value="FINALIZAR QUIZ">
        </form>
    </div>
</body>
</html>