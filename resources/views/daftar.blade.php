<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register Page</title>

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

/* LEFT */
.left{
  width:50%;
  padding:80px;
  margin-top:40px;
}

.left h1{
  margin-bottom:40px;
  text-align:center;
  font-size:40px;
}

/* FORM */
form{
  margin-top:40px;
}

/* INPUT */
.input-box{
  margin-bottom:30px;
}

.input-box input{
  width:100%;
  padding:14px 20px;
  border-radius:10px;
  border:2px solid #000;
  outline:none;
  font-size:15px;
}

/* TEXT */
.forgot{
  font-size:13px;
  margin-bottom:20px;
  text-align:right;
  color:#555;
}

/* BUTTON */
.btn{
  width:100%;
  padding:15px;
  border:none;
  border-radius:30px;
  background:#898989;
  color:white;
  font-size:16px;
  cursor:pointer;
  transition:0.3s;
}

.btn:hover{
  background:#6f6f6f;
}

/* BOTTOM */
.bottom-text{
  margin-top:15px;
  font-size:14px;
}

.bottom-text a{
  text-decoration:none;
  color:#555;
  margin-left:5px;
}

/* RIGHT */
.right{
  width:50%;
  background:#D0D0D0;
  display:flex;
  justify-content:center;
  align-items:center;
  border-radius:30px;
  margin:10px;
}

/* LOGO */
.logo img{
  width:520px;
  max-width:100%;
}
</style>
</head>

<body>

<div class="container">

  <!-- LEFT -->
  <div class="left">

    <h1>Welcome</h1>

    <form action="/daftar" method="POST">

      @csrf

      <!-- NAMA -->
      <div class="input-box">
        <input type="text" 
               name="nama" 
               placeholder="Username"
               required>
      </div>

      <!-- LOKASI -->
      <div class="input-box">
        <input type="text" 
               name="lokasi" 
               placeholder="Alamat"
               required>
      </div>

      <!-- EMAIL -->
<div class="input-box">
  <input type="email" 
         name="email" 
         placeholder="Email"
         required>
</div>

      <!-- PASSWORD -->
      <div class="input-box">
        <input type="password" 
               name="password" 
               placeholder="Password"
               required>
      </div>

      <p class="forgot">Forgot password</p>

      <!-- BUTTON -->
      <button type="submit" class="btn">
        DAFTAR
      </button>

    </form>

    <!-- BOTTOM -->
    <p class="bottom-text">
      Sudah punya akun?
      <a href="/login">Login</a>
    </p>

  </div>

  <!-- RIGHT -->
  <div class="right">

    <div class="logo">
      <img src="/aset/logo1.png" alt="Logo">
    </div>

  </div>

</div>

</body>
</html>