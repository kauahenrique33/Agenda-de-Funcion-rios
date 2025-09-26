<?php 
// Arquivo: criar.php
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Funcionários | Cadastro</title>
    
    <style>
        :root {
            --primary-color: #f8f9fa; 
            --accent-color: #2ecc71; /* Salvar */
            --danger-color: #e74c3c; /* Voltar */
            --text-color-dark: #2c3e50;
            --text-color-light: #ecf0f1;
            --dark-blue: #0d47a1;
            --medium-blue: #1565C0;
            --light-blue: #1976D2;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: var(--text-color-light);
            /* DEGRADÊ AZUL ESCURO APLICADO */
            background: linear-gradient(135deg, #81d4fa 0%, var(--dark-blue) 100%); 
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center; 
        }

        .container {
            width: 90%;
            max-width: 550px;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5); 
            color: var(--text-color-dark);
        }

        h1 {
            color: var(--light-blue);
            border-bottom: 3px solid #BBDEFB;
            padding-bottom: 10px;
            margin-bottom: 25px;
            text-align: center;
        }

        /* Campos e Labels */
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #555;
        }
        input[type="text"], input[type="email"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        input:focus, select:focus {
            border-color: var(--light-blue);
            box-shadow: 0 0 0 0.2rem rgba(25, 118, 210, 0.25);
            outline: none;
        }

        /* Botões */
        .botoes-form {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end; 
            gap: 10px;
        }
        button {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.3s, transform 0.1s;
        }
        button:active {
            transform: scale(0.98);
        }
        .salvar {
            background-color: var(--accent-color);
            color: white;
        }
        .salvar:hover {
            background-color: #1e7e33ff;
        }
        .voltar {
            background-color: var(--danger-color);
            color: white;
        }
        .voltar:hover {
            background-color: #bd2130;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Cadastrar Novo Funcionário</h1>

        <form action="salvar.php" method="post">
            
            <div>
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required maxlength="100">
            </div>
            
            <div>
                <label for="telefone">Telefone:</label>
                <input type="text" id="telefone" name="telefone" required maxlength="20" placeholder="(99) 99999-9999">
            </div>
            
            <div>
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" required maxlength="120">
            </div>

            <div>
                <label for="cargo">Cargo:</label>
                <input type="text" id="cargo" name="cargo" required maxlength="60">
            </div>
            
            <div>
                <label for="turno">Turno:</label>
                <select id="turno" name="turno" required>
                    <option value="">-- Selecione o Turno --</option>
                    <option value="Manhã">Manhã</option>
                    <option value="Tarde">Tarde</option>
                    <option value="Noite">Noite</option>
                </select>
            </div>

            <div class="botoes-form">
                <button type="submit" class="salvar">Salvar</button>
                <a href="index.php"><button type="button" class="voltar">Voltar</button></a>
            </div>
        </form>
    </div>
</body>
</html>