<div>
    <label class="flex items-start gap-3 text-sm text-ink">
        <input type="checkbox" name="kvkk" value="1" class="mt-0.5 size-4 rounded border-slate-300 accent-brand-500" @checked(old('kvkk')) required>
        <span><a href="{{ route('pages.show', 'kvkk') }}" target="_blank" class="font-medium text-brand-700 underline underline-offset-2">KVKK Aydınlatma Metni</a>’ni okudum, kişisel verilerimin talebimin değerlendirilmesi amacıyla işlenmesini kabul ediyorum.</span>
    </label>
    @error('kvkk')<p class="field-error">{{ $message }}</p>@enderror
</div>
