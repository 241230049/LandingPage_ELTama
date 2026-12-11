@extends('layouts.app')

@section('content')
    <x-page-banner
        eyebrow="Reservasi Tempat"
        title="Pesan meja lebih praktis lewat WhatsApp."
        subtitle="Lengkapi nama, tanggal, jam, dan jumlah orang di bawah ini untuk langsung mengirim pesan otomatis."
        current="Reservasi"
    />

    @include('sections.reservation')
@endsection
