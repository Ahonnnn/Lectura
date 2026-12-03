<header class="flex flex-wrap items-center justify-between gap-4">
      <div class="flex flex-col gap-0.5">
        <span class="font-body text-body-sm text-text-muted">Good Morning</span>
        <h1 class="font-headline text-headline-lg text-on-surface">{{ $slot }}</h1>
        {{-- <p class="font-body text-body-sm text-text-muted tabular-nums">3 classes today • 12 Tasks</p> --}}
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <button type="button" 
                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 bg-primary text-on-primary rounded-md font-label text-label-lg whitespace-nowrap hover:opacity-85 transition-opacity duration-state-change shrink-0">
          <i data-lucide="plus" aria-hidden="true" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
          <span>Add</span>
        </button>
      </div>
    </header>