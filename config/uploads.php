<?php

// Suurte PDF-failide (käsikirjade skaneeringud) üleslaadimine tükkidena.
// Kirjeldus: app/Support/ChunkedUpload.php ja resources/js/chunked-upload.js

return [

    // Ühe PDF-faili suurim lubatud suurus (MB)
    'max_mb' => (int) env('UPLOAD_MAX_MB', 1024),

    // Ühe tüki suurus (MB). Tegelik tükk on vajadusel väiksem, et mahtuda serveri
    // PHP piirangutesse (upload_max_filesize, post_max_size).
    'chunk_mb' => (int) env('UPLOAD_CHUNK_MB', 4),

    // Pooleli jäänud üleslaadimised kustutatakse pärast seda aega (tundides)
    'stale_hours' => 24,

];
