<!DOCTYPE html>
<html>
    <head>
        <title>Borang Pendaftaran Pelajar</title>
</head>

<body>
    <h1> Borang Biodata Pelajar </h1>
    <form action = "index.php" method="POST">
        <label> Nama Pelajar:</label><br>
        <input type = "text" name="nama" required>
        <br><br>
 
        <label> No Matriks: </label><br>
        <input type = "text" matriks="matriks" required>
        <br><br>

        <label> Kelas: </label><br>
        <input type = "text" kelas="kelas" required>
        <br><br>

        <label> No Kad Pengenalan:</label><br>
        <input type = "number" ic="ic" required>
        <br><br>

        <label> Alamat Rumah: </label><br>
        <input type = "text" alamat="alamat" required>
        <br><br>

        <button type="submit">Hantar</button>
    </form>

</body>

<footer>
    BORANG PENGENALAN PELAJAR 
</footer>

</html>
