@extends('layouts.dashboard.app')

@section('title', 'Transaksi Management - Makan Bang!!')
@section('breadcrumb', 'Transaksi')
@section('page-title', 'Transaksi Management')

@section('styles')
<style>
  .text-slate-700 { color: #334155 !important; }
  .text-slate-500 { color: #64748b !important; }
  .text-slate-400 { color: #94a3b8 !important; }
  .dark .text-white { color: #ffffff !important; }
  .dark .text-slate-400 { color: #94a3b8 !important; }
  
  /* Ensure interactive affordance on buttons/links */
  .btn-primary,
  .btn-secondary,
  .btn-success,
  button {
    cursor: pointer;
  }
  .btn-primary:focus-visible,
  .btn-secondary:focus-visible,
  .btn-success:focus-visible,
  button:focus-visible {
    outline: 3px solid #93c5fd; /* light blue ring */
    outline-offset: 2px;
  }
  
  .btn-primary {
    background: #166534;
    border: none;
    color: white;
    transition: all 0.3s ease;
  }
  
  .btn-primary:hover {
    background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(34, 197, 94, 0.3);
  }
  
  .btn-secondary {
    background: #166534;
    border: 2px solid #e2e8f0;
    color: white;
    transition: all 0.3s ease;
  }
  
  .btn-secondary:hover {
    background: #e2e8f0;
    border-color: #cbd5e1;
    transform: translateY(-1px);
  }
  
  .btn-success {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
    border: none;
    color: white;
    transition: all 0.3s ease;
  }
  
  .btn-success:hover {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(74, 222, 128, 0.3);
  }
  
  .card-hover {
    transition: all 0.3s ease;
  }
  
  .card-hover:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
  }
  
  .table-card {
    border-left: 4px solid #22c55e;
  }
  
  .order-item {
    border-left: 3px solid #22c55e;
    background: linear-gradient(135deg, #ecfdf5 0%, #dcfce7 100%);
  }
  
  .dark .order-item {
    background: linear-gradient(135deg, #052e1c 0%, #064e3b 100%);
  }
  
  /* SweetAlert2 Custom Styles */
  .swal2-popup-custom {
    border-radius: 20px !important;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15) !important;
    border: 1px solid #e2e8f0 !important;
  }
  
  .swal2-confirm-custom {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%) !important;
    border: none !important;
    border-radius: 12px !important;
    padding: 12px 24px !important;
    font-weight: 600 !important;
    transition: all 0.3s ease !important;
  }
  
  .swal2-confirm-custom:hover {
    background: linear-gradient(135deg, #16a34a 0%, #15803d 100%) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 25px rgba(74, 222, 128, 0.3) !important;
  }
  
  .swal2-cancel-custom {
    background: #ecfdf5 !important;
    border: 2px solid #bbf7d0 !important;
    color: #065f46 !important;
    border-radius: 12px !important;
    padding: 12px 24px !important;
    font-weight: 600 !important;
    transition: all 0.3s ease !important;
  }
  
  .swal2-cancel-custom:hover {
    background: #d1fae5 !important;
    border-color: #86efac !important;
    transform: translateY(-1px) !important;
  }
  
  .swal2-title-custom {
    margin-bottom: 0 !important;
  }
</style>
@endsection

@section('content')
<div class="w-full px-6 py-6 mx-auto">
  <!-- Header Section -->
  <div class="mb-8">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
      <div>
        <h1 class="text-3xl font-bold text-slate-800 dark:text-white mb-2">Transaksi Management</h1>
        <p class="text-slate-800 dark:text-white text-lg">Kelola pembayaran pesanan restoran</p>
      </div>
      <div class="flex flex-col sm:flex-row gap-3">
        <a href="{{ route('transaction.list') }}" class="btn-secondary inline-flex items-center justify-center px-6 py-3 rounded-xl font-semibold text-sm shadow-lg">
          <i class="fas fa-list mr-2"></i>
          Lihat Semua Transaksi
        </a>
      </div>
    </div>
  </div>

  <!-- Success/Error Messages -->
  @if (session('success'))
    <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-400 rounded-lg shadow-sm">
      <div class="flex items-center">
        <i class="fas fa-check-circle text-green-500 mr-3 text-lg"></i>
        <div class="flex-1">
          <p class="text-green-800 font-medium">{{ session('success') }}</p>
        </div>
        <button type="button" onclick="this.parentElement.parentElement.style.display='none'" class="text-green-600 hover:text-green-800 text-xl font-bold cursor-pointer ml-4">&times;</button>
      </div>
    </div>
    
  @endif

  @if (session('failed'))
    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-400 rounded-lg shadow-sm">
      <div class="flex items-center">
        <i class="fas fa-exclamation-circle text-red-500 mr-3 text-lg"></i>
        <div class="flex-1">
          <p class="text-red-800 font-medium">{{ session('failed') }}</p>
        </div>
        <button type="button" onclick="this.parentElement.parentElement.style.display='none'" class="text-red-600 hover:text-red-800 text-xl font-bold cursor-pointer ml-4">&times;</button>
      </div>
    </div>
  @endif

  <!-- Unpaid Orders by Table -->
  @if($pesanans->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
      @foreach($pesanans as $mejaId => $tableOrders)
        @php
          $meja = $tableOrders->first()->meja;
          $total = $tableOrders->sum(function($order) {
            return $order->menu->harga * $order->jumlah;
          });
        @endphp
        
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden card-hover table-card" data-meja-id="{{ $mejaId }}">
          <!-- Table Header -->
          <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-lg flex items-center justify-center mr-4">
                  <i class="fas fa-table text-lg"></i>
                </div>
                <div>
                  <h3 class="text-lg font-semibold text-slate-800 dark:text-white">Meja {{ $meja->nomer_meja }}</h3>
                  <p class="text-sm text-slate-600 dark:text-slate-400">{{ $meja->kursi }} kursi</p>
                </div>
              </div>
              <div class="text-right">
                <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                  Rp {{ number_format($total, 0, ',', '.') }}
                </div>
                <div class="text-sm text-slate-500 dark:text-slate-400">{{ $tableOrders->count() }} item</div>
              </div>
            </div>
          </div>
          
          <!-- Orders List -->
          <div class="p-6">
            <div class="space-y-3 mb-6">
              @foreach($tableOrders as $order)
                <div class="order-item p-4 rounded-lg mt-2">
                  <div class="flex items-center justify-between">
                    <div class="flex-1">
                      <h4 class="font-semibold text-slate-800 dark:text-white">{{ $order->menu->name_menu }}</h4>
                      <p class="text-sm text-slate-600 dark:text-slate-400">
                        {{ $order->jumlah }} × Rp {{ number_format($order->menu->harga, 0, ',', '.') }}
                      </p>
                      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Pelanggan: {{ $order->pelanggan->name_pelanggan }}
                      </p>
                    </div>
                    <div class="text-right">
                      <div class="font-bold text-slate-800 dark:text-white">
                        Rp {{ number_format($order->menu->harga * $order->jumlah, 0, ',', '.') }}
                      </div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
            
            <!-- Action Buttons -->
            <div class="flex space-x-3">
              <button onclick="processPaymentByCustomer({{ $mejaId }})" 
                      class="btn-success flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg text-sm font-medium">
                <i class="fas fa-credit-card mr-2"></i>
                Proses Pembayaran
              </button>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <!-- Empty State -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden card-hover">
      <div class="px-6 py-12 text-center">
        <div class="w-20 h-20 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-receipt text-3xl text-slate-400 dark:text-slate-500"></i>
        </div>
        <h3 class="text-lg font-semibold text-slate-800 dark:text-white mb-2">Tidak Ada Pesanan Tertunda</h3>
        <p class="text-slate-600 dark:text-slate-400 mb-6">Semua pesanan sudah dibayar atau belum ada pesanan</p>
        <a href="{{ route('transaction.list') }}" class="btn-primary inline-flex items-center px-6 py-3 rounded-xl font-semibold text-sm shadow-lg">
          <i class="fas fa-list mr-2"></i>
          Lihat Riwayat Transaksi
        </a>
      </div>
    </div>
  @endif
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function processPayment(mejaId, total) {
  // Get order details for this table
  const tableCard = document.querySelector(`[data-meja-id="${mejaId}"]`);
  let orderDetails = '';
  let customerName = '';
  let tableNumber = '';
  
  if (tableCard) {
    // Get table number
    const tableTitle = tableCard.querySelector('h3');
    if (tableTitle) {
      tableNumber = tableTitle.textContent; // "Meja 1"
    }
    
    const orderItems = tableCard.querySelectorAll('.order-item');
    orderItems.forEach((item, index) => {
      const menuName = item.querySelector('h4').textContent;
      const quantity = item.querySelector('p').textContent.split('x')[0].trim();
      const price = item.querySelector('p').textContent.split('×')[1].trim();
      const subtotal = item.querySelector('.text-right .font-bold').textContent;
      const customerInfo = item.querySelector('.text-xs');
      
      // Get customer name from first order item
      if (index === 0 && customerInfo) {
        customerName = customerInfo.textContent.replace('Pelanggan: ', '');
      }
      
      orderDetails += `
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #f1f5f9;">
          <div>
            <div style="font-weight: 600; color: #1e293b;">${menuName}</div>
            <div style="font-size: 12px; color: #64748b;">${quantity} × ${price}</div>
          </div>
          <div style="font-weight: 600; color: #059669;">${subtotal}</div>
        </div>
      `;
    });
  }

  Swal.fire({
    title: `<div style="color: #1e293b; font-size: 24px; font-weight: 600;">Pembayaran ${tableNumber}</div>`,
    html: `
      <!-- Customer & Table Info -->
      <div style="background: #f8fafc; border-radius: 12px; padding: 15px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
          <div style="display: flex; align-items: center; gap: 15px;">
            <div style="display: flex; align-items: center; gap: 8px;">
              <div style="width: 8px; height: 8px; background: #10b981; border-radius: 50%;"></div>
              <span style="font-weight: 600; color: #374151;">${tableNumber}</span>
            </div>
            <div style="width: 1px; height: 20px; background: #d1d5db;"></div>
            <div style="display: flex; align-items: center; gap: 8px;">
              <i class="fas fa-user" style="color: #6b7280; font-size: 14px;"></i>
              <span style="font-weight: 600; color: #374151;">${customerName}</span>
            </div>
          </div>
          <div style="text-align: right;">
            <div style="font-size: 20px; font-weight: bold; color: #059669;">Rp ${total.toLocaleString('id-ID')}</div>
            <div style="font-size: 12px; color: #6b7280;">Total Pembayaran</div>
          </div>
        </div>
      </div>
      
      <div style="display: flex; gap: 30px; margin-top: 20px;">
        <!-- Order Details Section -->
        <div style="flex: 1;">
          <h3 style="color: #374151; font-size: 16px; font-weight: 600; margin-bottom: 15px;">Detail Pesanan</h3>
          <div style="max-height: 200px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px;">
            ${orderDetails}
          </div>
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-top: 2px solid #e2e8f0; margin-top: 10px;">
            <span style="font-size: 18px; font-weight: 600; color: #1e293b;">Total:</span>
            <span style="font-size: 20px; font-weight: bold; color: #059669;">Rp ${total.toLocaleString('id-ID')}</span>
          </div>
        </div>
        
        <!-- Payment Form Section -->
        <div style="flex: 1;">
          <h3 style="color: #374151; font-size: 16px; font-weight: 600; margin-bottom: 15px;">Pembayaran</h3>
          <form id="paymentForm" style="display: flex; flex-direction: column; gap: 20px;">
            <input type="hidden" id="meja_id" name="id_meja" value="${mejaId}">
            <div>
              <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Jumlah Pembayaran</label>
              <input type="number" id="bayar" name="bayar" value="${total}"
                     style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff;" 
                     onfocus="this.style.borderColor='#10b981'; this.style.boxShadow='0 0 0 3px rgba(16, 185, 129, 0.15)'"
                     onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                     required>
            </div>
          </form>
        </div>
      </div>
    `,
    showCancelButton: true,
    confirmButtonText: '<span style="font-weight: 600;">Proses Pembayaran</span>',
    cancelButtonText: '<span style="font-weight: 600;">Batal</span>',
    confirmButtonColor: '#4ade80',
    cancelButtonColor: '#ef4444',
    width: '800px',
    padding: '30px',
    customClass: {
      popup: 'swal2-popup-custom',
      confirmButton: 'swal2-confirm-custom',
      cancelButton: 'swal2-cancel-custom',
      title: 'swal2-title-custom'
    },
    buttonsStyling: false,
    didOpen: () => {
      // Initialize form with current data
      setTimeout(() => {
        const bayarInput = document.getElementById('bayar');
        if (bayarInput) {
          bayarInput.value = total;
        }
      }, 100);
    },
    preConfirm: () => {
      const bayarInput = document.getElementById('bayar');
      const mejaIdInput = document.getElementById('meja_id');
      
      if (!bayarInput || !mejaIdInput) {
        Swal.showValidationMessage('Form tidak ditemukan');
        return false;
      }
      
      const bayar = parseFloat(bayarInput.value);
      const mejaId = parseInt(mejaIdInput.value);
      
      if (!bayar || bayar < total) {
        Swal.showValidationMessage(`Jumlah pembayaran tidak mencukupi. Minimal: Rp ${total.toLocaleString('id-ID')}`);
        return false;
      }
      
      // Show loading state
      Swal.showLoading();
      
      // Create and submit form
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = '{{ route("transaction.store") }}';
      
      // Add CSRF token
      const csrfToken = document.createElement('input');
      csrfToken.type = 'hidden';
      csrfToken.name = '_token';
      csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      form.appendChild(csrfToken);
      
      // Add form data
      const mejaInput = document.createElement('input');
      mejaInput.type = 'hidden';
      mejaInput.name = 'id_meja';
      mejaInput.value = mejaId;
      form.appendChild(mejaInput);
      
      const bayarInputHidden = document.createElement('input');
      bayarInputHidden.type = 'hidden';
      bayarInputHidden.name = 'bayar';
      bayarInputHidden.value = bayar;
      form.appendChild(bayarInputHidden);
      
      // Submit form
      document.body.appendChild(form);
      form.submit();
      
      // Close SweetAlert and redirect to refresh page after download
      Swal.close();
      setTimeout(() => {
        window.location.href = '{{ route("transaction.index") }}';
      }, 2000);
      
      return false; // Prevent SweetAlert from closing
    }
  });
}

function processPaymentByCustomer(mejaId) {
  // Get all orders for this table, grouped by customer
  const tableCard = document.querySelector(`[data-meja-id="${mejaId}"]`);
  const orderItems = tableCard ? tableCard.querySelectorAll('.order-item') : [];
  
  // Group orders by customer
  const customersMap = {};
  orderItems.forEach((item) => {
    const customerInfo = item.querySelector('.text-xs');
    const customerName = customerInfo ? customerInfo.textContent.replace('Pelanggan: ', '').trim() : 'Unknown';
    
    const menuName = item.querySelector('h4').textContent;
    const priceText = item.querySelector('p').textContent;
    const quantity = parseInt(priceText.split('×')[0].trim());
    const price = priceText.split('×')[1].trim();
    const subtotal = item.querySelector('.text-right .font-bold').textContent;
    
    if (!customersMap[customerName]) {
      customersMap[customerName] = [];
    }
    
    customersMap[customerName].push({
      menuName,
      quantity,
      price,
      subtotal,
      total: parseInt(subtotal.replace(/[^\d]/g, ''))
    });
  });
  
  // Create customer selection
  let customerOptions = '';
  let totalByCustomer = {};
  for (let customer in customersMap) {
    const total = customersMap[customer].reduce((sum, item) => sum + item.total, 0);
    totalByCustomer[customer] = total;
    customerOptions += `
      <div style="padding: 12px; border: 2px solid #e5e7eb; border-radius: 8px; margin-bottom: 10px; cursor: pointer;" 
           class="customer-option" data-customer="${customer}" onclick="selectCustomerPay('${customer}', ${total})">
        <div style="display: flex; justify-content: space-between; align-items: center;">
          <span style="font-weight: 600; color: #374151;">${customer}</span>
          <span style="font-weight: 600; color: #059669;">Rp ${total.toLocaleString('id-ID')}</span>
        </div>
      </div>
    `;
  }
  
  Swal.fire({
    title: '<div style="color: #1e293b; font-size: 24px; font-weight: 600;">Pilih Pelanggan</div>',
    html: `
      <div style="max-height: 300px; overflow-y: auto;">
        ${customerOptions}
      </div>
      <input type="hidden" id="selected_customer_name">
      <input type="hidden" id="selected_meja_id" value="${mejaId}">
    `,
    showCancelButton: true,
    confirmButtonText: '<span style="font-weight: 600;">Bayar Sekarang</span>',
    cancelButtonText: '<span style="font-weight: 600;">Batal</span>',
    customClass: {
      popup: 'swal2-popup-custom',
      confirmButton: 'swal2-confirm-custom',
      cancelButton: 'swal2-cancel-custom',
    },
    buttonsStyling: false,
    width: '500px',
    preConfirm: () => {
      const customerName = document.getElementById('selected_customer_name').value;
      if (!customerName) {
        Swal.showValidationMessage('Silakan pilih pelanggan');
        return false;
      }
      // Get selected customer's orders
      const selectedOrders = customersMap[customerName];
      const total = totalByCustomer[customerName];
      
      // Show payment modal with customer details
      showCustomerPaymentModal(customerName, selectedOrders, total, mejaId);
      
      return false;
    }
  });
}

function selectCustomerPay(customerName, total) {
  document.getElementById('selected_customer_name').value = customerName;
  document.querySelectorAll('.customer-option').forEach(el => {
    if (el.dataset.customer === customerName) {
      el.style.borderColor = '#22c55e';
      el.style.backgroundColor = '#ecfdf5';
    } else {
      el.style.borderColor = '#e5e7eb';
      el.style.backgroundColor = '';
    }
  });
}

function showCustomerPaymentModal(customerName, orders, total, mejaId) {
  let orderDetails = '';
  orders.forEach(item => {
    orderDetails += `
      <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #f1f5f9;">
        <div>
          <div style="font-weight: 600; color: #1e293b;">${item.menuName}</div>
          <div style="font-size: 12px; color: #64748b;">${item.quantity} × ${item.price}</div>
        </div>
        <div style="font-weight: 600; color: #059669;">${item.subtotal}</div>
      </div>
    `;
  });
  
  Swal.fire({
    title: `<div style="color: #1e293b; font-size: 24px; font-weight: 600;">Pembayaran ${customerName}</div>`,
    html: `
      <div style="background: #f8fafc; border-radius: 12px; padding: 15px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
          <div style="display: flex; align-items: center; gap: 15px;">
            <i class="fas fa-user" style="color: #6b7280; font-size: 14px;"></i>
            <span style="font-weight: 600; color: #374151;">${customerName}</span>
          </div>
          <div style="text-align: right;">
            <div style="font-size: 20px; font-weight: bold; color: #059669;">Rp ${total.toLocaleString('id-ID')}</div>
            <div style="font-size: 12px; color: #6b7280;">Total Pembayaran</div>
          </div>
        </div>
      </div>
      
      <div style="max-height: 200px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px; margin-bottom: 20px;">
        ${orderDetails}
      </div>
      
      <div>
        <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Jumlah Pembayaran</label>
        <input type="number" id="bayar" name="bayar" value="${total}"
               style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff;" 
               onfocus="this.style.borderColor='#22c55e'; this.style.boxShadow='0 0 0 3px rgba(34, 197, 94, 0.1)'"
               onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
               required>
        <input type="hidden" id="meja_id" value="${mejaId}">
        <input type="hidden" id="pelanggan_name" value="${customerName}">
      </div>
    `,
    showCancelButton: true,
    confirmButtonText: '<span style="font-weight: 600;">Proses Pembayaran</span>',
    cancelButtonText: '<span style="font-weight: 600;">Batal</span>',
    confirmButtonColor: '#4ade80',
    cancelButtonColor: '#ef4444',
    width: '600px',
    customClass: {
      popup: 'swal2-popup-custom',
      confirmButton: 'swal2-confirm-custom',
      cancelButton: 'swal2-cancel-custom',
    },
    buttonsStyling: false,
    preConfirm: () => {
      const bayar = parseFloat(document.getElementById('bayar').value);
      const mejaId = parseInt(document.getElementById('meja_id').value);
      const customerName = document.getElementById('pelanggan_name').value;
      
      if (!bayar || bayar < total) {
        Swal.showValidationMessage(`Jumlah pembayaran tidak mencukupi. Minimal: Rp ${total.toLocaleString('id-ID')}`);
        return false;
      }
      
      Swal.showLoading();
      
      // Create form
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = '{{ route("transaction.store") }}';
      
      const csrfToken = document.createElement('input');
      csrfToken.type = 'hidden';
      csrfToken.name = '_token';
      csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      form.appendChild(csrfToken);
      
      const mejaInput = document.createElement('input');
      mejaInput.type = 'hidden';
      mejaInput.name = 'id_meja';
      mejaInput.value = mejaId;
      form.appendChild(mejaInput);
      
      const bayarInput = document.createElement('input');
      bayarInput.type = 'hidden';
      bayarInput.name = 'bayar';
      bayarInput.value = bayar;
      form.appendChild(bayarInput);
      
      const pelangganInput = document.createElement('input');
      pelangganInput.type = 'hidden';
      pelangganInput.name = 'pelanggan_name';
      pelangganInput.value = customerName;
      form.appendChild(pelangganInput);
      
      document.body.appendChild(form);
      form.submit();
      
      Swal.close();
      setTimeout(() => {
        window.location.href = '{{ route("transaction.index") }}';
      }, 2000);
      
      return false;
    }
  });
}
</script>
@endsection

