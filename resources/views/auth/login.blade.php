@extends('layouts.app')
                @if(request()->is('admin*')) @section('title', 'Login Admin') @endif

@section('content')
<div class="row justify-content-center my-4">
    <div class="col-md-6 col-lg-4">
        <div class="card card-slate p-4">
            <div class="text-center mb-3">
                <i class="bi bi-train-front-fill text-sage" style="font-size:3rem"></i>
                @if(request()->is('admin*'))                 <h1 class="h4 fw-bold mt-1">Login Admin</h1> @endif
                <p class="text-soft small mb-0">Masuk untuk mengelola jadwal KRL Commuter Line</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-krl-error py-2 small">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" autofocus placeholder="admin">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€šÃ‚Â¢">
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-sage w-100"><i class="bi bi-box-arrow-in-right"></i> Masuk</button>
            </form>
            <div class="text-center mt-3"><a href="{{ route('home') }}" class="small">&larr; Kembali ke jadwal</a></div>
        </div>
    </div>
</div>
@endsection

