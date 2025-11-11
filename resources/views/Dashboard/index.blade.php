@extends('layouts.dashboard.app')

@section('title', 'Dashboard - Makan Bang!!')
@section('breadcrumb', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
      <!-- Welcome Section -->
      <div class="w-full px-6 py-6 mx-auto">
        <div class="mb-8">
          <div class="bg-green-700 rounded-lg p-6 text-white">
            <div class="flex items-center justify-between">
              <div>
                <h1 class="text-2xl font-bold mb-2">
                  Selamat Datang, {{ $user->name_user ?? 'User' }}!
                </h1>
                <p class="text-green-100">
                  {{ ucfirst($user->role ?? 'user') }} • {{ now()->format('d F Y') }}
                </p>
              </div>
              <div class="text-right">
                <div class="text-4xl font-bold">{{ now()->format('H:i') }}</div>
                <div class="text-green-100">{{ now()->format('l') }}</div>
              </div>
            </div>
          </div>
        </div>
        <!-- row 1 -->
        <div class="flex flex-wrap -mx-3">
          <!-- card1 -->
          <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Pendapatan Hari Ini</p>
                      <h5 class="mb-2 font-bold dark:text-white">Rp {{ number_format($todayRevenue ?? 0, 0, ',', '.') }}</h5>
                      <p class="mb-0 dark:text-white dark:opacity-60">
                        <span class="text-sm font-bold leading-normal text-emerald-500">{{ $todayTransactionCount ?? 0 }}</span>
                        transaksi hari ini
                      </p>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-blue-500 to-teal-500">
                      <i class="fas fa-money-bill-wave text-lg relative top-3.5 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- card2 -->
          <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Pelanggan Hari Ini</p>
                      <h5 class="mb-2 font-bold dark:text-white">{{ $todayCustomers ?? 0 }}</h5>
                      <p class="mb-0 dark:text-white dark:opacity-60">
                        <span class="text-sm font-bold leading-normal text-emerald-500">{{ $todayOrders ?? 0 }}</span>
                        pesanan hari ini
                      </p>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-red-600 to-orange-600">
                      <i class="fas fa-users text-lg relative top-3.5 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- card3 -->
          <div class="w-full max-w-full px-3 mb-6 sm:w-1/2 sm:flex-none xl:mb-0 xl:w-1/4">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Status Meja</p>
                      <h5 class="mb-2 font-bold dark:text-white">{{ $availableTables ?? 0 }}/{{ ($activeTables ?? 0) + ($availableTables ?? 0) }}</h5>
                      <p class="mb-0 dark:text-white dark:opacity-60">
                        <span class="text-sm font-bold leading-normal text-emerald-500">{{ $availableTables ?? 0 }}</span>
                        meja tersedia
                      </p>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-emerald-500 to-teal-400">
                      <i class="fas fa-table text-lg relative top-3.5 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- card4 -->
          <div class="w-full max-w-full px-3 sm:w-1/2 sm:flex-none xl:w-1/4">
            <div class="relative flex flex-col min-w-0 break-words bg-white shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="flex-auto p-4">
                <div class="flex flex-row -mx-3">
                  <div class="flex-none w-2/3 max-w-full px-3">
                    <div>
                      <p class="mb-0 font-sans text-sm font-semibold leading-normal uppercase dark:text-white dark:opacity-60">Total Dibayar</p>
                      <h5 class="mb-2 font-bold dark:text-white">Rp {{ number_format($todayPaid ?? 0, 0, ',', '.') }}</h5>
                      <p class="mb-0 dark:text-white dark:opacity-60">
                        <span class="text-sm font-bold leading-normal text-emerald-500">Rp {{ number_format(($todayPaid ?? 0) - ($todayRevenue ?? 0), 0, ',', '.') }}</span>
                        kembalian hari ini
                      </p>
                    </div>
                  </div>
                  <div class="px-3 text-right basis-1/3">
                    <div class="inline-block w-12 h-12 text-center rounded-circle bg-gradient-to-tl from-orange-500 to-yellow-500">
                      <i class="fas fa-coins text-lg relative top-3.5 text-white"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- cards row 2 -->
        <div class="flex flex-wrap mt-6 -mx-3">
          <div class="w-full max-w-full px-3 lg:w-full lg:flex-none">
            <div class="border-black/12.5 shadow-xl dark:bg-slate-850 dark:shadow-dark-xl relative flex min-w-0 flex-col break-words rounded-2xl border-0 border-solid bg-white bg-clip-border">
              <div class="p-4 pb-0 rounded-t-4">
          <h6 class="mb-0 dark:text-white">Ringkasan Hari Ini</h6>
              </div>
              <div class="flex-auto p-4">
                <ul class="flex flex-col pl-0 mb-0 rounded-lg">
                  <li class="relative flex justify-between py-2 pr-4 mb-2 border-0 rounded-t-lg rounded-xl text-inherit">
                    <div class="flex items-center">
                      <div class="inline-block w-8 h-8 mr-4 text-center text-black bg-center shadow-sm fill-current stroke-none bg-gradient-to-tl from-emerald-500 to-teal-500 rounded-xl">
                        <i class="text-white fas fa-shopping-cart relative top-0.75 text-xxs"></i>
                      </div>
                      <div class="flex flex-col">
                  <h6 class="mb-1 text-sm leading-normal text-slate-700 dark:text-white">Pesanan Hari Ini</h6>
                  <span class="text-xs leading-tight dark:text-white/80">{{ $todayOrders ?? 0 }} pesanan dibuat, <span class="font-semibold">{{ $todayTransactionCount ?? 0 }} transaksi</span></span>
                      </div>
                    </div>
                  </li>
                  <li class="relative flex justify-between py-2 pr-4 mb-2 border-0 rounded-xl text-inherit">
                    <div class="flex items-center">
                      <div class="inline-block w-8 h-8 mr-4 text-center text-black bg-center shadow-sm fill-current stroke-none bg-gradient-to-tl from-emerald-500 to-teal-400 rounded-xl">
                        <i class="text-white fas fa-table relative top-0.75 text-xxs"></i>
                      </div>
                      <div class="flex flex-col">
                  <h6 class="mb-1 text-sm leading-normal text-slate-700 dark:text-white">Status Meja</h6>
                  <span class="text-xs leading-tight dark:text-white/80">{{ $activeTables ?? 0 }} terisi, <span class="font-semibold">{{ $availableTables ?? 0 }} tersedia</span></span>
                      </div>
                    </div>
                  </li>
                  <li class="relative flex justify-between py-2 pr-4 mb-2 border-0 rounded-b-lg rounded-xl text-inherit">
                    <div class="flex items-center">
                      <div class="inline-block w-8 h-8 mr-4 text-center text-black bg-center shadow-sm fill-current stroke-none bg-gradient-to-tl from-orange-500 to-yellow-500 rounded-xl">
                        <i class="text-white fas fa-money-bill-wave relative top-0.75 text-xxs"></i>
                      </div>
                      <div class="flex flex-col">
                  <h6 class="mb-1 text-sm leading-normal text-slate-700 dark:text-white">Pendapatan</h6>
                  <span class="text-xs leading-tight dark:text-white/80"><span class="font-semibold">Rp {{ number_format($todayRevenue ?? 0, 0, ',', '.') }}</span> hari ini</span>
                      </div>
                    </div>
                  </li>
                </ul>
            </div>
          </div>
        </div>

        
      </div>
      <!-- end cards -->
@endsection

@section('scripts')
@endsection
