@extends('layouts.dashboard.app')

@section('title', 'Manajemen Meja - Makan Bang!!')
@section('breadcrumb', 'Meja')
@section('page-title', 'Manajemen Meja')

@section('styles')
<style>
  .text-slate-700 { color: #334155 !important; }
  .text-slate-500 { color: #64748b !important; }
  .text-slate-400 { color: #94a3b8 !important; }
  .dark .text-white { color: #ffffff !important; }
  .dark .text-slate-400 { color: #94a3b8 !important; }
  
  .btn-primary {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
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
    background: #f8fafc;
    border: 2px solid #e2e8f0;
    color: #475569;
    transition: all 0.3s ease;
  }
  
  .btn-secondary:hover {
    background: #e2e8f0;
    border-color: #cbd5e1;
    transform: translateY(-1px);
  }
  
  .btn-danger {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
    border: none;
    color: white;
    transition: all 0.3s ease;
  }
  
  .btn-danger:hover {
    background: linear-gradient(135deg, #ff5252 0%, #e53e3e 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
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
  
  .status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  
  .status-tersedia {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
    color: white;
  }
  
  .status-tidak-tersedia {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
    color: white;
  }
  
  .table-visual {
    position: relative;
    width: 120px;
    height: 120px;
    margin: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
  }
  
  .table-visual:hover {
    transform: scale(1.1);
  }
  
  .table-visual.selected {
    transform: scale(1.15);
    box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
  }
  
  .table-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: white;
    font-size: 14px;
    border: 3px solid white;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  }
  
  .table-tersedia {
    background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
  }
  
  .table-diisi {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    animation: pulse 2s infinite;
  }
  
  .table-tidak-tersedia {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
  }
  
  .action-btn.disabled {
    background: #9ca3af;
    cursor: not-allowed;
    opacity: 0.6;
  }
  
  .action-btn.disabled:hover {
    background: #9ca3af;
    transform: none;
  }
  
  .chair {
    position: absolute;
    width: 20px;
    height: 20px;
    background: #22c55e;
    border-radius: 50%;
    border: 2px solid white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  }
  
  .chair-top { top: 0; left: 50%; transform: translateX(-50%); }
  .chair-right { top: 50%; right: 0; transform: translateY(-50%); }
  .chair-bottom { bottom: 0; left: 50%; transform: translateX(-50%); }
  .chair-left { top: 50%; left: 0; transform: translateY(-50%); }
  .chair-top-left { top: 10px; left: 10px; }
  .chair-top-right { top: 10px; right: 10px; }
  .chair-bottom-left { bottom: 10px; left: 10px; }
  .chair-bottom-right { bottom: 10px; right: 10px; }
  
  .action-buttons {
    position: absolute;
    top: -10px;
    right: -10px;
    display: none;
    flex-direction: column;
    gap: 5px;
  }
  
  .table-visual.selected .action-buttons {
    display: flex;
  }
  
  .action-btn {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    border: none;
    color: white;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  }
  
  .action-btn:hover {
    transform: scale(1.1);
  }
  
  .action-btn.view { background: #10b981; }
  .action-btn.edit { background: #22c55e; }
  .action-btn.delete { background: #ef4444; }
  
  .tables-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 20px;
    padding: 20px;
    justify-items: center;
  }
  
  .empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 40px;
  }
  
  /* SweetAlert2 Custom Styles */
  .swal2-popup-custom {
    border-radius: 20px !important;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
    backdrop-filter: blur(10px) !important;
  }
  
  .swal2-confirm-custom {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    border: none !important;
    border-radius: 12px !important;
    padding: 12px 24px !important;
    font-weight: 600 !important;
    font-size: 14px !important;
    color: white !important;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4) !important;
    transition: all 0.3s ease !important;
  }
  
  .swal2-confirm-custom:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 16px rgba(102, 126, 234, 0.5) !important;
  }
  
  .swal2-cancel-custom {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
    border: none !important;
    border-radius: 12px !important;
    padding: 12px 24px !important;
    font-weight: 600 !important;
    font-size: 14px !important;
    color: white !important;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4) !important;
    transition: all 0.3s ease !important;
  }
  
  .swal2-cancel-custom:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 16px rgba(239, 68, 68, 0.5) !important;
  }
  
  .swal2-title-custom {
    margin-bottom: 0 !important;
  }
  
  /* SweetAlert2 Button Container */
  .swal2-actions {
    margin-top: 30px !important;
    gap: 12px !important;
  }
  
  /* SweetAlert2 Input Focus */
  .swal2-input:focus {
    border-color: #667eea !important;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
  }
</style>
@endsection

@section('content')
<div class="w-full px-6 py-6 mx-auto">
  <!-- Header Section -->
  <div class="mb-8">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
      <div>
        <h1 class="text-3xl font-bold text-slate-800 dark:text-white mb-2">Manajemen Meja</h1>
        <p class="text-white dark:text-white text-lg">Kelola meja restoran Anda dengan mudah</p>
      </div>
      <div class="flex flex-col sm:flex-row gap-3">
        <a href="{{ route('meja.create') }}" class="btn-primary inline-flex items-center justify-center px-6 py-3 rounded-xl font-semibold text-sm shadow-lg">
          <i class="fas fa-plus mr-2"></i>
          Tambah Meja Baru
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

  <!-- Meja Simple List -->
  <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden card-hover">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700">
      <h3 class="text-lg font-semibold text-slate-800 dark:text-white flex items-center">
        <i class="fas fa-table mr-2 text-green-500"></i>
        Daftar Meja
      </h3>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-slate-100 dark:bg-slate-700">
          <tr>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">No</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Nomor Meja</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Kursi</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Status</th>
            <th class="px-6 py-4 text-center text-xs font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-600">
          @forelse($mejas as $index => $meja)
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $index + 1 }}</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $meja->nomer_meja }}</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="text-sm text-slate-900 dark:text-white">{{ $meja->kursi }}</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                @php
                  $status = $meja->status ?? 'tersedia';
                  $statusClass = $status === 'tersedia' 
                      ? 'bg-green-500 text-white' 
                      : 'bg-red-500 text-white';
                @endphp
                <span class="status-badge px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                  {{ ucfirst(str_replace('_', ' ', $status)) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-center">
                <div class="flex items-center justify-center space-x-3">
                  @if($meja->status === 'tersedia')
                    <button onclick="editTable({{ $meja->id }}, {nomer_meja: '{{ $meja->nomer_meja }}', kursi: {{ $meja->kursi }}, status: '{{ $meja->status }}'})"
                            class="btn-success inline-flex items-center px-3 py-2 rounded-lg text-xs font-medium">
                      Edit
                    </button>
                    <form method="POST" action="{{ route('meja.destroy', $meja->id) }}" class="inline-block"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus meja ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn-danger inline-flex items-center px-3 py-2 rounded-lg text-xs font-medium">
                        Hapus
                      </button>
                    </form>
                  @else
                    <span class="text-xs text-slate-500">Tidak tersedia</span>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-6 py-12 text-center">
                <div class="flex flex-col items-center justify-center">
                  <div class="w-20 h-20 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-table text-3xl text-slate-400 dark:text-slate-500"></i>
                  </div>
                  <h3 class="text-lg font-semibold text-white dark:text-white mb-2">Belum Ada Meja</h3>
                  <p class="text-white dark:text-white mb-6">Mulai dengan menambahkan meja pertama Anda</p>
                  <a href="{{ route('meja.create') }}" class="btn-primary inline-flex items-center px-6 py-3 rounded-xl font-semibold text-sm shadow-lg">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Meja Pertama
                  </a>
                </div>
              </td>
            </tr>
          @endforelse
        </tbody>        
      </table>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function selectTable(element) {
    // Hapus class selected dari semua meja
    document.querySelectorAll('.table-visual').forEach(table => {
        table.classList.remove('selected');
    });
    
    // Tambah class selected ke meja yang diklik
    element.classList.add('selected');
}

