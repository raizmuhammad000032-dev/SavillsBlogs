@extends('dashboard.master')
@section('content')
    <!-- MAIN -->
    <div class="main">
        <div class="container py-5">

            <div class="glass">

                <!-- TITLE -->
                <div class="title">
                    <h2><i class="bi bi-plus-circle"></i> Create New Post</h2>
                    <p class="text-secondary">Add your blog content in mr blogs</p>
                </div>

                <!-- FORM -->
                <form action="{{ url('post/store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">

                        <!-- TITLE -->
                        <div class="col-md-6">
                            <label>Post Title</label>
                            <input type="text" class="form-control bg-info" placeholder="Enter title" name="title">
                        </div>

                        <!-- CATEGORY -->
                        <div class="col-md-6">
                            <label>Category</label>
                            <select class="form-select bg-info" name="category">
                                <option>Technology</option>
                                <option>AI</option>
                                <option>Cyber Security</option>
                                <option>Web Development</option>
                            </select>
                        </div>

                        <!-- IMAGE -->
                        <div class="col-md-6">
                            <label>Featured Image</label>
                            <input type="file" class="form-control bg-info" name="image">
                        </div>

                        <!-- PDF -->
                        <div class="col-md-6">
                            <label>Upload PDF</label>
                            <input type="file" class="form-control bg-info" name="pdf">
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="col-12">
                            <label>Description</label>
                            <textarea rows="5" class="form-control bg-info" name="description" placeholder="Write your blog content..."></textarea>
                        </div>

                        <!-- BUTTON -->
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="bi bi-upload"></i> Publish Post
                            </button>
                        </div>

                    </div>

                </form>

            </div>

        </div>


    </div>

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
@endsection
