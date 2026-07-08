<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <form action="{{ route('login') }}" method="POST">
        @csrf

       
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required> 
        

        <button type="submit">Login</button>
    </form>
    <div>
    <p>Non hai un account? Registati <a href="{{ route('register') }}">Registrati</a></p>
    </div>
</body>
</html>