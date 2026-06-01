<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SidebarItem extends Component
{
    public string  $route;
    public string  $icon;
    public string  $label;
    public ?int    $badge;
    public string  $badgeColor;
    public ?string $routeParam;
    public bool    $isActive;

    public function __construct(
        string  $route,
        string  $icon,
        string  $label,
        ?int    $badge      = null,
        string  $badgeColor = 'bg-red-500',
        ?string $routeParam = null
    ) {
        $this->route      = $route;
        $this->icon       = $icon;
        $this->label      = $label;
        $this->badge      = $badge;
        $this->badgeColor = $badgeColor;
        $this->routeParam = $routeParam;

        // Cek apakah item ini aktif berdasarkan route saat ini
        try {
            $this->isActive = request()->routeIs($route) ||
                              str_starts_with(request()->route()?->getName() ?? '', explode('.', $route)[0]);
        } catch (\Exception $e) {
            $this->isActive = false;
        }
    }

    public function render(): View|Closure|string
    {
        return view('components.sidebar-item');
    }
}
