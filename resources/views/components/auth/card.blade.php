<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }}</title>

    <link rel="stylesheet" href="{{ asset('css/fontawesome-free/css/all.min.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="{{ asset('css/jquery/hideBtn.js') }}"></script>

    <link rel="stylesheet" href="{{ asset('css/sb-admin-2.min.css') }}">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">

                    <div class="card-body">

                        <div class="row">

                            <div class="col-lg-6 d-none d-lg-block bg-login-image">
                                <img src="{{ asset('img/login-img.avif') }}" width="470" height="430">
                            </div>

                            <div class="col-lg-6">

                                {{ $slot }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

</body>

</html>
