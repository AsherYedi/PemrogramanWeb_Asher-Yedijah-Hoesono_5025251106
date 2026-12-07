<?php
/**
 * VoltPay | Helper kalkulator tagihan listrik (simulasi untuk belajar PHP).
 * Tarif pada proyek ini bersifat ilustratif, bukan tarif resmi PLN.
 */
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function rupiah(int $amount): string
{
    return 'Rp' . number_format($amount, 0, ',', '.');
}

/** @return array<string, array{label:string, rate:int, description:string}> */
function powerOptions(): array
{
    return [
        '900'  => ['label' => '900 VA', 'rate' => 1200, 'description' => 'Rumah tangga hemat'],
        '1300' => ['label' => '1.300 VA', 'rate' => 1450, 'description' => 'Rumah tangga reguler'],
        '2200' => ['label' => '2.200 VA', 'rate' => 1700, 'description' => 'Rumah tangga premium'],
    ];
}

/** @return array<string, array{label:string, fee:int}> */
function paymentOptions(): array
{
    return [
        'transfer' => ['label' => 'Transfer bank', 'fee' => 1500],
        'ewallet'  => ['label' => 'E-wallet', 'fee' => 1000],
        'tunai'    => ['label' => 'Tunai', 'fee' => 2500],
    ];
}

/**
 * @param array<string, mixed> $input
 * @return array{errors: array<string,string>, receipt: ?array<string,mixed>}
 */
function validateAndCalculate(array $input): array
{
    $errors = [];
    $powerOptions = powerOptions();
    $paymentOptions = paymentOptions();

    $name = trim((string) ($input['nama'] ?? ''));
    $customerId = strtoupper(trim((string) ($input['id_pelanggan'] ?? '')));
    $power = trim((string) ($input['daya'] ?? ''));
    $kwhRaw = trim((string) ($input['kwh'] ?? ''));
    $method = trim((string) ($input['metode'] ?? ''));

    if (mb_length_fallback($name) < 3 || mb_length_fallback($name) > 60) {
        $errors['nama'] = 'Nama harus berisi 3–60 karakter.';
    }
    if (!preg_match('/^[A-Z0-9-]{5,20}$/', $customerId)) {
        $errors['id_pelanggan'] = 'ID pelanggan harus 5–20 karakter (huruf, angka, atau -).';
    }
    if (!isset($powerOptions[$power])) {
        $errors['daya'] = 'Pilih daya listrik yang tersedia.';
    }
    // KWh untuk simulasi tugas dibatasi ke bilangan bulat positif.
    $kwh = filter_var($kwhRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2000]]);
    if ($kwh === false) {
        $errors['kwh'] = 'Pemakaian harus bilangan bulat antara 1 dan 2.000 kWh.';
    }
    if (!isset($paymentOptions[$method])) {
        $errors['metode'] = 'Pilih metode pembayaran.';
    }

    if ($errors !== []) {
        return ['errors' => $errors, 'receipt' => null];
    }

    $tariff = $powerOptions[$power]['rate'];
    $usageCost = $kwh * $tariff;
    $adminFee = $paymentOptions[$method]['fee'];

    return [
        'errors' => [],
        'receipt' => [
            'name' => $name,
            'customer_id' => $customerId,
            'power' => $powerOptions[$power]['label'],
            'kwh' => $kwh,
            'rate' => $tariff,
            'usage_cost' => $usageCost,
            'payment_method' => $paymentOptions[$method]['label'],
            'admin_fee' => $adminFee,
            'total' => $usageCost + $adminFee,
            'date' => date('d/m/Y H:i'),
        ],
    ];
}

function mb_length_fallback(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}
