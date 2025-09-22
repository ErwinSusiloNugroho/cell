<?php  
include 'sidebar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Kasir</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
  <style>
    body { margin: 0; font-family: Arial, sans-serif; display: flex; background: #f8f9fa; }
    .main { margin-left: 220px; padding: 20px; flex-grow: 1; }
    h2 { color: #000000ff; margin-top: 0; }

    /* Tab menu */
    .tabs { display: flex; border-bottom: 2px solid #000000ff; margin-bottom: 15px; }
    .tab-btn {
      padding: 10px 20px;
      border: none;
      background: #e9ecef;
      cursor: pointer;
      font-weight: bold;
      color: #010101ff;
      border-top-left-radius: 6px;
      border-top-right-radius: 6px;
      margin-right: 5px;
      transition: 0.3s;
    }
    .tab-btn:hover { background: #d4edda; }
    .tab-btn.active { background: #030303ff; color: white; }

    .tab-content { display: none; }
    .tab-content.active { display: block; }

    /* Filter */
    .filter-box {
      margin-bottom: 15px;
      background: #fff;
      padding: 12px;
      border-radius: 8px;
      box-shadow: 0 0 6px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }
    .filter-box label { font-weight: bold; }
    .filter-box input { padding: 6px; border: 1px solid #ccc; border-radius: 6px; }

    /* Tombol umum */
    .btn {
      padding: 8px 14px;
      border: none;
      border-radius: 6px;
      font-size: 14px;
      cursor: pointer;
      font-weight: bold;
      display: flex;
      align-items: center;
      gap: 5px;
      transition: 0.3s;
    }
    .btn-green {
      background: #0946c9ff;
      color: white;
    }
    .btn-green:hover {
      background: #abd1fcff;
    }
    .btn-outline {
      background: white;
      color: #000000ff;
      border: 2px solid #2e7d32;
    }
    .btn-outline:hover {
      background: #2e7d32;
      color: white;
    }

    /* Tabel */
    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    table, th, td { border: 1px solid #ddd; }
    th, td { padding: 8px; text-align: left; font-size: 14px; }
    th { background: #161b16ff; color: white; }
  </style>
</head>
<body>
  <div class="main">
    <h2>📑 Riwayat Transaksi</h2>

    <!-- Tabs -->
    <div class="tabs">
      <button class="tab-btn active" onclick="openTab('produk')">Produk</button>
      <button class="tab-btn" onclick="openTab('servis')">Servis HP</button>
    </div>

    <!-- Riwayat Produk -->
    <div id="produk" class="tab-content active">
      <h3>📦 Riwayat Produk</h3>

      <!-- Filter -->
      <div class="filter-box">
        <label>Tanggal:</label>
        <input type="date" id="produkTanggal">
        <button class="btn btn-green" onclick="filterTable('produk','single')">🔍 Cari Hari Ini</button>

        <label>Dari:</label>
        <input type="date" id="produkStart">
        <label>Sampai:</label>
        <input type="date" id="produkEnd">
        <button class="btn btn-green" onclick="filterTable('produk','range')">📅 Cari Rentang</button>

        <button class="btn btn-outline" onclick="downloadExcel('produkTable','Riwayat_Produk')">⬇️ Download Excel</button>
      </div>

      <table id="produkTable">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Barcode</th>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>2025-09-20</td>
            <td>1234567890</td>
            <td>Charger Original</td>
            <td>2</td>
            <td>Rp 50.000</td>
            <td>Rp 100.000</td>
          </tr>
          <tr>
            <td>2025-09-19</td>
            <td>9876543210</td>
            <td>Headset</td>
            <td>1</td>
            <td>Rp 75.000</td>
            <td>Rp 75.000</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Riwayat Servis -->
    <div id="servis" class="tab-content">
      <h3>🛠️ Riwayat Servis HP</h3>

      <!-- Filter -->
      <div class="filter-box">
        <label>Tanggal:</label>
        <input type="date" id="servisTanggal">
        <button class="btn btn-green" onclick="filterTable('servis','single')">🔍 Cari Hari Ini</button>

        <label>Dari:</label>
        <input type="date" id="servisStart">
        <label>Sampai:</label>
        <input type="date" id="servisEnd">
        <button class="btn btn-green" onclick="filterTable('servis','range')">📅 Cari Rentang</button>

        <button class="btn btn-outline" onclick="downloadExcel('servisTable','Riwayat_Servis')">⬇️ Download Excel</button>
      </div>

      <table id="servisTable">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Nama</th>
            <th>No. HP</th>
            <th>Tipe HP</th>
            <th>Kerusakan</th>
            <th>Biaya</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>2025-09-20</td>
            <td>Budi Santoso</td>
            <td>08123456789</td>
            <td>Samsung A52</td>
            <td>Layar Pecah</td>
            <td>Rp 650.000</td>
          </tr>
          <tr>
            <td>2025-09-18</td>
            <td>Siti Aminah</td>
            <td>082112345678</td>
            <td>iPhone 11</td>
            <td>Baterai Drop</td>
            <td>Rp 750.000</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    function openTab(tabId) {
      document.querySelectorAll(".tab-btn").forEach(btn => btn.classList.remove("active"));
      document.querySelectorAll(".tab-content").forEach(tab => tab.classList.remove("active"));
      document.querySelector(`.tab-btn[onclick="openTab('${tabId}')"]`).classList.add("active");
      document.getElementById(tabId).classList.add("active");
    }

    function filterTable(type, mode) {
      let table = document.getElementById(type + "Table");
      let rows = table.querySelectorAll("tbody tr");

      let startDate, endDate;

      if (mode === "single") {
        let tanggal = document.getElementById(type + "Tanggal").value;
        if (!tanggal) return;
        startDate = new Date(tanggal);
        endDate = new Date(tanggal);
      } else {
        startDate = document.getElementById(type + "Start").value ? new Date(document.getElementById(type + "Start").value) : null;
        endDate = document.getElementById(type + "End").value ? new Date(document.getElementById(type + "End").value) : null;
      }

      rows.forEach(row => {
        let date = row.cells[0].innerText;
        if (date) {
          let rowDate = new Date(date);

          if ((startDate && rowDate < startDate) || (endDate && rowDate > endDate)) {
            row.style.display = "none";
          } else {
            row.style.display = "";
          }
        }
      });
    }

    function downloadExcel(tableId, filename) {
      let table = document.getElementById(tableId);
      let wb = XLSX.utils.table_to_book(table, {sheet:"Sheet1"});
      XLSX.writeFile(wb, filename + ".xlsx");
    }
  </script>
</body>
</html>
