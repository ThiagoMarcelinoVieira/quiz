<?php
$perguntas = [
    [
        "pergunta" => "Qual é a capital do Brasil?",
        "opcoes" => ["São Paulo", "Brasília", "Rio de Janeiro", "Salvador"],
        "resposta" => 1
    ],
    [
        "pergunta" => "Quanto é 11 x 2?",
        "opcoes" => ["3", "4", "5", "22"],
        "resposta" => 3
    ],
    [
        "pergunta" => "Qual é a cor do céu em um dia ensolarado?",
        "opcoes" => ["Azul", "Verde", "Roxo", "Vermelho"],
        "resposta" => 0
    ],
    [
        "pergunta" => "Qual é o maior planeta do Sistema Solar?",
        "opcoes" => ["Terra", "Marte", "Júpiter", "Saturno"],
        "resposta" => 2
    ],
    [
        "pergunta" => "Em que continente fica o Japão?",
        "opcoes" => ["Ásia", "Europa", "África", "América"],
        "resposta" => 0
    ],
    [
        "pergunta" => "Quantos dias tem um ano não bissexto?",
        "opcoes" => ["364", "365", "366", "360"],
        "resposta" => 1
    ],
    [
        "pergunta" => "O que usamos para navegar na internet?",
        "opcoes" => ["Navegador", "Editor de texto", "Calculadora", "Câmera"],
        "resposta" => 0
    ],
    [
        "pergunta" => "Qual animal é conhecido como 'Rei da Selva'?",
        "opcoes" => ["Elefante", "Gorila", "Tigre", "Leão"],
        "resposta" => 3
    ],
    [
        "pergunta" => "Qual é o resultado de 20 dividido por 2?",
        "opcoes" => ["2", "5", "10", "20"],
        "resposta" => 2
    ],
    [
        "pergunta" => "Qual dessas palavras é um verbo?",
        "opcoes" => ["Casa", "Feliz", "Correr", "Bonito"],
        "resposta" => 2
    ]
];

shuffle($perguntas); 

$perguntas_do_quiz = array_slice($perguntas, 0, 3);
?>