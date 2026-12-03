<?php

declare(strict_types=1);

use RedBeanPHP\R;

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/lib/InspectionTypeService.php';

R::setup('sqlite::memory:');
R::exec('CREATE TABLE inspection (id INTEGER PRIMARY KEY, device_id INTEGER, archived_at TEXT, test_date TEXT, cable_length_m REAL)');
R::exec('CREATE TABLE device_attribute (id INTEGER PRIMARY KEY, device_id INTEGER, inspection_type_code TEXT, attribute_key TEXT, value_json TEXT, updated_at TEXT)');
R::exec("INSERT INTO inspection VALUES (1,1,NULL,'2026-01-01',2.5),(2,1,NULL,'2026-02-01',NULL),(3,1,'archived','2026-03-01',20)");
$type = InspectionTypeService::ELECTRICAL;

if (InspectionTypeService::electricalCableLength(1, []) !== 2.5
    || InspectionTypeService::electricalCableLength(2, []) !== null) {
    throw new RuntimeException('Expected latest known length for the same device only.');
}
InspectionTypeService::saveDeviceAttributes(1, $type, ['cable_length_m' => '1,75']);
$stored = InspectionTypeService::deviceAttributesById([1, 2], $type);
if (InspectionTypeService::electricalCableLength(1, $stored[1]) !== 1.75
    || InspectionTypeService::deviceAttributes(1, $type) !== $stored[1]
    || isset($stored[2])) {
    throw new RuntimeException('The stored device length must override inspection history.');
}
InspectionTypeService::saveDeviceAttributes(1, $type, ['cable_length_m' => '']);
if (InspectionTypeService::electricalCableLength(1, InspectionTypeService::deviceAttributes(1, $type)) !== null
    || InspectionTypeService::normalizeCableLength(-1) !== null
    || InspectionTypeService::normalizeCableLength(INF) !== null) {
    throw new RuntimeException('A cleared or invalid value must never be interpreted as a known length.');
}
echo "PASS: Device cable length is preferred and historical fallback is scoped to the device\n";
