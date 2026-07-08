<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
    <form action="{{ route('register') }}" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

        {{-- checkbox termini --}}
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="termini" name="termini" required>
            <label class="form-check-label" for="termini">
                Accetto i <a href="{{ route('termini') }}" target="_blank">Termini e Condizioni</a>
            </label>
        </div>

        <button type="submit">Register</button>
    </form>
    <div>
        <p>Hai già un account? <a href="{{ route('login') }}">Accedi</a></p>
    </div>
</body>

</html>