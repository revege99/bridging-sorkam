<?php
require_once 'vendor/autoload.php';

// Data dari BPJS
$cons_id    = "8858";
$secret_key = "1aQ28BEF29";
$user_key   = "c1b21d6f327be5b371692cf50a869b49";


date_default_timezone_set('UTC');
$timestamp = time();

$auth = "Basic ".base64_encode("0024B012.lemsa:Situmorang100226@@:095");
$data = $cons_id . "&" . $timestamp;
$signature = base64_encode(hash_hmac('sha256', $data, $secret_key, true));


$is_browser = isset($_SERVER['HTTP_USER_AGENT']);
$line_break = $is_browser ? "<br>" : PHP_EOL;

echo "========== BPJS PCare Header ==========" . $line_break;
echo "Content-Type: text/plain" . $line_break;
echo "X-cons-id: " . $cons_id . $line_break;
echo "X-timestamp: " . $timestamp . $line_break;
echo "X-signature: " . $signature . $line_break;
echo "X-authorization: " .$auth .$line_break;
echo "user_key: " . $user_key . $line_break;
echo "=======================================" . $line_break;



use LZCompressor\LZString;


function stringDecrypt($key, $string) {
    $encrypt_method = 'AES-256-CBC';
    $key_hash = hex2bin(hash('sha256', $key));
    $iv = substr($key_hash, 0, 16); // IV 16 byte
    return openssl_decrypt(base64_decode($string), $encrypt_method, $key_hash, OPENSSL_RAW_DATA, $iv);
}


function decompress($string) {
    return LZString::decompressFromEncodedURIComponent($string);
}


$consid    = "13216";         
$conspwd   = "3nG5007800";                  
$timestamp = "1773031018";       

// Gabungkan jadi key
$key = $cons_id . $secret_key . $timestamp;


$encrypted = '
uwTWRh7mnBIH9wvolzn540GG6J2j9W7AXi7qnbN88RRtMd7MTEGhhnofa1/e5WLCyj7AO2basvYSOFBPGa/aGWLAXmR2hCyBV/0CAxw/4ql7DAdhN/vsB1d88e8SuZ3xzmh5e1zPRFjuQWcxpOEtqJxjrwU7KALyGYQ9/1kgXRm0q2QhLEt+m3geylZ3om8iqor5Esyeox9/xu8O45yoRL9pFM4eEilS1NPkoddJFwfYItJCkI2vhzhgLSJiPVOtLdPscBtMc73kHsO+oFLrg93+mZ0P2buxhP1796bQ5NKnqbhzfF+50HzwOMEAGRtzrDB2WqUb8gA1c9Il+E0dsw==
';


$decrypted = stringDecrypt($key, $encrypted);

if ($decrypted === false) {
    echo " Gagal dekripsi. Periksa key, timestamp, atau data.\n";
    exit;
}



$original = decompress($decrypted);
if ($original === null) {
    echo "⚠️ Tidak dapat decompress. Mungkin data tidak dikompresi.\n";
} else {
    // echo "📄 Hasil decompress:\n";
    // echo "---------------------------\n";
    echo $original . "\n";
}
