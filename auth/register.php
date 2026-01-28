<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<div class="container">

    <form action="proses_register.php" method="POST">
        <h2>Silahkan Register</h2>

        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" placeholder="Nama .." required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Email .." required>

        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Username .." required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Password .." required>


        <label for="role">Role</label>
        <select id="role" name="role" required>
            <option value="">-- Pilih Role --</option>
            <option value="admin">Admin</option>
            <option value="pengurus">Pengurus</option>
            <option value="pegawai">Pegawai</option>
        </select>

        <button type="submit">Register</button>
    </form>

    <p>Sudah punya akun? <a href="login.php">Login</a></p>

</div>

</body>
</html>
