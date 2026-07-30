@extends('dashboard.master')
<style>
    .glass {
        background: rgba(255, 255, 255, .05);
        backdrop-filter: blur(15px);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, .3);
    }

    /* IMAGE */

    .banner-image {
        width: 100%;
        height: 650px;
        overflow: hidden;
    }

    .banner-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: .4s;
    }

    .banner-image img:hover {
        transform: scale(1.04);
    }

    /* CONTENT */

    .post-content {
        padding: 50px;
    }

    .post-title {
        font-size: 3rem;
        font-weight: 700;
        line-height: 1.2;
        color: #ffc107;
    }

    .post-description {
        font-size: 17px;
        line-height: 1.9;
        color: #d8d8d8;
        text-align: justify;
    }

    /* Tablet */

    @media (max-width:991px) {

        .banner-image {
            height: 450px;
        }

        .post-content {
            padding: 35px;
        }

        .post-title {
            font-size: 2.3rem;
        }

    }

    /* Mobile */

    @media (max-width:768px) {

        .banner-image {
            height: 280px;
        }

        .post-content {
            padding: 25px;
            text-align: center;
        }

        .post-title {
            font-size: 1.8rem;
        }

        .post-description {
            font-size: 15px;
            line-height: 1.8;
            text-align: left;
        }

        .d-flex {
            justify-content: center;
        }

        .btn {
            width: 100%;
        }

    }

    /* Small Mobile */

    @media (max-width:576px) {

        .banner-image {
            height: 220px;
        }

        .post-title {
            font-size: 1.5rem;
        }

        .post-description {
            font-size: 14px;
        }

        .badge {
            font-size: .9rem;
        }

    }
</style>
@section('content')
    <div class="main py-4">

        <div class="container">

            <div class="glass overflow-hidden">

                <div class="row g-0 align-items-center">

                    <!-- Image -->
                    <div class="col-lg-7 col-md-12">
                        <div class="banner-image">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                                class="img-fluid w-100">
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="col-lg-5 col-md-12">
                        <div class="post-content">

                            <span class="badge bg-warning text-dark px-3 py-2 mb-3">
                                {{ $post->category }}
                            </span>

                            <h1 class="post-title">
                                {{ $post->title }}
                            </h1>

                            <hr>

                            <div class="post-description">
                                {!! nl2br(e($post->description)) !!}
                            </div>

                            <div class="d-flex flex-wrap gap-3 mt-4">

                                @if ($post->pdf)
                                    <a href="{{ asset('storage/' . $post->pdf) }}" target="_blank" class="btn btn-danger">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                        PDF
                                    </a>
                                @endif

                                <a href="{{ url()->previous() }}" class="btn btn-outline-light">
                                    <i class="bi bi-arrow-left"></i>
                                    Back
                                </a>

                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
