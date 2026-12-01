<?php

namespace App\Livewire\Admin\Festive;

use App\Models\Setting;
use App\Services\FestiveService;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Component;

/**
 * Admin → Animations : choix de l'animation festive de la boutique,
 * de son message de bandeau et de sa période.
 */
class Index extends Component
{
    public $festive_theme = 'none';
    public $festive_message = '';
    public $festive_start = '';
    public $festive_end = '';

    public function mount()
    {
        $theme = Setting::get('festive_theme', 'none');

        $this->festive_theme = array_key_exists((string) $theme, FestiveService::THEMES) ? $theme : 'none';
        $this->festive_message = (string) Setting::get('festive_message', '');
        $this->festive_start = (string) Setting::get('festive_start', '');
        $this->festive_end = (string) Setting::get('festive_end', '');
    }

    public function save()
    {
        // Un champ date vidé revient en chaîne vide : on le traite comme « pas de borne »
        $this->festive_start = $this->festive_start ?: null;
        $this->festive_end = $this->festive_end ?: null;

        $this->validate([
            'festive_theme' => ['required', Rule::in(array_keys(FestiveService::THEMES))],
            'festive_message' => 'nullable|string|max:120',
            'festive_start' => 'nullable|date',
            'festive_end' => 'nullable|date|after_or_equal:festive_start',
        ], [
            'festive_theme.in' => 'Cette animation n\'existe pas.',
            'festive_message.max' => 'Le message ne doit pas dépasser 120 caractères.',
            'festive_end.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
        ]);

        Setting::setMany([
            'festive_theme' => $this->festive_theme,
            'festive_message' => trim((string) $this->festive_message),
            'festive_start' => $this->festive_start,
            'festive_end' => $this->festive_end,
        ]);

        app(FestiveService::class)->forget();

        session()->flash('success', 'Animation festive sauvegardée.');
    }

    /**
     * Coupe l'animation tout de suite, sans toucher au message ni aux dates
     */
    public function disable()
    {
        $this->festive_theme = 'none';

        Setting::set('festive_theme', 'none');
        app(FestiveService::class)->forget();

        session()->flash('success', 'Animation désactivée.');
    }

    /**
     * État de ce qui est enregistré (et non du formulaire en cours de saisie).
     *
     * @return array{state: string, label: string, detail: string}
     */
    protected function status(): array
    {
        $theme = (string) Setting::get('festive_theme', 'none');
        $start = Setting::get('festive_start');
        $end = Setting::get('festive_end');

        if ($theme === 'none' || !array_key_exists($theme, FestiveService::THEMES)) {
            return ['state' => 'off', 'label' => 'Désactivée', 'detail' => 'Aucune animation ne s\'affiche sur la boutique.'];
        }

        $name = FestiveService::THEMES[$theme];
        $today = Carbon::today();
        $format = fn ($date) => Carbon::parse($date)->format('d/m/Y');

        try {
            if ($start && $today->lt(Carbon::parse($start)->startOfDay())) {
                return ['state' => 'scheduled', 'label' => 'Programmée', 'detail' => $name . ' — démarre le ' . $format($start) . '.'];
            }

            if ($end && $today->gt(Carbon::parse($end)->startOfDay())) {
                return ['state' => 'ended', 'label' => 'Terminée', 'detail' => $name . ' — terminée depuis le ' . $format($end) . '.'];
            }

            return [
                'state' => 'active',
                'label' => 'Active en ce moment',
                'detail' => $name . ($end ? ' — jusqu\'au ' . $format($end) . ' inclus.' : ' — sans date de fin.'),
            ];
        } catch (\Throwable $e) {
            return ['state' => 'off', 'label' => 'Dates invalides', 'detail' => 'Corrigez les dates puis enregistrez.'];
        }
    }

    public function render()
    {
        return view('livewire.admin.festive.index', [
            'themes' => FestiveService::THEMES,
            'status' => $this->status(),
        ])->layout('layouts.admin', ['title' => 'Animations']);
    }
}
