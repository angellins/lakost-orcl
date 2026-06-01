@php
    // Bangun URL tujuan
    try {
        $url = route($route);
    } catch (\Exception $e) {
        $url = '#';
    }

    // Tentukan apakah item ini aktif
    $active = request()->routeIs($route)
        || str_starts_with(
            request()->route()?->getName() ?? '',
            explode('.index', $route)[0]
           );
@endphp

<a href="{{ $url }}"
   class="nav-link-item relative flex items-center gap-3 px-4 py-3 rounded-xl mb-1
          transition-all duration-200 group
          {{ $active
              ? 'bg-white/20 text-white border-l-4 border-white pl-3'
              : 'text-white/65 hover:text-white hover:bg-white/10 border-l-4 border-transparent pl-3'
          }}">

    {{-- Ikon --}}
    <i class="bi {{ $icon }} text-lg flex-shrink-0 nav-icon
              {{ $active ? 'text-white' : 'text-white/60 group-hover:text-white' }}
              transition-colors duration-200"></i>

    {{-- Label --}}
    <span class="nav-label text-sm font-medium leading-none truncate flex-1">
        {{ $label }}
    </span>

    {{-- Badge (jika ada) --}}
    @if($badge && $badge > 0)
    <span class="flex-shrink-0 min-w-[20px] h-5 px-1.5 rounded-full
                 {{ $badgeColor }} text-white text-[10px] font-bold
                 flex items-center justify-center badge-pulse">
        {{ $badge > 99 ? '99+' : $badge }}
    </span>
    @endif

    {{-- Indikator aktif --}}
    @if($active)
    <span class="absolute right-3 w-1.5 h-1.5 rounded-full bg-sky-400"></span>
    @endif
</a>
