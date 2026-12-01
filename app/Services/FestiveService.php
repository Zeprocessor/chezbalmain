<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Carbon;

/**
 * Animation festive de la boutique (fêtes de fin d'année, Saint-Valentin, fête nationale...).
 *
 * Réglée dans Admin → Animations. Les particules elles-mêmes sont
 * dessinées côté navigateur par resources/js/festive.js.
 */
class FestiveService
{
    /**
     * Thèmes disponibles : clé enregistrée => libellé affiché dans l'admin.
     * Chaque clé doit avoir son équivalent dans resources/js/festive.js.
     */
    public const THEMES = [
        'none' => 'Aucune animation',
        'snow' => 'Neige — fêtes de fin d\'année',
        'confetti' => 'Confettis — nouvel an, anniversaire, soldes',
        'stars' => 'Étoiles scintillantes — soirées, fêtes religieuses',
        'hearts' => 'Cœurs — Saint-Valentin, fête des mères',
        'ivoire' => 'Orange, blanc, vert — fête nationale',
    ];

    /**
     * Résultat mémorisé pour la requête : la mise en page et l'en-tête le lisent tous les deux.
     */
    protected bool $resolved = false;

    protected ?array $current = null;

    /**
     * Animation à afficher maintenant, ou null.
     *
     * @return array{theme: string, message: ?string}|null
     */
    public function current(): ?array
    {
        if ($this->resolved) {
            return $this->current;
        }

        $this->resolved = true;

        $theme = (string) Setting::get('festive_theme', 'none');

        // Cas courant : rien d'activé, on s'arrête après une seule lecture
        if ($theme === 'none' || !array_key_exists($theme, self::THEMES)) {
            return $this->current = null;
        }

        if (!$this->isWithinPeriod(Setting::get('festive_start'), Setting::get('festive_end'))) {
            return $this->current = null;
        }

        $message = trim((string) Setting::get('festive_message', ''));

        return $this->current = [
            'theme' => $theme,
            'message' => $message !== '' ? $message : null,
        ];
    }

    /**
     * Les deux bornes sont facultatives et incluses.
     */
    protected function isWithinPeriod(?string $start, ?string $end): bool
    {
        $today = Carbon::today();

        try {
            if ($start && $today->lt(Carbon::parse($start)->startOfDay())) {
                return false;
            }

            if ($end && $today->gt(Carbon::parse($end)->startOfDay())) {
                return false;
            }
        } catch (\Throwable $e) {
            // Une date illisible ne doit jamais casser la boutique : pas d'animation
            return false;
        }

        return true;
    }

    /**
     * Oublie le résultat mémorisé (après un changement de réglages)
     */
    public function forget(): void
    {
        $this->resolved = false;
        $this->current = null;
    }
}
