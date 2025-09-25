<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>christmas-ai</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{asset(config('global.g_siteurl_public') . '/fAssets/img/mini-logo1.png')}}" type="image/ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- fonts please dont remove this is main fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- datatble css please dont remove-->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap4.min.css">

    <!-- Include SweetAlert from CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.all.min.js"></script>

    <link rel="stylesheet" href="{{asset(config('global.g_siteurl_public') .'fAssets/css/style.css')}}">
    <!-- dropzone css please dont remove this css its a very important for photo dropzone-->
    <link rel="stylesheet" href="{{asset(config('global.g_siteurl_public') .'fAssets/css/dropzone.css')}}">
    <!-- sidebar desktop icon please dont remove -->
    <link rel="stylesheet" href="{{asset(config('global.g_siteurl_public') .'fAssets/font/flaticon_mycollection.css')}}">
    <!-- all page css here please dont remove  -->
    <link rel="stylesheet" href="{{asset(config('global.g_siteurl_public') .'fAssets/css/dashborad.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


    <link rel="stylesheet" href="{{asset(config('global.g_siteurl_public') .'assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
    <link rel="stylesheet" href="{{asset(config('global.g_siteurl_public') .'assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
    <link rel="stylesheet" href="{{asset(config('global.g_siteurl_public') .'assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css')}}">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="set-padding-custom">
        <div class="wrapper">
            <!-- Main Header -->
            <header class="main-header">
                <div class="logo-radius">
                    <!-- Logo -->
                    <a href="javascript:void(0)" class="logo">
                        <!-- mini logo for sidebar mini 50x50 pixels -->
                        <!-- <span class="logo-mini"><img src="{{asset(siteUrl().'fAssets/img/mini-logo1.png')}}" class="img-reponsive"></span> -->
                        <!-- logo for regular state and mobile devices -->
                        <!-- <span class="logo-lg"><img src="{{asset(siteUrl().'fAssets/img/main-logo1.png')}}" class="img-reponsive"></span> -->
                    </a>
                </div>
                <!-- Header Navbar -->
                <nav class="navbar navbar-static-top" role="navigation">
                    <!-- Sidebar toggle button-->
                    <a href="javascript:void(0)" class="sidebar-toggle" data-toggle="push-menu" role="button">
                        <span class="sr-only">Toggle navigation</span>
                    </a>
                    <!-- Navbar Right Menu -->
                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">
                            <li class="dropdown user user-menu">
                                <!-- Menu Toggle Button -->
                                <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">
                                    <!-- The user image in the navbar-->
                                    <img src="{{asset(config('global.g_siteurl_public') .'fAssets/img/user.png')}}" class="user-image img-fluid" alt="User Image">
                                    <!-- hidden-xs hides the username on small devices so only the image appears. -->

                                    <span class="hidden-xs">@if(Auth::user()){{Auth::user()->name}}@endif</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <!-- The user image in the menu -->
                                    <li class="user-header">
                                        <img src="{{asset(config('global.g_siteurl_public') .'fAssets/img/user.png')}}" class="img-circle img-fluid" alt="User Image">
                                        <p>@if(Auth::user()){{Auth::user()->name}}@endif</p>
                                    </li>
                                    <!-- Menu Footer-->
                                    <li class="user-footer">
                                        <div class="pull-left">
                                            <a href="javascript:void(0)" class="btn btn-default btn-flat custom-profile-btn">Profile</a>
                                        </div>
                                        <div class="pull-right">
                                            <a href="{{route('logout')}}" class="btn btn-default btn-flat custom-profile-btn">Sign out</a>
                                        </div>
                                    </li>
                                </ul>
                            </li>
                            <!-- Control Sidebar Toggle Button -->
                        </ul>
                    </div>
                </nav>
            </header>
            <!-- Left side column. contains the logo and sidebar -->
            @include('admin.include.sidebar')