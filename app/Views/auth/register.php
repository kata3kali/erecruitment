<h2>Register Pelamar</h2>

<form action="<?= base_url('register/proses') ?>" method="post">

<label>Nama</label><br>

<input type="text"
       name="nama"
       required>

<br><br>

<label>Email</label><br>

<input type="email"
       name="email"
       required>

<br><br>

<label>Password</label><br>

<input type="password"
       name="password"
       required>

<br><br>

<button type="submit">
Register
</button>

</form>

<br>

<a href="<?= base_url('login') ?>">
Sudah punya akun? Login
</a>