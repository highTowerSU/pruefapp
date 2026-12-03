<?php

declare(strict_types=1);

use RedBeanPHP\R;

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/controllers/StructureController.php';

R::setup('sqlite::memory:');
R::exec('CREATE TABLE inspection (id INTEGER PRIMARY KEY, device_id INTEGER, archived_at TEXT)');
R::exec('CREATE TABLE device (id INTEGER PRIMARY KEY, room_id INTEGER)');
R::exec('CREATE TABLE room (id INTEGER PRIMARY KEY, floor_id INTEGER, area_id INTEGER)');
R::exec('CREATE TABLE area (id INTEGER PRIMARY KEY, floor_id INTEGER)');
R::exec('CREATE TABLE floor (id INTEGER PRIMARY KEY, building_id INTEGER)');
R::exec('CREATE TABLE building (id INTEGER PRIMARY KEY, site_id INTEGER)');
R::exec('INSERT INTO inspection VALUES (1,1,NULL),(2,2,\'2026-11-15\')');
R::exec('INSERT INTO device VALUES (1,1),(2,2)');
R::exec('INSERT INTO room VALUES (1,0,1),(2,2,NULL)');
R::exec('INSERT INTO area VALUES (1,1)');
R::exec('INSERT INTO floor VALUES (1,1),(2,2)');
R::exec('INSERT INTO building VALUES (1,1),(2,2)');

$data = [
    'customers' => [
        (object) ['id' => 1, 'name' => 'Werk', 'parent_customer_id' => 3],
        (object) ['id' => 2, 'name' => 'Büro', 'parent_customer_id' => 0],
        (object) ['id' => 3, 'name' => 'Gruppe', 'parent_customer_id' => 0],
        (object) ['id' => 4, 'name' => 'Manueller Kunde', 'parent_customer_id' => 0, 'created_in_pruefapp' => 1],
    ],
    'sites' => [
        (object) ['id' => 1, 'name' => 'Halle', 'customer_id' => 1],
        (object) ['id' => 2, 'name' => 'Verwaltung', 'customer_id' => 2],
        (object) ['id' => 3, 'name' => 'Lager', 'customer_id' => 1],
    ],
    'buildings' => R::findAll('building'),
    'floors' => R::findAll('floor'),
    'areas' => R::findAll('area'),
    'rooms' => R::findAll('room'),
];
foreach (['customers', 'sites'] as $key) {
    foreach ($data[$key] as $row) {
        $row->code = $row->description = $row->comment = '';
    }
}
$filter = new ReflectionMethod(StructureController::class, 'filterDirectory');
$ids = static fn(array $rows): array => array_map(static fn($row): int => (int) $row->id, array_values($rows));
$overview = $filter->invoke(null, $data, '');
if ($ids($overview['customers']) !== [1, 3, 4] || $ids($overview['sites']) !== [1] || $ids($overview['rooms']) !== [1]) {
    throw new RuntimeException('Übersicht muss aktive Prüfungen, Oberkunden und via Bereich zugeordnete Räume abbilden.');
}
$search = $filter->invoke(null, $data, 'BÜRO');
if ($ids($search['customers']) !== [2] || $ids($search['sites']) !== [2] || isset($search['activeCustomerIds'][2])) {
    throw new RuntimeException('Kunden ohne aktive Prüfungen müssen über die Suche erkennbar sein.');
}
$search = $filter->invoke(null, $data, 'Lager');
if ($ids($search['sites']) !== [3] || !isset($search['activeCustomerIds'][1])) {
    throw new RuntimeException('Die Standortsuche muss den Prüfstatus des Kunden über alle seine Standorte erkennen.');
}
echo "PASS: Structure directory shows inspected branches and finds uninspected entries on search\n";
