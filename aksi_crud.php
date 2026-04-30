<?php
include "koneksi.php";

if(isset($_POST['bsimpan'])){
    $nama = $_POST['tnama'];
    $jabatan = $_POST['tjabatan'];
    $keahlian = $_POST['tkeahlian'];

    $simpan = mysqli_query($koneksi, "INSERT INTO ang_hackber (nama,jabatan,keahlian)
                                     VALUES ('$nama','$jabatan','$keahlian')");

    if($simpan){
        echo "<script>alert('Data berhasil disimpan');document.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan');document.location='index.php';</script>";
    }
}

if(isset($_POST['bupdate'])){
    $id = $_POST['uid'];
    $nama = $_POST['unama'];
    $jabatan = $_POST['ujabatan'];
    $keahlian = $_POST['ukeahlian'];

    $ubah = mysqli_query($koneksi, "UPDATE ang_hackber SET 
                                   nama='$nama',
                                   jabatan='$jabatan',
                                   keahlian='$keahlian'
                                   WHERE id='$id'");

    if($ubah){
        echo "<script>alert('Data berhasil diupdate');document.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal update');document.location='index.php';</script>";
    }
}

if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    $hapus = mysqli_query($koneksi, "DELETE FROM ang_hackber WHERE id='$id'");

    if($hapus){
        echo "<script>alert('Data berhasil dihapus');document.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal hapus');document.location='index.php';</script>";
    }
}
?>