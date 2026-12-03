@props(['active' => 'dashboard'])

<aside class="hidden lg:flex lg:flex-col lg:justify-between min-h-screen bg-surface border-r border-neutral-border p-5">
  <div class="flex flex-col gap-8">
    <!-- Brand Logo -->
    <div class="flex items-center gap-2.5 px-2">
      <div class="w-8 h-8 rounded-md bg-primary text-on-primary flex items-center justify-center shrink-0">
        <i data-lucide="book-open" class="w-4 h-4 stroke-[1.5]"></i>
      </div>
      <span class="font-title text-title-md text-on-surface">Lectura</span>
    </div>

    <!-- Navigation Menu -->
    {{-- <nav aria-label="Main navigation" class="flex flex-col gap-1">
      <a href="/dashboard" 
         class="flex items-center gap-3 px-3 min-h-[44px] rounded-md font-label text-label-lg transition-colors duration-state-change {{ $active === 'dashboard' ? 'bg-primary text-on-primary' : 'text-text-muted hover:bg-neutral-subtle hover:text-on-surface' }}">
        <i data-lucide="layout-grid" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
        <span>Dashboard</span>
      </a>

      <a href="/schedule" 
         class="flex items-center gap-3 px-3 min-h-[44px] rounded-md font-label text-label-lg transition-colors duration-state-change {{ $active === 'schedule' ? 'bg-primary text-on-primary' : 'text-text-muted hover:bg-neutral-subtle hover:text-on-surface' }}">
        <i data-lucide="calendar" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
        <span>Schedule</span>
      </a>

      <a href="/tasks" 
         class="flex items-center justify-between px-3 min-h-[44px] rounded-md font-label text-label-lg transition-colors duration-state-change {{ $active === 'reminders' ? 'bg-primary text-on-primary' : 'text-text-muted hover:bg-neutral-subtle hover:text-on-surface' }}">
        <span class="flex items-center gap-3">
          <i data-lucide="bell" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
          <span>Tasks</span>
        </span>
        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full bg-neutral-subtle text-on-surface font-label text-label-sm tabular-nums">3</span>
      </a>
    </nav> --}}

    <nav aria-label="Main navigation" class="flex flex-col gap-1.5">
      <x-nav-link href="/dashboard" icon="layout-grid" :active="request()->is('dashboard*')">Dashboard</x-nav-link>
      <x-nav-link href="/schedule" icon="calendar-days" :active="request()->is('schedule*')">Schedule</x-nav-link>
      <x-nav-link href="/tasks" icon="list-todo" :active="request()->is('tasks*')">Tasks</x-nav-link>
    </nav>

  </div>

  <!-- User Profile Widget -->
  <div class="flex flex-col gap-3 pt-4 border-t border-neutral-border">
    <div class="flex items-center gap-3 px-2 py-1">
      <img src="{{ auth()->user()->avatar ?? 'https://upload.wikimedia.org/wikipedia/commons/a/ac/Default_pfp.jpg?utm_source=commons.wikimedia.org&utm_campaign=index&utm_content=original' }}" 
           alt="{{ auth()->user()->name ?? 'User Avatar' }}" 
           class="w-9 h-9 rounded-full object-cover border border-neutral-border shrink-0">
      <div class="flex flex-col min-w-0">
        <span class="font-label text-label-lg text-on-surface truncate">{{ auth()->user()->name ?? 'Phiong' }}</span>
        {{-- <span class="font-label text-label-sm text-text-muted truncate">Informatics • Sem 5</span> --}}
      </div>
    </div>
  </div>
</aside>