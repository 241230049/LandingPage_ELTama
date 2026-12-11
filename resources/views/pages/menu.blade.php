@extends('layouts.app')

@section('content')
    <x-page-banner
        eyebrow="Menu Favorit"
        title="Pilihan kopi dan minuman harian."
        subtitle="Diracik segar setiap hari dengan harga ramah dalam Rupiah."
        current="Menu"
    />

    @include('sections.menu')

    <section class="bg-cream-50 py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-6 rounded-3xl border border-cream-300 bg-white p-6 sm:flex-row sm:items-center sm:p-8">
                <div>
                    <h2 class="text-xl font-bold text-coffee-950">Ingin pesan tempat terlebih dahulu?</h2>
                    <p class="mt-1 text-sm text-coffee-700">
                        Kirim jadwal kedatangan Anda ke WhatsApp kami agar meja siap saat Anda tiba.
                    </p>
                </div>
                <x-button href="{{ route('reservation') }}" size="lg" class="shrink-0">
                    Reservasi Sekarang
                </x-button>
            </div>
        </div>
    </section>
@endsection
