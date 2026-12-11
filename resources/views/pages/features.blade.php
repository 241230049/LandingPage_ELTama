@extends('layouts.app')

@section('content')
    <x-page-banner
        eyebrow="Keunggulan Tempat"
        title="Suasana hangat dan fasilitas lengkap."
        subtitle="Nyaman untuk ngopi santai, bertemu teman, maupun mengerjakan tugas hingga malam."
        current="Keunggulan"
    />

    @include('sections.features')
    @include('sections.testimonials')
@endsection
