<?php
// Reusable helper functions

if (!function_exists('formatRupiah')) {
    function formatRupiah($amount): string
    {
        if ($amount === null || $amount === '') return '';
        $num = (int)$amount;
        return 'Rp ' . number_format($num, 0, ',', '.');
    }
}

if (!function_exists('getProductPrice')) {
    // Returns price in integer (e.g., 75000). Add products here as needed.
    function getProductPrice(string $productKey): ?int
    {
        $map = [
            'billpro' => 75000,
            'quopro' => 75000,
        ];
        return $map[$productKey] ?? null;
    }
}

if (!function_exists('safe_redirect')) {
    function safe_redirect(string $url)
    {
        if (!headers_sent()) {
            header('Location: ' . $url);
            exit;
        }
        echo '<script>window.location.href = ' . json_encode($url) . ';</script>';
        exit;
    }
}
