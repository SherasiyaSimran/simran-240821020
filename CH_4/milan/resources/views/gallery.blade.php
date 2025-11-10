@include('home')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        .text{
            color: white; 
        }
    </style>
</head>
<body>
    <h1 class="text">This is my Gellery Page</h1>
    <div>
        <img src="{{ asset('images/download.jpg') }}" alt="Images">
    </div>
    </body>
</html>