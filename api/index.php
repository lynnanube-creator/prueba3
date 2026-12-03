
<?php
$resultado = null;
$error = '';
$num1 = '';
$num2 = '';
$operacion = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = trim($_POST['num1'] ?? '');
    $num2 = trim($_POST['num2'] ?? '');
    $operacion = $_POST['operacion'] ?? '';

    if (!is_numeric($num1) || !is_numeric($num2)) {
        $error = 'Ingresa dos números válidos.';
    } elseif (!in_array($operacion, ['sumar', 'restar', 'multiplicar', 'dividir'], true)) {
        $error = 'Selecciona una operación válida.';
    } elseif ($operacion === 'dividir' && (float)$num2 == 0) {
        $error = 'No se puede dividir entre cero.';
    } else {
        $a = (float)$num1;
        $b = (float)$num2;

        switch ($operacion) {
            case 'sumar':
                $resultado = $a + $b;
                break;
            case 'restar':
                $resultado = $a - $b;
                break;
            case 'multiplicar':
                $resultado = $a * $b;
                break;
            case 'dividir':
                $resultado = $a / $b;
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eaf0f8;
            margin: 0;
            padding: 24px;
            color: #233047;
        }

        main {
            max-width: 380px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 18px #0002;
        }

        h1 {
            text-align: center;
            color: #2563eb;
        }

        label {
            display: block;
            margin: 18px 0 8px;
        }

        input, select, button {
            box-sizing: border-box;
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border-radius: 7px;
        }

        input, select {
            border: 1px solid #aab6c5;
        }

        button {
            margin-top: 22px;
            border: none;
            background: #2563eb;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .resultado, .error {
            margin-top: 20px;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .resultado {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>

<main>
    <h1>Calculadora</h1>

    <form method="post">

        <label for="num1">Primer número</label>
        <input type="number" step="any" id="num1" name="num1"
            required value="<?= htmlspecialchars($num1, ENT_QUOTES, 'UTF-8') ?>">

        <label for="num2">Segundo número</label>
        <input type="number" step="any" id="num2" name="num2"
            required value="<?= htmlspecialchars($num2, ENT_QUOTES, 'UTF-8') ?>">

        <label for="operacion">Selecciona una operación</label>
        <select name="operacion" id="operacion" required>
            <option value="">Seleccionar</option>
            <option value="sumar" <?= $operacion === 'sumar' ? 'selected' : '' ?>>Suma (+)</option>
            <option value="restar" <?= $operacion === 'restar' ? 'selected' : '' ?>>Resta (-)</option>
            <option value="multiplicar" <?= $operacion === 'multiplicar' ? 'selected' : '' ?>>Multiplicación (×)</option>
            <option value="dividir" <?= $operacion === 'dividir' ? 'selected' : '' ?>>División (÷)</option>
        </select>

        <button type="submit">Calcular</button>

    </form>

    <?php if ($error !== ''): ?>

        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>

    <?php elseif ($resultado !== null): ?>

        <div class="resultado">
            <h2>Resultado</h2>
            <h1><?= htmlspecialchars((string)$resultado, ENT_QUOTES, 'UTF-8') ?></h1>
        </div>

    <?php endif; ?>

</main>

</body>
</html>
