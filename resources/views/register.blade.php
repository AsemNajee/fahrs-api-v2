<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login : Fahrs</title>
</head>

<body>
    <div>
        Errors: <br/>
        @foreach ($errors->all() as $e)
            <h1>{{ $e }}</h1>
        @endforeach
    </div>
    <form method="POST" action="{{ route('register') }}">
        <fieldset>
            <legend>name</legend>
            <input name="name" placeholder="name" id="name">
        </fieldset>
        <fieldset>
            <legend>slug</legend>
            <input name="slug" placeholder="slug" id="slug">
        </fieldset>
        <fieldset>
            <legend>password</legend>
            <input name="password" placeholder="password" id="password">
        </fieldset>
        <fieldset>
            <legend>photo</legend>
            <input name="photo" type="file" id="photo">
        </fieldset>
        <fieldset>
            <input type="submit" value="create account">
        </fieldset>

    </form>
</body>

</html>