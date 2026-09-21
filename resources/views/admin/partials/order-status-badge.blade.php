@php
    $badgeClass = 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300';
    $dotClass = 'bg-gray-400';

    switch ($status ?? 'pending') {
        case 'pending':
            $badgeClass = 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500';
            $dotClass = 'bg-warning-500';
            break;
        case 'confirmed':
            $badgeClass = 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500';
            $dotClass = 'bg-success-500';
            break;
        case 'preparing':
        case 'out_for_delivery':
            $badgeClass = 'bg-brand-50 text-brand-500 dark:bg-brand-500/15 dark:text-brand-500';
            $dotClass = 'bg-brand-500';
            break;
        case 'completed':
            $badgeClass = 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500';
            $dotClass = 'bg-success-500';
            break;
        case 'cancelled':
            $badgeClass = 'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500';
            $dotClass = 'bg-error-500';
            break;
    }
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium {{ $badgeClass }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}"></span>
    {{ $label ?? \Illuminate\Support\Str::headline(str_replace('_', ' ', $status ?? 'pending')) }}
</span>
