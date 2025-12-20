<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="inicio">
        <h1 class="tituloQuiz">QUIZ DE CONHECIMENTOS GERAIS</h1>
        <form action="quiz.php" method="POST">
            <label for="text" class="labelInicio">Nome de Usuário</label>
            <br>
            <input class="inputUsuario" type="text" name="nome_usuario" placeholder="Digite seu nome" required>
            <br>
            <input class="btnIniciar" type="submit" name="btnIniciar" value="INICIAR QUIZ">
        </form>
    </div>
</body>
</html>