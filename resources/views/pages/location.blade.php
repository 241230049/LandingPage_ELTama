@extends('layouts.app')

@section('content')
    <x-page-banner
        eyebrow="Lokasi & Jam Buka"
        title="Temukan kami di Jalan Raya, Sengkubang."
        subtitle="Kec. Mempawah Hilir, Kab. Mempawah, Kalimantan Barat 78919 · Buka setiap hari pukul 09.00 - 23.00 WIB."
        current="Lokasi"
    />

    @include('sections.location')
@endsection
