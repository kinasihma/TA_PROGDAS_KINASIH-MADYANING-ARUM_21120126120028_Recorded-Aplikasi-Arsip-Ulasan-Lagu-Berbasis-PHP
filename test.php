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

    public function tampilkanLagu($index = null) {
      $coverUrl = trim($this->cover);

      $rating = max(0, min(5, (int) ($this->nilai ?? 0)));
      $stars = $rating > 0
        ? str_repeat('★', $rating) . str_repeat('☆', 5 - $rating) . " ({$rating}/5)"
        : "Belum dinilai";
      
      echo "<div class='item-lagu'>";
      echo "<h3>" . htmlspecialchars($this->judul) . "</h3>";
      echo "<p><strong>Album:</strong> " . htmlspecialchars($this->album) . "</p>";
      echo "<p><strong>Artist:</strong> " . htmlspecialchars($this->artist) . "</p>";

      if ($coverUrl !== '') {
        echo "<img class='cover' src='" . htmlspecialchars($coverUrl, ENT_QUOTES, 'UTF-8') . "' alt='Cover " . htmlspecialchars($this->judul, ENT_QUOTES, 'UTF-8') . "'>";
      }

      echo "<p><strong>Nilai:</strong> <span class='bintang'>" . htmlspecialchars($stars, ENT_QUOTES, 'UTF-8') . "</span></p>";
      echo "<p><strong>Ulasan:</strong> " . nl2br(htmlspecialchars($this->ulasan)) . "</p>";

      if ($index !== null) {
        echo "<button type='button' class='btn-edit-lagu'"
          . " data-index='" . (int) $index . "'"
          . " data-judul='" . htmlspecialchars((string) $this->judul, ENT_QUOTES, 'UTF-8') . "'"
          . " data-album='" . htmlspecialchars((string) $this->album, ENT_QUOTES, 'UTF-8') . "'"
          . " data-artist='" . htmlspecialchars((string) $this->artist, ENT_QUOTES, 'UTF-8') . "'"
          . " data-cover='" . htmlspecialchars((string) $this->cover, ENT_QUOTES, 'UTF-8') . "'"
          . " data-nilai='" . (int) $rating . "'"
          . " data-ulasan='" . htmlspecialchars((string) $this->ulasan, ENT_QUOTES, 'UTF-8') . "'"
          . ">Edit Lagu</button>";
      }

      echo "</div>";
    }

    public function vinylGallery() {
      $coverUrl = trim($this->cover);
      $fallbackImg = "assets/img/fallback-img.webp";
      $imgSrc = $coverUrl !== '' ? $coverUrl : $fallbackImg;

      $labelText = trim($this->artist) !== '' ? $this->artist . " - " . $this->judul : $this->judul;

      echo ("<div class='vinyl'>");
      echo "<img class='cover' src='" . htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8') . "' alt='Cover " . htmlspecialchars($this->judul, ENT_QUOTES, 'UTF-8') . "'>";
      echo "<div class='title'>" . htmlspecialchars($labelText, ENT_QUOTES, 'UTF-8') . "</div>";
      echo "</div>";
    }
  }

  session_start();

  $_SESSION['arsip']  ??= [];

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tambah'])) {
      $judul = trim((string) ($_POST['lagu']['judul'] ?? ''));
      $artist = trim((string) ($_POST['lagu']['artist'] ?? ''));

      if ($judul === '' || $artist === '') {
        $_SESSION['error'] = "Isi dengan lengkap.";
      } else {
        $laguBaru = new lagu(
          $judul,
          trim((string) ($_POST['lagu']['album'] ?? '')),
          $artist,
          trim((string) ($_POST['lagu']['cover'] ?? '')),
          $_POST['lagu']['nilai'] ?? '',
          trim((string) ($_POST['lagu']['ulasan'] ?? ''))
        );

        $editIdx = filter_input(INPUT_POST, 'edit_index', FILTER_VALIDATE_INT);

        if ($editIdx !== false && $editIdx !== null && isset($_SESSION['arsip'][$editIdx])) {
          $_SESSION['arsip'][$editIdx] = $laguBaru;
        } else {
          $daftar_lagu = $_SESSION['arsip'];
          $daftar_lagu[] = $laguBaru;
          $_SESSION['arsip'] = $daftar_lagu;
        }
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
    <title>Your archive ♪</title>
</head>
<body>
  <div class="wrapper">
    <div class="panel-kiri mode-list" id="panelKiri">
      <div class="panel-kiri-header">
        <span class="arsip-count">Arsip Lagu (<?php echo count($_SESSION['arsip']); ?>)</span>
        <button type="button" id="btnToggleView" class="btn-toggle-view">
          Tampilan: Vinyl Gallery
        </button>
      </div>

      <?php if (empty($_SESSION['arsip'])): ?>
        <p class="empty-arsip">Belum ada lagu tersimpan.</p>
      <?php else: ?>
        <div id="vinyl-gallery" class="view-vinyl">
          <?php
            foreach ($_SESSION['arsip'] as $lagu) {
              $lagu->vinylGallery();
            }
          ?>
        </div>

        <div class="arsip-list view-list">
          <?php
            foreach (array_reverse($_SESSION['arsip'], true) as $idx => $lagu) {
              $lagu->tampilkanLagu($idx);
            }
          ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="notebook">
      <div class="panel-kanan">
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
          <input type="hidden" name="edit_index" id="editIndex" value="">

          <label>Masukkan Judul Lagu</label>
          <input type="text" name="lagu[judul]" placeholder="judul" autocomplete="off"><br>
          
          <label>Masukkan Nama Album</label>
          <input type="text" name="lagu[album]" placeholder="album" autocomplete="off"><br>

          <label>Masukkan Nama Artist</label>
          <input type="text" name="lagu[artist]" placeholder="artist" autocomplete="off"><br>

          <label>Masukkan URL Cover</label>
          <input type="url" id="urlImage" name="lagu[cover]" placeholder="https://contoh.jpg" autocomplete="off"><br>

          <br>
          <div class="star-rating">
            <input type="radio" id="star-5" name="lagu[nilai]" value="5"><label for="star-5" title="5 bintang">★</label>
            <input type="radio" id="star-4" name="lagu[nilai]" value="4"><label for="star-4" title="4 bintang">★</label>
            <input type="radio" id="star-3" name="lagu[nilai]" value="3"><label for="star-3" title="3 bintang">★</label>
            <input type="radio" id="star-2" name="lagu[nilai]" value="2"><label for="star-2" title="2 bintang">★</label>
            <input type="radio" id="star-1" name="lagu[nilai]" value="1"><label for="star-1" title="1 bintang">★</label>
          </div>
          <br>

          <label>Masukkan Ulasan</label>
          <textarea name="lagu[ulasan]" placeholder="ulasan" rows="4" cols="45"></textarea><br>

          <div class="aksi-form">
            <button type="submit" name="tambah" id="tambah" class="btn-img" title="Simpan Lagu">
              <img src="assets/img/pencil.png" alt="Simpan">
              Simpan
            </button>
            
            <button type="submit" name="hapus" id="hapus" class="btn-img" title="Hapus Lagu Teratas">
              <img src="assets/img/eraser.png" alt="Hapus Lagu Teratas">
              Hapus Lagu Teratas
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const panelKiri = document.getElementById("panelKiri");
      const btnToggleView = document.getElementById("btnToggleView");

      if (panelKiri && btnToggleView) {
        btnToggleView.addEventListener("click", function () {
          const isList = panelKiri.classList.contains("mode-list");

          if (isList) {
            panelKiri.classList.remove("mode-list");
            panelKiri.classList.add("mode-vinyl");
            btnToggleView.textContent = "Tampilan: List";
          } else {
            panelKiri.classList.remove("mode-vinyl");
            panelKiri.classList.add("mode-list");
            btnToggleView.textContent = "Tampilan: Vinyl Gallery";
          }
        });
      }

      const form = document.querySelector(".panel-kanan form");
      const editLagu = document.getElementById("editIndex");
      const btnSubmit = document.getElementById("tambah");

      document.querySelectorAll(".btn-edit-lagu").forEach((btn) => {
        btn.addEventListener("click", () => {
          if (!form || !editLagu) return;

          editLagu.value = btn.dataset.index || "";
          form.querySelector('input[name="lagu[judul]"]').value = btn.dataset.judul || "";
          form.querySelector('input[name="lagu[album]"]').value = btn.dataset.album || "";
          form.querySelector('input[name="lagu[artist]"]').value = btn.dataset.artist || "";
          form.querySelector('input[name="lagu[cover]"]').value = btn.dataset.cover || "";
          form.querySelector('textarea[name="lagu[ulasan]"]').value = btn.dataset.ulasan || "";

          const starRadio = form.querySelector(`input[name="lagu[nilai]"][value="${btn.dataset.nilai}"]`);
          if (starRadio) starRadio.checked = true;

          if (btnSubmit) btnSubmit.title = "Simpan Perubahan";
          form.scrollIntoView({ behavior: "smooth", block: "nearest" });
        });
      });
    });
  </script>

</body>
</html>