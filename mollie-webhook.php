<?php
/**
 * mollie-webhook.php — Betalingsbevestiging verwerken
 * Steiger X — steigerx.nl
 *
 * Mollie roept dit bestand aan na een betaling (betaald, geannuleerd, etc.).
 * Dit script stuurt een bevestigingsmail naar jullie en naar de klant.
 *
 * ─────────────────────────────────────────────────────────────
 * Zelfde API-sleutel als in betalen.php invullen.
 * ─────────────────────────────────────────────────────────────
 */

define('MOLLIE_API_KEY', 'live_B36nxacPA7Rw5SUBhn4jdzrrdvJc7x');  // ← AANPASSEN (zelfde als betalen.php)
define('BEDRIJF_EMAIL',  'info@steigerx.nl');           // ← jullie e-mailadres
define('BEDRIJF_NAAM',   'Steiger X');
define('BEDRIJF_TEL',    '06 40 92 97 72');

// ─── LOGGING HELPER ───────────────────────────────────────────
function logWh(string $msg): void {
    error_log('[steigerx-webhook] ' . $msg);
}

// ─── WEBHOOK ONTVANGEN ────────────────────────────────────────
$paymentId = $_POST['id'] ?? '';

if (empty($paymentId)) {
    logWh('Geen payment ID ontvangen');
    http_response_code(400);
    exit;
}

// ─── BETAALSTATUS OPHALEN BIJ MOLLIE ──────────────────────────
$ch = curl_init('https://api.mollie.com/v2/payments/' . urlencode($paymentId));
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => [
        'Authorization: Bearer ' . MOLLIE_API_KEY,
        'Accept: application/json',
    ],
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_SSL_VERIFYPEER => true,
]);

$response   = curl_exec($ch);
$httpStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpStatus !== 200) {
    logWh('Kan betaling niet ophalen: HTTP ' . $httpStatus);
    http_response_code(500);
    exit;
}

$payment = json_decode($response, true);
$status  = $payment['status'] ?? '';

logWh('Payment ' . $paymentId . ' status: ' . $status);

// ─── ALLEEN BETAALDE BESTELLINGEN VERWERKEN ───────────────────
if ($status !== 'paid') {
    // Andere statussen (open, canceled, failed, expired) negeren we
    http_response_code(200);
    echo 'OK';
    exit;
}

// ─── METADATA UITLEZEN ────────────────────────────────────────
$metaRaw  = $payment['metadata'] ?? '{}';
$meta     = is_array($metaRaw) ? $metaRaw : json_decode($metaRaw, true);
$klant    = $meta['klant']       ?? [];
$regels   = $meta['orderRegels'] ?? [];
$exclBtw  = $meta['totaalExcl']  ?? 0;
$btw      = $meta['btw']         ?? 0;
$inclBtw  = $meta['totaalIncl']  ?? 0;

$klantnaam  = trim(($klant['naam']     ?? 'Onbekend'));
$email      = $klant['email']    ?? '';
$telefoon   = $klant['telefoon'] ?? '';
$bedrijf    = $klant['bedrijf']  ?? '';
$adres      = trim(($klant['adres'] ?? '') . ' ' . ($klant['postcode'] ?? '') . ' ' . ($klant['stad'] ?? ''));
$opmerking  = $klant['opmerking'] ?? '';
$bedrag     = $payment['amount']['value'] ?? '0.00';

// ─── PRODUCTENLIJST VOOR E-MAIL ───────────────────────────────
$regelsTekst = '';
foreach ($regels as $r) {
    $regelsTekst .= sprintf(
        "  • %s (×%d) — €%s\n",
        $r['naam'] ?? 'Product',
        $r['qty']  ?? 1,
        number_format(($r['prijs'] ?? 0) * ($r['qty'] ?? 1) / 100, 2, ',', '.')
    );
}

// ─── MAIL NAAR STEIGER X ──────────────────────────────────────
$onderwerpIntern = sprintf('[NIEUWE BESTELLING] %s — €%s', $klantnaam, $bedrag);

