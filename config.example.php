<?php

return [
    'host'     => '127.0.0.1',
    'port'     => 3306,
    'username' => 'root',
    'password' => '',
    'database' => 'contentplanner',
    // Isi path sertifikat CA hanya jika memakai database cloud (mis. Aiven).
    // Biarkan null untuk MySQL lokal.
    'ssl_ca'   => null,
];
