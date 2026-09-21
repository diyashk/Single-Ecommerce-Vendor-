<?php

use App\Models\Setting;

if (! function_exists('settings')) {
    function settings(string $key, mixed $default = null): mixed
    {
        $default = $default ?? config('settings.defaults.'.$key);

        try {
            return Setting::get($key, $default);
        } catch (Throwable $e) {
            return $default;
        }
    }
}

if (! function_exists('product_image')) {
    function product_image($product, $fallback = null)
    {
        if (! empty($product->image)) {
            return asset('storage/'.$product->image);
        }

        $categorySlug = strtolower($product->category->slug ?? '');
        $productName = strtolower($product->name ?? '');

        $imageMap = [
            'headphones' => 'headphones.svg',
            'earbuds' => 'headphones.svg',
            'airpods' => 'headphones.svg',
            'earphones' => 'headphones.svg',
            'speaker' => 'headphones.svg',
            'smartphones' => 'smartphone.svg',
            'phone' => 'smartphone.svg',
            'iphone' => 'smartphone.svg',
            'samsung' => 'smartphone.svg',
            'laptops' => 'laptop.svg',
            'laptop' => 'laptop.svg',
            'macbook' => 'laptop.svg',
            'notebook' => 'laptop.svg',
            'tablets' => 'tablet.svg',
            'tablet' => 'tablet.svg',
            'ipad' => 'tablet.svg',
            'gaming' => 'gaming-mouse.svg',
            'mouse' => 'gaming-mouse.svg',
            'controller' => 'gaming-mouse.svg',
            'smartwatches' => 'smartwatch.svg',
            'smartwatch' => 'smartwatch.svg',
            'watch' => 'smartwatch.svg',
            'cameras' => 'camera.svg',
            'camera' => 'camera.svg',
            'accessories' => 'keyboard.svg',
            'keyboard' => 'keyboard.svg',
            'charger' => 'keyboard.svg',
            'case' => 'keyboard.svg',
            'hub' => 'keyboard.svg',
            'sleeve' => 'keyboard.svg',
        ];

        foreach ($imageMap as $key => $image) {
            if (str_contains($categorySlug, $key) || str_contains($productName, $key)) {
                return asset('images/products/'.$image);
            }
        }

        $fallbacks = [
            asset('images/products/headphones.svg'),
            asset('images/products/smartphone.svg'),
            asset('images/products/laptop.svg'),
            asset('images/products/smartwatch.svg'),
            asset('images/products/tablet.svg'),
        ];

        if ($fallback !== null) {
            return $fallback;
        }

        return $fallbacks[array_rand($fallbacks)];
    }
}

if (! function_exists('invoice_file_data_uri')) {
    function invoice_file_data_uri(?string $path): ?string
    {
        if (! $path || ! is_file($path) || ! is_readable($path)) {
            return null;
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        $mimes = [
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
        ];

        if (! isset($mimes[$ext])) {
            return null;
        }

        $data = @file_get_contents($path);

        if ($data === false || $data === '') {
            return null;
        }

        return 'data:'.$mimes[$ext].';base64,'.base64_encode($data);
    }
}

if (! function_exists('invoice_product_image')) {
    function invoice_product_image($product): ?string
    {
        $path = null;

        if (! empty($product->image)) {
            foreach ([
                storage_path('app/public/'.$product->image),
                public_path('storage/'.$product->image),
            ] as $candidate) {
                if (is_file($candidate)) {
                    $path = $candidate;
                    break;
                }
            }
        } else {
            $url = product_image($product);
            $file = basename((string) parse_url($url, PHP_URL_PATH));

            if ($file && str_contains($url, '/images/products/')) {
                $candidate = public_path('images/products/'.$file);

                if (is_file($candidate)) {
                    $path = $candidate;
                }
            }
        }

        return invoice_file_data_uri($path);
    }
}

if (! function_exists('invoice_store_logo')) {
    function invoice_store_logo(): ?string
    {
        return invoice_file_data_uri(public_path('images/techspot.jpg'));
    }
}
