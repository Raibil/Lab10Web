<?php
require_once __DIR__ . '/class/Form.php';
$errors = [];
$in = ["judul"=>"","kategori"=>"","status"=>"","isi"=>""];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($in as $k => $_) { $in[$k] = trim($_POST[$k] ?? ""); }
    if ($in["judul"] === "")    $errors[] = "Judul wajib diisi.";
    if ($in["kategori"] === "") $errors[] = "Kategori wajib dipilih.";
    if ($in["isi"] === "")      $errors[] = "Isi wajib diisi.";
    if (!$errors) { /* simpan ke database, lalu redirect */ }
}
$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul", "text", [], true, $in["judul"]);
$form->addField("kategori", "Kategori", "select",
    [""=>"-- Pilih --","Berita"=>"Berita","Tutorial"=>"Tutorial"], true, $in["kategori"]);
$form->addField("status", "Status", "radio", ["draft"=>"Draft","publish"=>"Publish"]);
$form->addField("tag", "Tag", "checkbox", ["php"=>"PHP","oop"=>"OOP","web"=>"Web"]);
$form->addField("isi", "Isi", "textarea", [], true, $in["isi"]);
?>
<?php foreach ($errors as $e): ?>
  <p style="color:red"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>
<?php $form->displayForm(); ?>
