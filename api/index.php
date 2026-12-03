
<?php
$resultado = null;
$error = '';
$nota1 = '';
$nota2 = '';
$nota3 = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nota1 = trim($_POST['nota1'] ?? '');
    $nota2 = trim($_POST['nota2'] ?? '');
    $nota3 = trim($_POST['nota3'] ?? '');

    if (
        !is_numeric($nota1) ||
        !is_numeric($nota2) ||
        !is_numeric($nota3) ||
        $nota1 < 0 || $nota1 > 20 ||
        $nota2 < 0 || $nota2 > 20 ||
        $nota3 < 0 || $nota3 > 20
    ) {
        $error = 'Ingresa tres notas válidas entre 0 y 20.';
    } else {
        $resultado = ((float)$nota1 + (float)$nota2 + (float)$nota3) / 3;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Calificaciones</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            margin: 0;
            padding: 24px;
            color: #233047;
        }

        main {
            max-width: 420px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 18px #0002;
        }

        h1 {
            font-size: 24px;
            text-align: center;
        }

        label {
            display: block;
            margin: 20px 0 8px;
        }

        input, button {
            box-sizing: border-box;
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border-radius: 6px;
        }

        input {
            border: 1px solid #aab6c5;
        }

        button {
            margin-top: 20px;
            border: 0;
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
            border-radius: 6px;
            text-align: center;
        }

        .resultado {
            background: #e6f7eb;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .aprobado {
            color: #15803d;
            font-weight: bold;
        }

        .desaprobado {
            color: #dc2626;
            font-weight: bold;
        }
    </style>
</head>

<body>

<main>
    <h1>Calculadora de Calificaciones</h1>

    <form method="post">

        <label for="nota1">Primera nota</label>
        <input type="number" id="nota1" name="nota1"
            min="0" max="20" step="0.01" required
            value="<?= htmlspecialchars($nota1, ENT_QUOTES, 'UTF-8') ?>">

        <label for="nota2">Segunda nota</label>
        <input type="number" id="nota2" name="nota2"
            min="0" max="20" step="0.01" required
            value="<?= htmlspecialchars($nota2, ENT_QUOTES, 'UTF-8') ?>">

        <label for="nota3">Tercera nota</label>
        <input type="number" id="nota3" name="nota3"
            min="0" max="20" step="0.01" required
            value="<?= htmlspecialchars($nota3, ENT_QUOTES, 'UTF-8') ?>">

        <button type="submit">Calcular promedio</button>

    </form>

    <?php if ($error !== ''): ?>

        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>

    <?php elseif ($resultado !== null): ?>

        <div class="resultado">

            <h2>Resultado final</h2>

            <p>Primera nota: <?= number_format((float)$nota1, 2) ?></p>
            <p>Segunda nota: <?= number_format((float)$nota2, 2) ?></p>
            <p>Tercera nota: <?= number_format((float)$nota3, 2) ?></p>

            <h3>
                Promedio: <?= number_format($resultado, 2) ?>
            </h3>

            <?php if ($resultado >= 11): ?>
                <p class="aprobado">¡APROBADO!</p>
            <?php else: ?>
                <p class="desaprobado">DESAPROBADO</p>
            <?php endif; ?>

        </div>

    <?php endif; ?>

</main>

</body>
</html>
