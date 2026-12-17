<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tambah user baru</title>
</head>
<body style="font-family: Arial; margin: 40px;">
    <h2>form pendaftaran user baru</h2>

    <form action="proses_tambah.php" method="POST">
<label>username :</label>
<input type="text" name="input_username" required><br><br>
<label>password :</label>
<input type="password" name="input_password" required><br><br>
<label>role/peran</label>
<select name="input_role" required>
    <option value="siswa">siswa</option>
    <option value="guru">guru</option>
</select><br><br>
<button type="submit">simpan data</button>   
<a href="data_users.php">batal</a> 
</form>
     
</body>
</html>