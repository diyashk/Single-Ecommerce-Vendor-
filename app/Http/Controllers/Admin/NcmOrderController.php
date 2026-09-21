<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\NcmApiException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\NcmLocationResolver;
use App\Services\NcmShipmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NcmOrderController extends Controller
{
    public function __construct(
        protected NcmShipmentService $shipments,
        protected NcmLocationResolver $resolver,
    ) {}

    public function createShipment(Request $request, Order $order): RedirectResponse
    {
        if ($order->ncm_order_id) {
            return back()->with('error', 'This order already has an NCM shipment ('.$order->ncm_order_id.').');
        }

        $data = $request->validate([
            'from_branch' => ['nullable', 'string', 'max:191'],
        ]);

        try {
            $destination = $this->resolver->resolveForOrder($order);
        } catch (\Throwable $e) {
            Log::error('NCM order destination resolution failed', ['order_id' => $order->id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Destination branch could not be determined: '.$e->getMessage());
        }

        if ($destination === null || trim((string) $destination['name']) === '') {
            return back()->with('error', 'Destination branch could not be determined from the customer delivery location. Update the delivery address before creating the NCM shipment.');
        }

        try {
            $this->shipments->createShipment($order, $data['from_branch'] ?: null, $destination['name']);
        } catch (NcmApiException $e) {
            Log::error('NCM admin shipment creation failed', array_merge($e->logContext(), [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ]));

            return back()->with('error', 'NCM shipment could not be created: '.($e->errorMessage ?: $e->getMessage()));
        } catch (\Throwable $e) {
            Log::error('NCM admin shipment creation failed', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'NCM shipment could not be created: '.$e->getMessage());
        }

        return back()->with('status', 'NCM shipment created successfully for order #'.$order->order_number.'.');
    }

    public function refreshStatus(Order $order): RedirectResponse
    {
        $this->requireNcmOrder($order);

        try {
            $status = $this->shipments->syncStatus($order);
        } catch (NcmApiException $e) {
            return back()->with('error', 'Could not refresh the NCM status: '.($e->errorMessage ?: 'NCM API error.'));
        }

        return back()->with('status', 'NCM status refreshed to: '.$status.'.');
    }

    public function track(Order $order): RedirectResponse
    {
        $this->requireNcmOrder($order);

        try {
            $ncmTrack = [
                'details' => $this->shipments->getOrderDetails($order),
                'history' => $this->shipments->getStatusHistory($order),
                'comments' => $this->shipments->getComments($order),
            ];
        } catch (NcmApiException $e) {
            return back()->with('error', 'Could not fetch NCM tracking information.');
        }

        return back()
            ->with('ncmTrack', $ncmTrack)
            ->with('status', 'NCM tracking information loaded.');
    }

    public function addComment(Request $request, Order $order): RedirectResponse
    {
        $this->requireNcmOrder($order);

        $data = $request->validate([
            'comment' => ['required', 'string', 'max:500'],
        ]);

        try {
            $this->shipments->addComment($order, $data['comment']);
        } catch (NcmApiException $e) {
            return back()->with('error', 'Could not add the NCM comment.');
        }

        return back()->with('status', 'NCM comment added successfully.');
    }

    public function returnOrder(Request $request, Order $order): RedirectResponse
    {
        $this->requireNcmOrder($order);

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->shipments->returnOrder($order, $data['reason'] ?: null);
        } catch (NcmApiException $e) {
            return back()->with('error', 'Could not request the NCM return.');
        }

        return back()->with('status', 'NCM return requested successfully.');
    }

    public function redirectOrder(Request $request, Order $order): RedirectResponse
    {
        $this->requireNcmOrder($order);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'destination_branch' => ['required', 'integer'],
        ]);

        try {
            $this->shipments->redirectOrder(
                $order,
                $data['name'],
                $data['phone'],
                $data['address'],
                (int) $data['destination_branch'],
            );
        } catch (NcmApiException $e) {
            return back()->with('error', 'Could not redirect the NCM shipment.');
        }

        return back()->with('status', 'NCM shipment redirected successfully.');
    }

    public function exchangeOrder(Order $order): RedirectResponse
    {
        $this->requireNcmOrder($order);

        try {
            $this->shipments->exchangeOrder($order);
        } catch (NcmApiException $e) {
            return back()->with('error', 'Could not create the NCM exchange order.');
        }

        return back()->with('status', 'NCM exchange order requested successfully.');
    }

    public function printLabel(Order $order)
    {
        $this->requireNcmOrder($order);

        try {
            $response = $this->shipments->getLabel($order);
        } catch (NcmApiException $e) {
            return back()->with('error', 'Could not retrieve the NCM label.');
        }

        $contentType = (string) $response->header('Content-Type');

        if (str_contains($contentType, 'json')) {
            $label = $response->json();

            $downloadUrl = $label['pdf'] ?? $label['label_url'] ?? $label['url'] ?? null;

            if (is_string($downloadUrl) && $downloadUrl !== '') {
                return redirect()->away($downloadUrl);
            }

            return back()
                ->with('ncmLabel', $label)
                ->with('status', 'NCM label retrieved.');
        }

        return response($response->body(), 200, [
            'Content-Type' => $contentType ?: 'application/pdf',
            'Content-Disposition' => 'inline; filename="ncm-label-'.$order->order_number.'.pdf"',
        ]);
    }

    protected function requireNcmOrder(Order $order): void
    {
        if (! $order->ncm_order_id) {
            abort(422, 'This order does not have an NCM shipment yet.');
        }
    }
}
