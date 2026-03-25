<h2>Data Pelamar</h2>

<a href="<?= base_url('pelamar/tambah') ?>">Tambah Pelamar</a>

<table border="1">
    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Pendidikan</th>
        <th>Pengalaman</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($pelamar as $p): ?>
    <tr>
        <td><?= $p['nama_pelamar'] ?></td>
        <td><?= $p['email'] ?></td>
        <td><?= $p['pendidikan'] ?></td>
        <td><?= $p['pengalaman'] ?></td>
        <td>
            <a href="<?= base_url('pelamar/edit/'.$p['id_pelamar']) ?>">Edit</a> |
            <a href="<?= base_url('pelamar/hapus/'.$p['id_pelamar']) ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>