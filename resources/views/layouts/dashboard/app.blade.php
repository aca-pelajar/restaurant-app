<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('template/build/assets/img/apple-icon.png') }}" />
    <link rel="icon" type="image/png" href="{{ asset('template/build/assets/img/favicon.png') }}" />
    <title>@yield('title', 'Dashboard - Makan Bang!!')</title>
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Nucleo Icons -->
    <link href="{{ asset('template/build/assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('template/build/assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <!-- Popper -->
    <script src="https://unpkg.com/@popperjs/core@2"></script>
    <!-- Main Styling -->
    <link href="{{ asset('template/build/assets/css/argon-dashboard-tailwind.css') }}" rel="stylesheet" />
    <style>
      /* Sidebar interactive affordance */
      #sidenav-main a { cursor: pointer; transition: background-color 0.2s ease, color 0.2s ease, transform 0.15s ease, box-shadow 0.15s ease; border-radius: 0.5rem; }
      #sidenav-main a:focus-visible { outline: 3px solid #86efac; outline-offset: 2px; }
      #sidenav-main ul li a:hover { background-color: #bbf7d0 !important; color: #065f46 !important; transform: translateX(2px); box-shadow: inset 4px 0 0 0 #22c55e; }
      [sidenav-trigger], [sidenav-close] { cursor: pointer; }
    </style>
    @yield('styles')
  </head>

  <body class="m-0 font-sans text-base antialiased font-normal bg-green-50 text-green-900">
    <!-- sidenav  -->
    <aside id="sidenav-main" class="fixed inset-y-0 flex-wrap items-center justify-between block w-full p-0 my-4 overflow-y-auto antialiased transition-transform duration-200 -translate-x-full bg-green-100 border-0 shadow-lg max-w-64 z-990 xl:ml-6 xl:left-0 xl:translate-x-0" aria-expanded="false">
      <div class="h-19">
        <i class="absolute top-0 right-0 p-4 opacity-50 cursor-pointer fas fa-times dark:text-white text-slate-400 xl:hidden" sidenav-close></i>
        <a class="block px-6 py-4 m-0 text-sm whitespace-nowrap text-green-800" href="{{ route('home.page') }}">
          <img src="{{ asset('template/build/assets/img/logo-ct-dark.png') }}" class="inline h-8 w-8" alt="main_logo" />
          <span class="ml-2 font-semibold">Makan Bang!!</span>
        </a>
      </div>

      <hr class="h-px mt-0 bg-green-300" />

      <div class="items-center block w-auto max-h-screen overflow-auto h-sidenav grow basis-full">
        <ul class="flex flex-col pl-0 mb-0">
          <li class="mt-0.5 w-full">
            <a class="{{ request()->routeIs('dashboard.page') ? 'bg-green-200 text-green-800 px-4 py-3 mx-2 rounded-lg flex items-center' : 'text-green-700 px-4 py-3 mx-2 flex items-center hover:bg-green-200' }}" href="{{ route('dashboard.page') }}">
              <span>Dashboard</span>
            </a>
          </li>
          @if(Auth::user()->role == 'admin')
          <li class="mt-0.5 w-full">
            <a class="{{ request()->routeIs('meja.*') ? 'bg-green-200 text-green-800 px-4 py-3 mx-2 rounded-lg flex items-center' : 'text-green-700 px-4 py-3 mx-2 flex items-center hover:bg-green-200' }}" href="{{ route('meja.index') }}">
              <span>Meja</span>
            </a>
          </li>
          @endif


          @if (Auth::user()->role == 'admin' || Auth::user()->role == 'waiter')
          <li class="mt-0.5 w-full">
              <a class="{{ request()->routeIs('menu.*') ? 'bg-green-200 text-green-800 px-4 py-3 mx-2 rounded-lg flex items-center' : 'text-green-700 px-4 py-3 mx-2 flex items-center hover:bg-green-200' }}" href="{{ route('menu.index') }}">
                  <span>Menu</span>
                </a>
            </li>
            @endif

            @if (Auth::user()->role == 'waiter')
            <li class="mt-0.5 w-full">
                <a class="{{ request()->routeIs('order.index') ? 'bg-green-200 text-green-800 px-4 py-3 mx-2 rounded-lg flex items-center' : 'text-green-700 px-4 py-3 mx-2 flex items-center hover:bg-green-200' }}" href="{{ route('order.index') }}">
                    <span>Order</span>
                </a>
            </li>

            <li class="mt-0.5 w-full">
                <a class="{{ request()->routeIs('order.list') ? 'bg-green-200 text-green-800 px-4 py-3 mx-2 rounded-lg flex items-center' : 'text-green-700 px-4 py-3 mx-2 flex items-center hover:bg-green-200' }}" href="{{ route('order.list') }}">
                    <span>Order List</span>
                </a>
            </li>

            <li class="mt-0.5 w-full">
                <a class="{{ request()->routeIs('pelanggan.*') ? 'bg-green-200 text-green-800 px-4 py-3 mx-2 rounded-lg flex items-center' : 'text-green-700 px-4 py-3 mx-2 flex items-center hover:bg-green-200' }}" href="{{ route('pelanggan.index') }}">
                    <span>Pelanggan</span>
                </a>
            </li>
            @endif

            @if (Auth::user()->role == 'kasir')
            <li class="mt-0.5 w-full">
                <a class="{{ request()->routeIs('transaction.*') ? 'bg-green-200 text-green-800 px-4 py-3 mx-2 rounded-lg flex items-center' : 'text-green-700 px-4 py-3 mx-2 flex items-center hover:bg-green-200' }}" href="{{ route('transaction.index') }}">
                    <span>Transaksi</span>
                </a>
            </li>
            @endif

            @if (!(Auth::user()->role == 'admin'))
            <li class="mt-0.5 w-full">
              <a class="{{ request()->routeIs('report.*') ? 'bg-green-200 text-green-800 px-4 py-3 mx-2 rounded-lg flex items-center' : 'text-green-700 px-4 py-3 mx-2 flex items-center hover:bg-green-200' }}" href="{{ route('report.index') }}">
                  <span>Report</span>
              </a>
            </li>
            @endif
    </aside>

    <!-- end sidenav -->

    <main class="relative h-full max-h-screen xl:ml-68">
      <!-- Navbar -->
      <nav class="relative flex flex-wrap items-center justify-between px-0 py-4 mx-6 bg-green-100 shadow-sm rounded-lg lg:flex-nowrap lg:justify-start">
        <div class="flex items-center justify-between w-full px-4 py-1 mx-auto flex-wrap-inherit">
          <nav aria-label="breadcrumb">
            <!-- breadcrumb -->
            <ol class="flex flex-wrap pt-1 mr-12 bg-transparent rounded-lg sm:mr-16">
              <li class="text-sm leading-normal">
                <a class="text-green-700" href="{{ route('home.page') }}">Pages</a>
              </li>
              <li class="text-sm pl-2 capitalize leading-normal text-green-800 before:float-left before:pr-2 before:text-green-700 before:content-['/']" aria-current="page">
                @yield('breadcrumb', 'Dashboard')
              </li>
            </ol>
            <h6 class="mb-0 font-bold text-green-900 capitalize">@yield('page-title', 'Dashboard')</h6>
          </nav>

          <div class="flex items-center mt-2 grow sm:mt-0 sm:mr-6 md:mr-0 lg:flex lg:basis-auto">
            <ul class="flex flex-row justify-end pl-0 mb-0 list-none w-full">
              <li class="flex items-center">
                <form method="POST" action="{{ route('logout') }}" class="inline-block m-0">
                  @csrf
                  <button type="submit" class="block px-3 py-2 text-sm font-semibold text-green-700 hover:text-green-900 hover:bg-green-200 rounded-lg">
                    <span class="hidden sm:inline">Logout</span>
                  </button>
                </form>
              </li>
              <li class="flex items-center pl-4 xl:hidden">
                <a href="javascript:;" class="block p-2 text-sm text-green-700 hover:text-green-900" sidenav-trigger>
                  <span class="text-base">Menu</span>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </nav>

      <!-- end Navbar -->

      @yield('content')

    </main>

    <!-- plugin for charts  -->
    <script src="{{ asset('template/build/assets/js/plugins/chartjs.min.js') }}" async></script>
    <!-- plugin for scrollbar  -->
    <script src="{{ asset('template/build/assets/js/plugins/perfect-scrollbar.min.js') }}" async></script>
    <!-- main script file  -->
    <script src="{{ asset('template/build/assets/js/argon-dashboard-tailwind.js') }}" defer></script>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var trigger = document.querySelector('[sidenav-trigger]');
        var closeBtn = document.querySelector('[sidenav-close]');
        var sidenav = document.getElementById('sidenav-main');
        if (!sidenav || !trigger) return;

        function openSidenav() {
          sidenav.classList.remove('-translate-x-full');
          sidenav.classList.add('translate-x-0');
          sidenav.setAttribute('aria-expanded', 'true');
        }

        function closeSidenav() {
          sidenav.classList.add('-translate-x-full');
          sidenav.classList.remove('translate-x-0');
          sidenav.setAttribute('aria-expanded', 'false');
        }

        trigger.addEventListener('click', function () {
          var expanded = sidenav.getAttribute('aria-expanded') === 'true';
          if (expanded) {
            closeSidenav();
          } else {
            openSidenav();
          }
        });

        if (closeBtn) {
          closeBtn.addEventListener('click', function () {
            closeSidenav();
          });
        }
      });
    </script>

    @yield('scripts')
  </body>
</html>
