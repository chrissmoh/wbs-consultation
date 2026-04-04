<?php

$path = resource_path('data/tanzania_regions_districts.json');

$regions = [];
if (is_readable($path)) {
    $decoded = json_decode((string) file_get_contents($path), true);
    if (is_array($decoded)) {
        $regions = $decoded;
        ksort($regions);
        foreach ($regions as $name => $districts) {
            if (is_array($districts)) {
                sort($districts);
                $regions[$name] = $districts;
            }
        }
    }
}

return [
    'regions' => $regions,
];
