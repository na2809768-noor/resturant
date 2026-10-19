
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;

class OffersController extends Controller
{
    // Admin: tamam offers
    public function index()
    {
        $offers = Offer::latest()->get();

        return response()->json([
            'status' => true,
            'data' => $offers,
        ]);
    }

    // Customer: active aur date-valid offers
    public function customerOffers()
    {
        $offers = $this->getActiveOffers();

        return view('customer.offers', compact('offers'));
    }

    // API: customer offers
    public function apiIndex()
    {
        $offers = $this->getActiveOffers();

        return response()->json([
            'status' => true,
            'data' => $offers,
        ]);
    }

    // Offer add karna
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'product_name' => 'required|string|max:255',
            'discount' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string|max:2048',
            'status' => 'required|in:active,scheduled,inactive',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $offer = Offer::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Offer added successfully.',
            'data' => $offer,
        ], 201);
    }

    // Offer update karna
    public function update(Request $request, $id)
    {
        $offer = Offer::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'product_name' => 'required|string|max:255',
            'discount' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string|max:2048',
            'status' => 'required|in:active,scheduled,inactive',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $offer->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Offer updated successfully.',
            'data' => $offer,
        ]);
    }

    // Offer delete karna
    public function destroy($id)
    {
        $offer = Offer::findOrFail($id);
        $offer->delete();

        return response()->json([
            'status' => true,
            'message' => 'Offer deleted successfully.',
        ]);
    }

    // Active offers filter
    private function getActiveOffers()
    {
        return Offer::where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhereDate('start_date', '<=', today());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', today());
            })
            ->latest()
            ->get();
    }
}
