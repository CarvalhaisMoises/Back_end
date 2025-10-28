<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechAgenda</title>

    <style>
    body {
        margin: 0;
        padding: 0;
        font-family: "Poppins", Arial, sans-serif;
        background: linear-gradient(135deg, #007bff, #00c6ff);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100vh;
    }

    h1 {
        color: white;
        text-align: center;
        font-size: 1.5rem;
        margin-bottom: 12px;
    }

    .form-container {
        background: #fff;
        padding: 20px 25px;
        border-radius: 10px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.15);
        width: 100%;
        max-width: 350px;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    label {
        font-weight: 600;
        margin-bottom: 3px;
        font-size: 13px;
    }

    input[type="text"],
    input[type="date"],
    select {
        width: 100%;
        padding: 7px 10px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 13px;
    }

    input[type="text"]:focus,
    input[type="date"]:focus,
    select:focus {
        border-color: #007bff;
        box-shadow: 0 0 4px rgba(0,123,255,0.3);
        outline: none;
    }

    input[type="submit"] {
        background-color: #007bff;
        color: white;
        font-weight: 600;
        border: none;
        padding: 9px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 13px;
        transition: all 0.2s ease;
    }

    input[type="submit"]:hover {
        background-color: #0056b3;
        transform: scale(1.02);
    }

    .footer {
        color: white;
        font-size: 12px;
        margin-top: 15px;
        text-align: center;
        opacity: 0.9;
    }

    @media (max-height: 650px) {
        h1 { font-size: 1.3rem; margin-bottom: 8px; }
        .form-container { padding: 15px 20px; max-width: 320px; }
        input, select { margin-bottom: 8px; padding: 6px 8px; font-size: 12px; }
        input[type="submit"] { padding: 8px; font-size: 12px; }
    }
</style>

    
</head>

<body>
    <h2>Formulário para agendamento de concertos eletrônicos</h2>
    <form action="segundo.php?campanha=ReparoJa&versao=1.0" method="post">

        <label>Nome:</label><br>
        <input type="text" name="nomeCliente" required><br><br>

        <label>Digite seu número para contato:</label><br>
        <input type="text" name="contatoCliente"><br><br>
        
    
            <label for="tipo">Escolha o tipo de eletrônico:</label><br>
            <select id="tipo" name="aparelhoCliente">
                <option value="Geladeira">Geladeira</option>
                <option value="Micro-ondas">Micro-ondas</option>
                <option value="Maquina de lavar">Maquida de lavar</option>
                <option value="Fogão">Fogão</option>
                <option value="Outro">Outro</option>
            </select><br><br>
        
        
        <label>Digite o problema da sua máquina</label><br>
        <input type="text" name="problemaAparelho" step="0.1"><br><br>
        
        
            <label for="data">Escolha uma data:</label><br>
            <input type="date" id="data" name="preferênciaAtendimento">
            
        
        <input type="submit" value="enviar">

        
        
    </form>


</body>


</html>
