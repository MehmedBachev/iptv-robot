<?php
// Nicktoons kanalının açıldığı ana sitenin adresi
$site_url = "https://raid0.glebul.com:8443/dvr/nicktoons/"; 

// Siteden güncel m3u8 linkini çekmeye çalışıyoruz
$html = @file_get_contents($site_url);

if ($html) {
    preg_match('/https:\/\/.*\.m3u8\?token=[a-zA-Z0-9\-\_]+/', $html, $matches);
    if (!empty($matches[0])) {
        header("Location: " . $matches[0]);
        exit;
    }
}

// Eğer yukarıdaki otomatik bulamazsa, senin verdiğin link yapısını güncel zaman damgasıyla (timestamp) simüle eder
$current_time = time();
$past_time = $current_time - 10800; // 3 saat öncesi
$fallback_url = "https://raid0.glebul.com:8443/dvr/nicktoons/tracks-v1a1/rewind-43200.m3u8?token=73c75a683b8995fadbe64966d98dd03e5c6350f3-7e1761debe0cf9ec7e2520583e7706cf-" . $current_time . "-" . $past_time;

header("Location: " . $fallback_url);
exit;
?>
