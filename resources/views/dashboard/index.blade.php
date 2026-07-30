@extends('dashboard.master')
@php use Illuminate\Support\Str; @endphp

<style>
    .table-responsive {
        border-radius: 15px;
        overflow: auto;
    }

    .table {
        min-width: 900px;
    }

    .table td,
    .table th {
        vertical-align: middle;
    }

    .table-img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 10px;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .action-buttons .btn {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Dashboard Cards */

    .glass {
        border-radius: 18px;
        padding: 20px;
    }

    /* Tablet */

    @media (max-width:992px) {

        h2 {
            font-size: 28px;
        }

        .glass {
            padding: 18px;
        }

    }

    /* Mobile */

    @media (max-width:768px) {

        .main {
            padding: 15px;
        }

        h2 {
            font-size: 24px;
            text-align: center;
        }

        .glass {
            padding: 15px;
        }

        .table-img {
            width: 55px;
            height: 55px;
        }

        .action-buttons .btn {
            width: 34px;
            height: 34px;
            font-size: 13px;
        }

    }

    /* Small Mobile */

    @media (max-width:576px) {

        h2 {
            font-size: 22px;
        }

        .glass {
            padding: 12px;
        }

        .table {
            font-size: 13px;
        }

        .table-img {
            width: 45px;
            height: 45px;
        }

        .btn {
            font-size: 12px;
        }

    }
</style>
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

                <div class="table-responsive">

                    <table class="table table-dark table-hover align-middle text-nowrap mb-0">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                {{-- <th>Description</th> --}}
                                <th>Image</th>
                                <th>PDF</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($posts as $post)
                                <tr>

                                    <td>{{ $post->id }}</td>

                                    <td>{{ $post->title }}</td>

                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            {{ $post->category }}
                                        </span>
                                    </td>

                                    {{-- <td>
                                        <textarea name="" id="" cols="30" rows="10">
                                        
                                        {{ Str::limit($post->description, 80) }}
                                    
                                    </textarea>
                                    </td> --}}

                                    <td>
                                        @if ($post->image)
                                            <img src="{{ asset('storage/' . $post->image) }}" class="table-img rounded">
                                        @else
                                            N/A
                                        @endif
                                    </td>

                                    <td>

                                        @if ($post->pdf)
                                            <a href="{{ asset('storage/' . $post->pdf) }}" target="_blank"
                                                class="btn btn-info btn-sm">

                                                <i class="bi bi-file-earmark-pdf"></i>

                                            </a>
                                        @else
                                            N/A
                                        @endif

                                    </td>

                                    <td>

                                        <div class="action-buttons">

                                            <a href="{{ route('post.single', $post->id) }}" class="btn btn-primary btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ route('post.edit', $post->id) }}" class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <a href="{{ route('post.delete', $post->id) }}"
                                                onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">

                                                <i class="bi bi-trash"></i>

                                            </a>

                                        </div>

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
