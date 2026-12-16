<?php

declare(strict_types=1);

namespace FrnlLV;

use GutLV\GutStrings;
use GutLV\GutUrls;
use KrnlLV\ServiceRuntime;

class FrnlFacade
{
    private ServiceRuntime $runtime;
    /** @var array<string, array<string, mixed>> */
    private array $components = [];
    /** @var array<string, mixed> */
    private array $store = [];
    /** @var array<int, callable> */
    private array $subscribers = [];
    /** @var array<string, string> */
    private array $routes = [];
    /** @var array<int, string> */
    private array $history = [];
    /** @var array<string, array<string, string>> */
    private array $themes = [
        'light' => ['bg' => '#ffffff', 'fg' => '#111111'],
        'dark' => ['bg' => '#111111', 'fg' => '#ffffff'],
    ];
    private string $activeTheme = 'light';
    /** @var array<int, string> */
    private array $mounted = [];

    public function __construct(?ServiceRuntime $runtime = null)
    {
        $this->runtime = $runtime ?? new ServiceRuntime();
    }

    public function runtime(): ServiceRuntime
    {
        return $this->runtime;
    }

    public function validateAccessibility(string $role, string $label, string $live = 'off'): bool
    {
        return !GutStrings::isBlank($role) && !GutStrings::isBlank($label) && in_array($live, ['off', 'polite', 'assertive'], true);
    }

    public function registerComponent(string $name, string $version = '0.1.0'): void
    {
        $this->components[$name] = ['name' => $name, 'version' => $version];
    }

    public function hasComponent(string $name): bool
    {
        return array_key_exists($name, $this->components);
    }

    public function setState(string $key, mixed $value): void
    {
        $this->store[$key] = $value;
        foreach ($this->subscribers as $fn) {
            $fn($this->store);
        }
    }

    public function getState(string $key, mixed $default = null): mixed
    {
        return $this->store[$key] ?? $default;
    }

    public function subscribe(callable $fn): void
    {
        $this->subscribers[] = $fn;
    }

    public function registerRoute(string $path, string $target): void
    {
        $this->routes[GutUrls::normalizeStoragePath($path)] = $target;
    }

    public function navigate(string $path): ?string
    {
        $norm = GutUrls::normalizeStoragePath($path);
        if (!array_key_exists($norm, $this->routes)) {
            return null;
        }
        $this->history[] = $norm;
        return $this->routes[$norm];
    }

    public function setTheme(string $theme): bool
    {
        if (!array_key_exists($theme, $this->themes)) {
            return false;
        }
        $this->activeTheme = $theme;
        return true;
    }

    public function themeToken(string $key): ?string
    {
        return $this->themes[$this->activeTheme][$key] ?? null;
    }

    /** @return array<int, string> */
    public function validateField(?string $value, array $rules = []): array
    {
        $errs = [];
        $s = $value ?? '';
        if (!empty($rules['required']) && GutStrings::isBlank($s)) {
            $errs[] = 'required';
        }
        if (isset($rules['min_length']) && strlen($s) < (int)$rules['min_length']) {
            $errs[] = 'min_length';
        }
        if (!empty($rules['email']) && !GutStrings::isBlank($s) && !GutStrings::isEmail($s)) {
            $errs[] = 'email';
        }
        return $errs;
    }

    public function mount(string $component): void
    {
        if (!in_array($component, $this->mounted, true)) {
            $this->mounted[] = $component;
        }
    }

    /** @return array<int, string> */
    public function mounted(): array
    {
        return $this->mounted;
    }
}
