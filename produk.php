<?php  
include 'sidebar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Manajemen Produk</title>
  <style>
    body { margin: 0; font-family: Arial, sans-serif; display: flex; background: #f8f9fa; }
    .main { margin-left: 220px; padding: 20px; flex-grow: 1; }
    h2 { color: #050505ff; margin-top: 0; }

    .form-produk, .tabel-produk { 
      background: #fff; padding: 20px; border-radius: 8px; 
      box-shadow: 0 0 6px rgba(0,0,0,0.1); margin-bottom: 20px;
    }
    .form-produk label { display: block; margin-top: 12px; font-weight: bold; }
    .form-produk input { width: 100%; padding: 8px; margin-top: 6px; border: 1px solid #ccc; border-radius: 4px; }
    .form-produk button { margin-top: 15px; padding: 10px 15px; background: #2e7d32; color: white; border: none; border-radius: 5px; cursor: pointer; }
    .form-produk button:hover { background: #1b5e20; }

    table { width: 100%; border-collapse: collapse; }
    table, th, td { border: 1px solid #ddd; }
    th, td { padding: 8px; text-align: center; font-size: 14px; }
    th { background: #0e100eff; color: white; }
    .aksi button { margin: 0 3px; padding: 5px 8px; border: none; border-radius: 4px; cursor: pointer; }
    .tambah { background: #28a745; color: white; }
    .kurang { background: #ffc107; color: black; }
    .hapus { background: #dc3545; color: white; }
  </style>
</head>
<body>
  <div class="main">
    <h2>📦 Manajemen Produk</h2>

    <!-- Form Input Produk -->
    <div class="form-produk">
      <h3>➕ Tambah Produk</h3>
      <label for="barcode">Scan Barcode / Input Manual</label>
      <input type="text" id="barcode" placeholder="Scan atau ketik kode barcode">

      <label for="nama">Nama Produk</label>
      <input type="text" id="nama" placeholder="Masukkan nama produk">

      <label for="harga">Harga</label>
      <input type="number" id="harga" placeholder="Harga produk">

      <label for="stok">Stok Awal</label>
      <input type="number" id="stok" placeholder="Jumlah stok">

      <button onclick="tambahProduk()">Simpan Produk</button>
    </div>

    <!-- Daftar Produk -->
    <div class="tabel-produk">
      <h3>📑 Daftar Produk</h3>
      <input type="text" id="cari" placeholder="Cari produk..." onkeyup="cariProduk()" style="margin-bottom:10px; padding:8px; width:50%;">
      <table id="produkTable">
        <thead>
          <tr>
            <th>Barcode</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </div>

  <script>
    let produkList = [];

    function tambahProduk() {
      const barcode = document.getElementById("barcode").value.trim();
      const nama = document.getElementById("nama").value.trim();
      const harga = parseInt(document.getElementById("harga").value) || 0;
      const stok = parseInt(document.getElementById("stok").value) || 0;

      if (!nama || harga <= 0) {
        alert("Nama & harga harus diisi!");
        return;
      }

      produkList.push({ barcode, nama, harga, stok });
      renderTable();
      document.querySelectorAll(".form-produk input").forEach(i => i.value = "");
    }

    function renderTable() {
      const tbody = document.querySelector("#produkTable tbody");
      tbody.innerHTML = "";
      produkList.forEach((p, i) => {
        tbody.innerHTML += `
          <tr>
            <td>${p.barcode || "-"}</td>
            <td>${p.nama}</td>
            <td>Rp ${p.harga.toLocaleString()}</td>
            <td>${p.stok}</td>
            <td class="aksi">
              <button class="tambah" onclick="ubahStok(${i},1)">+</button>
              <button class="kurang" onclick="ubahStok(${i},-1)">-</button>
              <button class="hapus" onclick="hapusProduk(${i})">Hapus</button>
            </td>
          </tr>
        `;
      });
    }

    function ubahStok(index, jumlah) {
      produkList[index].stok += jumlah;
      if (produkList[index].stok < 0) produkList[index].stok = 0;
      renderTable();
    }

    function hapusProduk(index) {
      if (confirm("Hapus produk ini?")) {
        produkList.splice(index,1);
        renderTable();
      }
    }

    function cariProduk() {
      const keyword = document.getElementById("cari").value.toLowerCase();
      const rows = document.querySelectorAll("#produkTable tbody tr");
      rows.forEach(r => {
        const nama = r.cells[1].innerText.toLowerCase();
        r.style.display = nama.includes(keyword) ? "" : "none";
      });
    }
  </script>
</body>
</html>
