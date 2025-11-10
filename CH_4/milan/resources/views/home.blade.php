<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <title>home </title>
    <style>
        body {
            background-color: rgb(0, 19, 54);
        }
        .custom-link{
          color: #7C1BD6FF;
          text-decoration: underline;
        }
        
    </style>
</head>
<body>
    {{-- <h1>This is my first File</h1> --}}
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
          <a class="navbar-brand" href="#">Navbar</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNavDropdown">
              <ul class="navbar-nav">
                <li class="nav-item">
                  <a class="signup nav-link active text-success"  aria-current="page" href="#">SignUp</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link active " aria-current="page" href="#">Login</a>
                </li>
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Features</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Pricing</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Dropdown link
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="#">Action</a></li>
                  <li><a class="dropdown-item" href="#">Another action</a></li>
                  <li><a class="dropdown-item" href="#">Something else here</a></li>
                </ul>
              </li>
              <nav>
                <ul>
                  <button><a class="custom-link" href="aboutus">aboutus</a></button>
                  <button><a class="custom-link" href="contectus">contectus</a></button>
                  <button><a class="custom-link" href="gallery">gallery</a></button>
                  <button><a class="custom-link" href="product">product</a></button>
                  <button><a class="custom-link" href="first">first</a></button>
                </ul>
            </nav>
            </ul>
          </div>
        </div>
      </nav>
      
</body>
</html>
