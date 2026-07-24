@extends('dashboard.master')
@php use Illuminate\Support\Str; @endphp
@section('content')
    <!-- MAIN -->
    <div class="main">

        <h2 class="mb-4">Dashboard Overview</h2>
        <button class="btn btn-sm btn-outline-info mt-3 w-100" onclick="toggleTheme()">
            🌙 Toggle
        </button>
        <div class="row g-3 mt-3">

            <div class="col-lg-6 col-md-6 col-12">
                <div class="glass text-center">
                    <h3>{{ $totalPosts }}</h3>
                    <p>Total Posts</p>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-12">
                <div class="glass text-center">
                    <h3>{{ $totalPdfs }}</h3>
                    <p>PDF Uploads</p>
                </div>
            </div>



        </div>

        <div class="glass mt-4">
            <h4>
                <a href="{{ url('post/create') }}" class="btn btn-sm btn-warning">
                    ADD Post
                </a>
            </h4>
            <div class="container">

                <h2 class="mb-4">All Posts</h2>

                <div class="table-responsive glass p-3">

                    <table class="table table-dark table-hover align-middle">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>PDF</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($posts as $post)
                                <tr>
                                    <td>{{ $post->id }}</td>

                                    <td>{{ $post->title }}</td>

                                    <td>{{ $post->category }}</td>

                                    <td>
                                        {{ Str::limit($post->description, 60) }}
                                    </td>

                                    <!-- IMAGE -->
                                    <td>
                                        @if ($post->image)
                                            <img src="{{ asset('storage/' . $post->image) }}" width="60"
                                                class="rounded">
                                        @else
                                            N/A
                                        @endif
                                    </td>

                                    <!-- PDF DOWNLOAD -->
                                    <td>
                                        @if ($post->pdf)
                                            <a href="{{ asset('storage/' . $post->pdf) }}" class="btn btn-sm btn-info"
                                                target="_blank">

                                                ⬇ Download
                                            </a>
                                        @else
                                            N/A
                                        @endif
                                    </td>

                                    <!-- ACTIONS -->
                                    <td>

                                        <a href="{{ route('post.edit', $post->id) }}" class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <a href="{{ route('post.delete', $post->id) }}"
                                            onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">
                                            Delete
                                        </a>

                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </div>
@endsection
