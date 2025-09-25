@extends('layouts.master')

@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')
@inject('preloaderHelper', 'JeroenNoten\LaravelAdminLte\Helpers\PreloaderHelper')

@section('adminlte_css')
@stack('css')
@yield('css')
@stop

@section('classes_body', $layoutHelper->makeBodyClasses())

@section('body_data', $layoutHelper->makeBodyData())

@section('body')
<div class="wrapper">

    {{-- Preloader Animation (fullscreen mode) --}}
    @if($preloaderHelper->isPreloaderEnabled())
    @include('layouts.common.preloader')
    @endif

    {{-- Top Navbar --}}
    @if($layoutHelper->isLayoutTopnavEnabled())
    @include('layouts.navbar.navbar-layout-topnav')
    @else
    @include('layouts.navbar.navbar')
    @endif



    {{-- Left Main Sidebar --}}
    <!-- @if(!$layoutHelper->isLayoutTopnavEnabled())
            @include('layouts.sidebar.left-sidebar')
        @endif -->

    {{-- Content Wrapper --}}
    <!-- @empty($iFrameEnabled)
            @include('layouts.cwrapper.cwrapper-default')
        @else
            @include('layouts.cwrapper.cwrapper-iframe')
        @endempty -->

    {{-- Footer --}}
    <!-- @hasSection('footer')
            @include('layouts.footer.footer')
        @endif -->

    {{-- Right Control Sidebar --}}
    <!-- @if(config('adminlte.right_sidebar'))
            @include('layouts.sidebar.right-sidebar')
        @endif -->

</div>
@stop

@section('adminlte_js')
@stack('js')
@yield('js')
@stop