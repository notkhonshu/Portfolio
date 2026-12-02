@php
    $projects = $section_data['data'];
    $isHome   = ! (($activeAbout ?? false) || ($activeProject ?? null));
    $heroTag  = $isHome ? 'h1' : 'p';
@endphp

<section id="portfolio" data-portfolio aria-label="Selected web projects" class="relative isolate h-svh touch-pan-x touch-pan-y overflow-hidden overscroll-none text-foreground">
    <{{ $heroTag }} class="pointer-events-none absolute inset-0 z-10 grid translate-y-[0.1em] select-none place-items-center pr-[0.06em] text-center font-display text-wordmark font-extrabold text-white lowercase">
        <span>{{ config('socials.names') }}</span>
        @if ($isHome)
            <span class="sr-only">— Web Developer in Bali</span>
        @endif
    </{{ $heroTag }}>

    <div data-portfolio-track class="absolute inset-x-0 top-0 flex flex-col items-center gap-14 pt-[22svh] will-change-transform sm:inset-x-auto sm:inset-y-0 sm:left-0 sm:w-max sm:flex-row sm:gap-card-gap sm:pl-gutter sm:pt-0">
        @foreach ($projects as $project)
            @include('components.cards.part1', ['project' => $project, 'loop' => $loop])
        @endforeach
    </div>
</section>