
<?php
$resultado = null;
$error = '';
$num1 = '';
$num2 = '';
$operacion = '';

$simbolos = [
    'sumar' => '+',
    'restar' => '−',
    'multiplicar' => '×',
    'dividir' => '÷'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $num1 = trim($_POST['num1'] ?? '');
    $num2 = trim($_POST['num2'] ?? '');
    $operacion = $_POST['operacion'] ?? '';

    if (!is_numeric($num1) || !is_numeric($num2)) {
        $error = 'Números inválidos';
    } elseif (!array_key_exists($operacion, $simbolos)) {
        $error = 'Operación inválida';
    } elseif ($operacion === 'dividir' && (float)$num2 == 0) {
        $error = 'No se puede dividir entre cero';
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

$expresion = isset($simbolos[$operacion])
    ? $num1 . ' ' . $simbolos[$operacion] . ' ' . $num2
    : '';

$pantalla = $resultado !== null ? (string)$resultado : '0';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Calculadora</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #e9edf3;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .calculadora {
            width: 100%;
            max-width: 350px;
            background: #18212f;
            padding: 24px;
            border-radius: 25px;
            box-shadow: 0 20px 45px #0003;
        }

        h1 {
            color: white;
            font-size: 18px;
            font-weight: normal;
            margin: 0 0 20px;
        }

        .pantalla {
            background: #0b1320;
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: right;
            min-height: 110px;
            overflow-wrap: anywhere;
        }

        #historial {
            color: #94a3b8;
            font-size: 16px;
            min-height: 20px;
            margin-bottom: 10px;
        }

        #display {
            color: white;
            font-size: 40px;
            font-weight: bold;
        }

        .teclado {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        button {
            border: none;
            border-radius: 12px;
            height: 62px;
            background: #303c4c;
            color: white;
            font-size: 23px;
            cursor: pointer;
            transition: 0.15s;
        }

        button:hover {
            filter: brightness(1.2);
        }

        button:active {
            transform: scale(0.94);
        }

        .funcion {
            background: #526071;
        }

        .operador {
            background: #e89722;
        }

        .igual {
            background: #2563eb;
        }

        .cero {
            grid-column: span 2;
        }

        .error {
            color: #fca5a5;
            font-size: 14px;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<main class="calculadora">

    <h1>Calculadora</h1>

    <div class="pantalla">

        <div id="historial">
            <?= htmlspecialchars($expresion, ENT_QUOTES, 'UTF-8') ?>
        </div>

        <div id="display">
            <?= htmlspecialchars($pantalla, ENT_QUOTES, 'UTF-8') ?>
        </div>

    </div>

    <form method="POST" id="formCalculadora">

        <input type="hidden" name="num1" id="num1">
        <input type="hidden" name="num2" id="num2">
        <input type="hidden" name="operacion" id="operacion">

        <div class="teclado">

            <button type="button" class="funcion"
                onclick="limpiar()">AC</button>

            <button type="button" class="funcion"
                onclick="cambiarSigno()">±</button>

            <button type="button" class="funcion"
                onclick="borrar()">⌫</button>

            <button type="button" class="operador"
                onclick="seleccionarOperacion('dividir', '÷')">÷</button>

            <button type="button" onclick="escribir('7')">7</button>
            <button type="button" onclick="escribir('8')">8</button>
            <button type="button" onclick="escribir('9')">9</button>

            <button type="button" class="operador"
                onclick="seleccionarOperacion('multiplicar', '×')">×</button>

            <button type="button" onclick="escribir('4')">4</button>
            <button type="button" onclick="escribir('5')">5</button>
            <button type="button" onclick="escribir('6')">6</button>

            <button type="button" class="operador"
                onclick="seleccionarOperacion('restar', '−')">−</button>

            <button type="button" onclick="escribir('1')">1</button>
            <button type="button" onclick="escribir('2')">2</button>
            <button type="button" onclick="escribir('3')">3</button>

            <button type="button" class="operador"
                onclick="seleccionarOperacion('sumar', '+')">+</button>

            <button type="button" class="cero"
                onclick="escribir('0')">0</button>

            <button type="button" onclick="escribir('.')">.</button>

            <button type="button" class="igual"
                onclick="calcular()">=</button>

        </div>

    </form>

    <?php if ($error !== ''): ?>

        <p class="error" id="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>

    <?php endif; ?>

</main>

<script>
    const display = document.getElementById('display');
    const historial = document.getElementById('historial');

    let actual = display.textContent.trim();
    let primero = '';
    let operacion = '';
    let nuevoNumero = <?= $resultado !== null || $error !== '' ? 'true' : 'false' ?>;

    function actualizar() {
        display.textContent = actual;
    }

    function escribir(numero) {

        if (nuevoNumero) {
            actual = '0';
            nuevoNumero = false;

            if (operacion === '') {
                historial.textContent = '';
            }
        }

        const error = document.getElementById('error');
        if (error) error.remove();

        if (numero === '.' && actual.includes('.')) {
            return;
        }

        if (actual === '0' && numero !== '.') {
            actual = numero;
        } else {
            actual += numero;
        }

        actualizar();
    }

    function seleccionarOperacion(tipo, simbolo) {

        if (operacion === '' || !nuevoNumero) {
            primero = actual;
        }

        operacion = tipo;
        historial.textContent = primero + ' ' + simbolo;

        nuevoNumero = true;
    }

    function limpiar() {
        actual = '0';
        primero = '';
        operacion = '';
        nuevoNumero = false;

        historial.textContent = '';

        const error = document.getElementById('error');
        if (error) error.remove();

        actualizar();
    }

    function borrar() {

        if (nuevoNumero) return;

        actual = actual.slice(0, -1);

        if (actual === '' || actual === '-') {
            actual = '0';
        }

        actualizar();
    }

    function cambiarSigno() {

        if (nuevoNumero && operacion !== '') {
            actual = '0';
            nuevoNumero = false;
        }

        if (actual !== '0') {
            actual = actual.startsWith('-')
                ? actual.substring(1)
                : '-' + actual;

            actualizar();
        }
    }

    function calcular() {

        if (operacion === '' || nuevoNumero) {
            return;
        }

        document.getElementById('num1').value = primero;
        document.getElementById('num2').value = actual;
        document.getElementById('operacion').value = operacion;

        document.getElementById('formCalculadora').submit();
    }
</script>

</body>
</html>
