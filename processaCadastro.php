<?php

$nome = $_POST['nome'];
$idade = $_POST['idade'];
$profissao = $_POST['profissao'];
$salario = $_POST['salario'];
$experiencia = $_POST['experiencia'];

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação de Cadastro</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f7;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #1f3c5b;
            margin-bottom: 10px;
        }

        .subtitulo {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        .dados {
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }

        .dados p {
            margin: 12px 0;
            color: #333;
        }

        .dados strong {
            color: #1f3c5b;
        }

        .mensagem {
            background-color: #f2f4f7;
            border-left: 4px solid #1f3c5b;
            padding: 15px;
            margin-top: 25px;
            line-height: 1.6;
            color: #444;
        }

        .voltar {
            display: block;
            text-align: center;
            margin-top: 25px;
            padding: 12px;
            background-color: #1f3c5b;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .voltar:hover {
            background-color: #162d45;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Cadastro recebido!</h1>

        <p class="subtitulo">
            Confira abaixo as informações enviadas.
        </p>

        <div class="dados">

            <p><strong>Nome:</strong> <?php echo $nome; ?></p>

            <p><strong>Idade:</strong> <?php echo $idade; ?></p>

            <p><strong>Profissão:</strong> <?php echo $profissao; ?></p>

            <p><strong>Pretensão salarial:</strong> <?php echo $salario; ?></p>

            <p><strong>Experiência profissional:</strong> <?php echo $experiencia; ?></p>

        </div>

        <div class="mensagem">

            <strong>Mensagem:</strong>

            <p>
                A loja Brincos e Companhia agradece seu interesse,
                <?php echo $nome; ?>!
                Recebemos seu cadastro para a profissão de
                <?php echo $profissao; ?>
                e agradecemos por compartilhar sua experiência:
                <?php echo $experiencia; ?>
            </p>

        </div>

        <a class="voltar" href="cadastro.html">
            Voltar para o cadastro
        </a>

    </div>

</body>

</html>