<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade Avaliativa GET e POST</title>
</head>
<body>

    <h1>Agenda de eventos da etec</h1>

    <p>
        Acesse <a href="api_turma.php">para ver o JSON</a>
    </p>

    <hr>

    <h2>Cadastrar Evento</h2>

    <form action="recebe.php" method="post">
    <input type="text" name="titulo" placeholder="Digite seu titulo"/><br><br>
    <input type="date" name="data" placeholder="Digite sua data"/><br><br>
    <input type="text" name="local" placeholder="Digite o local"/><br><br>

        <button type="submit">Enviar</button>   
    
</body>
</html>