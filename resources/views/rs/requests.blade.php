@extends('layouts.rs')

@section('title', 'Daftar Permintaan')
@section('header', 'Daftar Permintaan Darah')

@section('content')
<div class="space-y-6">

    <!-- Filter Tabs -->
    <div class="border-b border-gray-200">
        <nav class="flex space-x-8 overflow-x-auto">
            <button onclick="filterRequests('all')" class="py-4 px-1 border-b-2 text-sm font-medium {{ request('status') == null ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500' }}">
                Semua
                <span class="ml-2 bg-gray-100 px-2 py-0.5 rounded-full text-xs">{{ $requests->count() }}</span>
            </button>

            <button onclick="filterRequests('pending')" class="py-4 px-1 border-b-2 text-sm font-medium {{ request('status') == 'pending' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500' }}">
                Menunggu
                <span class="ml-2 bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full text-xs">{{ $requests->where('status','pending')->count() }}</span>
            </button>

            <button onclick="filterRequests('approved')" class="py-4 px-1 border-b-2 text-sm font-medium {{ request('status') == 'approved' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500' }}">
                Disetujui
                <span class="ml-2 bg-green-100 text-green-800 px-2 py-0.5 rounded-full text-xs">{{ $requests->where('status','approved')->count() }}</span>
            </button>

            <button onclick="filterRequests('processed')" class="py-4 px-1 border-b-2 text-sm font-medium {{ request('status') == 'processed' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500' }}">
                Diproses
                <span class="ml-2 bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full text-xs">{{ $requests->where('status','processed')->count() }}</span>
            </button>

            <button onclick="filterRequests('rejected')" class="py-4 px-1 border-b-2 text-sm font-medium {{ request('status') == 'rejected' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500' }}">
                Ditolak
                <span class="ml-2 bg-red-100 text-red-800 px-2 py-0.5 rounded-full text-xs">{{ $requests->where('status','rejected')->count() }}</span>
            </button>
        </nav>
    </div>

    <!-- Search -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2 relative">
            <input type="text" id="searchInput"
                   class="w-full border border-gray-300 rounded-lg pl-10 pr-3 py-2"
                   placeholder="Cari permintaan...">
            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
        </div>

        <div class="flex gap-3">
            <select id="urgencyFilter" class="border border-gray-300 rounded-lg px-3 py-2 w-full">
                <option value="">Semua Urgensi</option>
                <option value="normal">Normal</option>
                <option value="urgent">Urgent</option>
                <option value="emergency">Emergency</option>
            </select>

            <a href="{{ route('rs.create-request') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 whitespace-nowrap">
                <i class="fas fa-plus mr-1"></i> Baru
            </a>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left">ID</th>
                        <th class="px-6 py-3 text-left">Golongan</th>
                        <th class="px-6 py-3 text-left">Jumlah</th>
                        <th class="px-6 py-3 text-left">Urgensi</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Tanggal</th>
                        <th class="px-6 py-3 text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody id="requestsTable">
                    @forelse($requests as $request)
                    <tr class="border-b hover:bg-gray-50 request-row"
                        data-urgency="{{ $request->urgency }}">

                        <td class="px-6 py-4">
                            <div class="font-semibold">
                                #{{ str_pad($request->id,6,'0',STR_PAD_LEFT) }}
                            </div>

                            @if($request->patient_info)
                            <div class="text-xs text-gray-400 italic">
                                {{ Str::limit($request->patient_info,20) }}
                            </div>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div class="font-semibold text-red-600">
                                {{ $request->blood_type }}{{ $request->rhesus == 'positive' ? '+' : '-' }}
                            </div>
                            <div class="text-xs text-gray-500">
                                Rhesus {{ $request->rhesus == 'positive' ? 'Positif' : 'Negatif' }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="font-bold">{{ $request->quantity }}</div>
                            <div class="text-xs text-gray-500">kantong</div>
                        </td>

                        <td class="px-6 py-4">
                            @if($request->urgency == 'emergency')
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Emergency</span>
                            @elseif($request->urgency == 'urgent')
                                <span class="bg-orange-100 text-orange-700 px-2 py-1 rounded text-xs">Urgent</span>
                            @else
                                <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">Normal</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if($request->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Menunggu</span>
                            @elseif($request->status == 'approved')
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Disetujui</span>
                            @elseif($request->status == 'processed')
                                <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">Diproses</span>
                            @elseif($request->status == 'rejected')
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Ditolak</span>
                            @else
                                <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">Selesai</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div>{{ $request->created_at->format('d/m/Y') }}</div>
                            <div class="text-xs text-gray-500">{{ $request->created_at->format('H:i') }}</div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">

                            <!-- DETAIL -->
                            <button onclick="viewDetails(
                                '{{ str_pad($request->id,6,'0',STR_PAD_LEFT) }}',
                                '{{ $request->blood_type }}{{ $request->rhesus == 'positive' ? '+' : '-' }}',
                                '{{ $request->quantity }}',
                                '{{ ucfirst($request->urgency) }}',
                                '{{ ucfirst($request->status) }}',
                                '{{ $request->created_at->format('d/m/Y H:i') }}',
                                `{{ $request->patient_info }}`
                            )"
                            class="text-blue-600 hover:text-blue-800 mr-3">
                                <i class="fas fa-eye"></i>
                            </button>

                            <!-- CANCEL -->
                            @if($request->status == 'pending')
                            <button class="text-red-600 hover:text-red-800">
                                <i class="fas fa-times"></i>
                            </button>
                            @endif

                            <!-- BAYAR -->
                            @if($request->status == 'approved')
                            <a href="{{ route('rs.payment',$request->id) }}"
                               class="text-green-600 hover:text-green-800 ml-2">
                                <i class="fas fa-money-bill-wave"></i>
                            </a>
                            @endif

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-10 text-gray-500">
                            Belum ada permintaan darah
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL DETAIL -->
<div id="detailModal"
class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg p-6 relative">

        <button onclick="closeDetail()"
        class="absolute top-3 right-3 text-gray-500 hover:text-red-500">
            <i class="fas fa-times text-xl"></i>
        </button>

        <h2 class="text-xl font-bold mb-4 text-gray-800">
            Detail Permintaan Darah
        </h2>

        <div id="detailContent" class="space-y-3 text-sm text-gray-700"></div>

    </div>
</div>

<script>
function viewDetails(id,blood,qty,urgency,status,date,info)
{
    document.getElementById('detailContent').innerHTML = `
        <div><b>ID:</b> #${id}</div>
        <div><b>Golongan:</b> ${blood}</div>
        <div><b>Jumlah:</b> ${qty} kantong</div>
        <div><b>Urgensi:</b> ${urgency}</div>
        <div><b>Status:</b> ${status}</div>
        <div><b>Tanggal:</b> ${date}</div>
        <div><b>Info Pasien:</b> ${info ? info : '-'}</div>
    `;

    document.getElementById('detailModal').classList.remove('hidden');
}

function closeDetail()
{
    document.getElementById('detailModal').classList.add('hidden');
}

function filterRequests(status)
{
    if(status === 'all'){
        window.location='{{ route("rs.requests") }}';
    }else{
        window.location='{{ route("rs.requests") }}?status='+status;
    }
}
</script>

@endsection