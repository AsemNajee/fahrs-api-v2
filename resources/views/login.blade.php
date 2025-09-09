<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login : Fahrs</title>
</head>
<body>
    <form method="POST" action="{{ route('login') }}">
        <fieldset>
            <legend>slug</legend>
            <input name="slug" placeholder="slug" id="slug">
        </fieldset>
        <fieldset>
            <legend>password</legend>
            <input name="password" placeholder="password" id="password">
        </fieldset>
        <fieldset>
            <input type="submit" value="login">
        </fieldset>
    </form>
    <script>
        async function fetches(){
            const token = '5|AaZyNxIGhHlkaB4QEDRbLHzLGv75ObVBtLefdL038a5230a3'
            const res = await fetch('/ame', 
            {
                headers: 
                {
                    'Authorization': 'Bearer 5|AaZyNxIGhHlkaB4QEDRbLHzLGv75ObVBtLefdL038a5230a3',
                    'Content-Type': 'application/json'
                }
            });
            if(res.ok){
                const json = await res.json();
                console.log(json);
            }else{
                console.log(res)
            }
        }
        onload = async () => {
            await fetches()
        }
    </script>
</body>
</html>