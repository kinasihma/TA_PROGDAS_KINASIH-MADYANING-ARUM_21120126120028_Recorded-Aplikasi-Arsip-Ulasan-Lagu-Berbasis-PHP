<?php

  class lagu {
    private $judul;
    private $album;
    private $artist;
    private $cover;
    private $nilai;
    private $ulasan;

    public function __construct($judul, $album, $artist, $cover, $nilai, $ulasan) {
      $this->judul = $judul;
      $this->album = $album;
      $this->artist = $artist;
      $this->cover = $cover;
      $this->nilai = $nilai;
      $this->ulasan = $ulasan;
    }

    public function getJudul() {
      return $this->judul;
    }

    public function getAlbum() {
      return $this->album;
    }

    public function getArtist() {
      return $this->artist;
    }

    public function getCover() {
      return $this->cover;
    }

    public function getNilai() {
      return $this->nilai;
    }

    public function getUlasan() {
      return $this->ulasan;
    }
    public function tampilkanLagu() {
      echo "<div class='item-lagu'>";
      echo "<h3>" . htmlspecialchars($this->judul) . "</h3>";
      echo "<p><strong>Album:</strong> " . htmlspecialchars($this->album) . "</p>";
      echo "<p><strong>Artist:</strong> " . htmlspecialchars($this->artist) . "</p>";
      echo "<p><strong>Cover:</strong> " . htmlspecialchars($this->cover) . "</p>";
      echo "<p><strong>Nilai:</strong> " . htmlspecialchars($this->nilai) . "</p>";
      echo "<p><strong>Ulasan:</strong> " . nl2br(htmlspecialchars($this->ulasan)) . "</p>";
      echo "</div>";
    }
  }

  session_start();

  $_SESSION['arsip']  ??= [];

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tambah'])) {
      if (trim($_POST['lagu']['judul'] ?? '') === '' || trim($_POST['lagu']['artist'] ?? '') === ''){
        $_SESSION['error'] = "Isi dengan lengkap.";
      } else {
        $lagu = new lagu(
          $_POST['lagu']['judul'] ?? '',
          $_POST['lagu']['album'] ?? '',
          $_POST['lagu']['artist'] ?? '',
          $_POST['lagu']['cover'] ?? '',
          $_POST['lagu']['nilai'] ?? '',
          $_POST['lagu']['ulasan'] ?? ''
        );

        $daftar_lagu = $_SESSION['arsip'];
        $daftar_lagu[] = $lagu;
        $_SESSION['arsip'] = $daftar_lagu;
      }
    }

    if (isset($_POST['hapus'])) {
      if (!empty($_SESSION['arsip'])) {
        array_pop($_SESSION['arsip']);
      } else {
        $_SESSION['error'] = "Tidak ada lagu untuk dihapus.";
      }
    }

    header("Location: " . $_SERVER['PHP_SELF']); exit;
  }

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css" type="text/css" media="all">
    <title>Document</title>
</head>
<body>
  <div class="wrapper">
    <div class="panel-kiri">
      <?php
        if (!empty($_SESSION['error'])) {
          echo "<p class='pesan-error'>" . htmlspecialchars($_SESSION['error']) . "</p>";
          unset($_SESSION['error']);
        }

        foreach (array_reverse($_SESSION['arsip']) as $lagu) {
          $lagu->tampilkanLagu();
        }
      ?>
    </div>

    <div class="notebook">
      <div class="panel-kanan">
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
          <label>Masukkan Judul Lagu</label>
          <input type="text" name="lagu[judul]" placeholder="judul" autocomplete="off">
          <br>
          <label>Masukkan Nama Album</label>
          <input type="text" name="lagu[album]" placeholder="album" autocomplete="off">
          <br>
          <label>Masukkan Nama Artist</label>
          <input type="text" name="lagu[artist]" placeholder="artist" autocomplete="off">
          <br>
          <label>Masukkan URL Cover</label>
          <input type="text" name="lagu[cover]" placeholder="https://contoh.com" autocomplete="off">
          <br>
          <label>Masukkan Nilai</label>
          <input type="number" name="lagu[nilai]" placeholder="nilai" min="1" max="5">
          <br>
          <label>Masukkan Ulasan</label>
          <br>  
          <textarea name="lagu[ulasan]" placeholder="ulasan" rows="4" cols="45"></textarea>
          <br>
          <div class="aksi-form">
            <button type="submit" name="tambah">Simpan</button>
            <button type="submit" name="hapus">Hapus Lagu Teratas</button>
          </div>
        </form>
      </div>
    </div>
  </div>

</body>
</html>