<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

    <form action="cek_login.php" method="POST">
        <h2>Silahkan Login</h2>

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

        <button type="submit">Login</button>
    </form>

    <p>Belum punya akun? <a href="register.php">Register</a></p>

</div>

</body>
</html>
