@extends('layouts.site')
@section('title', $title)

@section('content')
    <section class="bg-mist">
        <div class="container-x grid min-h-[60vh] place-items-center py-16 text-center">
            <div>
                <p class="text-7xl font-bold text-brand-500">{{ $code }}</p>
                <h1 class="mt-4 text-3xl font-bold text-deep">{{ $title }}</h1>
                <p class="mt-3 text-ink">{{ $message }}</p>
                <a href="{{ route('home') }}" class="btn-primary mt-8">Ana Sayfaya Dön</a>
            </div>
        </div>
    </section>
@endsection
