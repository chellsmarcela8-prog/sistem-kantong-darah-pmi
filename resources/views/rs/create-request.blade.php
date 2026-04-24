@extends('layouts.rs')

@section('title', 'Buat Permintaan')
@section('header', 'Buat Permintaan Darah Baru')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <!-- Progress -->
        <div class="px-8 py-6 border-b">
            <div class="flex items-center justify-between">

                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">1</div>
                    <div class="ml-3">
                        <div class="text-sm font-medium text-gray-900">Data Permintaan</div>
                        <div class="text-xs text-gray-500">Isi form kebutuhan darah</div>
                    </div>
                </div>

                <div class="text-gray-300">
                    <i class="fas fa-chevron-right"></i>
                </div>

                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-700 flex items-center justify-center font-bold">2</div>
                    <div class="ml-3">
                        <div class="text-sm font-medium text-gray-700">Preview</div>
                        <div class="text-xs text-gray-500">Cek sebelum kirim</div>
                    </div>
                </div>

            </div>
        </div>

        <!-- FORM -->
        <form id="bloodRequestForm" method="POST" action="{{ route('rs.create-request') }}">
            @csrf

            <div class="p-8 space-y-8">

                <!-- Blood Type -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Data Darah Dibutuhkan</h3>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach(['A','B','AB','O'] as $type)
                        <label class="cursor-pointer">
                            <input type="radio" name="blood_type" value="{{ $type }}" class="hidden peer" required>
                            <div class="border rounded-lg p-4 text-center peer-checked:border-blue-600 peer-checked:bg-blue-50">
                                <div class="text-2xl font-bold">{{ $type }}</div>
                                <div class="text-sm text-gray-500">Golongan {{ $type }}</div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Rhesus -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Rhesus</h3>

                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="rhesus" value="positive" class="hidden peer" required>
                            <div class="border rounded-lg p-4 text-center peer-checked:border-green-600 peer-checked:bg-green-50">
                                <div class="font-bold">Positif (+)</div>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="rhesus" value="negative" class="hidden peer">
                            <div class="border rounded-lg p-4 text-center peer-checked:border-red-600 peer-checked:bg-red-50">
                                <div class="font-bold">Negatif (-)</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Quantity -->
                <div>
                    <label class="block font-medium mb-2">Jumlah Kantong</label>
                    <input type="number" name="quantity" min="1" max="50" value="1"
                        class="w-full border rounded-lg px-4 py-3" required>
                    <div class="text-sm text-gray-500 mt-2">Maksimal 50 kantong</div>
                </div>

                <!-- Urgency -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Urgensi</h3>

                    <div class="grid md:grid-cols-3 gap-4">

                        <label class="cursor-pointer">
                            <input type="radio" name="urgency" value="normal" checked class="hidden peer">
                            <div class="border rounded-lg p-4 peer-checked:border-blue-600 peer-checked:bg-blue-50">
                                <div class="font-bold">Normal</div>
                                <div class="text-sm text-gray-500">Stok rutin</div>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="urgency" value="urgent" class="hidden peer">
                            <div class="border rounded-lg p-4 peer-checked:border-orange-600 peer-checked:bg-orange-50">
                                <div class="font-bold">Urgent</div>
                                <div class="text-sm text-gray-500">Prioritas tinggi</div>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="urgency" value="emergency" class="hidden peer">
                            <div class="border rounded-lg p-4 peer-checked:border-red-600 peer-checked:bg-red-50">
                                <div class="font-bold">Emergency</div>
                                <div class="text-sm text-gray-500">Darurat</div>
                            </div>
                        </label>

                    </div>
                </div>

                <!-- Patient Info -->
                <div>
                    <label class="block font-medium mb-2">Informasi Pasien (Opsional)</label>
                    <textarea name="patient_info" rows="3"
                        class="w-full border rounded-lg px-4 py-3"
                        placeholder="Contoh: operasi jantung, kondisi kritis"></textarea>
                </div>

                <!-- Info -->
                <div class="bg-gray-50 rounded-lg p-5">
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <div class="text-sm text-gray-500">Rumah Sakit</div>
                            <div class="font-semibold">
                                {{ auth()->user()->hospital->name ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <div class="text-sm text-gray-500">Pengaju</div>
                            <div class="font-semibold">
                                {{ auth()->user()->name }}
                            </div>
                        </div>

                        <div>
                            <div class="text-sm text-gray-500">Tanggal</div>
                            <div class="font-semibold">{{ now()->format('d/m/Y') }}</div>
                        </div>

                        <div>
                            <div class="text-sm text-gray-500">Jam</div>
                            <div class="font-semibold">{{ now()->format('H:i') }}</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Buttons -->
            <div class="px-8 py-6 bg-gray-50 border-t flex justify-between">

                <a href="{{ route('rs.dashboard') }}"
                    class="px-6 py-3 border rounded-lg hover:bg-gray-100">
                    Kembali
                </a>

                <button type="button"
                    onclick="previewRequest()"
                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Preview
                </button>

            </div>

        </form>
    </div>
</div>


<!-- MODAL PREVIEW -->
<div id="previewModal"
    class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">

    <div class="bg-white max-w-2xl mx-auto mt-20 rounded-xl shadow-lg p-6">

        <div class="flex justify-between mb-4">
            <h3 class="text-xl font-bold">Preview Permintaan</h3>

            <button onclick="closePreview()">
                ✕
            </button>
        </div>

        <div id="previewContent"></div>

        <div class="mt-6 flex justify-end gap-3">
            <button onclick="closePreview()"
                class="px-5 py-2 border rounded-lg">
                Edit
            </button>

            <button onclick="submitForm()"
                id="submitBtn"
                class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                Kirim & Lanjut Bayar
            </button>
        </div>

    </div>
</div>


<script>
function previewRequest()
{
    const form = document.getElementById('bloodRequestForm');
    const data = new FormData(form);

    let blood = data.get('blood_type') ?? '-';
    let rhesus = data.get('rhesus') == 'positive' ? '+' : '-';
    let qty = data.get('quantity');
    let urgency = data.get('urgency');
    let patient = data.get('patient_info');

    let html = `
        <div class="space-y-4">

            <div class="border rounded-lg p-4">
                <div><b>Golongan:</b> ${blood}${rhesus}</div>
                <div><b>Jumlah:</b> ${qty} kantong</div>
                <div><b>Urgensi:</b> ${urgency}</div>
            </div>

            <div class="border rounded-lg p-4">
                <div><b>Rumah Sakit:</b> {{ auth()->user()->hospital->name ?? '-' }}</div>
                <div><b>Pengaju:</b> {{ auth()->user()->name }}</div>
            </div>
    `;

    if(patient){
        html += `
            <div class="border rounded-lg p-4">
                <b>Info Pasien:</b><br>${patient}
            </div>
        `;
    }

    html += `</div>`;

    document.getElementById('previewContent').innerHTML = html;
    document.getElementById('previewModal').classList.remove('hidden');
}

function closePreview()
{
    document.getElementById('previewModal').classList.add('hidden');
}

function submitForm()
{
    document.getElementById('submitBtn').disabled = true;
    document.getElementById('submitBtn').innerHTML = 'Memproses...';
    document.getElementById('bloodRequestForm').submit();
}
</script>
@endsection