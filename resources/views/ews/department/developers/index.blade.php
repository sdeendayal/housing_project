<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developer Accounts Master Management | EWS Department</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts & Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- jQuery, DataTables & SweetAlert2 CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Outfit', sans-serif; }
        table.dataTable { border-bottom: 1px solid #e2e8f0 !important; margin-top: 15px !important; margin-bottom: 15px !important; }
        table.dataTable thead th { background-color: #f8fafc !important; color: #1e293b !important; font-weight: 800 !important; text-transform: uppercase !important; font-size: 9px !important; letter-spacing: 0.05em !important; border-bottom: 1px solid #cbd5e1 !important; padding: 12px 10px !important; }
        table.dataTable tbody td { font-size: 11px !important; padding: 12px 10px !important; color: #334155 !important; border-bottom: 1px solid #f1f5f9 !important; }
        table.dataTable tbody tr:hover { background-color: #f8fafc !important; }
        .dataTables_wrapper .dataTables_length select { background-color: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 20px 4px 8px; font-size: 10px; font-weight: bold; outline: none; }
        .dataTables_wrapper .dataTables_filter input { background-color: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 5px 10px; font-size: 10px; font-weight: 500; outline: none; margin-left: 8px; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current { background: #059669 !important; color: #ffffff !important; border-color: #059669 !important; }
    </style>
</head>
<body class="bg-[#f1f8f4] text-slate-800 h-screen flex overflow-hidden">

    <!-- 1. Left Sidebar -->
    @include('ews.department.partials.sidebar')

    <!-- 2. Main Page Area -->
    <div class="flex-1 min-w-0 flex flex-col ml-[260px] h-screen overflow-hidden">
        
        <!-- Header -->
        <header class="sticky top-0 w-full z-40 h-16 flex justify-between items-center px-6 bg-white shadow-sm border-b border-emerald-100 shrink-0">
            <div class="flex items-center gap-3">
                <a href="{{ route('ews.department.dashboard') }}" class="flex items-center gap-1.5 text-slate-500 hover:text-slate-700 transition mr-2">
                    <span class="material-symbols-outlined text-md">arrow_back</span>
                    <span class="text-xs font-bold uppercase">Dashboard</span>
                </a>
                <div class="h-5 w-[1px] bg-slate-200"></div>
                <span class="text-xs text-slate-500 font-medium">STP Accounts Master Management (5 Designated Zones)</span>
            </div>
            <div class="flex items-center gap-3">
                <div id="google_translate_element" class="notranslate shrink-0" translate="no"></div>
                <div class="text-right">
                    <p class="text-xs font-bold text-slate-700">{{ $user->name }}</p>
                    <p class="text-[10px] text-slate-400 font-semibold uppercase">EWS Administrator</p>
                </div>
                <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm shadow-inner">
                    EW
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="p-6 flex-grow flex flex-col gap-6 min-w-0 overflow-y-auto">

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between text-xs font-bold shadow-sm">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center justify-between text-xs font-bold shadow-sm">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-rose-600">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-xs font-bold shadow-sm">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="material-symbols-outlined text-rose-600">error</span>
                        <span>Please fix the following validation errors:</span>
                    </div>
                    <ul class="list-disc list-inside text-[11px] space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Header Action Card -->
            <div class="bg-gradient-to-br from-white to-[#f3faf6] rounded-2xl p-6 shadow-sm border border-emerald-150 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                        <span class="material-symbols-outlined text-emerald-600 text-xl">admin_panel_settings</span>
                        <span>STP Accounts Master Management</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-1 font-medium">Create, update, and manage Senior Town Planner (STP) login credentials for 5 designated TCP Zones: <strong class="text-emerald-700 font-bold">Faridabad, Gurugram, Hisar, Panchkula, Rohtak</strong>.</p>
                </div>
                <button type="button" onclick="openAddModal()" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2 whitespace-nowrap shrink-0 cursor-pointer">
                    <span class="material-symbols-outlined text-sm">person_add</span>
                    <span>Add New STP</span>
                </button>
            </div>

            <!-- Datatable Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-150 p-6 flex flex-col flex-grow">
                <div class="pb-4 border-b border-slate-100 mb-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                    <h3 class="text-xs font-black text-slate-800 uppercase tracking-widest flex items-center gap-2">
                        <span class="material-symbols-outlined text-emerald-600 text-lg">manage_accounts</span>
                        <span>All STP Accounts</span>
                    </h3>

                    <!-- Export Action Buttons -->
                    <div class="flex items-center gap-1.5 bg-slate-50 p-1 rounded-xl border border-slate-200">
                        <button type="button" onclick="exportData('excel')" class="px-2.5 py-1 bg-white hover:bg-emerald-600 hover:text-white text-emerald-705 border border-emerald-200 rounded-lg text-[10px] font-bold transition flex items-center gap-1 shadow-sm">
                            <span class="material-symbols-outlined text-sm">table_view</span>
                            <span>Excel</span>
                        </button>
                        <button type="button" onclick="exportData('csv')" class="px-2.5 py-1 bg-white hover:bg-sky-600 hover:text-white text-sky-700 border border-sky-200 rounded-lg text-[10px] font-bold transition flex items-center gap-1 shadow-sm">
                            <span class="material-symbols-outlined text-sm">csv</span>
                            <span>CSV</span>
                        </button>
                        <button type="button" onclick="exportData('pdf')" class="px-2.5 py-1 bg-white hover:bg-rose-600 hover:text-white text-rose-700 border border-rose-200 rounded-lg text-[10px] font-bold transition flex items-center gap-1 shadow-sm">
                            <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                            <span>PDF</span>
                        </button>
                    </div>
                </div>

                <div class="flex-grow overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="developers-table">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 uppercase text-[9px] font-bold border-b border-slate-100">
                                <th style="width: 5%;">S.No.</th>
                                <th>STP Officer / Name</th>
                                <th>Mobile Number (Login ID)</th>
                                <th>Email Address</th>
                                <th>Assigned Zone</th>
                                <th>Status</th>
                                <th style="text-align: right; width: 15%;">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs">
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- ADD STP MODAL -->
    <div id="add-modal" class="fixed inset-0 bg-slate-950/65 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden my-auto">
            <div class="bg-gradient-to-r from-emerald-800 via-teal-800 to-slate-900 text-white px-6 py-4 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-emerald-300 shrink-0">
                        <span class="material-symbols-outlined text-[20px]">person_add</span>
                    </div>
                    <div>
                        <h3 class="text-sm font-black uppercase tracking-wider leading-tight">Add New STP</h3>
                        <p class="text-[10px] text-emerald-100/85 font-medium mt-0.5">Create zone-wise Senior Town Planner login credentials</p>
                    </div>
                </div>
                <button type="button" onclick="closeAddModal()" class="w-8 h-8 flex items-center justify-center rounded-xl text-slate-300 hover:text-white hover:bg-white/15 transition text-xl font-bold cursor-pointer">&times;</button>
            </div>

            <form action="{{ route('ews.department.developers.store') }}" method="POST" autocomplete="off" class="divide-y divide-slate-100">
                @csrf
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-600 tracking-wider mb-1.5">STP Zone / Name <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" required placeholder="e.g. STP Rohtak Zone" autocomplete="off"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-600 tracking-wider mb-1.5">Assigned Zone <span class="text-rose-500">*</span></label>
                            <select name="district_name" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 font-mono transition">
                                <option value="">-- Select STP Zone --</option>
                                @foreach($districts as $dist)
                                    <option value="{{ $dist->name }}">{{ strtoupper($dist->name) }} ZONE</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-600 tracking-wider mb-1.5">Mobile Number (Login ID) <span class="text-rose-500">*</span></label>
                            <div class="flex rounded-xl overflow-hidden border border-slate-200 bg-slate-50 focus-within:bg-white focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20 transition">
                                <span class="px-3 flex items-center text-xs font-mono font-bold text-slate-500 bg-slate-100 border-r border-slate-200">+91</span>
                                <input type="text" name="mobile" maxlength="10" required placeholder="10-digit mobile" autocomplete="off"
                                    class="w-full bg-transparent px-3 py-2.5 text-xs font-bold font-mono text-slate-800 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-600 tracking-wider mb-1.5">Email Address <span class="text-rose-500">*</span></label>
                            <input type="email" name="email" required placeholder="stp.zone@example.com" autocomplete="new-email"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-600 tracking-wider mb-1.5">Password <span class="text-rose-500">*</span></label>
                            <input type="password" name="password" required minlength="6" placeholder="Min. 6 characters" autocomplete="new-password"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-600 tracking-wider mb-1.5">Account Status</label>
                            <select name="Is_Active"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <p class="text-[10px] text-slate-500 bg-emerald-50/70 border border-emerald-200/70 rounded-xl px-3 py-2 flex items-center gap-2">
                        <span class="material-symbols-outlined text-emerald-600 text-sm">info</span>
                        <span>Designated TCP Zones: <strong>Faridabad, Gurugram, Hisar, Panchkula, Rohtak</strong> (1 Active STP per zone).</span>
                    </p>
                </div>

                <div class="px-6 py-3.5 bg-slate-50 flex justify-end gap-2.5">
                    <button type="button" onclick="closeAddModal()" class="px-4 py-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold rounded-xl transition cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold rounded-xl shadow-sm transition cursor-pointer">Create STP Account</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT STP MODAL -->
    <div id="edit-modal" class="fixed inset-0 bg-slate-950/65 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden my-auto">
            <div class="bg-gradient-to-r from-emerald-800 via-teal-800 to-slate-900 text-white px-6 py-4 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-emerald-300 shrink-0">
                        <span class="material-symbols-outlined text-[20px]">edit_note</span>
                    </div>
                    <div>
                        <h3 class="text-sm font-black uppercase tracking-wider leading-tight">Edit STP Account</h3>
                        <p class="text-[10px] text-emerald-100/85 font-medium mt-0.5">Update Senior Town Planner profile &amp; zone status</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditModal()" class="w-8 h-8 flex items-center justify-center rounded-xl text-slate-300 hover:text-white hover:bg-white/15 transition text-xl font-bold cursor-pointer">&times;</button>
            </div>

            <form id="edit-form" action="" method="POST" autocomplete="off" class="divide-y divide-slate-100">
                @csrf
                @method('PUT')
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-600 tracking-wider mb-1.5">STP Zone / Name <span class="text-rose-500">*</span></label>
                            <input type="text" id="edit-name" name="name" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-600 tracking-wider mb-1.5">Assigned Zone <span class="text-rose-500">*</span></label>
                            <select id="edit-district_name" name="district_name" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 font-mono transition">
                                @foreach($districts as $dist)
                                    <option value="{{ $dist->name }}">{{ strtoupper($dist->name) }} ZONE</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-600 tracking-wider mb-1.5">Mobile Number (Login ID) <span class="text-rose-500">*</span></label>
                            <div class="flex rounded-xl overflow-hidden border border-slate-200 bg-slate-50 focus-within:bg-white focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20 transition">
                                <span class="px-3 flex items-center text-xs font-mono font-bold text-slate-500 bg-slate-100 border-r border-slate-200">+91</span>
                                <input type="text" id="edit-mobile" name="mobile" maxlength="10" required
                                    class="w-full bg-transparent px-3 py-2.5 text-xs font-bold font-mono text-slate-800 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-600 tracking-wider mb-1.5">Email Address <span class="text-rose-500">*</span></label>
                            <input type="email" id="edit-email" name="email" required
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-600 tracking-wider mb-1.5">Password (Optional)</label>
                            <input type="password" name="password" minlength="6" placeholder="Leave blank to keep current" autocomplete="new-password"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-600 tracking-wider mb-1.5">Account Status</label>
                            <select id="edit-Is_Active" name="Is_Active"
                                class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-3.5 bg-slate-50 flex justify-end gap-2.5">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold rounded-xl transition cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold rounded-xl shadow-sm transition cursor-pointer">Update STP Account</button>
                </div>
            </form>
        </div>
    </div>

    <!-- DataTables Script -->
    <script>
        let devTable;
        $(document).ready(function() {
            devTable = $('#developers-table').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 50,
                lengthMenu: [[10, 25, 50, 100, 250], [10, 25, 50, 100, 250]],
                ajax: "{{ route('ews.department.developers.data') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name', class: 'font-bold text-slate-800 uppercase' },
                    { data: 'mobile', name: 'mobile', class: 'font-mono font-bold text-emerald-700' },
                    { data: 'email', name: 'email', class: 'font-mono text-slate-600' },
                    { 
                        data: 'district_name', 
                        name: 'district_name', 
                        class: 'uppercase font-bold text-slate-700',
                        render: function(data) {
                            if (!data) return 'N/A';
                            return data.toUpperCase().includes('ZONE') ? data.toUpperCase() : data.toUpperCase() + ' ZONE';
                        }
                    },
                    { data: 'status_badge', name: 'status_badge', orderable: false, searchable: false },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false, class: 'text-right' }
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search STP accounts...",
                }
            });
        });

        function exportData(format) {
            let search = devTable ? devTable.search() : '';
            let url = new URL("{{ route('ews.department.export.developers') }}");
            url.searchParams.set('format', format);
            if (search) url.searchParams.set('search', search);

            if (format === 'pdf') {
                window.open(url.toString(), '_blank');
                return;
            }

            Swal.fire({
                icon: 'info',
                title: 'Export Started',
                text: 'Your ' + format.toUpperCase() + ' download is starting natively in the background.',
                timer: 3500,
                showConfirmButton: false,
                toast: true,
                position: 'top-end',
                customClass: { popup: 'rounded-xl font-sans' }
            });

            // Trigger direct native browser download
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url.toString();
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }

        function openAddModal() {
            const m = document.getElementById('add-modal');
            m.classList.remove('hidden');
            m.style.display = 'flex';
        }
        function closeAddModal() {
            const m = document.getElementById('add-modal');
            m.classList.add('hidden');
            m.style.display = 'none';
        }

        function openEditModal(data) {
            document.getElementById('edit-form').action = "/ews/department/developers/" + (data.secure_id || data.id);
            document.getElementById('edit-name').value = data.name;
            document.getElementById('edit-mobile').value = data.mobile;
            document.getElementById('edit-email').value = data.email;
            document.getElementById('edit-district_name').value = data.district_name || '';
            document.getElementById('edit-Is_Active').value = data.Is_Active;
            
            const m = document.getElementById('edit-modal');
            m.classList.remove('hidden');
            m.style.display = 'flex';
        }
        function closeEditModal() {
            const m = document.getElementById('edit-modal');
            m.classList.add('hidden');
            m.style.display = 'none';
        }

        // Close modal when clicking outside content area
        window.addEventListener('click', function(event) {
            const addModal = document.getElementById('add-modal');
            const editModal = document.getElementById('edit-modal');
            if (event.target === addModal) closeAddModal();
            if (event.target === editModal) closeEditModal();
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeAddModal();
                closeEditModal();
            }
        });

        function confirmDelete(secureId) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you really want to delete this STP account?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Delete it!',
                cancelButtonText: 'Cancel',
                customClass: {
                    popup: 'rounded-2xl font-sans',
                    confirmButton: 'px-4 py-2 font-bold text-xs rounded-xl',
                    cancelButton: 'px-4 py-2 font-bold text-xs rounded-xl'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + secureId).submit();
                }
            });
        }
    </script>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: "{{ session('success') }}",
                    timer: 3000,
                    showConfirmButton: false,
                    customClass: { popup: 'rounded-2xl font-sans' }
                });
            });
        </script>
    @endif

    @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    html: '{!! implode("<br>", $errors->all()) !!}',
                    confirmButtonColor: '#ef4444',
                    customClass: { popup: 'rounded-2xl font-sans' }
                });
            });
        </script>
    @endif
    @include('partials.global-toast')
</body>
</html>
