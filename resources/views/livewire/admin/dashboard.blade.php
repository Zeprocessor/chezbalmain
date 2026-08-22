<div>
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Revenue -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Chiffre d'affaires</p>
                    <p class="text-2xl font-bold text-gray-900">{{ formatPrice($orderStats['total_revenue']) }}</p>
                    <p class="text-sm text-green-600 mt-1">Ce mois: {{ formatPrice($orderStats['monthly_revenue']) }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- Orders -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Commandes</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $orderStats['total_orders'] }}</p>
                    <p class="text-sm text-yellow-600 mt-1">{{ $orderStats['pending_orders'] }} en attente</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
        </div>

        <!-- Products -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Produits</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalProducts }}</p>
                    <p class="text-sm text-orange-600 mt-1">{{ $lowStockProducts }} stock faible</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
        </div>

        <!-- Users -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Clients</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</p>
                    <p class="text-sm text-gray-500 mt-1">{{ $reviewStats['pending_reviews'] }} avis en attente</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        <div class="bg-yellow-50 rounded-lg p-4 text-center">
            <p class="text-2xl font-bold text-yellow-700">{{ $orderStats['pending_orders'] }}</p>
            <p class="text-xs text-yellow-600">En attente</p>
        </div>
        <div class="bg-purple-50 rounded-lg p-4 text-center">
            <p class="text-2xl font-bold text-purple-700">{{ $orderStats['processing_orders'] }}</p>
            <p class="text-xs text-purple-600">En traitement</p>
        </div>
        <div class="bg-green-50 rounded-lg p-4 text-center">
            <p class="text-2xl font-bold text-green-700">{{ $orderStats['delivered_orders'] }}</p>
            <p class="text-xs text-green-600">Livrées</p>
        </div>
        <div class="bg-red-50 rounded-lg p-4 text-center">
            <p class="text-2xl font-bold text-red-700">{{ $orderStats['cancelled_orders'] }}</p>
            <p class="text-xs text-red-600">Annulées</p>
        </div>
        <div class="bg-orange-50 rounded-lg p-4 text-center">
            <p class="text-2xl font-bold text-orange-700">{{ $outOfStockProducts }}</p>
            <p class="text-xs text-orange-600">Rupture stock</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-8">
        <!-- Recent Orders -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="flex items-center justify-between p-6 border-b">
                <h2 class="font-bold text-gray-900">Commandes récentes</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-blue-600 hover:underline">Voir tout</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                        <tr>
                            <th class="px-6 py-3 text-left">N°</th>
                            <th class="px-6 py-3 text-left">Client</th>
                            <th class="px-6 py-3 text-left">Total</th>
                            <th class="px-6 py-3 text-left">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-600 hover:underline text-sm">{{ $order->order_number }}</a>
                                </td>
                                <td class="px-6 py-3 text-sm text-gray-700">{{ $order->user->name ?? '-' }}</td>
                                <td class="px-6 py-3 text-sm font-semibold">{{ formatPrice($order->total) }}</td>
                                <td class="px-6 py-3">{!! orderStatusBadge($order->status) !!}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Aucune commande</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pending Reviews -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="flex items-center justify-between p-6 border-b">
                <h2 class="font-bold text-gray-900">Avis en attente</h2>
                <a href="{{ route('admin.reviews.index') }}" class="text-sm text-blue-600 hover:underline">Voir tout</a>
            </div>
            <div class="divide-y">
                @forelse($pendingReviews as $review)
                    <div class="p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-medium text-gray-900 text-sm">{{ $review->product->name }}</p>
                                <p class="text-xs text-gray-500">Par {{ $review->user->name }} - {{ $review->created_at->format('d/m/Y') }}</p>
                                <div class="flex mt-1">{!! renderStars($review->rating) !!}</div>
                            </div>
                        </div>
                        <p class="text-sm text-gray-700 mt-2 line-clamp-2">{{ $review->comment }}</p>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500">Aucun avis en attente</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
