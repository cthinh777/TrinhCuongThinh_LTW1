<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 3 - Lập trình web 1</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-2">
        <div class="container">
            <a class="navbar-brand fs-6 fw-normal me-3" href="index.php">Navbar scroll</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarScroll">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 small">
                    <li class="nav-item">
                        <a class="nav-link active px-2" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-2" href="about.php">Liên kết 1</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle px-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Liên kết 2
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="about.php">Giới thiệu</a></li>
                            <li><a class="dropdown-item" href="#">Mục a</a></li>
                            <li><a class="dropdown-item" href="#">Mục b</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-2" href="#">Liên kết 3</a>
                    </li>
                </ul>
                <form class="d-flex align-items-center" role="search" action="index.php" method="get">
                    <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Nhập ..." aria-label="Search" style="width: 170px;">
                    <button class="btn btn-outline-secondary btn-sm text-white-50" type="submit">Tìm</button>
                </form>
            </div>
        </div>
    </nav>
</header>