// Klik di luar meja untuk deselect
document.addEventListener('click', function(event) {
    if (!event.target.closest('.table-visual')) {
        document.querySelectorAll('.table-visual').forEach(table => {
            table.classList.remove('selected');
        });
    }
});

// Prevent form submission when clicking action buttons
document.querySelectorAll('.action-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
    });
});

// Function to edit table
function editTable(tableId, currentData) {
    Swal.fire({
        title: '<div style="color: #1e293b; font-size: 24px; font-weight: 600;">Edit Meja</div>',
        html: `
            <div style="display: flex; gap: 30px; margin-top: 20px;">
                <!-- Preview Section -->
                <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #f8fafc; border-radius: 16px; padding: 30px; border: 2px solid #e2e8f0;">
                    <h3 style="color: #374151; font-size: 16px; font-weight: 600; margin-bottom: 20px;">Preview Meja</h3>
                    <div id="tablePreview" style="position: relative; width: 120px; height: 120px; margin: 20px;">
                        <!-- Chairs will be dynamically added here -->
                        <div id="previewTable" style="width: 80px; height: 80px; border-radius: 50%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; font-size: 14px; border: 3px solid white; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);">
                            ${currentData.nomer_meja}
                        </div>
                    </div>
                    <div style="text-align: center; margin-top: 15px;">
                        <div style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Status:</div>
                        <div id="statusPreview" style="padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%); color: white;">
                            ${currentData.status == 'tersedia' ? 'Tersedia' : 'Tidak Tersedia'}
                        </div>
                    </div>
                </div>
                
                <!-- Form Section -->
                <div style="flex: 1;">
                    <form id="editTableForm" style="display: flex; flex-direction: column; gap: 20px;">
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Nomor Meja</label>
                            <input type="text" id="nomer_meja" name="nomer_meja" value="${currentData.nomer_meja}" 
                                   style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff;" 
                                   onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                   onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                                   oninput="updatePreview()"
                                   readonly>
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Jumlah Kursi</label>
                            <select id="kursi" name="kursi" 
                                    style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff; cursor: pointer;" 
                                    onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                    onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                                    onchange="updatePreview()"
                                    required>
                                <option value="2" ${currentData.kursi == 2 ? 'selected' : ''}>2 Kursi</option>
                                <option value="4" ${currentData.kursi == 4 ? 'selected' : ''}>4 Kursi</option>
                                <option value="6" ${currentData.kursi == 6 ? 'selected' : ''}>6 Kursi</option>
                                <option value="8" ${currentData.kursi == 8 ? 'selected' : ''}>8 Kursi</option>
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 500; color: #374151; margin-bottom: 8px;">Status</label>
                            <select id="status" name="status" 
                                    style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s ease; background: #ffffff; cursor: pointer;" 
                                    onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)'"
                                    onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none'"
                                    onchange="updatePreview()"
                                    required>
                                <option value="tersedia" ${currentData.status == 'tersedia' ? 'selected' : ''}>Tersedia</option>
                                <option value="tidak_tersedia" ${currentData.status == 'tidak_tersedia' ? 'selected' : ''}>Tidak Tersedia</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: '<span style="font-weight: 600;">Simpan Perubahan</span>',
        cancelButtonText: '<span style="font-weight: 600;">Batal</span>',
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#ef4444',
        width: '720px',
        padding: '30px',
        customClass: {
            popup: 'swal2-popup-custom',
            confirmButton: 'swal2-confirm-custom',
            cancelButton: 'swal2-cancel-custom',
            title: 'swal2-title-custom'
        },
        buttonsStyling: false,
        didOpen: () => {
            // Initialize preview with current data
            setTimeout(() => {
                updatePreview();
            }, 100);
        },
        preConfirm: () => {
            const form = document.getElementById('editTableForm');
            const formData = new FormData(form);
            
            return fetch(`/dashboard/admin/meja/${tableId}`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-HTTP-Method-Override': 'PUT'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text();
            })
            .then(result => {
                // Reload page to show updated data
                window.location.reload();
            })
            .catch(error => {
                Swal.showValidationMessage(`Request failed: ${error}`);
            });
        }
    });
}

// Function to update preview in real-time
function updatePreview() {
    const nomerMeja = document.getElementById('nomer_meja').value;
    const kursi = parseInt(document.getElementById('kursi').value);
    const status = document.getElementById('status').value;
    
    // Update table number
    const previewTable = document.getElementById('previewTable');
    if (previewTable) {
        previewTable.textContent = nomerMeja;
    }
    
    // Update table color based on status
    if (previewTable) {
        if (status === 'tersedia') {
            previewTable.style.background = 'linear-gradient(135deg, #4ade80 0%, #22c55e 100%)';
        } else {
            previewTable.style.background = 'linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%)';
        }
    }
    
    // Update status preview
    const statusPreview = document.getElementById('statusPreview');
    if (statusPreview) {
        if (status === 'tersedia') {
            statusPreview.textContent = 'Tersedia';
            statusPreview.style.background = 'linear-gradient(135deg, #4ade80 0%, #22c55e 100%)';
        } else {
            statusPreview.textContent = 'Tidak Tersedia';
            statusPreview.style.background = 'linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%)';
        }
    }
    
    // Update chairs
    const tablePreview = document.getElementById('tablePreview');
    if (tablePreview) {
        // Remove existing chairs
        const existingChairs = tablePreview.querySelectorAll('.preview-chair');
        existingChairs.forEach(chair => chair.remove());
        
        // Add new chairs based on kursi count
        if (kursi === 2) {
            addPreviewChair('top');
            addPreviewChair('bottom');
        } else if (kursi === 4) {
            addPreviewChair('top');
            addPreviewChair('right');
            addPreviewChair('bottom');
            addPreviewChair('left');
        } else if (kursi === 6) {
            addPreviewChair('top');
            addPreviewChair('top-left');
            addPreviewChair('top-right');
            addPreviewChair('bottom');
            addPreviewChair('bottom-left');
            addPreviewChair('bottom-right');
        } else if (kursi === 8) {
            addPreviewChair('top');
            addPreviewChair('top-left');
            addPreviewChair('top-right');
            addPreviewChair('right');
            addPreviewChair('bottom');
            addPreviewChair('bottom-left');
            addPreviewChair('bottom-right');
            addPreviewChair('left');
        }
    }
}

// Function to add preview chair
function addPreviewChair(position) {
    const tablePreview = document.getElementById('tablePreview');
    if (tablePreview) {
        const chair = document.createElement('div');
        chair.className = 'preview-chair';
        chair.style.cssText = `
            position: absolute;
            width: 20px;
            height: 20px;
            background: #8b5cf6;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        `;
        
        // Position the chair
        switch(position) {
            case 'top':
                chair.style.top = '0';
                chair.style.left = '50%';
                chair.style.transform = 'translateX(-50%)';
                break;
            case 'right':
                chair.style.top = '50%';
                chair.style.right = '0';
                chair.style.transform = 'translateY(-50%)';
                break;
            case 'bottom':
                chair.style.bottom = '0';
                chair.style.left = '50%';
                chair.style.transform = 'translateX(-50%)';
                break;
            case 'left':
                chair.style.top = '50%';
                chair.style.left = '0';
                chair.style.transform = 'translateY(-50%)';
                break;
            case 'top-left':
                chair.style.top = '10px';
                chair.style.left = '10px';
                break;
            case 'top-right':
                chair.style.top = '10px';
                chair.style.right = '10px';
                break;
            case 'bottom-left':
                chair.style.bottom = '10px';
                chair.style.left = '10px';
                break;
            case 'bottom-right':
                chair.style.bottom = '10px';
                chair.style.right = '10px';
                break;
        }
        
        tablePreview.appendChild(chair);
    }
}
</script>
@endsection
