<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\NcmApiException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use App\Services\NcmShipmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function __construct(protected NcmShipmentService $shipments) {}

    public function edit()
    {
        $ncmBranches = [];

        try {
            $ncmBranches = $this->shipments->vendorBranches();
        } catch (NcmApiException $e) {
            Log::warning('Could not load NCM branches for settings', $e->logContext());
        }

        $webhookSecret = settings('ncm_webhook_secret');

        return view('admin.settings', [
            'site' => [
                'site_theme' => settings('site_theme'),
                'primary_color' => settings('primary_color'),
                'customer_registration' => settings('customer_registration'),
                'order_cancellation' => settings('order_cancellation'),
                'show_out_of_stock' => settings('show_out_of_stock'),
                'reviews_enabled' => settings('reviews_enabled'),
                'review_approval' => settings('review_approval'),
                'wishlist_enabled' => settings('wishlist_enabled'),
                'cart_enabled' => settings('cart_enabled'),
                'maintenance_mode' => settings('maintenance_mode'),
            ],
            'ncm' => [
                'enabled' => settings('ncm_enabled'),
                'from_branch' => settings('ncm_from_branch'),
                'to_branch' => settings('ncm_to_branch'),
                'delivery_type' => settings('ncm_delivery_type'),
                'default_weight' => settings('ncm_default_weight'),
                'webhook_secret' => $webhookSecret,
                'webhook_url' => route('webhooks.ncm.status')
                    .($webhookSecret !== '' ? '?secret='.urlencode($webhookSecret) : ''),
                'shop_location' => settings('shop_location'),
            ],
            'ncmBranches' => $ncmBranches,
            'ncmDeliveryTypes' => config('settings.delivery_types'),
            'themes' => config('settings.themes'),
            'primaryColors' => config('settings.primary_colors'),
            'counts' => [
                'customers' => User::where('role', 'customer')->count(),
                'blocked_customers' => User::where('role', 'customer')->where('status', 'blocked')->count(),
                'orders' => Order::count(),
                'pending_orders' => Order::where('status', 'pending')->count(),
                'products' => Product::count(),
                'out_of_stock_products' => Product::where('stock', '<=', 0)->count(),
                'reviews' => Review::count(),
                'pending_reviews' => Review::where('status', 'pending')->count(),
            ],
        ]);
    }

    public function update(Request $request)
    {
        $section = $request->input('section');

        $rules = match ($section) {
            'general' => [
                'store_name' => ['required', 'string', 'max:191'],
                'store_address' => ['nullable', 'string', 'max:500'],
                'store_phone' => ['nullable', 'string', 'max:50'],
                'store_email' => ['nullable', 'email', 'max:191'],
            ],
            'appearance' => [
                'site_theme' => ['required', Rule::in(array_keys(config('settings.themes')))],
                'primary_color' => ['required', Rule::in(array_keys(config('settings.primary_colors')))],
            ],
            'registration' => [
                'customer_registration' => ['required', Rule::in(['0', '1'])],
            ],
            'orders' => [
                'order_cancellation' => ['required', Rule::in(['0', '1'])],
            ],
            'products' => [
                'show_out_of_stock' => ['required', Rule::in(['0', '1'])],
            ],
            'reviews' => [
                'reviews_enabled' => ['required', Rule::in(['0', '1'])],
                'review_approval' => ['required', Rule::in(['0', '1'])],
            ],
            'wishlist' => [
                'wishlist_enabled' => ['required', Rule::in(['0', '1'])],
            ],
            'cart' => [
                'cart_enabled' => ['required', Rule::in(['0', '1'])],
            ],
            'maintenance' => [
                'maintenance_mode' => ['required', Rule::in(['0', '1'])],
            ],
            'ncm' => [
                'ncm_enabled' => ['required', Rule::in(['0', '1'])],
                'ncm_from_branch' => ['nullable', 'string', 'max:191'],
                'ncm_to_branch' => ['nullable', 'string', 'max:191'],
                'ncm_delivery_type' => ['required', Rule::in(array_keys(config('settings.delivery_types')))],
                'ncm_default_weight' => ['nullable', 'string', 'max:10'],
                'ncm_webhook_secret' => ['nullable', 'string', 'max:191'],
                'shop_location' => ['nullable', 'string', 'max:191'],
            ],
            default => abort(422),
        };

        $data = $request->validate($rules);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        $message = match ($section) {
            'general' => 'Store information updated.',
            'appearance' => 'Appearance settings updated.',
            'registration' => 'Customer registration settings updated.',
            'orders' => 'Order settings updated.',
            'products' => 'Product settings updated.',
            'reviews' => 'Review & rating settings updated.',
            'wishlist' => 'Wishlist settings updated.',
            'cart' => 'Cart settings updated.',
            'maintenance' => 'Maintenance mode updated.',
            'ncm' => 'NCM courier settings updated.',
            default => 'Settings updated.',
        };

        return redirect()->route('admin.settings', ['tab' => $section])->with('status', $message);
    }

    public function logoutOtherDevices(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        auth()->logoutOtherDevices($request->password);

        return back()->with('status', 'You have been signed out of all other devices.');
    }

    public function clearCache()
    {
        Artisan::call('optimize:clear');

        return back()->with('status', 'Application caches cleared successfully.');
    }

    public function resetSettings()
    {
        Setting::query()->delete();

        return back()->with('status', 'All settings have been reset to their defaults.');
    }

    public function registerNcmWebhook()
    {
        $webhookUrl = $this->ncmWebhookUrl();

        try {
            $this->shipments->registerWebhook($webhookUrl);
        } catch (NcmApiException $e) {
            Log::error('NCM webhook registration failed', $e->logContext());

            return back()->with('error', 'Could not register the NCM webhook.');
        }

        return back()->with('status', 'NCM webhook registered successfully.');
    }

    public function testNcmWebhook()
    {
        $webhookUrl = $this->ncmWebhookUrl();

        try {
            $this->shipments->testWebhook($webhookUrl);
        } catch (NcmApiException $e) {
            Log::error('NCM webhook test failed', $e->logContext());

            return back()->with('error', 'Could not send the NCM webhook test.');
        }

        return back()->with('status', 'NCM webhook test sent successfully.');
    }

    protected function ncmWebhookUrl(): string
    {
        $secret = settings('ncm_webhook_secret');

        return route('webhooks.ncm.status').($secret !== '' ? '?secret='.urlencode($secret) : '');
    }
}