$bodyIntern  = "════════════════════════════════════════\n";
$bodyIntern .= "  NIEUWE BETAALDE BESTELLING — STEIGER X\n";
$bodyIntern .= "════════════════════════════════════════\n\n";
$bodyIntern .= "Mollie betaling ID : $paymentId\n";
$bodyIntern .= "Betaald bedrag     : €$bedrag incl. BTW\n\n";
$bodyIntern .= "─── KLANTGEGEVENS ───────────────────────\n";
$bodyIntern .= "Naam       : $klantnaam\n";
if ($bedrijf) $bodyIntern .= "Bedrijf    : $bedrijf\n";
$bodyIntern .= "E-mail     : $email\n";
$bodyIntern .= "Telefoon   : $telefoon\n";
$bodyIntern .= "Adres      : $adres\n";
if ($opmerking) $bodyIntern .= "Opmerking  : $opmerking\n";
$bodyIntern .= "\n─── BESTELLING ──────────────────────────\n";
$bodyIntern .= $regelsTekst;
$bodyIntern .= "\n";
$bodyIntern .= sprintf("  Subtotaal excl. BTW : €%s\n", number_format($exclBtw / 100, 2, ',', '.'));
$bodyIntern .= sprintf("  BTW 21%%            : €%s\n", number_format($btw / 100, 2, ',', '.'));
$bodyIntern .= sprintf("  TOTAAL incl. BTW   : €%s\n", number_format($inclBtw / 100, 2, ',', '.'));
$bodyIntern .= "\n════════════════════════════════════════\n";

$headersIntern = implode("\r\n", [
    'From: no-reply@steigerx.nl',
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8',
    'X-Mailer: PHP/' . PHP_VERSION,
]);

$mailInternVerstuurd = mail(BEDRIJF_EMAIL, $onderwerpIntern, $bodyIntern, $headersIntern);
logWh('Interne mail verstuurd naar ' . BEDRIJF_EMAIL . ': ' . ($mailInternVerstuurd ? 'ja' : 'nee'));

// ─── BEVESTIGINGSMAIL NAAR KLANT ──────────────────────────────
if (!empty($email)) {
    $onderwerpKlant = 'Bevestiging bestelling Steiger X — #' . substr($paymentId, -8);

    $bodyKlant  = "Beste $klantnaam,\n\n";
    $bodyKlant .= "Bedankt voor uw bestelling bij Steiger X!\n\n";
    $bodyKlant .= "We hebben uw betaling van €$bedrag incl. BTW ontvangen.\n";
    $bodyKlant .= "Wij nemen zo spoedig mogelijk contact met u op over de levering.\n\n";
    $bodyKlant .= "─── UW BESTELLING ───────────────────────\n";
    $bodyKlant .= $regelsTekst;
    $bodyKlant .= "\n";
    $bodyKlant .= sprintf("  Totaal betaald : €%s incl. BTW\n", $bedrag);
    $bodyKlant .= "\n─── LEVERINGSADRES ──────────────────────\n";
    $bodyKlant .= "  $adres\n";
    if ($opmerking) $bodyKlant .= "  Opmerking: $opmerking\n";
    $bodyKlant .= "\n─────────────────────────────────────────\n";
    $bodyKlant .= "Vragen? Wij staan voor u klaar:\n";
    $bodyKlant .= "  E-mail    : " . BEDRIJF_EMAIL . "\n";
    $bodyKlant .= "  Telefoon  : " . BEDRIJF_TEL . "\n";
    $bodyKlant .= "  Website   : https://www.steigerx.nl\n\n";
    $bodyKlant .= "Met vriendelijke groet,\n";
    $bodyKlant .= "Team " . BEDRIJF_NAAM . "\n";

    $headersKlant = implode("\r\n", [
        'From: ' . BEDRIJF_NAAM . ' <' . BEDRIJF_EMAIL . '>',
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . PHP_VERSION,
    ]);

    $mailKlantVerstuurd = mail($email, $onderwerpKlant, $bodyKlant, $headersKlant);
    logWh('Klantmail verstuurd naar ' . $email . ': ' . ($mailKlantVerstuurd ? 'ja' : 'nee'));
}

// ─── MOLLIE VERWACHT 200 ──────────────────────────────────────
http_response_code(200);
echo 'OK';
