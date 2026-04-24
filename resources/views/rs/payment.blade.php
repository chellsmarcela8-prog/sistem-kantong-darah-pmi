@extends('layouts.rs')

@section('title', 'Pembayaran')
@section('header', 'Pembayaran Permintaan Darah')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Alert --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Card Detail --}}
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-5">
            <div>
                <h2 class="text-xl font-bold text-gray-800">
                    Pembayaran Request #{{ str_pad($request->id,6,'0',STR_PAD_LEFT) }}
                </h2>
                <p class="text-sm text-gray-500">
                    Silakan selesaikan pembayaran melalui Midtrans
                </p>
            </div>

            <span class="px-3 py-1 rounded-full text-xs
                {{ $request->payment_status == 'paid'
                    ? 'bg-green-100 text-green-700'
                    : 'bg-yellow-100 text-yellow-700' }}">
                {{ $request->payment_status == 'paid' ? 'Lunas' : 'Belum Bayar' }}
            </span>
        </div>

        {{-- Info --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

            <div class="bg-gray-50 p-4 rounded-lg">
                <div class="text-gray-500">Golongan Darah</div>
                <div class="font-semibold text-red-600 text-lg">
                    {{ $request->blood_type }}{{ $request->rhesus == 'positive' ? '+' : '-' }}
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg">
                <div class="text-gray-500">Jumlah</div>
                <div class="font-semibold text-lg">
                    {{ $request->quantity }} Kantong
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg">
                <div class="text-gray-500">Urgensi</div>
                <div class="font-semibold capitalize">
                    {{ $request->urgency }}
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg">
                <div class="text-gray-500">Total Bayar</div>
                <div class="font-bold text-green-600 text-xl">
                    Rp {{ number_format($request->total_price,0,',','.') }}
                </div>
            </div>

        </div>

        {{-- Catatan --}}
        @if($request->patient_info)
        <div class="mt-5">
            <div class="text-sm text-gray-500 mb-1">Informasi Pasien</div>
            <div class="bg-blue-50 p-4 rounded-lg text-sm text-gray-700">
                {{ $request->patient_info }}
            </div>
        </div>
        @endif

        {{-- Tombol Bayar --}}
        @if($request->payment_status != 'paid')
        <div class="mt-6 text-center">
            <button id="pay-button"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold shadow">
                <i class="fas fa-credit-card mr-2"></i> Bayar Sekarang
            </button>
        </div>
        @else
        <div class="mt-6 text-center">
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg inline-block">
                Pembayaran sudah berhasil.
            </div>
        </div>
        @endif
    </div>

    {{-- Back --}}
    <div>
        <a href="{{ route('rs.requests') }}"
           class="text-blue-600 hover:underline text-sm">
            ← Kembali ke Daftar Request
        </a>
    </div>

</div>
@endsection


@section('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.clientKey') }}">
</script>

<script>
document.getElementById('pay-button')?.addEventListener('click', function () {

    snap.pay('{{ $request->payment_token }}', {

        onSuccess: function(result){
            alert("Pembayaran berhasil");
            window.location.href = "{{ route('rs.requests') }}";
        },

        onPending: function(result){
            alert("Menunggu pembayaran");
        },

        onError: function(result){
            alert("Pembayaran gagal");
        },

        onClose: function(){
            alert("Popup pembayaran ditutup");
        }

    });

});
</script>
@endsection