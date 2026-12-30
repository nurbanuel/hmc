@extends('layouts.admin')
@section('title', $resource->label())

@section('content')
    @php($fields = collect($resource->fields())->keyBy('name'))
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-navy">{{ $resource->label() }}</h1>
            @if ($resource->description())<p class="mt-1 max-w-2xl text-ink/70">{{ $resource->description() }}</p>@endif
        </div>
        <div class="flex flex-wrap gap-3">
            @if ($resource->searchColumn())
                <form method="get" role="search"><label class="sr-only" for="q">Ara</label><input id="q" type="search" name="q" value="{{ $term }}" placeholder="Ara…" class="field-input w-56 py-2"></form>
            @endif
            @if ($resource->canCreate())
                <a href="{{ route('admin.resources.create', $resource->key()) }}" class="btn-primary">+ Yeni {{ mb_strtolower($resource->singular()) }}</a>
            @endif
        </div>
    </div>

    <div class="card overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-[14.5px]">
            <thead class="border-b border-slate-200 bg-mist/70 text-xs font-semibold tracking-wide text-ink/70 uppercase">
                <tr>
                    @foreach ($resource->columns() as $heading)<th class="px-5 py-3">{{ $heading }}</th>@endforeach
                    <th class="px-5 py-3 text-right">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($records as $record)
                    <tr class="transition hover:bg-mist/50">
                        @foreach (array_keys($resource->columns()) as $column)
                            <td @class(['px-5 py-3', 'font-medium text-navy' => $loop->first, 'text-ink' => ! $loop->first])>
                                <x-admin.cell :resource="$resource" :record="$record" :column="$column" :field="$fields->get($column)" />
                            </td>
                        @endforeach
                        <td class="px-5 py-3 text-right">
                            <a href="{{ route('admin.resources.edit', [$resource->key(), $record]) }}" class="rounded-md bg-deep px-3 py-1.5 text-xs font-medium text-white hover:bg-deep-dark">{{ $resource->isReadonly() ? 'Görüntüle' : 'Düzenle' }}</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($resource->columns()) + 1 }}" class="px-5 py-10 text-center text-ink/60">Kayıt bulunamadı.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="mt-3 text-sm text-ink/60">Toplam {{ $records->total() }} kayıt</p>
    {{ $records->links() }}
@endsection
