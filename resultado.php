<?php
session_start();
$pontuacao = 0;
$perguntas = $_SESSION['perguntas'];

foreach ($perguntas as $indice_pergunta => $dados_da_pergunta) {
    $nome_do_campo = 'resposta_' . $indice_pergunta;
    if (isset($_POST[$nome_do_campo])) {
        $resposta_usuario = (int)$_POST[$nome_do_campo];
        $resposta_correta = (int)$dados_da_pergunta['resposta'];
        if ($resposta_usuario === $resposta_correta) {
            $pontuacao++;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="resultado">
        <p><?php echo $_SESSION['nome'] . ", o seu resultado foi: " . $pontuacao . "/3." ?></p>
        <?php
        if ($pontuacao == 3) {
            echo "Parabéns, você acertou tudo!";
        } elseif ($pontuacao == 2) {
            echo "Parabéns, você foi muito bem!";
        } elseif ($pontuacao == 1) {
            echo "Você pode refazer o quiz para melhorar seu resultado!";
        } else {
            echo "Não desanime, você pode refazer o quiz para melhorar seu resultado!";
        }
        ?>
        <br>
        <a class="btnRefazer" href="index.php">REFAZER QUIZ</a>
    </div>
</body>
</html>