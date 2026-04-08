<?php
// PHP-fouten nooit tonen in de output (zou JSON verpesten)
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);
ob_start(); // output buffering aan — voorkomt dat warnings in de response lekken

/**
 * betalen.php — Mollie betaling aanmaken
 * Steiger X — steigerx.nl
 *
 * ─────────────────────────────────────────────────────────────
 * CONFIGURATIE: Vul hieronder jouw Mollie API-sleutel in.
 * Je vindt deze in: Mollie Dashboard → Developers → API-keys
 *
 * Gebruik "test_xxx" om te testen, "live_xxx" voor echte betalingen.
 * ─────────────────────────────────────────────────────────────
 */

define('MOLLIE_API_KEY',  'live_B36nxacPA7Rw5SUBhn4jdzrrdvJc7x');  // ← AANPASSEN
define('SITE_URL',        'https://www.steigerx.nl');   // ← eventueel aanpassen
define('CONTACT_EMAIL',   'info@steigerx.nl');          // ← eventueel aanpassen

// ─── CORS / headers ───────────────────────────────────────────
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_clean();
    http_response_code(405);
    echo json_encode(['error' => 'Methode niet toegestaan']);
    exit;
}

// ─── SERVER-SIDE PRIJSLIJST (excl. btw, in eurocenten) ───────
// Prijzen worden NOOIT vanuit de browser overgenomen.
$PRIJZEN = [
     1 => 159900,   2 => 165000,   3 => 169900,   4 => 175000,   5 => 209900,
     6 => 109900,   7 => 115000,   8 => 119900,   9 => 195000,  10 => 205000,
    11 => 109900,  12 => 115000,  13 => 119900,  14 => 165000,  15 => 199900,
    16 => 225000,  17 => 179900,  18 => 125000,  19 => 129900,  20 => 135000,
    21 => 139900,  22 => 145000,  23 => 155000,  24 => 169900,  25 => 209900,
    26 => 125000,  27 => 129900,  28 => 135000,  29 => 139900,  30 => 145000,
    31 => 169900,  32 => 195000,
];

$PRODUCTNAMEN = [
     1 => 'Basic 75×190 — 6,2m Gevelsteiger',       2 => 'Basic 90×190 — 6,2m Gevelsteiger',
     3 => 'Basic 75×250 — 6,2m Gevelsteiger',       4 => 'Basic 90×250 — 6,2m Gevelsteiger',
     5 => 'Basic 75×190 — 8,2m Gevelsteiger',       6 => 'Original 75×190 — 4,2m Gevelsteiger',
     7 => 'Original 90×190 — 4,2m Gevelsteiger',    8 => 'Original 75×250 — 4,2m Gevelsteiger',
     9 => 'Original 90×250 — 6,2m Gevelsteiger',   10 => 'Original 90×305 — 6,2m Gevelsteiger',
    11 => 'Professional 75×190 — 4,2m Gevelsteiger',12 => 'Professional 90×190 — 4,2m Gevelsteiger',
    13 => 'Professional 75×250 — 4,2m Gevelsteiger',14 => 'Professional 90×250 — 5,2m Gevelsteiger',
    15 => 'Professional 90×250 — 6,2m Gevelsteiger',16 => 'Professional 135×250 — 6,2m Gevelsteiger',
    17 => 'Professional 135×305 — 5,2m Gevelsteiger',18 => 'Original 75×190 — 4,2m Vrijstaand',
    19 => 'Original 90×190 — 4,2m Vrijstaand',      20 => 'Original 75×250 — 4,2m Vrijstaand',
    21 => 'Original 90×250 — 4,2m Vrijstaand',      22 => 'Original 75×305 — 4,2m Vrijstaand',
    23 => 'Original 135×190 — 4,2m Vrijstaand',     24 => 'Original 75×190 — 5,2m Vrijstaand',
    25 => 'Original 90×305 — 5,2m Vrijstaand',      26 => 'Professional 75×190 — 4,2m Vrijstaand',
    27 => 'Professional 90×190 — 4,2m Vrijstaand',  28 => 'Professional 75×250 — 4,2m Vrijstaand',
    29 => 'Professional 90×250 — 4,2m Vrijstaand',  30 => 'Professional 75×305 — 4,2m Vrijstaand',
    31 => 'Professional 75×190 — 5,2m Vrijstaand',  32 => 'Professional 135×250 — 5,2m Vrijstaand',
];

// ─── INPUT LEZEN ──────────────────────────────────────────────
$raw   = file_get_contents('php://input');
$input = json_decode($raw, true);

if (!$input || !isset($input['cart'], $input['klant'])) {
    ob_clean(); http_response_code(400);
    echo json_encode(['error' => 'Ongeldige invoer']);
    exit;
}

$cart  = $input['cart'];
$klant = $input['klant'];

