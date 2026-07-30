<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title> Savills Blogs</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* 🌌 GLOBAL */
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top, #0a0f2c, #0d0b1f, #05050f);
            color: white;
            overflow-x: hidden;
        }

        /* ✨ NAVBAR */
        .navbar {
            background: rgba(10, 10, 20, 0.6) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* ⚡ HERO */
        .hero {
            text-align: center;
            padding: 90px 20px;
            animation: fadeIn 1s ease-in-out;
        }

        .hero h1 {
            font-size: 52px;
            font-weight: 700;
            background: linear-gradient(90deg, #00f5ff, #ff00ff, #00ff88);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
        }

        .hero p {
            color: #bbb;
            margin-top: 10px;
        }

        /* 🔍 SEARCH */
        .search-box {
            max-width: 500px;
            margin: 25px auto;
        }

        .search-box input {
            border-radius: 50px;
            padding: 12px 20px;
            border: none;
            background: rgba(255, 255, 255, 0.08);
            color: white;
            backdrop-filter: blur(10px);
        }

        /* 🧊 GLASS CARD */
        .glass {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 18px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        }

        /* 🧠 BLOG CARD */
        .blog-card {
            transition: all 0.4s ease;
            overflow: hidden;
        }

        .blog-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.25);
        }

        .blog-card img {
            height: 210px;
            object-fit: cover;
            filter: brightness(0.9);
        }

        /* 🔘 BUTTON */
        .btn-cyber {
            background: linear-gradient(90deg, #00f5ff, #ff00ff);
            border: none;
            color: white;
            border-radius: 30px;
            padding: 6px 14px;
            font-weight: 500;
        }

        .btn-cyber:hover {
            opacity: 0.85;
        }

        /* 📦 SIDEBAR */
        .sidebar-box {
            padding: 18px;
            margin-bottom: 20px;
        }

        /* ✨ FOOTER */
        footer {
            text-align: center;
            padding: 25px;
            margin-top: 50px;
            background: rgba(10, 10, 10, 0.6);
            backdrop-filter: blur(15px);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* 🎬 ANIMATION */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="text-warning">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="https://www.savills.pk/" target="_blank">Savills
                Blogs</a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse  " id="nav">
                <ul class="navbar-nav ms-auto bg-dark text-center ">
                    <li class="nav-item"><a class="nav-link text-warning fw-bold" href="https://www.savills.pk/"
                            target="_blank">Home</a>
                    </li>
                    <li class="nav-item"><a class="nav-link  text-warning fw-bold"
                            href="https://www.savills.pk/find-a-property/" target="_blank">Find
                            Property</a></li>
                    <li class="nav-item"><a class="nav-link  text-warning fw-bold"
                            href="https://www.savills.pk/find-a-service/" target="_blank">Find
                            Service</a></li>
                    <li class="nav-item"><a class="nav-link  text-warning fw-bold"
                            href="https://www.savills.pk/talk-to-us/" target="_blank">Talk Us</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <div class="hero">
        <h1>Welcome To Savills Pakistan</h1>
        <p>Here you will see the latest Blogs of savills pakistan real estate International company</p>

        <div class="search-box">
            <input type="text" class="form-control text-primary" placeholder="Search futuristic blogs...">
        </div>
    </div>

    <div class="container">

        <h2 class="mb-4">All Posts</h2>

        <div class="row g-3">

            @foreach ($posts as $post)
                <div class="col-md-4">
                    <div class="glass p-3">

                        <h5>{{ $post->title }}</h5>

                        <p>{{ $post->category }}</p>

                        <p class="text-secondary">
                            {{ Str::limit($post->description, 100) }}
                        </p>

                        @if ($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" width="100%" class="rounded">
                        @endif

                        @if ($post->pdf)
                            <a href="{{ asset('storage/' . $post->pdf) }}" class="btn btn-lg btn-primary mt-3"
                                target="_blank" download="downloaded">

                                ⬇ Download
                            </a>
                        @else
                            N/A
                        @endif
                        <a href="https://www.savills.pk/" class="btn btn-lg btn-warning mt-3" target="_blank">Visit
                            Savills</a>

                    </div>
                </div>
            @endforeach

        </div>

    </div>

    <!-- FOOTER -->
    <footer>
        © 2026 Savills Pakistan| Designed with Premium UI
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
