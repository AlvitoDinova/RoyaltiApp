<?php

use Illuminate\Support\Carbon;

if (!function_exists('format_rupiah')) {
    /**
     * Format number to Indonesian Rupiah currency format.
     *
     * @param float|int|string|null $amount
     * @param bool $withSymbol
     * @return string
     */
    function format_rupiah($amount, bool $withSymbol = true): string
    {
        $numeric = (float) ($amount ?? 0);
        $formatted = number_format($numeric, 0, ',', '.');
        return $withSymbol ? 'Rp ' . $formatted : $formatted;
    }
}

if (!function_exists('format_indonesian_date')) {
    /**
     * Format date to Indonesian localized date format.
     *
     * @param string|\DateTimeInterface|null $date
     * @param string $format
     * @return string
     */
    function format_indonesian_date($date, string $format = 'd F Y'): string
    {
        if (empty($date)) {
            return '-';
        }

        try {
            $months = [
                'January'   => 'Januari',
                'February'  => 'Februari',
                'March'     => 'Maret',
                'April'     => 'April',
                'May'       => 'Mei',
                'June'      => 'Juni',
                'July'      => 'Juli',
                'August'    => 'Agustus',
                'September' => 'September',
                'October'   => 'Oktober',
                'November'  => 'November',
                'December'  => 'Desember'
            ];

            $carbonDate = Carbon::parse($date);
            $formatted = $carbonDate->format($format);

            foreach ($months as $en => $id) {
                $formatted = str_replace($en, $id, $formatted);
            }

            return $formatted;
        } catch (\Throwable $e) {
            return (string) $date;
        }
    }
}

if (!function_exists('active_sidebar')) {
    /**
     * Determine if current request matches the route pattern.
     *
     * @param string|array $patterns
     * @param string $activeClass
     * @return string
     */
    function active_sidebar($patterns, string $activeClass = 'active'): string
    {
        return request()->is($patterns) ? $activeClass : '';
    }
}

if (!function_exists('status_badge_class')) {
    /**
     * Return CSS badge class for a given status string.
     *
     * @param string|null $status
     * @return string
     */
    function status_badge_class(?string $status): string
    {
        $status = strtolower(trim((string) $status));

        return match ($status) {
            'paid', 'active', 'processed', 'selesai', 'lunas' => 'badge-status-active',
            'pending', 'unpaid', 'terunda', 'menunggu',
            'waiting approval'                                 => 'badge-status-pending',
            'draft', 'expired', 'cancelled', 'batal'           => 'badge-status-draft',
            default                                            => 'badge-status-draft',
        };
    }
}
