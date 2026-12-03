@props([
    'active' => false , 
    'icon' => 'layout-grid'])

<a {{ $attributes }} 
         class="flex items-center gap-3 px-3 min-h-[44px] rounded-md font-label text-label-lg transition-colors duration-state-change {{ $active ? 'bg-primary text-on-primary' : 'text-text-muted hover:bg-neutral-subtle hover:text-on-surface' }}" 
         aria-current = "{{ $active ? 'page' : false }}"> 
        <i data-lucide="{{ $icon }}" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
        <span>{{ $slot }}</span>
        
</a>