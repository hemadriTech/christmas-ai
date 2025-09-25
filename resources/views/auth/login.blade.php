<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>christmas-ai</title>
    <link rel="icon" href="{{asset(config('global.g_siteurl_public') . 'fAssets/img/mini-logo1.png')}}"
        type="image/ico" />
    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link href="{{asset(config('global.g_siteurl_public') . 'fAssets/css/login.css')}}" rel="stylesheet">
    <link href="{{asset(config('global.g_siteurl_public') . 'fAssets/css/bootstrap.min.css')}}" rel="stylesheet">
</head>
<style>
.AppFormLeft {
    width: 50% !important;
}
</style>

<body>
    <div class="container h-100 container-fom showDiv">
        <div class="row h-100 justify-content-center align-items-center">
            <div class="col-md-12">
                <div class="AppForm ">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 d-flex justify-content-center align-items-center">
                            <div class="AppFormLeft">
                                <form method="POST" action="{{ route('login') }}" id="loginForm">
                                    @csrf
                                    <!-- ___________________________ login box start here ___________________________  -->
                                    <div id="loginBox">
                                        <!-- <img src="{{asset(config('global.g_siteurl_public') . 'fAssets/img/main-logo1.png')}}" class="img-fluid"> -->
                                        <div class="main-title-app">
                                            <h1 class="text-center">Login Here</h1>
                                            <div class="d-flex align-items-center h-30">
                                                <span class="mb-10 p-2 error" id="error" style="display: none;"></span>
                                                <span class="mb-10 p-2 msgSuccess" id="successAuth"
                                                    style="display: none;"></span>
                                                <span class="mb-10 p-2 msgSuccess" id="successOtpAuth"
                                                    style="display: none;"></span>
                                            </div><br>
                                        </div>
                                        <div class="form-group pt-2 ">
                                            <label for="email">Email</label>
                                            <input id="email" type="email"
                                                class="form-control pl-3 @error('email') is-invalid @enderror"
                                                name="email" value="{{ old('email') }}" placeholder="Email" required
                                                autocomplete="email" autofocus>
                                        </div>
                                        <div class="form-group pt-2 ">
                                            <label for="email">Password</label>
                                            <input id="password" type="password"
                                                class="form-control pl-3 @error('password') is-invalid @enderror"
                                                name="password" placeholder="Password" required
                                                autocomplete="current-password">
                                        </div>
                                        <div class="form-group pt-4 ">
                                            <div id="recaptcha-container"
                                                style="margin-left: 33px !important;margin-top: -40px !important;">
                                            </div>
                                        </div>
                                        <button type="submit"
                                            class="btn btn-primary btn-block  border-0 py-2 text-uppercase "> Login
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- <div class="col-xl-6 col-lg-6 col-md-12 pt-4">
                <div class="AppFormRight position-relative d-flex justify-content-center flex-column align-items-center text-center  text-white h-100">
                  <img src="{{asset(config('global.g_siteurl_public') . 'fAssets/img/login.png')}}" class="img-fluid" id="loginImg">
                  <img src="{{asset(config('global.g_siteurl_public') . 'fAssets/img/otp.png')}}" class="img-fluid hideDiv" id="otpImg">
                </div>
              </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Firebase App (the core Firebase SDK) is always required and must be listed first -->
    <script src="https://www.gstatic.com/firebasejs/6.0.2/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/6.0.2/firebase.js"></script>
</body>

</html>