<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>myfirstapp</title>
   @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div id="particles-js"></div>
    
    <div class="container">
        <div class="form-box">
            <h2>Login</h2>
            <p>Welcome Back</p>
            
            <form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="input-group">
        <input type="email" name="email" id="email" required class="input-field">
        <label for="email">Email</label>
        <div class="glow-line"></div>
    </div>
    
    <div class="input-group">
        <input type="password" name="password" id="password" required class="input-field">
        <label for="password">Password</label>
        <div class="glow-line"></div>
    </div>
    
    @if ($errors->any())
        <div style="color: red; text-align: center; margin-bottom: 10px;">
            {{ $errors->first() }}
        </div>
    @endif

    <button type="submit" class="login-btn">
        <span>SIGN IN</span>
        <div class="btn-glow"></div>
    </button>
</form>

        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>