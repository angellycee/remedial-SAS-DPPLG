<?php
require_once 'koneksi.php';

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

// ─── TAMBAH ───────────────────────────────────────────────────────────────────
if ($aksi == 'tambah') {
    $judul        = mysqli_real_escape_string($conn, trim($_POST['judul']));
    $penulis      = mysqli_real_escape_string($conn, trim($_POST['penulis']));
    $penerbit     = mysqli_real_escape_string($conn, trim($_POST['penerbit']));
    $tahun_terbit = (int) $_POST['tahun_terbit'];

    $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit)
            VALUES ('$judul', '$penulis', '$penerbit', $tahun_terbit)";

    mysqli_query($conn, $sql);
    header('Location: index.php?pesan=tambah');
    exit;
}

// ─── EDIT ─────────────────────────────────────────────────────────────────────
if ($aksi == 'edit') {
    $id           = (int) $_POST['id'];
    $judul        = mysqli_real_escape_string($conn, trim($_POST['judul']));
    $penulis      = mysqli_real_escape_string($conn, trim($_POST['penulis']));
    $penerbit     = mysqli_real_escape_string($conn, trim($_POST['penerbit']));
    $tahun_terbit = (int) $_POST['tahun_terbit'];

    $sql = "UPDATE buku
            SET judul        = '$judul',
                penulis      = '$penulis',
                penerbit     = '$penerbit',
                tahun_terbit = $tahun_terbit
            WHERE id = $id";

    mysqli_query($conn, $sql);
    header('Location: index.php?pesan=edit');
    exit;
}

// ─── HAPUS ────────────────────────────────────────────────────────────────────
if ($aksi == 'hapus') {
    $id  = (int) $_GET['id'];
    $sql = "DELETE FROM buku WHERE id = $id";

    mysqli_query($conn, $sql);
    header('Location: index.php?pesan=hapus');
    exit;
}

// ─── Default: kembali ke index ────────────────────────────────────────────────
header('Location: index.php');
exit;
?>