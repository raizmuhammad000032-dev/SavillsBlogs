@extends('dashboard.master')

@section('content')
    <div class="main">

        <div class="container">

            <h2>Trash</h2>

            <table class="table table-dark">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Deleted At</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach ($posts as $post)
                        <tr>

                            <td>{{ $post->id }}</td>

                            <td>{{ $post->title }}</td>

                            <td>{{ $post->deleted_at }}</td>

                            <td>

                                <a href="{{ route('post.restore', $post->id) }}" class="btn btn-success btn-sm">

                                    Restore

                                </a>

                                <a href="{{ route('post.force.delete', $post->id) }}" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete permanently?')">

                                    Delete Forever

                                </a>

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>
@endsection
