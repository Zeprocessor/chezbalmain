<?php

namespace App\Livewire\Admin\Reviews;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Review;
use App\Services\ReviewService;

class Index extends Component
{
    use WithPagination;

    public $filterStatus = 'all'; // all, pending, approved

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function approveReview($reviewId)
    {
        $reviewService = app(ReviewService::class);

        if ($reviewService->approveReview($reviewId)) {
            session()->flash('success', 'Avis approuvé avec succès.');
        } else {
            session()->flash('error', 'Impossible d\'approuver l\'avis.');
        }
    }

    public function rejectReview($reviewId)
    {
        $reviewService = app(ReviewService::class);

        if ($reviewService->rejectReview($reviewId)) {
            session()->flash('success', 'Avis rejeté avec succès.');
        } else {
            session()->flash('error', 'Impossible de rejeter l\'avis.');
        }
    }

    public function deleteReview($reviewId)
    {
        $review = Review::find($reviewId);

        if ($review) {
            $review->delete();
            session()->flash('success', 'Avis supprimé avec succès.');
        } else {
            session()->flash('error', 'Avis introuvable.');
        }
    }

    public function render()
    {
        $reviews = Review::with(['product', 'user'])
            ->when($this->filterStatus === 'pending', function ($query) {
                $query->where('is_approved', false);
            })
            ->when($this->filterStatus === 'approved', function ($query) {
                $query->where('is_approved', true);
            })
            ->latest()
            ->paginate(15);

        return view('livewire.admin.reviews.index', [
            'reviews' => $reviews,
        ])->layout('layouts.admin', ['title' => 'Avis']);
    }
}
