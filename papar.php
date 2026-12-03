<?php
session_start();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Biodata Pelajar</title>
    </head>

    <body>
        <h1> Biodata Pelajar</h1>

        <p>Nama:
            <?php echo htmlspecialchars($_SESSION['nama']); ?></p>
        
        <p>No Matriks:
            <?php echo htmlspecialchars($_SESSION['matriks']); ?></p>

        <p>Kelas:
            <?php echo htmlspecialchars($_SESSION['kelas']); ?></p>

        <p>No Kad Pengenalan:
            <?php echo htmlspecialchars($_SESSION['ic']); ?></p>

        <p>Alamat Rumah:
            <?php echo htmlspecialchars($_SESSION['alamat']); ?></p>
    
    <br>

    <a href="index.php">Kembali ke Borang</a>
</body>

</html>