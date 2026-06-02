<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DraftRental;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DraftRentalController extends Controller
{
    /**
     * Return paginated draft rentals (20 per page) with customer relation.
     */
    public function index(Request $request)
    {
        $perPage = 20;

        $query = DraftRental::with('customer')->orderBy('created_at', 'desc');

        // Optional status filter (e.g., for_pickup, for_return)
        $status = $request->query('status');
        if ($status) {
            $query->where('rental_status', $status);
        }

        $drafts = $query->paginate($perPage);
        return response()->json($drafts);
    }

    /**
     * Store a newly created draft rental.
     */
    public function store(Request $request): JsonResponse
{
    $validated = $request->validate([
        'receipt_number' => 'nullable|string|unique:draft_rentals,receipt_number',
        'customer.id' => 'nullable|exists:customers,id',
        'customer.firstName' => 'required|string|max:255',
        'customer.lastName' => 'required|string|max:255',
        'customer.email' => 'nullable|email|max:255',
        'customer.phone' => 'required|string|max:255',
        'customer.address' => 'nullable|string|max:255',
        'customer.affiliation' => 'nullable|string|max:255',
        'customer.social_media_link' => 'nullable|url|max:255',

        'customerID.photo' => 'nullable|string',

        'pickupDate' => 'required|date',
        'returnDate' => 'required|date|after_or_equal:pickupDate',

        'items' => 'required|array|min:1',
        'items.*.description' => 'required|string|max:1000',
        'items.*.photoPreview' => 'nullable|string',

        'payments' => 'required|array|min:1',
        'payments.*.amount' => 'required|numeric|min:0',
        'payments.*.type' => 'required|in:deposit,full',

        'notes' => 'nullable|string',
    ]);
    $customerData = $validated['customer'];
    $customerId = $customerData['id'] ?? null;

    // Handle customer ID photo
    $idPhotoUrl = null;
    if (!empty($validated['customerID']['photo']) && str_starts_with($validated['customerID']['photo'], 'data:image')) {
        preg_match(
            '/^data:image\/(\w+);base64,/',
            $validated['customerID']['photo'],
            $matches
        );

        $extension = $matches[1] ?? 'jpg';

        $imageData = preg_replace(
            '/^data:image\/\w+;base64,/',
            '',
            $validated['customerID']['photo']
        );

        $imageData = str_replace(' ', '+', $imageData);

        $filename = uniqid('id_', true) . '.' . $extension;

        Storage::disk('public')->put(
            'customers_identification/' . $filename,
            base64_decode($imageData)
        );

        $idPhotoUrl = Storage::url(
            'customers_identification/' . $filename
        );
    }

    if ($customerId) {
        $customer = Customer::findOrFail($customerId);
        // Update customer with ID photo if provided
        if ($idPhotoUrl) {
            $customer->update(['identification' => $idPhotoUrl]);
        }
    } else {
        $customer = Customer::create([
            'first_name' => $customerData['firstName'],
            'last_name' => $customerData['lastName'],
            'email' => $customerData['email'] ?? null,
            'contact_number' => $customerData['phone'],
            'address' => $customerData['address'] ?? null,
            'affiliation' => $customerData['affiliation'] ?? null,
            'social_media_link' => $customerData['social_media_link'] ?? null,
            'identification' => $idPhotoUrl,
        ]);
    }

    $items = collect($validated['items'])->map(function ($item) {

        $photoUrl = null;

        if (
            !empty($item['photoPreview']) &&
            str_starts_with($item['photoPreview'], 'data:image')
        ) {

            preg_match(
                '/^data:image\/(\w+);base64,/',
                $item['photoPreview'],
                $matches
            );

            $extension = $matches[1] ?? 'jpg';

            $imageData = preg_replace(
                '/^data:image\/\w+;base64,/',
                '',
                $item['photoPreview']
            );

            $imageData = str_replace(' ', '+', $imageData);

            $filename = uniqid('rental_', true) . '.' . $extension;

            Storage::disk('public')->put(
                'draft_rental_items/' . $filename,
                base64_decode($imageData)
            );

            $photoUrl = Storage::url(
                'draft_rental_items/' . $filename
            );
        }

        return [
            'description' => $item['description'],
            'photo_url' => $photoUrl,
        ];
    })->toArray();

    $payments = collect($validated['payments'])
        ->map(function ($payment) {
            return [
                'amount' => (float) $payment['amount'],
                'type' => $payment['type'],
            ];
        })
        ->toArray();

    $totalAmount = collect($payments)->sum('amount');

    $draftRental = DraftRental::create([
        'receipt_number' => $validated['receipt_number'],
        'customer_id' => $customer->id,
        'pickup_date' => $validated['pickupDate'],
        'return_date' => $validated['returnDate'],
        'rental_items' => $items,
        'payments' => $payments,
        'total_amount' => $totalAmount,
        'notes' => $validated['notes'] ?? null,
        'status' => 'unprocessed',
    ]);

    return response()->json(
        $draftRental->load('customer'),
        201
    );
}

    /**
     * Display the specified draft rental.
     */
    public function show($id): JsonResponse
    {
        $draft = DraftRental::with('customer')->findOrFail($id);
        return response()->json($draft);
    }

    public function confirmPickup(DraftRental $draft): JsonResponse
    {
        $draft->rental_status = 'for_return';
        $draft->save();

        return response()->json([
            'message' => 'Pickup confirmed',
            'draft' => $draft,
        ]);
    }

    public function confirmReturn(DraftRental $draft): JsonResponse
    {
        $draft->rental_status = 'completed';
        $draft->save();

        return response()->json([
            'message' => 'Return confirmed',
            'draft' => $draft,
        ]);
    }

    protected function generateUniqueReceiptNumber(): string
    {
        do {
            $receiptNumber = 'DR-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));
        } while (DraftRental::where('receipt_number', $receiptNumber)->exists());

        return $receiptNumber;
    }
}
