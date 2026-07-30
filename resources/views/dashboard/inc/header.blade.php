<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MR
        Blog Pro</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top, #0a0f2c, #05050f);
            color: white;
        }


        .sidebar {
            height: 100vh;
            width: 260px;
            position: fixed;
            left: 0;
            top: 0;

            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(18px);

            border-right: 1px solid rgba(255, 255, 255, 0.1);
            padding: 20px;

            display: flex;
            flex-direction: column;

            transition: all 0.3s ease;
        }

        /* LINKS */
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;

            padding: 12px 15px;
            margin: 5px 0;

            color: #ccc;
            text-decoration: none;

            border-radius: 12px;

            transition: all 0.3s ease;
        }

        /* HOVER */
        .sidebar a:hover {
            background: rgba(0, 255, 255, 0.08);
            color: white;
            transform: translateX(6px);
        }

        /* ACTIVE */
        .sidebar a.active {
            background: linear-gradient(90deg, rgba(0, 245, 255, 0.2), rgba(255, 0, 255, 0.2));
            color: white;
            border-left: 3px solid #00f5ff;
            box-shadow: 0 0 15px rgba(0, 245, 255, 0.2);
        }

        /* LOGOUT */
        .sidebar a.logout {
            margin-top: auto;
            color: #ff4d4d;
        }

        /* ICON ALIGN */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ================= RESPONSIVE SYSTEM ================= */

        /* TABLET */
        @media (max-width: 992px) {

            .sidebar {
                width: 220px;
                padding: 15px;
            }

        }

        /* MOBILE */
        @media (max-width: 768px) {

            /* hide sidebar (use offcanvas instead) */
            .sidebar {
                display: none;
            }

        }

        /* SMALL MOBILE */
        @media (max-width: 576px) {

            .sidebar {
                display: none;
            }
        }

        /* MAIN */
        .main {
            margin-left: 260px;
            padding: 20px;
        }

        /* GLASS */
        .glass {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(18px);
            border-radius: 18px;
            padding: 20px;
        }

        /* FOOTER */
        .cyber-footer {
            margin-left: 260px;
            padding: 25px 0;
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(18px);
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 992px) {

            /* hide sidebar */
            .sidebar {
                display: none;
            }

            /* full width main */
            .main {
                margin-left: 0;
            }

            /* footer fix */
            .cyber-footer {
                margin-left: 0;
            }
        }

        body.light-mode {
            background: #f4f6f9;
            color: #111;
        }

        /* Sidebar Light */
        body.light-mode .sidebar {
            background: rgba(255, 255, 255, 0.9);
            color: #111;
            border-right: 1px solid #ddd;
        }

        /* Glass Light */
        body.light-mode .glass {
            background: rgba(255, 255, 255, 0.8);
            color: #111;
        }

        /* Footer Light */
        body.light-mode .cyber-footer {
            background: rgba(255, 255, 255, 0.9);
            color: #111;
        }

        /* Links Light */
        body.light-mode .sidebar a {
            color: #333;
        }

        body.light-mode .sidebar a:hover {
            background: rgba(0, 0, 0, 0.05);
            color: #000;
        }

        .offcanvas {
            background: rgba(10, 12, 25, 0.75) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);

            border-right: 1px solid rgba(0, 245, 255, 0.15);
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.6);
        }

        /* HEADER */
        .offcanvas-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* LINKS */
        .offcanvas-body a {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 12px 15px;
            margin: 6px 0;

            color: #cfd3ff;
            text-decoration: none;

            border-radius: 14px;

            transition: all 0.3s ease;
            position: relative;
        }

        /* HOVER - CYBER GLOW */
        .offcanvas-body a:hover {
            background: rgba(0, 245, 255, 0.08);
            color: #ffffff;

            transform: translateX(6px);

            box-shadow: 0 0 18px rgba(0, 245, 255, 0.25);
        }

        /* ACTIVE STATE */
        .offcanvas-body a.active {
            background: linear-gradient(90deg,
                    rgba(0, 245, 255, 0.2),
                    rgba(255, 0, 255, 0.15));

            border-left: 3px solid #00f5ff;

            color: #ffffff;

            box-shadow: 0 0 20px rgba(0, 245, 255, 0.2);
        }

        /* ICON STYLE */
        .offcanvas-body i {
            font-size: 18px;
            color: #00f5ff;
        }

        /* HEADER TEXT */
        .offcanvas-header h5 {
            color: #00f5ff;
            text-shadow: 0 0 10px rgba(0, 245, 255, 0.3);
        }
    </style>
</head>
