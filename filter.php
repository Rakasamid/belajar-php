<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Filter Input PHP</title>
</head>
<body>

    <h2>Masukkan Input</h2>

    <form method="POST" action="">
        <input type="text" name="input" placeholder="Masukkan teks...">
        <button type="submit">Kirim</button>
    </form>

    <?php
    if (isset($_POST['input'])) {

        $input = trim($_POST['input']);

        if ($input === "") {
            echo "Input kosong";
        } elseif (strlen($input) < 4) {
            echo "Input harus lebih dari 3 karakter";
        } else if (strlen($input) > 20) {
            echo "Input terlalu panjang";
        } else {
            echo htmlspecialchars($input);
        }
    }
    ?>

</body>
</html>