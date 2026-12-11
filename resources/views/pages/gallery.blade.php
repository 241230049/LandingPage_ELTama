@extends('layouts.app')

@section('content')
    <x-page-banner
        eyebrow="Galeri Suasana"
        title="Melihat lebih dekat ruang eL Tama."
        subtitle="Sudut duduk kayu, bar seduh minimalis, dan suasana harian kami di Sengkubang."
        current="Galeri"
    />

    @include('sections.gallery')
@endsection
