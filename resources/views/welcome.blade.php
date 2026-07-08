<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
</head>
<body>
    @auth
        <h2>Welcome to the homepage! {{ Auth::user()->name }}</h2>
        <h4>Email: {{ Auth::user()->email }}</h4>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
        @endauth

    @guest
        <h2>Welcome to the homepage!</h2>
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>
    @endguest

</body>
</html>