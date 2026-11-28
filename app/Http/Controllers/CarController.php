<?php

namespace App\Http\Controllers;

use App\Models\CarListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CarController extends Controller
{
    public function index(Request $request): Response
    {
        $query = CarListing::public();

        if ($request->filled('make')) {
            $query->where('make', $request->make);
        }
        if ($request->filled('model')) {
            $query->where('model', 'like', '%' . $request->model . '%');
        }
        if ($request->filled('body_type')) {
            $query->where('body_type', $request->body_type);
        }
        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->fuel_type);
        }
        if ($request->filled('transmission')) {
            $query->where('transmission', $request->transmission);
        }
        if ($request->filled('year_min')) {
            $query->where('year', '>=', $request->year_min);
        }
        if ($request->filled('year_max')) {
            $query->where('year', '<=', $request->year_max);
        }
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }
        if ($request->filled('mileage_max')) {
            $query->where('mileage', '<=', $request->mileage_max);
        }
        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('make', 'like', "%$kw%")
                  ->orWhere('model', 'like', "%$kw%")
                  ->orWhere('description_ja', 'like', "%$kw%")
                  ->orWhere('description_en', 'like', "%$kw%");
            });
        }

        $sort = $request->get('sort', 'newest');
        match ($sort) {
            'price_asc'    => $query->orderBy('price', 'asc'),
            'price_desc'   => $query->orderBy('price', 'desc'),
            'year_desc'    => $query->orderBy('year', 'desc'),
            'mileage_asc'  => $query->orderBy('mileage', 'asc'),
            default        => $query->orderBy('created_at', 'desc'),
        };

        $cars = $query->paginate(12)->withQueryString();

        return Inertia::render('Cars/Index', [
            'cars' => $cars,
            'filters' => $request->only([
                'make', 'model', 'body_type', 'fuel_type', 'transmission',
                'year_min', 'year_max', 'price_min', 'price_max',
                'mileage_max', 'keyword', 'sort',
            ]),
            'makes' => CarListing::makes(),
            'bodyTypes' => CarListing::bodyTypes(),
            'fuelTypes' => CarListing::fuelTypes(),
            'transmissions' => CarListing::transmissions(),
        ]);
    }

    public function show(string $locale, CarListing $car): Response
    {
        abort_if(!$car->published || $car->archived_at, 404);

        $car->increment('views');

        $related = CarListing::public()
            ->where('make', $car->make)
            ->where('id', '!=', $car->id)
            ->where('status', '!=', 'sold')
            ->latest()
            ->limit(4)
            ->get();

        return Inertia::render('Cars/Show', [
            'car'     => $car,
            'related' => $related,
        ]);
    }

    public function history(string $locale, CarListing $car): StreamedResponse
    {
        abort_unless($car->published && $car->archived_at === null, 404);

        $path = (string) $car->vehicle_history_pdf;
        abort_if($path === '' || str_contains($path, '..') || str_contains($path, '\\'), 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->download($path, 'vehicle-history.pdf', [
                    'Content-Type' => 'application/pdf',
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }
        }

        abort(404);
    }
}
