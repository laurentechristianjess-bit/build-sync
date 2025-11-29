@extends('layout.login')

@section('styles')
@endsection

@section('content')
    <header>
        <div class="company-name">BuildSync</div>
        <form class="login-form" method="POST" action="{{ url('auth/login') }}">
            @if ($errors->any())
                <div id="loginError" class="alert alert-theme-error">
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
            @endif

            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn">Log In</button>
        </form>
    </header>

    <main>
        <h1>Welcome to BuildSync</h1>
        <p>Connecting You to What Builds the World</p>
    </main>

    <div>
        <i class="bi bi-headset"></i>
        <button>Client Support</button>
    </div>


    <footer>
        &copy; {{ date('Y') }} BuildSync. All rights reserved.

    </footer>


    <script>
        setTimeout(() => {
            const errorBox = document.getElementById('loginError');
            if (errorBox) {
                errorBox.style.transition = 'opacity 0.5s';
                errorBox.style.opacity = '0';
                setTimeout(() => errorBox.remove(), 500);
            }
        }, 1000);
    </script>
@endsection
