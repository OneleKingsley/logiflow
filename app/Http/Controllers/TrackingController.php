<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function show(Request $request): View
    {
        $rawRef = trim((string) $request->query('ref', ''));
        $normalized = strtoupper($rawRef);
        $cleaned = preg_replace('/[-_\s]/', '', $normalized);

        $delivery = null;
        $error = null;

        if ($rawRef !== '') {
            try {
                $delivery = Delivery::query()
                    ->with(['events', 'rider', 'otp'])
                    ->where(function ($q) use ($normalized, $cleaned) {
                        $q->whereRaw('UPPER(tracking_reference) = ?', [$normalized])
                          ->orWhereRaw('UPPER(id) = ?', [$normalized]);

                        if ($cleaned !== '') {
                            $q->orWhereRaw(
                                "UPPER(REPLACE(REPLACE(REPLACE(tracking_reference, '-', ''), '_', ''), ' ', '')) = ?",
                                [$cleaned]
                            );
                        }
                    })
                    ->first();

                if (! $delivery) {
                    $error = "No delivery found for \"{$normalized}\". Check the reference on your SMS and try again.";
                }
            } catch (QueryException $e) {
                $error = "Tracking is temporarily unavailable. Please try again later.";
            }
        }

        $samples = collect();

        try {
            $samples = Delivery::query()
                ->orderByDesc('created_at')
                ->limit(4)
                ->pluck('tracking_reference');
        } catch (QueryException $e) {
            // Samples are a nice-to-have; keep the page usable even if the
            // tracking_reference column is not yet populated.
            $samples = collect();
        }

        return view('public.track', [
            'ref'      => $rawRef,
            'delivery' => $delivery,
            'error'    => $error,
            'samples'  => $samples,
        ]);
    }
}