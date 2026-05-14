<?php
$preco = $_POST['preco'] ?? '';
$reajuste = $_POST['reajuste'] ?? 0; 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reajustador de Preços</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f3f4f6; 
            color: #374151;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 50px 20px;
            margin: 0;
        }
        .painel {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); 
            width: 100%;
            max-width: 450px;
            margin-bottom: 20px;
        }
        h1 {
            font-size: 1.6rem;
            margin-top: 0;
            color: #111827;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 15px;
            text-align: center;
        }
        .grupo-input {
            margin-bottom: 25px;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 10px;
            color: #4b5563;
        }
        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s;
        }
        input[type="number"]:focus {
            border-color: #f97316; 
        }
        
        input[type="range"] {
            width: 100%;
            margin-top: 5px;
            cursor: pointer;
        }
        .porcentagem-texto {
            color: #f97316;
            font-size: 1.1em;
        }
        
        button {
            width: 100%;
            padding: 14px;
            background-color: #f97316; 
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.1s;
        }
        button:hover {
            background-color: #ea580c; 
        }
        button:active {
            transform: scale(0.98); 
        }
        
        .resultado {
            background-color: #fff7ed; 
            border-left: 5px solid #f97316;
            padding: 20px;
            border-radius: 8px;
        }
        .resultado h2 {
            margin-top: 0;
            font-size: 1.3rem;
            color: #9a3412;
            margin-bottom: 15px;
        }
        .resultado p {
            line-height: 1.5;
            font-size: 1.05rem;
            margin: 0;
        }
    </style>
</head>
<body>

    <div class="painel">
        <h1>Reajustador de Preços</h1>
        <form method="POST" action="">
            <div class="grupo-input">
                <label for="preco">Preço do Produto (R$):</label>
                <input type="number" name="preco" id="preco" step="0.01" min="0.01" required 
                       value="<?= htmlspecialchars($preco) ?>">
            </div>

            <div class="grupo-input">
                <label for="reajuste">
                    Percentual de Reajuste: <strong class="porcentagem-texto"><span id="valor-reajuste"><?= $reajuste ?></span>%</strong>
                </label>
                
                <input type="range" name="reajuste" id="reajuste" min="0" max="100" step="1" 
                       value="<?= htmlspecialchars($reajuste) ?>" 
                       oninput="document.getElementById('valor-reajuste').innerText = this.value">
            </div>

            <button type="submit">Calcular Reajuste</button>
        </form>
    </div>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Recebe os valores e converte pra float
        $preco_val = (float) $_POST['preco'];
        $reajuste_val = (float) $_POST['reajuste'];
        
        // Calcula o aumento e o novo preço
        $aumento = $preco_val * ($reajuste_val / 100);
        $novo_preco = $preco_val + $aumento;

        $fmt_preco = number_format($preco_val, 2, ',', '.');
        $fmt_reajuste = number_format($reajuste_val, 2, ',', '.'); 
        $fmt_novo = number_format($novo_preco, 2, ',', '.');
        
        echo "<div class='painel resultado'>";
        echo "<h2>Resultado do Reajuste</h2>";
        echo "<p>O produto que custava <strong>R$ $fmt_preco</strong>, com um reajuste de <strong>$fmt_reajuste%</strong>, passará a custar <strong>R$ $fmt_novo</strong>.</p>";
        echo "</div>";
    }
    ?>

</body>
</html>