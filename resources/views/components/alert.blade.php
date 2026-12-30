@if (session('success'))
    <div {{ $attributes->merge(['class' => 'mb-6 flex items-start gap-3 rounded-lg border border-brand-300 bg-brand-50 px-4 py-3 text-[15px] text-deep']) }} role="status">
        <x-icon name="check" class="mt-0.5 size-5 shrink-0 text-brand-600" /> {{ session('success') }}
    </div>
@endif
@if (session('error') || $errors->any())
    <div {{ $attributes->merge(['class' => 'mb-6 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-[15px] text-red-700']) }} role="alert">
        <x-icon name="alert" class="mt-0.5 size-5 shrink-0" /> {{ session('error') ?? 'Lütfen işaretli alanları kontrol edin.' }}
    </div>
@endif
