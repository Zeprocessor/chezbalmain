<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Services\ReviewService;

class MyReviews extends Component
{
    public function render()
    {
        $reviewService = app(ReviewService::class);
        $reviews = $reviewService->getUserReviews(auth()->id(), 10);

        return view('livewire.user.my-reviews', [
            'reviews' => $reviews,
        ])->layout('layouts.shop', [
            'title' => 'Mes Avis',
        ]);
    }
}
