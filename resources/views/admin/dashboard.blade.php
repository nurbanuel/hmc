@extends('layouts.admin')
@section('title', 'Genel Bakış')

@section('content')
    <h1 class="text-2xl font-bold text-navy">Genel Bakış</h1>
    <p class="mt-1 text-ink/70">Son gelen talepler, mesajlar ve üyelik başvuruları.</p>

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($panels as ['resource' => $module])
            <a href="{{ route('admin.resources.index', $module->key()) }}" class="card p-5 transition hover:border-brand-300 hover:shadow-md">
                <p class="text-sm text-ink/70">{{ $module->label() }}</p>
                <p class="mt-1 text-3xl font-bold text-deep">{{ $module->badge() }}</p>
                <p class="text-xs text-ink/50">{{ $module->key() === 'uyeler' ? 'onay bekliyor' : 'okunmamış' }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-2">
        @foreach ($panels as ['resource' => $module, 'latest' => $latest])
            <section class="card">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <h2 class="font-semibold text-navy">{{ $module->label() }}</h2>
                    <a href="{{ route('admin.resources.index', $module->key()) }}" class="text-sm font-medium text-brand-700 hover:underline">Tümü →</a>
                </div>
                <ul class="divide-y divide-slate-100">
                    @forelse ($latest as $record)
                        <li>
                            <a href="{{ route('admin.resources.edit', [$module->key(), $record]) }}" class="flex items-center justify-between gap-4 px-5 py-3 text-[14.5px] hover:bg-mist/50">
                                <span class="truncate font-medium text-navy">{{ $module->title($record) }}</span>
                                <span class="shrink-0 text-sm text-ink/60">{{ $record->created_at?->format('d.m.Y') }}</span>
                            </a>
                        </li>
                    @empty
                        <li class="px-5 py-6 text-center text-sm text-ink/60">Henüz kayıt yok.</li>
                    @endforelse
                </ul>
            </section>
        @endforeach
    </div>
@endsection
