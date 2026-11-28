<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

class FavoritesController extends Controller
{
    public function index(Request $request, string $locale): Response
    {
        $ids = array_slice(array_values(array_filter(
            array_map('intval', explode(',', (string) $request->get('ids', ''))),
            fn ($id) => $id > 0
        )), 0, 12);

        $cars = $ids
            ? CarListing::public()->whereIn('id', $ids)->get()->sortBy(fn($c) => array_search($c->id, $ids))->values()
            : collect();

        return Inertia::render('Favorites', ['cars' => $cars]);
    }
}
