<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:sans-serif;
}

body{
  background:#eee;
}

.container{
  display:flex;
  height:100vh;
}

.left{
  width:50%;
  padding:80px;
}

.left h1{
  margin-bottom:30px;
  text-align:center;
  font-size:40px;
}

form{
  margin-top:30px;
}

.input-box{
  margin-bottom:25px;
}

.input-box label{
  display:block;
  margin-bottom:5px;
  font-size:14px;
}

.input-box input{
  width:100%;
  padding:12px;
  border-radius:10px;
  border:2px solid #000;
  outline:none;
}

.error{
  color:red;
  margin-bottom:15px;
  text-align:center;
}

.forgot{
  font-size:13px;
  margin-bottom:20px;
  text-align:right;
  color:#555;
}

.btn{
  width:100%;
  padding:15px;
  border:none;
  border-radius:30px;
  background:#898989;
  color:white;
  font-size:16px;
  cursor:pointer;
}

.btn:hover{
  background:#6f6f6f;
}

.bottom-text{
  margin-top:15px;
  font-size:14px;
  text-align:center;
}

.right{
  width:50%;
  background:#D0D0D0;
  display:flex;
  justify-content:center;
  align-items:center;
  border-radius:30px;
  margin:10px;
}

.logo img{
  width:400px;
}
</style>
</head>

<body>

<div class="container">

  <div class="left">

    <h1>Welcome</h1>

    @if(session('error'))
      <p class="error">{{ session('error') }}</p>
    @endif

    @if(session('success'))
      <p style="color:green; text-align:center;">
        {{ session('success') }}
      </p>
    @endif

    <form action="/login" method="POST">
      @csrf

      <!-- Nama removed: login uses email + password only -->

      <!-- EMAIL -->
      <div class="input-box"> 
        <label>Email</label>
        <input type="email" name="email" placeholder="Masukkan email" required>
      </div>

      <!-- PASSWORD -->
      <div class="input-box">
        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>
      </div>

      <p class="forgot">Lupa password?</p>

      <button type="submit" class="btn">LOG IN</button>
    </form>

    <p class="bottom-text">
      Belum punya akun?
      <a href="/daftar">Daftar</a>
    </p>

  </div>

  <div class="right">
    <div class="logo">
      <img src="/aset/logo1.png" alt="Logo">
    </div>
  </div>

</div>

</body>
</html>