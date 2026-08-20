<!Doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1"> 
        <title>Hospital Management System</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" />  
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZmH+zLeBuhoNP1a5x5Zl3zV9zzTtmI3UksdQRVvoxMfVccVJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
        <style>
           .{
            margin: 0;
            padding: 0;
           }
           body{
            background-image: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.25)), url("{{ asset('images/background.jpg') }}");
            display: flex;
            justify-content: center;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
           }
           .container{
            background-color: rgba(255, 255, 255, 0.6);
            padding: 20px 10px;
            border-radius: 10%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 90%;
            margin-top: 15% auto;
            margin:15% auto;

           }
           label{
            font-weight: bold;
            color: #000000;
            text-align: center;
           }
           h2{
            text-align: center;
            }
            .col-5m-11{
                padding-bottom: 10px;
            }
            body a{
                color: #1368f2;
                text-decoration: none;
                font-weight:500;
            }
           body label{
            padding-left: 18px auto;
           }
        .btn{
            width: 100%;
            padding: 10px 70px 10px 70px;
            background-color: #1368f2;
            border: none !important;
            border-radius: 23px;
            font-size: 18px;
        }
        input[type=password], input[type=text]{
            border-radius: 25px;
            font-size: 18px;
            border: 1px solid #030303;
            margin-bottom: 10px;
        }
        hr{
            border: 2px solid #1368f2;
        }
        .navbar{
            text-align: center;
            align-items: center;
        }
        </style>
    </head>
    <body>
        <header>
            <nav class="navbar navbar-expand-lg fixed-top">
                <h1>Welcome to the Hospital Management System</h1>
            </nav>
        </header>
        <section class="container">
            <h2>Login</h2>
            <hr>
            <form class="form" method="POST" action="{{ route('login.authenticate') }}">
                @csrf
            <div class="row">
                <div class="col">
                        <label for="user_name" class="form-label">Username</label>
                        <input type="text" class="form-control" id="user_name" name="user_name" 
                        placeholder="Enter your username" required>
                </div>
            </div>
            <div class="row">
                <div class="col">
                        <label for="Password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="Password" name="Password" 
                        placeholder="Enter your password" required>
                </div>
        @if ($errors->any())
        <div class="alert alert-danger mt-3">
            {{ $errors->first() }}
        </div>
        @endif
            </div>
            <div class="justify-content-center">
                <div class="col-5m-11">
                    <p>Forgot your password? <a href="">Reset it here</a></p>
                </div>
            </div>
            <div class="justify-content-center">
                <div class="col-5m-11">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">
                            Remember Me
                        </label>
                    </div>
                    <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Login</button>
                    </div>
                </div>
            </div>
        
        </form>
        <hr>
        <div class="justify-content-center">
            <div class="col-5m-11">
                <p>Don't have an account? <a href="">Sign up here</a></p>
            </div>
        </div>
        </section>
    </body>
</html>