@php($member = $site->member())
<div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-4">
    <nav class="flex gap-1" aria-label="Üye menüsü">
        @foreach (['member.dashboard' => 'Projelerim', 'member.profile' => 'Profilim', 'regulations.index' => 'Mevzuat Takip'] as $name => $label)
            <a href="{{ route($name) }}" @class([
                'rounded-lg px-4 py-2 text-[15px] font-medium transition',
                'bg-deep text-white' => request()->routeIs($name),
                'text-navy hover:bg-mist' => ! request()->routeIs($name),
            ])>{{ $label }}</a>
        @endforeach
    </nav>
    <form method="post" action="{{ route('member.logout') }}" class="flex items-center gap-3 text-sm text-ink/70">
        @csrf
        <span class="hidden sm:inline">{{ $member->full_name }} · {{ $member->institution }}</span>
        <button class="rounded-lg border border-slate-300 px-3 py-1.5 font-medium text-navy transition hover:border-red-300 hover:text-red-600">Çıkış</button>
    </form>
</div>
