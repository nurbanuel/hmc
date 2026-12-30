@extends('layouts.admin')
@php($heading = $record ? $resource->title($record) : 'Yeni '.mb_strtolower($resource->singular()))
@section('title', $heading)

@section('content')
    <a href="{{ route('admin.resources.index', $resource->key()) }}" class="text-sm font-medium text-brand-700 hover:underline">← {{ $resource->label() }}</a>
    <div class="mt-2 mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-navy">{{ $heading }}</h1>
        @if ($record && $resource->canDelete())
            <form method="post" action="{{ route('admin.resources.destroy', [$resource->key(), $record]) }}" data-confirm="Bu kaydı silmek istediğinize emin misiniz? Bu işlem geri alınamaz.">
                @csrf @method('delete')
                <button class="rounded-lg border border-red-200 bg-white px-4 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50">Sil</button>
            </form>
        @endif
    </div>

    <form method="post" enctype="multipart/form-data" novalidate
          action="{{ $record ? route('admin.resources.update', [$resource->key(), $record]) : route('admin.resources.store', $resource->key()) }}"
          class="card p-6 lg:p-8">
        @csrf
        @if ($record) @method('put') @endif
        <div class="grid gap-6 md:grid-cols-2">
            @foreach ($fields as $field)
                <x-admin.field :field="$field" :value="$record?->getAttribute($field->name)"
                               :display="$record && ! $field->isEditable() ? $resource->display($record, $field->name, $field->options) : null" />
            @endforeach
        </div>
        @unless ($resource->isReadonly())
            <div class="mt-8 flex items-center gap-3 border-t border-slate-100 pt-6">
                <button class="btn-primary">Kaydet</button>
                <a href="{{ route('admin.resources.index', $resource->key()) }}" class="btn-outline">Vazgeç</a>
            </div>
        @endunless
    </form>
@endsection
