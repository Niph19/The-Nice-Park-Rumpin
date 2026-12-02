<?php

namespace App\Http\Controllers;

use App\Services\MidtransNotificationService;
use App\Services\MidtransSnapService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MidtransNotificationController extends Controller
{
    public function __invoke(
        Request $request,
        MidtransNotificationService $notifications,
        MidtransSnapService $midtrans,
    ): Response {
        if (blank(config('services.midtrans.signature_secret_key')) || blank(config('services.midtrans.server_key'))) {
            return response('Unavailable', Response::HTTP_SERVICE_UNAVAILABLE);
        }

        if (! $notifications->process($request->json()->all(), $midtrans)) {
            return response('Unavailable', Response::HTTP_SERVICE_UNAVAILABLE);
        }

        return response('OK', Response::HTTP_OK);
    }
}
