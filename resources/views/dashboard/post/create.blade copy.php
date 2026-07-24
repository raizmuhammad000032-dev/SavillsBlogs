<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Create Post</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: radial-gradient(circle at top, #0a0f2c, #05050f);
            color: white;
            font-family: 'Inter', sans-serif;
        }

        /* GLASS CARD */
        .glass {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        }

        /* INPUT STYLE */
        .form-control,
        .form-select {
            background: rgba(255, 255, 255, 0.08);
            border: none;
            color: white;
            border-radius: 12px;
        }

        .form-control:focus {
            box-shadow: 0 0 10px rgba(0, 245, 255, 0.4);
            background: rgba(255, 255, 255, 0.12);
            color: white;
        }

        /* LABEL */
        label {
            margin-bottom: 6px;
            color: #ccc;
        }

        /* BUTTON */
        .btn-cyber {
            background: linear-gradient(90deg, #00f5ff, #ff00ff);
            border: none;
            color: white;
            border-radius: 30px;
            padding: 10px 20px;
            font-weight: 500;
        }

        .btn-cyber:hover {
            opacity: 0.85;
        }

        /* TITLE */
        .title {
            text-align: center;
            margin-bottom: 25px;
        }

        .title h2 {
            background: linear-gradient(90deg, #00f5ff, #ff00ff, #00ff88);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* RESPONSIVE */
        @media(max-width:768px) {
            .glass {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <div class="glass">

            <!-- TITLE -->
            <div class="title">
                <h2><i class="bi bi-plus-circle"></i> Create New Post</h2>
                <p class="text-secondary">Add your blog content in cyber style dashboard</p>
            </div>

            <!-- FORM -->
            <form action="{{ url('post/store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">

                    <!-- TITLE -->
                    <div class="col-md-6">
                        <label>Post Title</label>
                        <input type="text" class="form-control" placeholder="Enter title" name="title">
                    </div>

                    <!-- CATEGORY -->
                    <div class="col-md-6">
                        <label>Category</label>
                        <select class="form-select" name="category">
                            <option>Technology</option>
                            <option>AI</option>
                            <option>Cyber Security</option>
                            <option>Web Development</option>
                        </select>
                    </div>

                    <!-- IMAGE -->
                    <div class="col-md-6">
                        <label>Featured Image</label>
                        <input type="file" class="form-control" name="image">
                    </div>

                    <!-- PDF -->
                    <div class="col-md-6">
                        <label>Upload PDF</label>
                        <input type="file" class="form-control" name="pdf">
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="col-12">
                        <label>Description</label>
                        <textarea rows="5" class="form-control" name="description" placeholder="Write your blog content..."></textarea>
                    </div>

                    <!-- BUTTON -->
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-cyber">
                            <i class="bi bi-upload"></i> Publish Post
                        </button>
                    </div>

                </div>

            </form>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
