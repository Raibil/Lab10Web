<?php
// terima.php - halaman penerima POST
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
if ($_SERVER["REQUEST_METHOD"] !== "POST") { exit("Akses tidak valid."); }
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Hasil</title></head>
<body>
<h2>Data yang diterima</h2>
<ul>
<?php foreach ($_POST as $key => $val): ?>
  <li><b><?= e($key) ?></b>:
    <?= is_array($val) ? e(implode(", ", $val)) : e($val) ?></li>
<?php endforeach; ?>
</ul>
</body></html>
