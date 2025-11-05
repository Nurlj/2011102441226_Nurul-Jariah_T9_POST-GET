<?php
// C:\xampp\htdocs\P9 POST and GET\proses2.php

// Use the Null Coalescing Operator (??) to safely assign variables.
// If $_POST['bil1'] doesn't exist (because the form hasn't been submitted),
// it defaults to an empty string (''). This avoids the warning.
$bilangan1 = $_POST['bil1'] ?? '';
$bilangan2 = $_POST['bil2'] ?? '';

// You might also want to check if the form was actually submitted
// before displaying the results. A common way is to check if the
// submit button variable is set.
$is_submitted = isset($_POST['submit_button']);

?>
<html>

<head>
    <title>Contoh Request POST</title>
</head>

<body>
    <h1>Input Dua Bilangan</h1>
    <?php
    if ($is_submitted || ($bilangan1 !== '' && $bilangan2 !== '')) {
        echo "<p>Anda telah memasukkan bilangan pertama = **" . htmlspecialchars($bilangan1) . "**</p>";
        echo "<p>Anda telah memasukkan bilangan kedua = **" . htmlspecialchars($bilangan2) . "**</p>";
    } else {
        echo "<p>Data belum diterima. Harap kembali ke formulir input.</p>";
    }
    ?>
</body>

</html>