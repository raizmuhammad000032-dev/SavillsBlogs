@extends('dashboard.master')

@section('content')
    <div class="main">
        <div class="container py-5">

            <div class="glass">

                <!-- TITLE -->
                <div class="title">
                    <h2><i class="bi bi-pencil-square"></i> Edit Post</h2>
                    <p class="text-secondary">Update your blog content</p>
                </div>

                <!-- FORM -->
                <form action="{{ url('post/update', $post->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <!-- TITLE -->
                        <div class="col-md-6">
                            <label>Post Title</label>
                            <input type="text" class="form-control bg-light" name="title"
                                value="{{ old('title', $post->title) }}" placeholder="Enter title">
                        </div>

                        <!-- CATEGORY -->
                        <div class="col-md-6">
                            <label>Category</label>
                            <select class="form-select bg-light" name="category">

                                <option value="Technology" {{ $post->category == 'Technology' ? 'selected' : '' }}>
                                    Technology
                                </option>

                                <option value="AI" {{ $post->category == 'AI' ? 'selected' : '' }}>
                                    AI
                                </option>

                                <option value="Cyber Security" {{ $post->category == 'Cyber Security' ? 'selected' : '' }}>
                                    Cyber Security
                                </option>

                                <option value="Web Development"
                                    {{ $post->category == 'Web Development' ? 'selected' : '' }}>
                                    Web Development
                                </option>

                            </select>
                        </div>

                        <!-- IMAGE -->
                        <div class="col-md-6">
                            <label>Featured Image</label>
                            <input type="file" class="form-control bg-light" name="image">

                            @if ($post->image)
                                <div class="mt-2">
                                    <img src="{{ asset($post->image) }}" width="150" class="img-thumbnail">
                                </div>
                            @endif
                        </div>

                        <!-- PDF -->
                        <div class="col-md-6">
                            <label>Upload PDF</label>
                            <input type="file" class="form-control bg-light" name="pdf">

                            @if ($post->pdf)
                                <div class="mt-2">
                                    <a href="{{ asset($post->pdf) }}" target="_blank" class="btn btn-sm btn-danger">
                                        <i class="bi bi-file-earmark-pdf"></i> View Current PDF
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="col-12">
                            <label>Description</label>
                            <textarea rows="6" class="form-control bg-light" name="description" placeholder="Write your blog content...">{{ old('description', $post->description) }}</textarea>
                        </div>

                        <!-- BUTTON -->
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="bi bi-check-circle"></i> Update Post
                            </button>
                        </div>

                    </div>

                </form>

            </div>

        </div>
    </div>
@endsection
