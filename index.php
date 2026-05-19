<?php
$input = "";
$satuan = "Celsius";
$hasil = [];
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $input = trim($_POST['suhu']);
    $satuan = $_POST['satuan'];

    // Validasi
    if ($input === "") {
        $error = "Input suhu tidak boleh kosong!";
    } elseif (!is_numeric($input)) {
        $error = "Input harus berupa angka!";
    } else {

        $nilai = floatval($input);

        switch ($satuan) {

            case "Celsius":
                $hasil['Celsius'] = $nilai;
                $hasil['Fahrenheit'] = ($nilai * 9/5) + 32;
                $hasil['Kelvin'] = $nilai + 273.15;
                $hasil['Reamur'] = $nilai * 4/5;
                break;

            case "Fahrenheit":
                $c = ($nilai - 32) * 5/9;
                $hasil['Celsius'] = $c;
                $hasil['Fahrenheit'] = $nilai;
                $hasil['Kelvin'] = $c + 273.15;
                $hasil['Reamur'] = $c * 4/5;
                break;

            case "Kelvin":
                $c = $nilai - 273.15;
                $hasil['Celsius'] = $c;
                $hasil['Fahrenheit'] = ($c * 9/5) + 32;
                $hasil['Kelvin'] = $nilai;
                $hasil['Reamur'] = $c * 4/5;
                break;

            case "Reamur":
                $c = $nilai * 5/4;
                $hasil['Celsius'] = $c;
                $hasil['Fahrenheit'] = ($c * 9/5) + 32;
                $hasil['Kelvin'] = $c + 273.15;
                $hasil['Reamur'] = $nilai;
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Konversi Suhu</title>

    <link rel="stylesheet" href="index.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="container">

    <div class="card">
        <h1>Konversi Suhu</h1>

        <form method="POST">

            <div class="input-group">
                <label>Masukkan Suhu</label>
                <input 
                    type="text" 
                    name="suhu" 
                    placeholder="Masukkan angka"
                    value="<?= htmlspecialchars($input) ?>"
                >
            </div>

            <div class="input-group">
                <label>Pilih Satuan</label>

                <select name="satuan">
                    <option value="Celsius" <?= $satuan == "Celsius" ? "selected" : "" ?>>Celsius (°C)</option>

                    <option value="Fahrenheit" <?= $satuan == "Fahrenheit" ? "selected" : "" ?>>Fahrenheit (°F)</option>

                    <option value="Kelvin" <?= $satuan == "Kelvin" ? "selected" : "" ?>>Kelvin (K)</option>

                    <option value="Reamur" <?= $satuan == "Reamur" ? "selected" : "" ?>>Reamur (°R)</option>
                </select>
            </div>

            <button type="submit">
                Konversi
            </button>
        </form>

        <?php if ($error): ?>
            <div class="error">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($hasil)): ?>
            <div class="result">

                <h2>Hasil Konversi</h2>

                <div class="box">
                    <span>Celsius</span>
                    <strong><?= round($hasil['Celsius'], 2) ?> °C</strong>
                </div>

                <div class="box">
                    <span>Fahrenheit</span>
                    <strong><?= round($hasil['Fahrenheit'], 2) ?> °F</strong>
                </div>

                <div class="box">
                    <span>Kelvin</span>
                    <strong><?= round($hasil['Kelvin'], 2) ?> K</strong>
                </div>

                <div class="box">
                    <span>Reamur</span>
                    <strong><?= round($hasil['Reamur'], 2) ?> °R</strong>
                </div>

            </div>
        <?php endif; ?>

    </div>

</div>

</body>
</html>