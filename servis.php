<?php  
include 'sidebar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Servis HP</title>
  <style>
    body { margin: 0; font-family: Arial, sans-serif; display: flex; background: #f8f9fa; }
    .main { margin-left: 220px; padding: 20px; flex-grow: 1; }
    h2 { color: #121412ff; margin-top: 0; }
    .container { display: flex; gap: 20px; align-items: flex-start; }
    .form-servis { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 6px rgba(0,0,0,0.1); }
    .form-servis { width: 400px; }
    .form-servis label { display: block; margin-top: 12px; font-weight: bold; }
    .form-servis input, .form-servis textarea { width: 100%; padding: 8px; margin-top: 6px; border: 1px solid #ccc; border-radius: 4px; }
    .form-servis button { margin-top: 15px; padding: 10px 15px; background: #2e7d32; color: white; border: none; border-radius: 5px; cursor: pointer; }
    .form-servis button:hover { background: #1b5e20; }

    .nota-servis { width: 300px; font-size: 14px; display: flex; flex-direction: column; justify-content: space-between; }
    .nota-servis pre { font-family: monospace; white-space: pre-wrap; flex-grow: 1; }
    .nota-servis button { 
      margin-top: 10px; 
      padding: 8px 12px; 
      background: #007bff; 
      color: white; 
      border: none; 
      border-radius: 5px; 
      cursor: pointer; 
      align-self: stretch;
    }
    .nota-servis button:hover { background: #0056b3; }

    .success { margin-top: 15px; color: #2e7d32; font-weight: bold; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    table, th, td { border: 1px solid #ddd; }
    th, td { padding: 8px; text-align: left; font-size: 14px; }
    th { background: #000100ff; color: white; }

    /* CETAK HANYA NOTA (tanpa tombol cetak) */
    @media print {
      body * { visibility: hidden; }
      .nota-servis, .nota-servis * { visibility: visible; }
      .nota-servis { position: absolute; left: 0; top: 0; width: 250px; }
      .nota-servis button { display: none !important; } /* Tombol tidak ikut tercetak */
    }
  </style>
</head>
<body>
  <div class="main">
    <h2>🛠️ Servis HP</h2>
    <div class="container">
      <!-- Form Servis -->
      <form class="form-servis" onsubmit="submitServis(event)">
        <label for="nama">Nama Pelanggan</label>
        <input type="text" id="nama" required>
        
        <label for="alamat">Alamat</label>
        <textarea id="alamat" rows="2" required></textarea>
        
        <label for="nohp">No. HP / WhatsApp</label>
        <input type="text" id="nohp" required>
        
        <label for="tipe">Tipe HP</label>
        <input type="text" id="tipe" required>
        
        <label for="kerusakan">Jenis Kerusakan</label>
        <input type="text" id="kerusakan" required>
        
        <label for="biaya">Estimasi Biaya (Rp)</label>
        <input type="number" id="biaya" required>
        
        <label for="catatan">Catatan Tambahan</label>
        <textarea id="catatan" rows="2"></textarea>
        
        <button type="submit">Simpan Servis</button>
        <div class="success" id="successMsg" style="display:none;">
          ✅ Data servis berhasil disimpan!
        </div>
      </form>

      <!-- Nota Servis -->
      <div class="nota-servis">
        <h3>🧾 Nota Servis</h3>
        <pre id="notaContent">Belum ada data</pre>
        <button onclick="window.print()">🖨 Cetak Nota</button>
      </div>
    </div>

    <!-- Histori Servis -->
    <h3>📑 Histori Servis</h3>
    <table id="historiTable">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Alamat</th>
          <th>No. HP</th>
          <th>Tipe HP</th>
          <th>Kerusakan</th>
          <th>Biaya</th>
          <th>Catatan</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

  <script>
    function submitServis(e) {
      e.preventDefault();
      const data = {
        nama: document.getElementById('nama').value,
        alamat: document.getElementById('alamat').value,
        nohp: document.getElementById('nohp').value,
        tipe: document.getElementById('tipe').value,
        kerusakan: document.getElementById('kerusakan').value,
        biaya: document.getElementById('biaya').value,
        catatan: document.getElementById('catatan').value
      };

      // Format nota
      const nota = `
--------------------------------
        SERVIS HP HOSCELULAR
--------------------------------
Nama     : ${data.nama}
Alamat   : ${data.alamat}
HP/WA    : ${data.nohp}
Tipe HP  : ${data.tipe}
Kerusakan: ${data.kerusakan}
Biaya    : Rp ${parseInt(data.biaya).toLocaleString()}
Catatan  : ${data.catatan || '-'}
--------------------------------
Terima kasih atas kepercayaan Anda
      `;
      document.getElementById("notaContent").textContent = nota;

      // Tambahkan ke histori
      const row = `<tr>
        <td>${data.nama}</td>
        <td>${data.alamat}</td>
        <td>${data.nohp}</td>
        <td>${data.tipe}</td>
        <td>${data.kerusakan}</td>
        <td>Rp ${parseInt(data.biaya).toLocaleString()}</td>
        <td>${data.catatan || '-'}</td>
      </tr>`;
      document.querySelector("#historiTable tbody").insertAdjacentHTML("afterbegin", row);

      // Tampilkan pesan sukses
      const msg = document.getElementById('successMsg');
      msg.style.display = "block";
      setTimeout(() => { msg.style.display = "none"; }, 3000);

      // Reset form
      e.target.reset();
    }
  </script>
</body>
</html>
