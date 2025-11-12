
<!DOCTYPE html>
<html >
    <head>
        <title>SenseFox - @yield('title')</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta charset="utf-8" />
        <meta http-equiv="x-ua-compatible" content="ie=edge" />

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">
        {{-- header stylesheets --}}
        @include('layouts.partials.head')
        @yield('style')
    </head>
    <body>

    <div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">
            {{-- header-content --}}
            @include('layouts.partials.header')
            <div class="pcoded-main-container">
                <div class="pcoded-wrapper">
                    @include('layouts.partials.sidebar')
                    {{-- main-content --}}
                    <div class="pcoded-content">
                        <div class="pcoded-inner-content">
                            <div class="main-body">
                                <div class="page-wrapper">
                                    @yield('content')
                                </div>
                            {{-- <div id="styleSelector">
                            </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            {{-- footer --}}
            {{-- @include('layouts.partials.footer') --}}
        </div>
    </div>


        {{-- footer-links --}}
        @include('layouts.partials.footer-links')
        {{-- scripts --}}
        @yield('scripts')

    </body>
</html>
