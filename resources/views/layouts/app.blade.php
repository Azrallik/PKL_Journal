<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'AlphaRMR')</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary: #0a2a66;
      --accent: #f8b400;
      --light-bg: #f5f8ff;
      --text-dark: #1a1a1a;
      --text-light: #ffffff;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 999;
      background: var(--primary);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 80px;
      transition: all 0.3s ease;
    }

    header.shrink {
      padding: 10px 60px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .logo {
      color: var(--text-light);
      font-weight: 700;
      font-size: 1.5rem;
    }

    nav a {
      color: var(--text-light);
      margin: 0 15px;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    nav a:hover {
      color: var(--accent);
    }

    .btn-login {
      background: var(--accent);
      border: none;
      padding: 10px 25px;
      border-radius: 6px;
      font-weight: 600;
      color: var(--primary);
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-login:hover {
      background: #ffd259;
    }

    footer {
      background: #ffffff;
      padding: 20px 60px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 0.9rem;
      color: #555;
    }

    .social-icons a {
      color: var(--primary);
      margin-left: 15px;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <header id="mainHeader">
    <div class="logo">AlphaSHRMR</div>
    <nav>
      <a href="/homepage">Beranda</a>
      <a href="/calendar">Kalender Event</a>
      <a href="#">Dokumentasi</a>
      <a href="#">Pendaftaran Lomba</a>
      <a href="#">Tentang Kami</a>
    </nav>
    <button class="btn-login">LOGIN</button>
  </header>

  <main>
      @yield('content')
  </main>

  <!-- FOOTER -->
  <footer>
    <div>
      <strong>AlphaRMR</strong> — Platform Informasi Kegiatan Sekolah Terbaik
    </div>
    <div class="social-icons">
      <a href="#">f</a>
      <a href="#">x</a>
      <a href="#">📷</a>
    </div>
  </footer>

  <script>
    window.addEventListener('scroll', function() {
      const header = document.getElementById('mainHeader');
      header.classList.toggle('shrink', window.scrollY > 50);
    });
  </script>

</body>
</html>