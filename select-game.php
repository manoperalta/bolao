<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Botões de Bolão</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        .container {
            display: flex;
            gap: 40px;
        }
        .botao {
            width: 150px;
            height: 150px;
            background-color: #3498db;
            color: white;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .botao:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>

    <div class="container">
        <a class="botao" href="sumula">Bolão 23</a>
        <a class="botao" href="sumula16">Bolão 16</a>
    </div>

</body>
</html>
