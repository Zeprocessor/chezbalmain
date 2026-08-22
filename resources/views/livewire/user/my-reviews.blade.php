<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-3xl">
        <h1 class="text-3xl font-bold text-gray-900 mb-8 font-montserrat">Mes Avis</h1>

        @if($reviews->count() > 0)
            <div class="space-y-4">
                @foreach($reviews as $review)
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <a href="{{ route('product.show', $review->product->slug) }}" class="font-semibold text-gray-900 hover:text-gray-700">
                                    {{ $review->product->name }}
                                </a>
                                <div class="flex items-center gap-2 mt-1">
                                    <div class="flex">{!! renderStars($review->rating) !!}</div>
                                    <span class="text-sm text-gray-500">{{ $review->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                            <div>
                                @if($review->is_approved)
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Approuvé</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">En attente</span>
                                @endif
                            </div>
                        </div>
                        @if($review->title)
                            <p class="font-medium text-gray-900">{{ $review->title }}</p>
                        @endif
                        <p class="text-gray-700 mt-1">{{ $review->comment }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">{{ $reviews->links() }}</div>
        @else
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Aucun avis</h2>
                <p class="text-gray-600 mb-6">Commandez des produits et partagez votre avis !</p>
                <a href="{{ route('shop.index') }}" class="inline-block px-8 py-3 bg-gray-900 text-white rounded-lg font-semibold hover:bg-gray-800 transition">
                    Découvrir la boutique
                </a>
            </div>
        @endif
    </div>
</div>
