<?php

namespace App\Http\Controllers;

use App\Jobs\SendQueuedEmail;
use App\Http\Requests\QueueMailRequest;
use Illuminate\Http\JsonResponse;

class QueueMailController extends Controller
{
    /**
     * Dispatch a demo email onto the queue.
     *
     * Validates the incoming request, dispatches the SendQueuedEmail job,
     * and returns a JSON acknowledgment.
     */
    public function __invoke(QueueMailRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $subject = $validated['subject'] ?? 'Queue demo mail';
        $message = $validated['message'] ?? 'This is a queued email sent from the demo endpoint.';

        SendQueuedEmail::dispatch(
            $validated['email'],
            $subject,
            $message
        );

        return response()->json([
            'message' => 'Email has been queued.',
        ], 202);
    }
}
