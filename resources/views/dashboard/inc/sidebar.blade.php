<body>
    <!-- MOBILE TOP BAR -->
    <nav class="navbar navbar-dark d-lg-none">
        <div class="container-fluid">
            <button class="btn btn-outline-info" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                ☰ Menu
            </button>
            <span class="text-white fw-bold">MR Admin</span>
        </div>
    </nav>

    <!-- MOBILE SIDEBAR -->
    <div class="offcanvas offcanvas-start text-bg-dark" id="mobileMenu">
        <div class="offcanvas-header">
            <h5>⚡ CyberAdmin</h5>
            <button class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
            <a href="#" class="sidebar-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="{{ route('dashboard') }}" class="sidebar-link"><i class="bi bi-file-post"></i> All Posts</a>
            <a href="{{ url('post/create') }}" class="sidebar-link"><i class="bi bi-plus-circle"></i> Create Post</a>
            <a href="{{ url('front/index') }}" class="sidebar-link" target="blank"><i
                    class="bi bi-file-earmark-pdf"></i>Template</a>
            <a href="#" class="sidebar-link"><i class="bi bi-bar-chart"></i> Analytics</a>
            <a href="#" class="sidebar-link"><i class="bi bi-people"></i> Users</a>
            <a href="#" class="sidebar-link"><i class="bi bi-gear"></i> Settings</a>
            <a href="#" class="logout sidebar-link">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>


        </div>
    </div>



    <div class="sidebar">

        <div class="logo mb-4">
            <h3> MR Admin</h3>
            <small class="text-secondary">Control Panel</small>
        </div>

        <a href="#" class="sidebar-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('dashboard') }}" class="sidebar-link"><i class="bi bi-file-post"></i> All Posts</a>
        <a href="{{ url('post/create') }}" class="sidebar-link"><i class="bi bi-plus-circle"></i> Create Post</a>
        <a href="{{ url('front/index') }}" class="sidebar-link" target="blank"><i
                class="bi bi-file-earmark-pdf"></i>Template</a>
        <a href="#" class="sidebar-link"><i class="bi bi-bar-chart"></i> Analytics</a>
        <a href="#" class="sidebar-link"><i class="bi bi-people"></i> Users</a>
        <a href="#" class="sidebar-link"><i class="bi bi-gear"></i> Settings</a>

        <a href="#" class="logout sidebar-link">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

    </div>
