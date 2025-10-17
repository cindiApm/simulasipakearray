<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEBSITE SEKOLAH</title>
    <link rel="stylesheet" href="css/bs.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

    <!--AWAL-->
    <header>
        <div class="container d-flex text justify-content-between ">           
            <img height="100px" src="SMKN.png" alt="">
            <div>
                <ul class="navbar-nav d-flex flex-row gap-3 align-items-center">
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-facebook text-primary fs-4"></i></a>
                    </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-instagram fs-4"></i></a>
                    </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-tiktok fs-4"></i></a>
                    </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-youtube text-danger fs-4"></i></a>
                    </li>
                    <li>|</li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-telephone-fill fs-4"></i> +62265312059</a>
                            </li>
                </ul>
                <div>
                <div class="row">
                <div class="col-2">
                <i class="bi bi-geo-alt-fill fs-2"></i>
                </div>
                    <div class="col">
                        <h5 class="text-secondary">Alamat</h5>
                        <p>Jl Depok, Sukamenak, Purbaratu, Kota Tasikmalaya</p>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!--AKHIR-->   

    <!--NAVBAR-->
    <nav class="navbar navbar-expand-lg bg-light shadow sticky-top">
        <div class="container">
          <a class="navbar-brand" href="#"></a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse d-flex justify-content-center" id="navbarNavDropdown">
            <ul class="navbar-nav">
              <li class="nav-item">
                <a class="nav-link {{ request()->is("beranda") ? "active" : false }}" aria-current="page" href="/home">Beranda</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->is("profil") ? "active" : false }}" href="/profil">Profil</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->is("eskul") ? "active" : false }}" href="/eskul">Ekskul</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->is("galeri") ? "active" : false }}" href="/galeri">Galeri</a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->is("aboutme") ? "active" : false }}" href="/aboutme">Kontak</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
      <!--AKHIR-->