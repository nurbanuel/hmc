@extends('layouts.site')
@php
    use App\Enums\ProjectStatus;
    $section = $site->section('member_panel');
    $badge = [
        ProjectStatus::Planning->value => 'bg-slate-100 text-slate-700',
        ProjectStatus::InProgress->value => 'bg-brand-50 text-brand-700',
        ProjectStatus::OnHold->value => 'bg-amber-50 text-amber-700',
        ProjectStatus::Completed->value => 'bg-emerald-50 text-emerald-700',
    ];
    $counts = $projects->countBy(fn ($project) => $project->status->value);
@endphp
@section('title', $section->title)

@section('content')
    <x-page-hero :title="$section->title" :subtitle="$section->subtitle" :body="$section->body" :image="$section->image" :crumbs="[$section->title => null]" />

    <section class="container-x py-10 lg:py-14">
        @include('site.member.nav')

        <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach (['Toplam Proje' => $projects->count(), 'Devam Eden' => $counts[ProjectStatus::InProgress->value] ?? 0, 'Planlanan' => $counts[ProjectStatus::Planning->value] ?? 0, 'Tamamlanan' => $counts[ProjectStatus::Completed->value] ?? 0] as $label => $value)
                <div class="card p-5">
                    <p class="text-sm text-ink/70">{{ $label }}</p>
                    <p class="mt-1 text-3xl font-bold text-deep">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-8 space-y-5">
            @forelse ($projects as $project)
                <article class="card p-6 lg:p-7">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-semibold text-navy">{{ $project->title }}</h2>
                            <p class="mt-1 text-sm text-ink/60">
                                {{ $project->start_date?->translatedFormat('j F Y') }}@if ($project->end_date) – {{ $project->end_date->translatedFormat('j F Y') }}@endif
                            </p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-sm font-medium {{ $badge[$project->status->value] }}">{{ $project->status->label() }}</span>
                    </div>
                    @if ($project->description)<p class="mt-3 text-[15px] text-ink">{{ $project->description }}</p>@endif
                    <div class="mt-5">
                        <div class="mb-1.5 flex justify-between text-sm"><span class="text-ink/70">İlerleme</span><span class="font-semibold text-deep">%{{ $project->progress }}</span></div>
                        <div class="h-2.5 overflow-hidden rounded-full bg-mist" role="progressbar" aria-valuenow="{{ $project->progress }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="h-full rounded-full bg-linear-to-r from-brand-500 to-deep" style="width: {{ $project->progress }}%"></div>
                        </div>
                    </div>
                    @if ($project->last_update)
                        <div class="mt-5 rounded-lg border-l-4 border-brand-500 bg-brand-50/60 px-4 py-3 text-[15px]">
                            <p class="text-xs font-semibold tracking-wide text-brand-700 uppercase">Son gelişme · {{ $project->updated_at->translatedFormat('j F Y') }}</p>
                            <p class="mt-1 text-navy">{{ $project->last_update }}</p>
                        </div>
                    @endif
                </article>
            @empty
                <div class="card p-10 text-center">
                    <p class="text-lg font-semibold text-navy">Henüz size tanımlanmış bir proje bulunmuyor.</p>
                    <p class="mt-1 text-ink/70">Yeni bir çalışma başlatmak için talep oluşturabilirsiniz.</p>
                    <x-button slug="cta_primary" class="btn-primary mt-5" />
                </div>
            @endforelse
        </div>
    </section>
@endsection
