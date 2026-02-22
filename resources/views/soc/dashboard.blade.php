@extends('layouts.sentinel')

@section('content')

<div class="row">

    <!-- IP Scan -->
    <div class="col-md-4">
        <div class="card card-custom p-4 mb-4">
            <h5 class="mb-3">Scan IP Address</h5>
            <form method="POST" action="/soc/ip">
                @csrf
                <input type="text" name="ip" class="form-control mb-3" placeholder="Masukkan IP (ex: 8.8.8.8)">
                <button class="btn btn-primary w-100">Scan IP</button>
            </form>
        </div>
    </div>

    <!-- Domain Scan -->
    <div class="col-md-4">
        <div class="card card-custom p-4 mb-4">
            <h5 class="mb-3">Scan Domain</h5>
            <form method="POST" action="/soc/domain">
                @csrf
                <input type="text" name="domain" class="form-control mb-3" placeholder="Masukkan Domain">
                <button class="btn btn-warning w-100">Scan Domain</button>
            </form>
        </div>
    </div>

    <!-- Hash Scan -->
    <div class="col-md-4">
        <div class="card card-custom p-4 mb-4">
            <h5 class="mb-3">Scan File Hash</h5>
            <form method="POST" action="/soc/hash">
                @csrf
                <input type="text" name="hash" class="form-control mb-3" placeholder="Masukkan File Hash">
                <button class="btn btn-danger w-100">Scan Hash</button>
            </form>
        </div>
    </div>

</div>

@endsection