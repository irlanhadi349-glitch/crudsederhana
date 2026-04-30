<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Sederhana</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
    <h1>CRUD sederhana Irlan</h1>

    <button class="btn btn-success" onclick="openModal('tambah')">Tambah Data</button>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Keahlian</th>
            <th>Aksi</th>
        </tr>

        <?php
        $tampil = mysqli_query($koneksi, "SELECT * FROM ang_hackber ORDER BY id ASC");
        while($data = mysqli_fetch_array($tampil)):
        ?>

        <tr>
            <td><?= $data['id'] ?></td>
            <td><?= $data['nama'] ?></td>
            <td><?= $data['jabatan'] ?></td>
            <td><?= $data['keahlian'] ?></td>
            <td>
                <button class="btn btn-primary" onclick="openModal('edit<?= $data['id']?>')">Edit</button>

                
                <a href="aksi_crud.php?hapus=<?= $data['id'] ?>"
                   class="btn btn-dark"
                   onclick="return confirm('Yakin hapus data?')">
                   Hapus
                </a>
            </td>
        </tr>

        <div class="modal" id="edit<?= $data['id']?>">
            <div class="modal-content">
                <span class="close" onclick="closeModal('edit<?= $data['id']?>')">&times;</span>
                <h3>Edit Data</h3>

                <form action="aksi_crud.php" method="post">
                    <input type="hidden" name="uid" value="<?= $data['id']?>">

                    <input type="text" name="unama" value="<?= $data['nama']?>" required>

                    <select name="ujabatan">
                        <option value="owner" <?= $data['jabatan']=="owner"?"selected":"" ?>>Owner</option>
                        <option value="member" <?= $data['jabatan']=="member"?"selected":"" ?>>Member</option>
                    </select>

                    <input type="text" name="ukeahlian" value="<?= $data['keahlian']?>" required>

                    <button type="submit" name="bupdate" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>

        <?php endwhile; ?>
    </table>
</div>


<div class="modal" id="tambah">
    <div class="modal-content">
        <span class="close" onclick="closeModal('tambah')">&times;</span>
        <h3>Tambah Data</h3>

        <form action="aksi_crud.php" method="post">
            <input type="text" name="tnama" placeholder="Nama" required>

            <select name="tjabatan">
                <option value="owner">Owner</option>
                <option value="member">Member</option>
            </select>

            <input type="text" name="tkeahlian" placeholder="Keahlian" required>

            <button type="submit" name="bsimpan" class="btn btn-success">Simpan</button>
        </form>
    </div>
</div>

<script>
function openModal(id){
    document.getElementById(id).style.display = "block";
}
function closeModal(id){
    document.getElementById(id).style.display = "none";
}
</script>

</body>
</html>