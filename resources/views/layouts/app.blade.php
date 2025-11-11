<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{  asset('template/build/assets/img/apple-icon.png') }}" />
    <link rel="icon" type="image/png" href="{{  asset('template/build/assets/img/favicon.png') }}" />
    <title>@yield('title', 'Makan Bang!!')</title>
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Nucleo Icons -->
    <link href="{{  asset('template/build/assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{  asset('template/build/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Main Styling -->
    <link href="{{  asset('template/build/assets/css/argon-dashboard-tailwind.css') }}" rel="stylesheet" />
    @yield('styles')
    <style>
      /* Force mobile nav text color to match desktop */
      @media (max-width: 1024px) {
        #navigation a { color: #334155 !important; } /* slate-700 */
        #navigation i { color: #334155 !important; }
        /* Prevent fade-out on mobile links */
        #navigation .lg-max\:opacity-0 { opacity: 1 !important; }
        #navigation.open { opacity: 1 !important; visibility: visible !important; }
        #navigation.open a { opacity: 1 !important; }
        #navigation.open * { transition: none !important; }
      }
    </style>
  </head>

  <body class="m-0 font-sans antialiased font-normal bg-green-50 text-start text-base leading-default text-green-900">
    <div class="container sticky top-0 z-sticky">
      <div class="flex flex-wrap -mx-3">
        <div class="w-full max-w-full px-3 flex-0">
          <!-- Navbar -->
          <nav class="absolute top-0 left-0 right-0 z-30 flex flex-wrap items-center px-4 py-2 m-6 mb-0 shadow-sm rounded-lg bg-green-100 lg:flex-nowrap lg:justify-start">
            <div class="flex items-center justify-between w-full p-0 px-6 mx-auto flex-wrap-inherit">
              <a class="py-1.75 text-sm mr-4 ml-4 whitespace-nowrap font-bold text-green-800 lg:ml-0 flex items-center" href="{{ route('home.page') }}" target="_blank">
                <img src="{{ asset('template/build/assets/img/logo-ct-dark.png') }}" class="h-6 w-6 mr-2" alt="logo" />
                Makan Bang!!
              </a>
              <button navbar-trigger class="px-3 py-1 ml-2 leading-none bg-transparent border border-transparent rounded-lg cursor-pointer text-lg lg:hidden" type="button" aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="text-green-700">Menu</span>
              </button>
              <div id="navigation" navbar-menu class="items-center flex-grow transition-all duration-500 lg-max:overflow-hidden ease lg-max:max-h-0 basis-full lg:flex lg:basis-auto text-green-800">
                <div class="items-center flex-grow transition-all duration-500 lg-max:overflow-hidden ease lg-max:max-h-0 basis-full lg:flex lg:basis-auto">
                  <!-- Empty space for left side -->
                </div>
                <ul class="flex flex-col pl-0 mb-0 list-none lg:flex-row">
                  <li>
                    <a class="flex items-center px-4 py-2 mr-2 font-normal text-sm text-green-800 lg:px-2 hover:text-green-600" aria-current="page" href="{{ route('home.page') }}">
                      Home
                    </a>
                  </li>
                  @auth
                  <li>
                    <a class="block px-4 py-2 mr-2 font-normal text-sm text-green-800 lg:px-2 hover:text-green-600" href="{{ route('dashboard.page') }}">
                      Dashboard
                    </a>
                  </li>  
                  @else
                  <li>
                    <a class="block px-4 py-2 mr-2 font-normal text-sm text-green-800 lg:px-2 hover:text-green-600" href="{{ route('login') }}">
                      Sign In
                    </a>
                  </li>
                  @endauth
                </ul>
              </div>
            </div>
          </nav>
        </div>
      </div>
    </div>

    @yield('content')

    <!-- plugin for scrollbar  -->
    <script src="{{  asset('template/build/assets/js/plugins/perfect-scrollbar.min.js') }}" async></script>
    <!-- main script file  -->
    <script src="{{  asset('template/build/assets/js/argon-dashboard-tailwind.js') }}" defer></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var trigger = document.querySelector('[navbar-trigger]');
        var menu = document.getElementById('navigation');
        if (!trigger || !menu) return;
        trigger.addEventListener('click', function () {
          var expanded = trigger.getAttribute('aria-expanded') === 'true';
          trigger.setAttribute('aria-expanded', (!expanded).toString());
          menu.classList.toggle('lg-max:max-h-0');
          menu.classList.toggle('max-h-screen');
          menu.classList.toggle('open');
          // enforce text color on toggle (avoid accidental white text)
          menu.querySelectorAll('a, i').forEach(function(el){
            el.classList.remove('text-white');
            el.style.color = '#334155';
            el.style.opacity = '1';
          });
        });
      });
    </script>
    
    @yield('scripts')
  </body>
</html>
