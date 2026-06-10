<?php
require_once 'koneksi.php';

// ─── Ambil data edit jika ada ─────────────────────────────────────────────────
$edit = null;
if (isset($_GET['aksi']) && $_GET['aksi'] == 'form_edit' && isset($_GET['id'])) {
    $id_edit = (int) $_GET['id'];
    $q_edit  = mysqli_query($conn, "SELECT * FROM buku WHERE id = $id_edit");
    $edit    = mysqli_fetch_assoc($q_edit);
}

// ─── Ambil semua data buku ────────────────────────────────────────────────────
$result = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
$total  = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku Perpustakaan</title>
    <style>
        /* ── Reset & Base ── */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            color: #333;
        }

        /* ── Header ── */
        .header {
            background: #2c3e50;
            color: #fff;
            padding: 16px 30px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header h1 {
            font-size: 18px;
            font-weight: bold;
        }

        /* ── Container ── */
        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 16px;
        }

        /* ── Notifikasi ── */
        .notif {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #b8dfc5;
        }

        /* ── Form Box ── */
        .form-box {
            background: #fff;
            border: 1px solid #dde3ec;
            border-radius: 8px;
            padding: 22px 24px;
            margin-bottom: 28px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }

        .form-box h3 {
            font-size: 15px;
            color: #2c3e50;
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 2fr 1.5fr 1.5fr 100px;
            gap: 12px;
            align-items: end;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid #ccd3dd;
            border-radius: 6px;
            font-size: 14px;
            background: #fdfdfd;
        }

        .form-group input:focus {
            outline: none;
            border-color: #3498db;
            background: #fff;
        }

        .form-buttons {
            display: flex;
            gap: 8px;
            align-items: flex-end;
        }

        /* ── Tombol ── */
        .btn {
            padding: 9px 18px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-family: Arial, sans-serif;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .btn-blue   { background: #2980b9; color: #fff; }
        .btn-orange { background: #e67e22; color: #fff; }
        .btn-red    { background: #c0392b; color: #fff; }
        .btn-gray   { background: #95a5a6; color: #fff; }
        .btn-sm     { padding: 6px 12px; font-size: 13px; }

        /* ── Info Bar ── */
        .info-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .info-bar span {
            font-size: 13px;
            color: #666;
        }

        /* ── Tabel ── */
        .table-wrap {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            border: 1px solid #dde3ec;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: #2c3e50;
            color: #fff;
            padding: 12px 14px;
            text-align: left;
            font-size: 13px;
            font-weight: bold;
        }

        tbody td {
            padding: 11px 14px;
            font-size: 14px;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover td {
            background: #f7faff;
        }

        .td-no {
            width: 45px;
            color: #999;
            font-size: 13px;
        }

        .td-tahun {
            width: 75px;
        }

        .td-aksi {
            width: 150px;
        }

        .aksi-wrap {
            display: flex;
            gap: 6px;
        }

        .kosong {
            text-align: center;
            padding: 40px;
            color: #aaa;
            font-size: 14px;
        }

        /* ── Responsive ── */
        @media (max-width: 720px) {
            .form-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 480px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <span style="font-size:24px;">&#128218;</span>
    <div>
        <h1>Sistem Pendataan Buku Perpustakaan</h1>
    </div>
</div>

<div class="container">

    <!-- Notifikasi -->
    <?php
    $pesan_list = array(
        'tambah' => '&#10003; Buku berhasil ditambahkan.',
        'edit'   => '&#10003; Data buku berhasil diperbarui.',
        'hapus'  => '&#10003; Buku berhasil dihapus.',
    );
    if (isset($_GET['pesan']) && isset($pesan_list[$_GET['pesan']])) {
        echo '<div class="notif">' . $pesan_list[$_GET['pesan']] . '</div>';
    }
    ?>

    <!-- Form Tambah / Edit -->
    <div class="form-box">

        <?php if ($edit): ?>
            <h3>&#9998; Edit Data Buku &nbsp;<small style="color:#999;font-weight:normal;">(ID: <?php echo $edit['id']; ?>)</small></h3>
            <form method="POST" action="proses.php?aksi=edit">
                <input type="hidden" name="id" value="<?php echo $edit['id']; ?>">
        <?php else: ?>
            <h3>&#43; Tambah Buku Baru</h3>
            <form method="POST" action="proses.php?aksi=tambah">
        <?php endif; ?>

            <div class="form-grid">

                <div class="form-group">
                    <label>JUDUL BUKU</label>
                    <input type="text" name="judul" placeholder="Masukkan judul buku" required
                           value="<?php echo isset($edit['judul']) ? htmlspecialchars($edit['judul']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label>PENULIS</label>
                    <input type="text" name="penulis" placeholder="Nama penulis" required
                           value="<?php echo isset($edit['penulis']) ? htmlspecialchars($edit['penulis']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label>PENERBIT</label>
                    <input type="text" name="penerbit" placeholder="Nama penerbit" required
                           value="<?php echo isset($edit['penerbit']) ? htmlspecialchars($edit['penerbit']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label>TAHUN</label>
                    <input type="number" name="tahun_terbit" placeholder="Tahun"
                           min="1900" max="<?php echo date('Y'); ?>" required
                           value="<?php echo isset($edit['tahun_terbit']) ? $edit['tahun_terbit'] : date('Y'); ?>">
                </div>

            </div>

            <div class="form-buttons" style="margin-top:14px;">
                <?php if ($edit): ?>
                    <button type="submit" class="btn btn-orange">&#128190; Simpan Perubahan</button>
                    <a href="index.php" class="btn btn-gray">&#10005; Batal</a>
                <?php else: ?>
                    <button type="submit" class="btn btn-blue">&#43; Tambah Buku</button>
                <?php endif; ?>
            </div>

        </form>
    </div>

    <!-- Info Bar -->
    <div class="info-bar">
        <span>Total: <strong><?php echo $total; ?></strong> buku</span>
    </div>

    <!-- Tabel Data Buku -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th class="td-no">No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th class="td-tahun">Tahun</th>
                    <th class="td-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($total == 0): ?>
                    <tr>
                        <td colspan="6" class="kosong">Belum ada data buku.</td>
                    </tr>
                <?php else: ?>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)):
                    ?>
                    <tr>
                        <td class="td-no"><?php echo $no++; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['judul']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['penulis']); ?></td>
                        <td><?php echo htmlspecialchars($row['penerbit']); ?></td>
                        <td class="td-tahun"><?php echo $row['tahun_terbit']; ?></td>
                        <td class="td-aksi">
                            <div class="aksi-wrap">
                                <a href="index.php?aksi=form_edit&id=<?php echo $row['id']; ?>"
                                    class="btn btn-orange btn-sm">&#9998; Edit</a>
                                <a href="proses.php?aksi=hapus&id=<?php echo $row['id']; ?>"
                                    class="btn btn-red btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus buku ini?')">&#128465; Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div><!-- end .container -->

</body>
</html>