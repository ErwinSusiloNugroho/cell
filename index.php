<?php 
include 'sidebar.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kasir </title>
  <style>
    body { margin: 0; font-family: Arial, sans-serif; display: flex; background: #f8f9fa; }

    /* Konten */
    .main { margin-left: 220px; padding: 20px; flex-grow: 1; }
    h2 { color: #000000ff; }
    .search-bar { margin-bottom: 20px; position: relative; }
    input[type=text] { padding: 10px; width: 300px; font-size: 16px; }
    .btn { padding: 8px 12px; margin-left: 5px; font-size: 14px; cursor: pointer; border: none; border-radius: 5px; }
    .btn-add { background: #0ec04fff; color: white; }
    .btn-new { background: #0277bd; color: white; }
    .btn-print { background: #25259dff; color: white; margin-top: 10px; }

    .suggestions { position: absolute; top: 40px; left: 0; width: 300px; background: white; border: 1px solid #ccc; max-height: 200px; overflow-y: auto; z-index: 10; }
    .suggestions div { padding: 8px; cursor: pointer; }
    .suggestions div:hover { background: #f1f1f1; }

    table { width: 100%; border-collapse: collapse; background: white; }
    table, th, td { border: 1px solid #ccc; }
    th, td { padding: 10px; text-align: center; }
    .qty-btn { padding: 4px 8px; cursor: pointer; border: none; border-radius: 3px; }
    .plus { background: #2e7d32; color: white; }
    .minus { background: #e53935; color: white; }
    .delete { background: #757575; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; }
    .delete:hover { background: #424242; }

    .total { font-size: 20px; text-align: right; margin-top: 15px; }

    /* MODAL STYLES */
    .modal-overlay { 
      display: none; 
      position: fixed; 
      top: 0; 
      left: 0; 
      width: 100%; 
      height: 100%; 
      background: rgba(0, 0, 0, 0.5); 
      z-index: 1000; 
      justify-content: center; 
      align-items: center; 
    }

    .modal { 
      background: white; 
      padding: 30px; 
      border-radius: 10px; 
      width: 400px; 
      max-width: 90%; 
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
      animation: modalSlideIn 0.3s ease-out;
    }

    @keyframes modalSlideIn {
      from { 
        transform: translateY(-50px); 
        opacity: 0; 
      }
      to { 
        transform: translateY(0); 
        opacity: 1; 
      }
    }

    .modal h3 { 
      margin-top: 0; 
      color: #2e7d32; 
      text-align: center; 
      margin-bottom: 20px;
    }

    .form-group { 
      margin-bottom: 15px; 
    }

    .form-group label { 
      display: block; 
      margin-bottom: 5px; 
      font-weight: bold; 
      color: #333;
    }

    .form-group input { 
      width: 100%; 
      padding: 12px; 
      border: 2px solid #ddd; 
      border-radius: 5px; 
      font-size: 16px;
      box-sizing: border-box;
      transition: border-color 0.3s;
    }

    .form-group input:focus { 
      border-color: #2e7d32; 
      outline: none; 
    }

    .modal-buttons { 
      display: flex; 
      justify-content: space-between; 
      margin-top: 25px; 
    }

    .btn-modal { 
      padding: 12px 20px; 
      border: none; 
      border-radius: 5px; 
      cursor: pointer; 
      font-size: 16px; 
      flex: 1; 
      margin: 0 5px;
      transition: background-color 0.3s;
    }

    .btn-save { 
      background: #2e7d32; 
      color: white; 
    }

    .btn-save:hover { 
      background: #1b5e20; 
    }

    .btn-cancel { 
      background: #757575; 
      color: white; 
    }

    .btn-cancel:hover { 
      background: #424242; 
    }

    /* STRUK PRINT */
    #printArea { display: none; }

    @media print {
      @page { size: 58mm auto; margin: 0; }
      body * { visibility: hidden; }
      #printArea, #printArea * { visibility: visible; display: block !important; }
      #printArea {
        position: absolute;
        left: 0;
        top: 0;
        width: 58mm;
        font-family: monospace;
        font-size: 12px;
        text-align: center;
        line-height: 1.3;
      }
      .line { border-bottom: 1px dashed black; margin: 4px 0; }
      .struk-header { font-weight: bold; margin-bottom: 5px; }
      .struk-footer { margin-top: 10px; font-size: 11px; }
    }
  </style>
</head>
<body>

  <!-- Konten utama -->
  <div class="main">
    <h2>🛒 Kasir</h2>

    <!-- Pencarian produk -->
    <div class="search-bar">
      <input type="text" id="searchInput" placeholder="Scan barcode atau ketik nama produk..." onkeyup="showSuggestions(this.value)">
      <button class="btn btn-add" onclick="addProduct()">Tambah</button>
      <button class="btn btn-new" onclick="showAddProductModal()">Tambah Produk Baru</button>
      <div class="suggestions" id="suggestions"></div>
    </div>

    <!-- Tabel transaksi -->
    <table id="cartTable">
      <thead>
        <tr>
          <th>Kode / Barcode</th>
          <th>Nama Produk</th>
          <th>Qty</th>
          <th>Harga</th>
          <th>Subtotal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>

    <div class="total" id="totalHarga">Total: Rp 0</div>
    <button class="btn btn-print" onclick="printStruk()">🖨️ Cetak Struk</button>
  </div>

  <!-- MODAL TAMBAH PRODUK BARU -->
  <div class="modal-overlay" id="modalOverlay">
    <div class="modal">
      <h3>➕ Tambah Produk Baru</h3>
      <form id="addProductForm">
        <div class="form-group">
          <label for="productBarcode">Barcode Produk:</label>
          <input type="text" id="productBarcode" placeholder="Masukkan barcode produk" required>
        </div>
        <div class="form-group">
          <label for="productName">Nama Produk:</label>
          <input type="text" id="productName" placeholder="Masukkan nama produk" required>
        </div>
        <div class="form-group">
          <label for="productPrice">Harga Produk:</label>
          <input type="number" id="productPrice" placeholder="Masukkan harga produk" min="1" required>
        </div>
        <div class="modal-buttons">
          <button type="button" class="btn-modal btn-cancel" onclick="hideAddProductModal()">Batal</button>
          <button type="submit" class="btn-modal btn-save">Simpan Produk</button>
        </div>
      </form>
    </div>
  </div>

  <!-- AREA STRUK PRINT -->
  <div id="printArea"></div>

  <script>
    let produk = {
      "899999900001": { nama: "Case Oppo", harga: 35000 },
      "899999900002": { nama: "Headset", harga: 50000 },
      "899999900003": { nama: "Charger", harga: 150000 },
      "899999900004": { nama: "Kabel Data", harga: 4000 }
    };

    let cart = {};
    let selectedKode = null;

    function showSuggestions(keyword) {
      const suggestions = document.getElementById("suggestions");
      suggestions.innerHTML = "";
      selectedKode = null;
      if (keyword.length === 0) return;
      keyword = keyword.toLowerCase();
      for (let kode in produk) {
        if (kode.includes(keyword) || produk[kode].nama.toLowerCase().includes(keyword)) {
          const div = document.createElement("div");
          div.textContent = `${produk[kode].nama} (Rp ${produk[kode].harga.toLocaleString("id-ID")})`;
          div.onclick = () => {
            document.getElementById("searchInput").value = produk[kode].nama;
            selectedKode = kode;
            suggestions.innerHTML = "";
          };
          suggestions.appendChild(div);
        }
      }
    }

    function addProduct() {
      const input = document.getElementById("searchInput");
      let kode = selectedKode;
      let found = null;
      if (kode && produk[kode]) {
        found = { kode, ...produk[kode] };
      } else {
        for (let key in produk) {
          if (key === input.value || produk[key].nama.toLowerCase() === input.value.toLowerCase()) {
            found = { kode: key, ...produk[key] };
            break;
          }
        }
      }
      if (found) {
        if (!cart[found.kode]) {
          cart[found.kode] = { ...found, qty: 1 };
        } else {
          cart[found.kode].qty++;
        }
        renderCart();
      } else {
        alert("Produk tidak ditemukan! Klik 'Tambah Produk Baru' untuk menambahkan.");
      }
      input.value = "";
      selectedKode = null;
    }

    function renderCart() {
      const tbody = document.querySelector("#cartTable tbody");
      tbody.innerHTML = "";
      let total = 0;
      for (let kode in cart) {
        const item = cart[kode];
        const subtotal = item.qty * item.harga;
        total += subtotal;
        tbody.innerHTML += `
          <tr>
            <td>${kode}</td>
            <td>${item.nama}</td>
            <td>
              <button class="qty-btn minus" onclick="updateQty('${kode}', -1)">-</button>
              ${item.qty}
              <button class="qty-btn plus" onclick="updateQty('${kode}', 1)">+</button>
            </td>
            <td>Rp ${item.harga.toLocaleString("id-ID")}</td>
            <td>Rp ${subtotal.toLocaleString("id-ID")}</td>
            <td><button class="delete" onclick="removeProduct('${kode}')">❌ Hapus</button></td>
          </tr>
        `;
      }
      document.getElementById("totalHarga").innerText = "Total: Rp " + total.toLocaleString("id-ID");
    }

    function updateQty(kode, change) {
      if (cart[kode]) {
        cart[kode].qty += change;
        if (cart[kode].qty <= 0) {
          delete cart[kode];
        }
        renderCart();
      }
    }

    function removeProduct(kode) {
      delete cart[kode];
      renderCart();
    }

    // MODAL FUNCTIONS
    function showAddProductModal() {
      document.getElementById("modalOverlay").style.display = "flex";
      document.getElementById("productBarcode").focus();
    }

    function hideAddProductModal() {
      document.getElementById("modalOverlay").style.display = "none";
      // Reset form
      document.getElementById("addProductForm").reset();
    }

    // Handle form submission
    document.getElementById("addProductForm").addEventListener("submit", function(e) {
      e.preventDefault();
      
      const barcode = document.getElementById("productBarcode").value.trim();
      const nama = document.getElementById("productName").value.trim();
      const harga = parseInt(document.getElementById("productPrice").value, 10);

      // Validasi
      if (!barcode || !nama || !harga || harga <= 0) {
        alert("Mohon isi semua field dengan benar!");
        return;
      }

      // Cek apakah barcode sudah ada
      if (produk[barcode]) {
        alert("Barcode sudah ada! Gunakan barcode yang berbeda.");
        return;
      }

      // Tambah produk baru
      produk[barcode] = { nama, harga };
      
      // Tutup modal dan reset form
      hideAddProductModal();
      
      // Tampilkan pesan sukses
      alert(`Produk "${nama}" berhasil ditambahkan!`);
    });

    // Close modal when clicking outside
    document.getElementById("modalOverlay").addEventListener("click", function(e) {
      if (e.target === this) {
        hideAddProductModal();
      }
    });

    // Close modal with Escape key
    document.addEventListener("keydown", function(e) {
      if (e.key === "Escape") {
        hideAddProductModal();
      }
    });

    function printStruk() {
      let total = 0;
      let struk = `<div class="struk-header">HOS CELULAR</div>`;
      struk += `<div class="line"></div><div style="text-align:left">`;
      for (let kode in cart) {
        const item = cart[kode];
        if (item.qty > 0) {
          const subtotal = item.qty * item.harga;
          total += subtotal;
          struk += `
            ${item.nama}<br>
            ${item.qty} x ${item.harga.toLocaleString("id-ID")} = Rp ${subtotal.toLocaleString("id-ID")}<br>
          `;
        }
      }
      struk += `</div><div class="line"></div>`;
      struk += `<div><b>Total: Rp ${total.toLocaleString("id-ID")}</b></div>`;
      struk += `<div class="line"></div>`;
      struk += `<div class="struk-footer">Terima Kasih<br/>Belanja di Hos Cellular</div>`;
      document.getElementById("printArea").innerHTML = struk;
      window.print();
    }
  </script>
</body>
</html>