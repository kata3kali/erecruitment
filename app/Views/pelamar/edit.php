<h2>Edit Pelamar</h2>

<form action="<?= base_url('pelamar/update/'.$pelamar['id_pelamar']) ?>" method="post">
    Nama: <input type="text" name="nama" value="<?= $pelamar['nama_pelamar'] ?>"><br>
    Email: <input type="email" name="email" value="<?= $pelamar['email'] ?>"><br>
    Pendidikan: <input type="text" name="pendidikan" value="<?= $pelamar['pendidikan'] ?>"><br>
    Pengalaman: <input type="number" name="pengalaman" value="<?= $pelamar['pengalaman'] ?>"><br>

    <button type="submit">Update</button>
</form>