@extends('layouts.app')

@section('content')
    <x-page-banner
        eyebrow="Tentang Kami"
        title="Cerita singkat eL Tama di Mempawah."
        subtitle="Kedai kopi lokal di Jalan Raya, Sengkubang, Kec. Mempawah Hilir yang dibuat nyaman untuk singgah setiap hari."
        current="Tentang Kami"
    />

    @include('sections.about')
    @include('sections.testimonials')
@endsection
