@if ($site->visible('cta'))
    @php($cta = $site->section('cta'))
    <section class="container-x pb-12 lg:pb-16">
        <div class="relative overflow-hidden rounded-2xl bg-deep px-6 py-10 text-white sm:px-10 lg:flex lg:items-center lg:justify-between lg:gap-10 lg:px-14">
            <div class="pointer-events-none absolute -top-24 -right-24 size-72 rounded-full border-[40px] border-brand-500/15" aria-hidden="true"></div>
            <div class="relative max-w-xl">
                <span class="bar"></span>
                <h2 class="mt-4 text-2xl leading-snug font-bold sm:text-[28px]">{{ $cta->title }}</h2>
                @if ($cta->body)<p class="mt-2 text-white/80">{{ $cta->body }}</p>@endif
            </div>
            <div class="relative mt-6 flex flex-wrap gap-3 lg:mt-0 lg:shrink-0">
                <x-button slug="cta_primary" class="btn-primary" />
                <x-button slug="cta_secondary" class="btn-ghost-light" />
            </div>
        </div>
    </section>
@endif
