<?php
// from get
$nama = "";
$alamat = "";

if (isset($_GET['nama'])) {
$nama = $_GET['nama'] ?? "";
$alamat = $_GET['alamat'] ?? "";
}
?>

<h3>FROM GET</h3>
<form method="get">
    <label>Nama</label><br>
    <input type ="text" name="nama"><br>
    
    <label>Alamat</label><br>
    <input type ="text" name="alamat"></texttarea><br>

    <input type="submit" name="proses" value="simpan">
</form>
?>

<hr>
<?php
$nama = "";
$alamat = "";

if (isset($_GET['nama'])) {
$nama = $_GET['nama'] ?? "";
$alamat = $_GET['alamat'] ?? "";
}
?>

<h3>FROM POST</h3>
<form method="POST">
    <label>Nama</label><br>
    <input type ="text" name="username"><br>
    
    <label>Alamat</label><br>
    <input type ="password" name="pass"></texttarea><br>

    <input type="submit" name="login" value="login">
</form>

<?php if (isset($_POST['login'])): ?>
    <P>
        <strong>Hasil method POST:</strong><br>
        Hello <?= htmlspecialchars($username) ?>,
        password Anda <?= htmlentities($pw) ?>
    </P>
<?php endif; ?> 