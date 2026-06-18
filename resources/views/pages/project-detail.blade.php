@extends('layouts.app')
@section('title', 'Project Detal')
@section('content')
<style>
    .card-img-top {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        object-position: center;
    }
</style>
<div class="container">
    <div class="row mt-5 justify-content-center">
        <div class="col-lg-8 max-auto">
            <div class="card shadow-sm">
                <img class="card-img-top" src="{{ asset('bootstrap-5.3.8-dist/images/' . $project->image) }}" alt="">
                <div class="card-body">
                    <h5 class="card-title">{{ $project->title }}</h5>

                    <div class="mb-4">
                        <h5>Deskripsi Projek</h5>
                        <p class="card-text">{{ $project->description }}</p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Teknologi yang digunakan</h5>
                            <p class="card-text">{{ $project->teknologi }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Status Projek</h5>
                            @if ($project->status === 'active')
                                <span style="background-color: green; color: white; padding: 0.2em 0.4em; border-radius: 0.3em; display: inline-block;">{{ $project->status }}</span>
                            @elseif ($project->status === 'in_progress')
                                <span style="background-color: yellow; color: black; padding: 0.2em 0.4em; border-radius: 0.3em; display: inline-block;">{{ $project->status }}</span>
                            @else
                                <span style="background-color: blue; color: white; padding: 0.2em 0.4em; border-radius: 0.3em; display: inline-block;">{{ $project->status }}</span>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('projects') }}" class="btn btn-primary">Kembali</a>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection