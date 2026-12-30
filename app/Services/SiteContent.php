<?php

namespace App\Services;

use App\Models\Button;
use App\Models\Member;
use App\Models\MenuItem;
use App\Models\Section;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Admin-managed content shared with every public view. Loaded lazily, once per request.
 */
class SiteContent
{
    private ?Collection $settings = null;

    private ?Collection $sections = null;

    private ?Collection $buttons = null;

    private ?Collection $menus = null;

    public function setting(string $key, string $default = ''): string
    {
        $this->settings ??= Setting::pluck('value', 'key');

        return (string) ($this->settings[$key] ?? $default);
    }

    /** Returns the section, or an empty hidden one when missing/disabled. */
    public function section(string $slug): Section
    {
        $this->sections ??= Section::all()->keyBy('slug');
        $section = $this->sections->get($slug);

        return $section?->is_active ? $section : new Section(['is_active' => false]);
    }

    public function visible(string $slug): bool
    {
        return (bool) $this->section($slug)->is_active;
    }

    public function button(string $slug): ?Button
    {
        $this->buttons ??= Button::where('is_active', true)->get()->keyBy('slug');

        return $this->buttons->get($slug);
    }

    public function menu(string $location): Collection
    {
        $this->menus ??= MenuItem::active()->get()->groupBy('location');

        return $this->menus->get($location, collect());
    }

    public function member(): ?Member
    {
        return Auth::guard('member')->user();
    }

    /** Renders admin-entered text (## başlık, - madde, **kalın**) as safe HTML. */
    public function markdown(?string $text): string
    {
        return Str::markdown((string) $text, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
    }

    public function isCurrent(string $url): bool
    {
        $path = '/'.trim(request()->path(), '/');
        $url = '/'.trim($url, '/');

        return $url === '/' ? $path === '/' : str_starts_with($path, $url);
    }
}
