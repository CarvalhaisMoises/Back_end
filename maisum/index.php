<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>idAluno</title>
</head>
<body>
    <h2>formulário para somatória de notas</h2>
    <form action="segundo.php?campanha=voltaasaulas&versao=1.0" method="post">
    <label>Nome:</label><br>
    <input type="text" name="nomeAluno" required><br><br>

    <label>Idade:</label><br>
    <input type="number" name="idadeAluno"><br><br>

    <label>Digite sua turma:</label><br>
    <input type="text" name="turmaAluno"><br><br>

    <label>Digite sua 1° nota </label><br>
    <input type="number" name="nota_1" step="0.1"><br><br>

    <label>Digite sua 2° nota</label><br>
    <input type="number" name="nota_2" step="0.1">
<input type="submit" value="enviar">

    </form>


</body>
</html>