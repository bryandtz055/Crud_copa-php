<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Seleção</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        h2 {
            margin-top: 0;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background: #007bff;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover {
            background: #0056b3;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 10px;
            text-decoration: none;
            color: #555;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>✏️ Editar Seleção</h2>

    <form method="POST" action="index.php?action=atualizar">
        <input type="hidden" name="id" value="<?= $selecao['id'] ?>">

        <label>Nome:</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($selecao['nome']) ?>" required>

        <label>Grupo:</label>
        <input type="text" name="grupo" value="<?= htmlspecialchars($selecao['grupo']) ?>" required>

        <label>Títulos:</label>
        <input type="number" name="titulos" value="<?= htmlspecialchars($selecao['titulos']) ?>" required>

        <button class="btn" type="submit">Salvar Alterações</button>
    </form>

    <a class="back" href="index.php">⬅ Voltar</a>
</div>

</body>
</html>