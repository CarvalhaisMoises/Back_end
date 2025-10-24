<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["nomeAluno"];
        $idade = $_POST["idadeAluno"];
        $turma = $_POST["turmaAluno"];
        $primeiraNota =(float) $_POST["nota_1"];
        $segundaNota =(float) $_POST["nota_2"];
        $somatoria = ($primeiraNota + $segundaNota)/2;

        echo "<h3>Resultado:</h3>";
        echo "Nome: $nome <br>";
        echo "Idade:$idade <br>";
        echo "Turma:$turma <br>";
        echo "Total de pts: $somatoria <br>";

        if ($somatoria >=6) {
            echo "Parebéns, você passou <br>";
        }
       else {
    echo "Infelizmente você não passou, te desejo mais sorte na próxima. <br>";
}
    }
    if (isset ($_GET["campanha"])&&isset($_GET['versao'])) {
        $campanha = $_GET['campanha'];
        $versao = $_GET['versao'];

        
        echo "campanha: $campanha <br>";
        echo "versão: $versao <br>";

    }
    
    ?>
    
</body>
</html>