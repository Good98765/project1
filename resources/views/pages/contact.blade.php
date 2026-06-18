@extends('layouts.app')
@section('title', 'Contact')
@section('content')
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title xg">Contact Information</h5>
                        <p class="card-text">You can reach me at the follwing details:</p>
                        <ul class="list-unstyled">
                            <li><strong class="">Email:</strong>monthelasinaga@gmail.com</li>
                            <li><strong>Phone:</strong>081319727115</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Hubungi Kami</h5>
                        <form action="#">
                            <div class="form-group">
                                <label for="name">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" placeholder="enter your name">
                            </div>
                            <div class="form-group">
                                <label for="email">Alamat Email</label>
                                <input type="text" class="form-control" id="email" placeholder="enter your email">
                            </div>
                            <div class="form-group mb-4">
                                <label for="message">Pesan</label>
                                <textarea name="message" id="message" rows="5" class="form-control"></textarea>
                            </div>
                            <button type="submit" class="btn btn-success fw-bold">Kirim Pesan</button>
                            <a href="{{ url('/') }}" class="btn btn-light border">Batal</a>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection