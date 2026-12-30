@php
    $details = [
        'Telefon' => ['value' => $site->setting('contact_phone'), 'href' => 'tel:'.preg_replace('/\s+/', '', $site->setting('contact_phone'))],
        'E-posta' => ['value' => $site->setting('contact_email'), 'href' => 'mailto:'.$site->setting('contact_email')],
        'Adres' => ['value' => $site->setting('contact_address'), 'href' => null],
        'Çalışma Saatleri' => ['value' => $site->setting('working_hours'), 'href' => null],
    ];
@endphp
<div class="rounded-xl border border-brand-100 bg-brand-50 p-6">
    <h2 class="text-lg font-semibold text-navy">Bize doğrudan ulaşın</h2>
    <dl class="mt-4 space-y-3 text-[15px]">
        @foreach ($details as $label => $detail)
            @continue(! $detail['value'])
            <div>
                <dt class="text-sm text-ink/60">{{ $label }}</dt>
                <dd>
                    @if ($detail['href'])
                        <a href="{{ $detail['href'] }}" class="font-medium text-navy hover:text-brand-600">{{ $detail['value'] }}</a>
                    @else
                        <span class="text-navy">{{ $detail['value'] }}</span>
                    @endif
                </dd>
            </div>
        @endforeach
    </dl>
</div>