// ─── KLANTGEGEVENS VALIDEREN ──────────────────────────────────
$verplicht = ['voornaam','achternaam','email','telefoon','straat','huisnummer','postcode','stad'];
foreach ($verplicht as $veld) {
    if (empty(trim($klant[$veld] ?? ''))) {
        http_response_code(400);
        echo json_encode(['error' => "Veld '$veld' is verplicht"]);
        exit;
    }
}

if (!filter_var($klant['email'], FILTER_VALIDATE_EMAIL)) {
    ob_clean(); http_response_code(400);
    echo json_encode(['error' => 'Ongeldig e-mailadres']);
    exit;
}

// ─── CART SERVER-SIDE BEREKENEN ────────────────────────────────
$totaalExclBtw = 0;
$orderRegels   = [];

foreach ($cart as $id => $qty) {
    $id  = (int) $id;
    $qty = (int) $qty;
    if ($qty <= 0 || !isset($PRIJZEN[$id])) continue;

    $prijs          = $PRIJZEN[$id];
    $totaalExclBtw += $prijs * $qty;
    $orderRegels[]  = [
        'id'    => $id,
        'naam'  => 'Euroscaffold ' . ($PRODUCTNAMEN[$id] ?? ''),
        'qty'   => $qty,
        'prijs' => $prijs,
    ];
}

if (empty($orderRegels)) {
    ob_clean(); http_response_code(400);
    echo json_encode(['error' => 'Winkelwagen is leeg of bevat ongeldige producten']);
    exit;
}

$btw      = (int) round($totaalExclBtw * 0.21);
$inclBtw  = $totaalExclBtw + $btw;
$bedrag   = number_format($inclBtw / 100, 2, '.', '');

// ─── OMSCHRIJVING OPBOUWEN ────────────────────────────────────
$aantalProducten = array_sum(array_column($orderRegels, 'qty'));
$omschrijving    = sprintf(
    'Steiger X — %d steiger%s voor %s %s',
    $aantalProducten,
    $aantalProducten === 1 ? '' : 's',
    trim($klant['voornaam'] . ' ' . $klant['achternaam']),
    !empty($klant['bedrijf']) ? '(' . $klant['bedrijf'] . ')' : ''
);
$omschrijving = trim(substr($omschrijving, 0, 255));

// ─── METADATA ─────────────────────────────────────────────────
$metadata = json_encode([
    'klant'       => [
        'naam'       => trim($klant['voornaam'] . ' ' . $klant['achternaam']),
        'email'      => $klant['email'],
        'telefoon'   => $klant['telefoon'],
        'bedrijf'    => $klant['bedrijf'] ?? '',
        'adres'      => $klant['straat'] . ' ' . $klant['huisnummer'],
        'postcode'   => $klant['postcode'],
        'stad'       => $klant['stad'],
        'opmerking'  => $klant['opmerking'] ?? '',
    ],
    'orderRegels' => $orderRegels,
    'totaalExcl'  => $totaalExclBtw,
    'btw'         => $btw,
    'totaalIncl'  => $inclBtw,
]);

// ─── MOLLIE BETALING AANMAKEN ─────────────────────────────────
$payload = json_encode([
    'amount'      => ['currency' => 'EUR', 'value' => $bedrag],
    'description' => $omschrijving,
    'redirectUrl' => SITE_URL . '/order-succes.html',
    'webhookUrl'  => SITE_URL . '/mollie-webhook.php',
    'locale'      => 'nl_NL',
    'metadata'    => $metadata,
]);

$ch = curl_init('https://api.mollie.com/v2/payments');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => [
        'Authorization: Bearer ' . MOLLIE_API_KEY,
        'Content-Type: application/json',
        'Accept: application/json',
    ],
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_SSL_VERIFYPEER => true,
]);

$response   = curl_exec($ch);
$httpStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError  = curl_error($ch);
curl_close($ch);

if ($curlError) {
    error_log('[steigerx] cURL fout: ' . $curlError);
    ob_clean(); http_response_code(500);
    echo json_encode(['error' => 'Verbindingsfout. Probeer het later opnieuw.']);
    exit;
}

$payment = json_decode($response, true);

if ($httpStatus !== 201 || empty($payment['_links']['checkout']['href'])) {
    $mollieError = $payment['detail'] ?? $payment['title'] ?? 'Onbekende fout';
    error_log('[steigerx] Mollie fout (' . $httpStatus . '): ' . $mollieError);
    ob_clean(); http_response_code(500);
    echo json_encode(['error' => 'Betaling kon niet worden aangemaakt. Controleer uw gegevens of neem contact op.']);
    exit;
}

// ─── SUCCES → CHECKOUT URL TERUGGEVEN ────────────────────────
ob_clean(); // gooi eventuele PHP-warnings weg voor de JSON output
echo json_encode([
    'checkoutUrl' => $payment['_links']['checkout']['href'],
    'paymentId'   => $payment['id'],
]);
