<?php
require_once __DIR__ . '/class/Database.php';
try {
    $db = new Database();
 
    echo $db->insertUser("Andi", "andi@example.com")
        ? "Insert berhasil.<br>" : "Insert gagal.<br>";
 
    // uji karakter khusus (tanda kutip) - aman karena prepared statement
    echo $db->insertUser("O'Brien \"Test\"", "obrien@example.com")
        ? "Insert (kutip) berhasil.<br>" : "Insert (kutip) gagal.<br>";
 
    echo "<h3>Daftar user</h3><ul>";
    foreach ($db->getAllUsers() as $u) {
        echo "<li>" . htmlspecialchars($u["id"] . " - " . $u["nama"]
            . " (" . $u["email"] . ")") . "</li>";
    }
    echo "</ul>";
 
    echo $db->deleteUser(1) ? "Hapus berhasil." : "Hapus gagal.";
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "Terjadi kesalahan.";
}
?>
