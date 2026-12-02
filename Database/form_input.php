<?php
require_once __DIR__ . '/class/Form.php';
 
// pemakaian di form_input.php
$form = new Form("terima.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], true);
$form->addField("agama", "Agama", "select", ["Islam"=>"Islam","Kristen"=>"Kristen"], false, "Islam");
$form->addField("alamat", "Alamat", "textarea", [], false, "Jl. ...");

?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title></head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
</body>
</html>
