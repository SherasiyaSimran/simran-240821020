
@include('home');

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home Page</title>
    <style>
        .icon{
            color: #fff;
        }
    </style>
</head>
<body>
    <form action="" method="GET">
        <div class="icon">
            <span> 
                <label for="Username">UserName : </label>
                <input type="text" maxlength="100"><br>
            </span>
            <span>
                <label for="Email">E-mail : </label>
                <input type="email" maxlength="100"><br>
            </span>
            <span>
                <label for="password">password </label>
                <input type="password" maxlength="100"><br>
            </span>
            <span>
                <label for="password">Renter-password </label>
                <input type="password" maxlength="100"><br>
            </span>
            <span>
                <button class="btn btn-success">Submit</button>
            </span>

        </div>
    </form>
    
</body>
</html>