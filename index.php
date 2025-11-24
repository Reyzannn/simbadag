<?php
session_start();       // supaya bisa pakai session untuk login
include 'koneksi.php'; // file koneksi ke database
// Redirect ke login jika belum login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil statistik untuk dashboard
$total_produk = 0;
$stok_rendah = 0;
$total_nilai = 0;

$result = $conn->query("SELECT COUNT(*) as total FROM produk");
if ($result) {
    $total_produk = $result->fetch_assoc()['total'];
}

$result = $conn->query("SELECT COUNT(*) as rendah FROM produk WHERE stok <= stok_min");
if ($result) {
    $stok_rendah = $result->fetch_assoc()['rendah'];
}

$result = $conn->query("SELECT SUM(stok * harga) as total FROM produk");
if ($result) {
    $total_nilai = $result->fetch_assoc()['total'] ?? 0;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id" class="h-full">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Simbadag</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"/>
    <link rel="stylesheet" href="styles.css">
  
    <style>
      :root{
        --primary:#3A0CA3;
        --secondary:#4361EE;
        --text:#1f2937;
        --success:#10b981;
        --danger:#ef4444;
      }

      html,body { height:100%; margin:0; font-family:"Poppins",sans-serif; }

      /* background image (gambar harus bernama bg.png di folder yang sama) */
      body {
        background-image: url('bg.png');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
      }
      /* layer overlay agar teks tetap terbaca */
      .page-overlay {
        background: rgba(255,255,255,0.1); /* ubah opacity jika ingin lebih kontras */
        min-height:100vh;
      }

      .sidebar-gradient {
        background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%);
      }

      .logout-gradient {
        background: linear-gradient(135deg,#ff0000 0%,#c40000 100%);
      }

      .card-shadow {
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      }

      .menu-item {
        transition: all 0.22s ease;
      }
      .menu-item:hover{
        background: rgba(255,255,255,0.06);
        transform: translateX(4px);
      }
      .menu-item.active{
        background: rgba(255,255,255,0.12);
        border-left: 4px solid rgba(255,255,255,0.9);
      }

      .stat-card { transition: transform .2s ease, box-shadow .2s ease; }
      .stat-card:hover{ transform: translateY(-2px); box-shadow:0 8px 30px rgba(0,0,0,0.12); }

      /* responsive tweaks */
      @media (max-width: 900px) {
        .sidebar-collapsed { display: none; }
        .w-1-5-responsive { width: 100%; }
      }

      /* small utility to visually hide sections not active */
      .page-section { display: none; }
      .page-section.active { display: block; }
    </style>
  </head>
  <body class="h-full text-gray-900">
    <!-- overlay so background image is visible but content readable -->
    <div class="page-overlay">
      <div class="flex h-full min-h-screen">
        <!-- Sidebar -->
        <aside class="w-1/5 sidebar-gradient text-white flex flex-col min-h-screen p-0">
          <div class="p-6 text-center border-b border-white border-opacity-20">
            <div class="mb-4 flex justify-center">
              <!-- simple house icon -->
              <svg width="60" height="60" viewBox="0 0 60 60" class="text-white">
                <path d="M10 30 L30 10 L50 30 L50 50 L10 50 Z" fill="currentColor" stroke="rgba(255,255,255,0.25)" stroke-width="1"/>
                <rect x="25" y="35" width="10" height="15" fill="rgba(255,255,255,0.18)"/>
                <rect x="20" y="25" width="6" height="6" fill="rgba(255,255,255,0.18)"/>
                <rect x="34" y="25" width="6" height="6" fill="rgba(255,255,255,0.18)"/>
              </svg>
            </div>
            <h1 id="company-name" class="text-xl font-bold mb-1">simbadag</h1>
            <p id="company-subtitle" class="text-xs opacity-80">PT. RIZKY JAYA BADAI</p>
          </div>

          <nav class="flex-1 py-6">
            <ul class="space-y-2 px-4">
              <li>
                <a href="#dashboard" data-page="dashboard" class="menu-item flex items-center px-4 py-3 rounded-lg">
                  <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                  </svg>
                  Dashboard
                </a>
              </li>
              <li>
                <a href="#tambah" data-page="tambah" class="menu-item flex items-center px-4 py-3 rounded-lg">
                  <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                  </svg>
                  Tambahkan Produk
                </a>
              </li>
              <li>
                <a href="#daftar" data-page="daftar" class="menu-item flex items-center px-4 py-3 rounded-lg">
                  <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                  </svg>
                  Daftar Produk
                </a>
              </li>
              <li>
                <a href="#laporan" data-page="laporan" class="menu-item flex items-center px-4 py-3 rounded-lg">
                  <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                  </svg>
                  Laporan
                </a>
              </li>
            </ul>
          </nav>

          <div class="p-4">
            <button id="logout-btn" class="logout-gradient w-full py-3 px-4 rounded-xl font-semibold text-white transition-all duration-200 hover:shadow-lg">
              Log Out
            </button>
          </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
          <header class="bg-white card-shadow px-8 py-6">
            <div class="flex items-center justify-between">
              <div>
                <h2 id="header-title" class="text-3xl font-bold text-blue-600 mb-1">Dashboard</h2>
                <p id="welcome-message" class="text-gray-500">Ringkasan Sistem</p>
              </div>
            </div>
          </header>

          <main class="flex-1 p-8 overflow-auto">
            <!-- Dashboard Section -->
            <section id="section-dashboard" class="page-section active">
              <!-- 🎯 STATISTIK HANYA DI SINI -->
              <div class="grid grid-cols-3 gap-6 mb-8">
                <div class="stat-card bg-white rounded-2xl p-6 card-shadow">
                  <div class="flex items-center justify-between">
                    <div>
                      <p class="text-gray-500 text-sm font-medium mb-1">Total Produk</p>
                      <p id="total-products" class="text-3xl font-bold text-gray-800"><?= $total_produk ?></p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-xl">
                      <svg class="w-8 h-8 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                      </svg>
                    </div>
                  </div>
                </div>

                <div class="stat-card bg-white rounded-2xl p-6 card-shadow border-l-4 border-red-500">
                  <div class="flex items-center justify-between">
                    <div>
                      <p class="text-gray-500 text-sm font-medium mb-1">Stok Rendah</p>
                      <p id="low-stock-count" class="text-3xl font-bold text-red-600"><?= $stok_rendah ?></p>
                    </div>
                    <div class="bg-red-100 p-3 rounded-xl">
                      <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                      </svg>
                    </div>
                  </div>
                </div>

                <div class="stat-card bg-white rounded-2xl p-6 card-shadow">
                  <div class="flex items-center justify-between">
                    <div>
                      <p class="text-gray-500 text-sm font-medium mb-1">Total Nilai Stok</p>
                      <p id="total-stock-value" class="text-2xl font-bold text-green-600">Rp <?= number_format($total_nilai, 0, ',', '.') ?></p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-xl">
                      <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                      </svg>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Konten bawah dashboard -->
              <div class="grid grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl p-6 card-shadow">
                  <h3 class="text-lg font-semibold text-red-600 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    Stok Rendah
                  </h3>
                  <div id="low-stock-list" class="bg-red-50 rounded-xl p-4">
                    <!-- Diisi oleh JavaScript -->
                    <div class="text-center py-4">
                      <p class="text-green-600 font-medium">Tidak ada stok rendah</p>
                      <p class="text-sm text-gray-500 mt-1">Semua produk aman</p>
                    </div>
                  </div>
                </div>

                <div class="bg-white rounded-2xl p-6 card-shadow">
                  <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                    Aktivitas Terbaru
                  </h3>
                  <div class="bg-green-50 rounded-xl p-4">
                    <div class="flex items-center">
                      <div class="bg-green-500 w-3 h-3 rounded-full mr-3"></div>
                      <div>
                        <p class="font-medium text-gray-800">Login berhasil</p>
                        <p class="text-sm text-gray-500">Baru saja</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <!-- Tambah Produk Section -->
            <section id="section-tambah" class="page-section">
              <div class="bg-white rounded-2xl p-6 card-shadow">
                <h3 class="text-xl font-semibold mb-4">Informasi Dasar</h3>
                <div class="grid grid-cols-2 gap-4 mb-6">
                  <div>
                    <label class="text-sm text-gray-600 font-medium">Nama Produk</label>
                    <input id="input-nama" class="mt-2 w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan nama produk Contoh: EB001" />
                  </div>
                  <div>
                    <label class="text-sm text-gray-600 font-medium">Kode Produk</label>
                    <input id="input-kode" class="mt-2 w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan kode produk" />
                  </div>
                  <div>
                    <label class="text-sm text-gray-600 font-medium">Kategori</label>
                    <select id="input-kategori" class="mt-2 w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                      <option value="">Pilih Kategori</option>
                      <option>Elektronik</option>
                      <option>Alat Tulis</option>
                    </select>
                  </div>
                  <div>
                    <label class="text-sm text-gray-600 font-medium">Satuan</label>
                    <select id="input-satuan" class="mt-2 w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                      <option value="">Pilih Satuan</option>
                      <option>pcs</option>
                      <option>box</option>
                    </select>
                  </div>
                </div>

                <h3 class="text-xl font-semibold mt-6 mb-4">Stok & Harga</h3>
                <div class="grid grid-cols-3 gap-4">
                  <div>
                    <label class="text-sm text-gray-600 font-medium">Stok Awal</label>
                    <input id="input-stok" type="number" min="0" value="0" class="mt-2 w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                  </div>
                  <div>
                    <label class="text-sm text-gray-600 font-medium">Stok Minimum</label>
                    <input id="input-stok-min" type="number" min="0" value="0" class="mt-2 w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                  </div>
                  <div>
                    <label class="text-sm text-gray-600 font-medium">Harga (Rp)</label>
                    <input id="input-harga" type="number" min="0" value="0" class="mt-2 w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                  </div>
                </div>

                <div class="mt-6 flex space-x-3">
                  <button id="simpan-produk" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors">Simpan Produk</button>
                  <button id="reset-form" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Reset Form</button>
                </div>
              </div>
            </section>

            <!-- Daftar Produk Section -->
            <section id="section-daftar" class="page-section">
              <div class="bg-white rounded-2xl card-shadow overflow-hidden">
                <div class="bg-gradient-to-r from-[#4361EE] to-[#3A0CA3] px-6 py-4">
                  <h3 class="text-xl font-semibold text-white">Daftar Produk</h3>
                  <p class="text-white text-sm opacity-90">Kelola semua produk dalam inventori</p>
                </div>

                <div class="p-6 border-b border-gray-200">
                  <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1 relative">
                      <input type="text" placeholder="Cari produk..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                      <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                      </svg>
                    </div>
                    <select class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                      <option>Semua Kategori</option>
                      <option>Elektronik</option>
                      <option>Alat Tulis</option>
                    </select>
                  </div>
                </div>

                <div class="overflow-x-auto">
                  <table class="w-full">
                    <thead>
                      <tr class="text-xs font-medium text-gray-500 bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-4 text-left">PRODUK</th>
                        <th class="px-6 py-4 text-left">KATEGORI</th>
                        <th class="px-6 py-4 text-center">STOK</th>
                        <th class="px-6 py-4 text-right">HARGA</th>
                        <th class="px-6 py-4 text-center">STATUS</th>
                        <th class="px-6 py-4 text-center">AKSI</th>
                      </tr>
                    </thead>
                    <tbody id="table-produk" class="divide-y divide-gray-200">
                      <!-- diisi oleh JS -->
                      <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                          Memuat data produk...
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </section>

            <!-- Laporan Section -->
            <section id="section-laporan" class="page-section">
              <div class="bg-white rounded-2xl card-shadow overflow-hidden">
                <div class="bg-gradient-to-r from-[#4361EE] to-[#3A0CA3] px-6 py-5">
                  <h3 class="text-2xl font-bold text-white">Laporan</h3>
                  <p class="text-white text-sm opacity-90 mt-1">Laporan Stok dan Transaksi</p>
                </div>

                <!-- Form Pilih Laporan -->
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-end">
                    <!-- Jenis Laporan -->
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-2">JENIS LAPORAN</label>
                      <select id="jenis-laporan" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="stok">Laporan Stok</option>
                        <option value="transaksi">Laporan Transaksi</option>
                        <option value="penjualan">Laporan Penjualan</option>
                      </select>
                    </div>

                    <!-- Periode -->
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-2">PERIODE</label>
                      <select id="periode-laporan" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option>Semua Waktu</option>
                        <option>Hari Ini</option>
                        <option>Minggu Ini</option>
                        <option>Bulan Ini</option>
                        <option>Tahun Ini</option>
                        <option>Custom Range</option>
                      </select>
                    </div>

                    <!-- Tombol Generate -->
                    <div>
                      <button id="btn-generate-laporan" class="w-full bg-gradient-to-r from-[#4361EE] to-[#3A0CA3] text-white font-semibold px-6 py-3 rounded-lg hover:shadow-lg transition-all hover:from-[#3A0CA3] hover:to-[#2a0b8a] flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Generate Laporan
                      </button>
                    </div>
                  </div>
                </div>

                <!-- Hasil Laporan -->
                <div class="p-8">
                  <h4 class="text-lg font-semibold text-gray-800 mb-6">Hasil Laporan</h4>
                  
                  <div id="hasil-laporan" class="bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl p-12 text-center">
                    <div class="text-gray-500">
                      <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                      </svg>
                      <p class="text-lg font-medium mb-2">(Ini masih bersifat opsional, hanya gambaran saja)</p>
                      <p class="text-sm">Pilih jenis laporan dan periode, lalu klik "Generate Laporan" untuk menampilkan hasil.</p>
                    </div>
                  </div>
                </div>
              </div>
            </section>
          </main>
        </div>
      </div>
    </div>

    <script>
      // --- Simple SPA navigation with hash and persistence ---
      const MENU_SELECTOR = '.menu-item';
      const sections = {
        dashboard: document.getElementById('section-dashboard'),
        tambah: document.getElementById('section-tambah'),
        daftar: document.getElementById('section-daftar'),
        laporan: document.getElementById('section-laporan')
      };

      // Array to store products
      let products = [];

      // Debug: Cek apakah semua section ditemukan
      console.log('Sections found:', sections);

      function setActiveMenuElement(el) {
        document.querySelectorAll(MENU_SELECTOR).forEach(i => i.classList.remove('active'));
        if (el) el.classList.add('active');
      }

      function showSection(name) {
        console.log('Showing section:', name);
        
        // hide all sections
        Object.values(sections).forEach(sec => {
          if (sec) sec.classList.remove('active');
        });
        
        // show chosen section
        if (sections[name]) {
          sections[name].classList.add('active');
        } else {
          console.error('Section not found:', name);
          // Fallback ke dashboard jika section tidak ditemukan
          if (sections.dashboard) {
            sections.dashboard.classList.add('active');
            name = 'dashboard';
          }
        }

        // update header title & subtitle text like desain
        const headerTitle = document.getElementById('header-title');
        const welcome = document.getElementById('welcome-message');

        if (headerTitle && welcome) {
          switch(name) {
            case 'dashboard':
              headerTitle.textContent = 'Dashboard';
              welcome.textContent = 'Ringkasan Sistem';
              break;
            case 'tambah':
              headerTitle.textContent = 'Tambahkan Produk';
              welcome.textContent = 'Pastikan Teliti!';
              break;
            case 'daftar':
              headerTitle.textContent = 'Daftar Produk';
              welcome.textContent = 'Kelola semua produk dalam inventori';
              break;
            case 'laporan':
              headerTitle.textContent = 'Laporan';
              welcome.textContent = 'Lihat laporan penjualan dan inventori';
              break;
            default:
              headerTitle.textContent = 'Dashboard';
              welcome.textContent = 'Ringkasan Sistem';
          }
        }
      }

      function activateByPageName(pageName) {
        console.log('Activating page:', pageName);
        
        // find menu element that has data-page==pageName
        const el = document.querySelector(`${MENU_SELECTOR}[data-page="${pageName}"]`);
        setActiveMenuElement(el);
        showSection(pageName);
      }

      // when user clicks menu, set location.hash (native anchor will also change hash)
      document.querySelectorAll(MENU_SELECTOR).forEach(a => {
        a.addEventListener('click', function(e){
          e.preventDefault(); // Mencegah behavior default
          const page = this.getAttribute('data-page');
          console.log('Menu clicked:', page);
          
          // save to localStorage as fallback
          try { localStorage.setItem('simbadag_active', page); } catch(e){}
          
          // update URL hash
          window.location.hash = '#' + page;
          
          // activate immediately
          activateByPageName(page);
        });
      });

      // on hash change -> update active
      window.addEventListener('hashchange', () => {
        const page = location.hash.replace('#','') || 'dashboard';
        console.log('Hash changed to:', page);
        try { localStorage.setItem('simbadag_active', page); } catch(e){}
        activateByPageName(page);
      });

      // on load -> choose from hash -> localStorage -> default
      window.addEventListener('DOMContentLoaded', () => {
        console.log('DOM loaded, initializing navigation...');
        
        const hashPage = location.hash.replace('#','');
        const stored = (function(){ try { return localStorage.getItem('simbadag_active'); } catch(e){ return null; } })();
        const pageToOpen = hashPage || stored || 'dashboard';
        
        console.log('Initial page:', pageToOpen);
        
        // ensure hash matches (so refreshing still shows same)
        if (!location.hash) location.hash = '#' + pageToOpen;
        
        // Tunggu sedikit agar DOM benar-benar siap
        setTimeout(() => {
          activateByPageName(pageToOpen);
        }, 100);

        loadProducts();

        // basic button actions (logout modal)
        document.getElementById('logout-btn').addEventListener('click', handleLogout);

        // JavaScript untuk simpan produk
        document.getElementById('simpan-produk').addEventListener('click', async () => {
          const nama = document.getElementById('input-nama').value.trim();
          const kode = document.getElementById('input-kode').value.trim();
          const kategori = document.getElementById('input-kategori').value;
          const satuan = document.getElementById('input-satuan').value;
          const stok = parseInt(document.getElementById('input-stok').value) || 0;
          const stokMin = parseInt(document.getElementById('input-stok-min').value) || 0;
          const harga = parseInt(document.getElementById('input-harga').value) || 0;

          // Validasi
          if (!nama) {
            alert("Nama produk wajib diisi");
            return;
          }
          
          if (!kode) {
            alert("Kode produk wajib diisi");
            return;
          }

          if (stok < 0) {
            alert("Stok tidak boleh negatif");
            return;
          }

          if (harga < 0) {
            alert("Harga tidak boleh negatif");
            return;
          }

          // Tampilkan loading
          const saveBtn = document.getElementById('simpan-produk');
          const originalText = saveBtn.textContent;
          saveBtn.textContent = 'Menyimpan...';
          saveBtn.disabled = true;

          try {
            const form = new FormData();
            form.append("nama", nama);
            form.append("kode", kode);
            form.append("kategori", kategori);
            form.append("satuan", satuan);
            form.append("stok", stok);
            form.append("stokMin", stokMin);
            form.append("harga", harga);

            const res = await fetch("tambah_produk.php", {
              method: "POST",
              body: form
            });

            const result = await res.text();

            if (result === "success") {
              alert("✅ Produk berhasil disimpan!");
              resetForm();
              await loadProducts(); // Tunggu sampai data reload
              
              // Pindah ke halaman daftar produk setelah simpan
              location.hash = '#daftar';
              activateByPageName('daftar');
              
            } else if (result === "duplicate") {
              alert("❌ Kode produk sudah ada! Gunakan kode yang berbeda.");
            } else {
              alert("❌ Terjadi kesalahan saat menyimpan produk.");
            }
          } catch (error) {
            console.error("Error:", error);
            alert("❌ Terjadi kesalahan jaringan. Periksa koneksi Anda.");
          } finally {
            // Restore button state
            saveBtn.textContent = originalText;
            saveBtn.disabled = false;
          }
        });

        // reset form
        document.getElementById('reset-form').addEventListener('click', resetForm);

        // table button event delegation untuk edit dan delete
        document.getElementById('table-produk').addEventListener('click', (e) => {
          const btn = e.target.closest('button');
          if (!btn) return;
          
          const index = parseInt(btn.getAttribute('data-index'));
          
          if (btn.classList.contains('delete-btn')) {
            deleteProduct(index);
          }
          
          if (btn.classList.contains('edit-btn')) {
            const product = products[index];
            
            // Pindah ke halaman tambah
            location.hash = '#tambah';
            activateByPageName('tambah');
            
            // Isi form dengan data produk
            document.getElementById('input-nama').value = product.nama;
            document.getElementById('input-kode').value = product.kode;
            document.getElementById('input-kategori').value = product.kategori;
            document.getElementById('input-satuan').value = product.satuan;
            document.getElementById('input-stok').value = product.stok;
            document.getElementById('input-stok-min').value = product.stok_min;
            document.getElementById('input-harga').value = product.harga;
            
            // Ubah tombol menjadi Update
            document.getElementById('simpan-produk').textContent = 'Update Produk';
            document.getElementById('simpan-produk').dataset.editingId = product.id;
          }
        });

        // Update fungsi simpan produk untuk handle edit
        document.getElementById('simpan-produk').addEventListener('click', async () => {
          const nama = document.getElementById('input-nama').value.trim();
          const kode = document.getElementById('input-kode').value.trim();
          const kategori = document.getElementById('input-kategori').value;
          const satuan = document.getElementById('input-satuan').value;
          const stok = parseInt(document.getElementById('input-stok').value) || 0;
          const stokMin = parseInt(document.getElementById('input-stok-min').value) || 0;
          const harga = parseInt(document.getElementById('input-harga').value) || 0;
          const editingId = document.getElementById('simpan-produk').dataset.editingId;

          // Validasi
          if (!nama) {
            alert("Nama produk wajib diisi");
            return;
          }
          
          if (!kode) {
            alert("Kode produk wajib diisi");
            return;
          }

          // Tampilkan loading
          const saveBtn = document.getElementById('simpan-produk');
          const originalText = saveBtn.textContent;
          saveBtn.textContent = 'Menyimpan...';
          saveBtn.disabled = true;

          try {
            const form = new FormData();
            form.append("nama", nama);
            form.append("kode", kode);
            form.append("kategori", kategori);
            form.append("satuan", satuan);
            form.append("stok", stok);
            form.append("stokMin", stokMin);
            form.append("harga", harga);
            
            // Tentukan endpoint berdasarkan edit atau tambah baru
            const endpoint = editingId ? "update_produk.php" : "tambah_produk.php";
            if (editingId) {
              form.append("id", editingId);
            }

            const res = await fetch(endpoint, {
              method: "POST",
              body: form
            });

            const result = await res.text();

            if (result === "success") {
              alert(editingId ? "✅ Produk berhasil diperbarui!" : "✅ Produk berhasil disimpan!");
              resetForm();
              await loadProducts();
              
              // Pindah ke halaman daftar produk setelah simpan
              location.hash = '#daftar';
              activateByPageName('daftar');
              
            } else if (result === "duplicate") {
              alert("❌ Kode produk sudah ada! Gunakan kode yang berbeda.");
            } else {
              alert("❌ Terjadi kesalahan saat menyimpan produk.");
            }
          } catch (error) {
            console.error("Error:", error);
            alert("❌ Terjadi kesalahan jaringan. Periksa koneksi Anda.");
          } finally {
            // Restore button state
            saveBtn.textContent = 'Simpan Produk';
            saveBtn.disabled = false;
            delete saveBtn.dataset.editingId;
          }
        });
      });

      function renderTable() {
        const tbody = document.getElementById('table-produk');
        tbody.innerHTML = '';

        products.forEach((product, index) => {
          const isLowStock = product.stok <= product.stok_min;
          const statusBadge = isLowStock
            ? '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">Stok Rendah</span>'
            : '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">Tersedia</span>';

          const tr = document.createElement('tr');
          tr.className = 'hover:bg-gray-50 transition-colors';
          tr.innerHTML = `
            <td class="px-6 py-5">
              <div class="font-medium text-gray-900">${product.nama}</div>
              <div class="text-sm text-gray-500">${product.kode}</div>
            </td>
            <td class="px-6 py-5">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                ${product.kategori || '-'}
              </span>
            </td>
            <td class="px-6 py-5 text-center ${isLowStock ? 'text-red-600 font-semibold' : 'text-gray-900'}">
              ${product.stok} ${product.satuan || 'pcs'}
            </td>
            <td class="px-6 py-5 text-right font-medium text-gray-900">
              Rp ${parseInt(product.harga).toLocaleString('id-ID')}
            </td>
            <td class="px-6 py-5 text-center">${statusBadge}</td>
            <td class="px-6 py-5 text-center">
              <div class="flex items-center justify-center gap-3">
                <!-- Tombol Edit -->
                <button class="edit-btn w-9 h-9 rounded-lg bg-[#4361EE] hover:bg-[#3A0CA3] text-white flex items-center justify-center shadow-md transition-all" data-index="${index}">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                  </svg>
                </button>
                <!-- Tombol Delete -->
                <button class="delete-btn w-9 h-9 rounded-lg bg-red-600 hover:bg-red-700 text-white flex items-center justify-center shadow-md transition-all" data-index="${index}">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                </button>
              </div>
            </td>
          `;
          tbody.appendChild(tr);
        });

        updateDashboardStats();
      }

      async function loadProducts() {
        try {
          // Tampilkan loading state di tabel
          const tbody = document.getElementById('table-produk');
          tbody.innerHTML = `
            <tr>
              <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                <div class="flex justify-center items-center">
                  <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Memuat data...
                </div>
              </td>
            </tr>
          `;

          const res = await fetch("get_produk.php");
          
          if (!res.ok) {
            throw new Error(`HTTP error! status: ${res.status}`);
          }
          
          const data = await res.json();
          products = data;
          
          renderTable();
          updateDashboardStats(); // Update statistik dashboard
          
        } catch (error) {
          console.error("Error loading products:", error);
          
          // Tampilkan error di tabel
          const tbody = document.getElementById('table-produk');
          tbody.innerHTML = `
            <tr>
              <td colspan="6" class="px-6 py-8 text-center text-red-600">
                <div class="flex flex-col items-center">
                  <svg class="w-12 h-12 mb-2 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                  </svg>
                  Gagal memuat data produk
                  <button onclick="loadProducts()" class="mt-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                    Coba Lagi
                  </button>
                </div>
              </td>
            </tr>
          `;
        }
      }

      async function deleteProduct(index) {
        const id = products[index].id;

        if (!confirm("Hapus produk ini?")) return;

        const data = new FormData();
        data.append("id", id);

        try {
          const res = await fetch("hapus_produk.php", {
            method: "POST",
            body: data
          });

          if ((await res.text()) === "success") {
            alert("✅ Produk berhasil dihapus!");
            await loadProducts(); // Reload data
          } else {
            alert("❌ Terjadi kesalahan saat menghapus produk.");
          }
        } catch (error) {
          console.error("Error:", error);
          alert("❌ Terjadi kesalahan jaringan.");
        }
      }

      function resetForm() {
        document.getElementById('input-nama').value = '';
        document.getElementById('input-kode').value = '';
        document.getElementById('input-kategori').value = '';
        document.getElementById('input-satuan').value = '';
        document.getElementById('input-stok').value = 0;
        document.getElementById('input-stok-min').value = 0;
        document.getElementById('input-harga').value = 0;
        
        const saveBtn = document.getElementById('simpan-produk');
        saveBtn.textContent = 'Simpan Produk';
        delete saveBtn.dataset.editingId;
      }

      function updateDashboardStats() {
        // Update total produk
        document.getElementById('total-products').textContent = products.length;
        
        // Update stok rendah
        const lowStockCount = products.filter(p => p.stok <= p.stok_min).length;
        document.getElementById('low-stock-count').textContent = lowStockCount;
        
        // Update total nilai stok
        const totalValue = products.reduce((sum, p) => sum + (p.stok * p.harga), 0);
        document.getElementById('total-stock-value').textContent = 
          'Rp ' + totalValue.toLocaleString('id-ID');

        // Update daftar stok rendah di dashboard
        updateLowStockList();
      }

      function updateLowStockList() {
        const lowStockProducts = products.filter(p => p.stok <= p.stok_min);
        const lowStockContainer = document.getElementById('low-stock-list');
        
        if (lowStockProducts.length > 0) {
          let html = '';
          lowStockProducts.slice(0, 3).forEach(product => { // Tampilkan max 3 produk
            html += `
              <div class="flex items-center justify-between mb-3 pb-3 border-b border-red-200 last:border-b-0 last:mb-0">
                <div>
                  <p class="font-medium text-gray-800">${product.nama}</p>
                  <p class="text-sm text-gray-500">Kode: ${product.kode}</p>
                </div>
                <div class="text-right">
                  <p class="text-lg font-bold text-red-600">${product.stok} ${product.satuan}</p>
                  <p class="text-xs text-gray-500">Stok tersisa</p>
                </div>
              </div>
            `;
          });
          lowStockContainer.innerHTML = html;
        } else {
          lowStockContainer.innerHTML = `
            <div class="text-center py-4">
              <p class="text-green-600 font-medium">Tidak ada stok rendah</p>
              <p class="text-sm text-gray-500 mt-1">Semua produk aman</p>
            </div>
          `;
        }
      }

      // Logout modal functions
      function handleLogout(){
        const modal = document.createElement('div');
        modal.className = "fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50";
        modal.innerHTML = `
          <div class="bg-white rounded-2xl p-8 max-w-md mx-4">
            <div class="text-center">
              <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"/></svg>
              </div>
              <h3 class="text-xl font-semibold text-gray-800 mb-2">Konfirmasi Logout</h3>
              <p class="text-gray-600 mb-6">Apakah Anda yakin ingin keluar dari dashboard?</p>
              <div class="flex space-x-4">
                <button onclick="cancelLogout()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">Batal</button>
                <button onclick="confirmLogout()" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">Ya, Logout</button>
              </div>
            </div>
          </div>
        `;
        document.body.appendChild(modal);
      }
      
      function cancelLogout(){
        const modal = document.querySelector('.fixed.inset-0');
        if (modal) modal.remove();
      }
      
      function confirmLogout(){
        cancelLogout();
        const toast = document.createElement('div');
        toast.className = "fixed top-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50";
        toast.textContent = "Logout berhasil! Sampai jumpa lagi.";
        document.body.appendChild(toast);
        setTimeout(()=> toast.remove(), 2500);
        // in real app: redirect to login
        setTimeout(() => {
          window.location.href = 'login.php';
        }, 1500);
      }
    </script>
  </body>
</html>