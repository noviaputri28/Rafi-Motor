<?php

namespace App\Http\Controllers;

use App\Models\CheckOut;
use App\Models\Customer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    public function ktp(Customer $customer): StreamedResponse
    {
        Gate::authorize('view', $customer);

        abort_unless($customer->ktp_photo_path && Storage::disk('local')->exists($customer->ktp_photo_path), 404);

        return Storage::disk('local')->response($customer->ktp_photo_path);
    }

    public function signature(CheckOut $checkOut): StreamedResponse
    {
        Gate::authorize('view', $checkOut);

        abort_unless(
            $checkOut->customer_signature_path && Storage::disk('local')->exists($checkOut->customer_signature_path),
            404,
        );

        return Storage::disk('local')->response($checkOut->customer_signature_path);
    }
}
