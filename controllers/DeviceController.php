<?php

declare(strict_types=1);

use RedBeanPHP\R;

class DeviceController
{
    public static function vocabularyOptions(array $params, bool $isHx): array
    {
        if (!current_user_has_role('editor')) return forbidden_response();
        $field = (string) ($_GET['field'] ?? 'manufacturer');
        try {
            $values = DeviceVocabularyService::contextOptions($field, (string) ($_GET['manufacturer'] ?? ''), (string) ($_GET['model'] ?? ''));
            return [200, ['Content-Type' => 'application/json; charset=utf-8', 'Cache-Control' => 'no-store'], json_encode(['items' => $values], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)];
        } catch (Throwable $exception) {
            return [422, ['Content-Type' => 'application/json; charset=utf-8'], json_encode(['error' => $exception->getMessage()], JSON_UNESCAPED_UNICODE)];
        }
    }
    public static function index(array $params, bool $isHx): array
    {
        if (!current_user()) return [303, ['Location' => url_for('login.php')], ''];
        $listOnly = $isHx && ($_SERVER['HTTP_HX_TARGET'] ?? '') === 'device-list-panel';
        $rooms = array_values(R::findAll('room', ' ORDER BY name '));
        $allowedCustomers = current_user_customer_ids();
        if (!current_user_has_role('admin')) {
            $rooms = array_values(array_filter($rooms, static function ($room) use ($allowedCustomers): bool {
                $floor = R::load('floor', (int) $room->floor_id); $building = R::load('building', (int) $floor->building_id); $site = R::load('site', (int) $building->site_id);
                return in_array((int) $site->customer_id, $allowedCustomers, true);
            }));
        }
        $roomLabels = [];
        foreach ($rooms as $room) {
            $floor = R::load('floor', (int) $room->floor_id);
            $area = (int) ($room->area_id ?? 0) > 0 ? R::load('area', (int) $room->area_id) : null;
            $building = R::load('building', (int) $floor->building_id);
            $site = R::load('site', (int) $building->site_id);
            $customer = R::load('customer', (int) $site->customer_id);
            $tokens = [
                self::token($customer),
                self::token($site),
                StructureController::roomIdentifier($room, $floor, $area),
            ];
            $roomLabels[(int) $room->id] = implode(' · ', array_filter($tokens));
        }
        $requestedPerPage = (int) ($_GET['per_page'] ?? 50);
        $perPage = in_array($requestedPerPage, [25, 50, 100, 200], true) ? $requestedPerPage : 50;
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $query = trim((string) ($_GET['q'] ?? ''));
        $year = trim((string) ($_GET['year'] ?? ''));
        $from = trim((string) ($_GET['from'] ?? ''));
        $to = trim((string) ($_GET['to'] ?? ''));
        $customerId = (int) ($_GET['customer_id'] ?? 0);
        $siteId = (int) ($_GET['site_id'] ?? 0);
        $buildingId = (int) ($_GET['building_id'] ?? 0);
        $floorId = (int) ($_GET['floor_id'] ?? 0);
        $roomId = (int) ($_GET['room_id'] ?? 0);
        $deviceId = (int) ($_GET['device_id'] ?? 0);
        if ($deviceId > 0 && !R::load('device', $deviceId)->id) {
            $external = trim((string) ($_GET['device_id'] ?? ''));
            $resolved = R::findOne('device', ' external_number = ? ', [$external]);
            if ($resolved) $deviceId = (int) $resolved->id;
        }
        $newNumber = trim((string) ($_GET['new_number'] ?? ''));
        $inspectionStatus = trim((string) ($_GET['inspection_status'] ?? ''));
        $examiner = trim((string) ($_GET['examiner'] ?? ''));
        $dueStatus = trim((string) ($_GET['due_status'] ?? ''));
        $billingStatus = trim((string) ($_GET['billing_status'] ?? ''));
        $billingEligibility = trim((string) ($_GET['billing_eligibility'] ?? ''));
        $showArchived = current_user_is_superadmin() && ($_GET['show_archived'] ?? '') === '1';
        $sort = (string) ($_GET['sort'] ?? 'name');
        $orderBy = [
            'room' => 'd.room_id, d.name',
            // „ID“ meint in der Geräteansicht die sichtbare Gerätenummer,
            // nicht die interne Datenbank-ID. Daher natürlich numerisch sortieren.
            'id' => InspectionFilterService::deviceNumberOrder(),
            'name' => 'LOWER(d.name), d.id',
            'external_number' => InspectionFilterService::deviceNumberOrder(),
            'manufacturer' => 'LOWER(COALESCE(d.manufacturer, \'\')), LOWER(d.name), d.id',
            'inspection_newest' => "(SELECT MAX(i2.test_date) FROM inspection i2 WHERE i2.device_id = d.id AND COALESCE(i2.archived_at, '')='') DESC, d.name",
            'inspection_oldest' => "COALESCE((SELECT MIN(i2.test_date) FROM inspection i2 WHERE i2.device_id = d.id AND COALESCE(i2.archived_at, '')=''), '9999-12-31'), d.name",
        ][$sort] ?? 'LOWER(d.name), d.id';
        $where = [];
        $paramsQuery = [];
        if (!$showArchived) $where[] = "(d.archived_at IS NULL OR TRIM(d.archived_at) = '')";
        if (!current_user_has_role('admin')) {
            if ($allowedCustomers === []) $where[] = '1 = 0';
            else { $where[] = 'c.id IN (' . implode(',', array_fill(0, count($allowedCustomers), '?')) . ')'; array_push($paramsQuery, ...$allowedCustomers); }
        }
        // Customer choices cover all accessible devices, independently of the current filters and page.
        $customerOptionWhere = implode(' AND ', ['c.id IS NOT NULL', ...$where]);
        $customerOptionParams = $paramsQuery;
        if ($customerId > 0) { $where[] = 'c.id = ?'; $paramsQuery[] = $customerId; }
        if ($siteId > 0) { $where[] = 's.id = ?'; $paramsQuery[] = $siteId; }
        if ($buildingId > 0) { $where[] = 'b.id = ?'; $paramsQuery[] = $buildingId; }
        if ($floorId > 0) { $where[] = 'f.id = ?'; $paramsQuery[] = $floorId; }
        if ($roomId > 0) { $where[] = 'r.id = ?'; $paramsQuery[] = $roomId; }
        if ($deviceId > 0) { $where[] = 'd.id = ?'; $paramsQuery[] = $deviceId; }
        if ($query !== '') { $where[] = '(LOWER(d.name) LIKE ? OR LOWER(d.external_number) LIKE ? OR LOWER(d.inventory_number) LIKE ? OR LOWER(d.description) LIKE ? OR LOWER(d.comment) LIKE ?)'; $like = '%' . strtolower($query) . '%'; array_push($paramsQuery, $like, $like, $like, $like, $like); }
        $latestStatus = '(SELECT ' . InspectionEvaluationService::sqlStatusExpression('i2') . " FROM inspection i2 WHERE i2.device_id = d.id AND COALESCE(i2.archived_at, '')='' ORDER BY i2.test_date DESC, i2.id DESC LIMIT 1)";
        if (in_array($inspectionStatus, ['failed', 'passed', 'in_progress', 'data_missing', 'legacy'], true)) {
            $where[] = $latestStatus . ' = ?';
            $paramsQuery[] = $inspectionStatus;
        } elseif ($inspectionStatus === 'pending') {
            $where[] = $latestStatus . " IN ('in_progress','data_missing')";
        } elseif ($inspectionStatus === 'completed') {
            $where[] = $latestStatus . " IN ('passed','failed','legacy')";
        }
        $latestExaminer = InspectionFilterService::latestValueExpression('examiner');
        if ($examiner !== '') {
            $where[] = "LOWER(TRIM(COALESCE({$latestExaminer}, ''))) = LOWER(?)";
            $paramsQuery[] = $examiner;
        }
        $dueCondition = InspectionFilterService::dueCondition(
            $dueStatus,
            InspectionFilterService::latestValueExpression('next_due_date')
        );
        if ($dueCondition['sql'] !== '') {
            $where[] = '(' . $dueCondition['sql'] . ')';
            array_push($paramsQuery, ...$dueCondition['params']);
        }
        if (in_array($billingStatus, ['not_exported', 'export_pending', 'exported', 'export_failed', 'manually_unexported'], true)) {
            $where[] = "EXISTS (SELECT 1 FROM inspection ib WHERE ib.device_id = d.id AND ib.test_date >= '2025-01-01' AND COALESCE(ib.billing_status, CASE WHEN ib.billing_exported_at IS NULL OR ib.billing_exported_at = '' THEN 'not_exported' ELSE 'exported' END) = ?)";
            $paramsQuery[] = $billingStatus;
        }
        if (in_array($billingEligibility, ['billable', 'not_billable'], true)) {
            $where[] = "EXISTS (SELECT 1 FROM inspection ie WHERE ie.device_id = d.id AND ie.test_date >= '2025-01-01' AND COALESCE(ie.billing_eligibility, CASE WHEN ie.billable = 1 THEN 'billable' ELSE 'not_billable' END) = ?)";
            $paramsQuery[] = $billingEligibility;
        }
        $dateWhere = [];
        if (preg_match('/^\d{4}$/', $year)) { $dateWhere[] = 'i.test_date >= ? AND i.test_date < ?'; $paramsQuery[] = $year . '-01-01'; $paramsQuery[] = ((int) $year + 1) . '-01-01'; }
        if ($from !== '') { $dateWhere[] = 'i.test_date >= ?'; $paramsQuery[] = $from; }
        if ($to !== '') { $dateWhere[] = 'i.test_date <= ?'; $paramsQuery[] = $to; }
        $structureJoin = ' LEFT JOIN room r ON r.id = d.room_id LEFT JOIN floor f ON f.id = r.floor_id LEFT JOIN building b ON b.id = f.building_id LEFT JOIN site s ON s.id = b.site_id LEFT JOIN customer c ON c.id = s.customer_id ';
        $join = $structureJoin . ($dateWhere !== [] ? " JOIN inspection i ON i.device_id = d.id AND COALESCE(i.archived_at, '')='' " : '');
        if ($dateWhere !== []) $where[] = '(' . implode(' AND ', $dateWhere) . ')';
        $whereSql = $where === [] ? '' : ' WHERE ' . implode(' AND ', $where);
        $total = (int) R::getCell('SELECT COUNT(DISTINCT d.id) FROM device d' . $join . $whereSql, $paramsQuery);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        $offset = ($page - 1) * $perPage;
        $devices = array_values(R::getAll('SELECT DISTINCT d.* FROM device d' . $join . $whereSql . ' ORDER BY ' . $orderBy . ' LIMIT ' . $perPage . ' OFFSET ' . $offset, $paramsQuery));
        $deviceBeans = [];
        foreach ($devices as $row) { $bean = R::load('device', (int) $row['id']); $deviceBeans[] = $bean; }
        $devices = $deviceBeans;
        $inspections = [];
        foreach ($devices as $device) {
            $inspections[(int) $device->id] = array_values(R::findAll('inspection', " device_id = ? AND COALESCE(archived_at, '')='' ORDER BY test_date DESC, id DESC ", [(int) $device->id]));
            if (current_user_is_customer()) {
                $inspections[(int) $device->id] = array_values(array_filter(
                    $inspections[(int) $device->id],
                    static fn($inspection): bool => InspectionEvaluationService::isCompleted((string) ($inspection->result_status ?? ''))
                ));
            }
            if (!current_user_is_superadmin()) {
                foreach ($inspections[(int) $device->id] as $inspection) {
                    if ((string) ($inspection->classification ?? '') === 'migrated_import'
                        && !str_starts_with(ltrim((string) ($inspection->report_path ?? ''), '/'), 'reports/current/')
                    ) {
                        $inspection->report_path = '';
                    }
                }
            }
        }
        $customers = array_values(R::findAll('customer', ' ORDER BY name '));
        $sites = array_values(R::findAll('site', ' ORDER BY name '));
        $buildings = array_values(R::findAll('building', ' ORDER BY name '));
        $floors = array_values(R::findAll('floor', ' ORDER BY sort_order, name '));
        if (!current_user_has_role('admin')) {
            $customers = array_values(array_filter($customers, static fn($customer): bool => in_array((int) $customer->id, $allowedCustomers, true)));
            $sites = array_values(array_filter($sites, static fn($site): bool => in_array((int) $site->customer_id, $allowedCustomers, true)));
            $siteIds = array_fill_keys(array_map(static fn($site): int => (int) $site->id, $sites), true);
            $buildings = array_values(array_filter($buildings, static fn($building): bool => isset($siteIds[(int) $building->site_id])));
            $buildingIds = array_fill_keys(array_map(static fn($building): int => (int) $building->id, $buildings), true);
            $floors = array_values(array_filter($floors, static fn($floor): bool => isset($buildingIds[(int) $floor->building_id])));
        }
        $filterCustomerIds = array_fill_keys(R::getCol(
            'SELECT DISTINCT c.id FROM device d' . $structureJoin . ' WHERE ' . $customerOptionWhere,
            $customerOptionParams
        ), true);
        $filterCustomers = array_values(array_filter(
            $customers,
            static fn($customer): bool => isset($filterCustomerIds[(int) $customer->id])
        ));
        $entityLabel = static function ($entity): string {
            $code = trim((string) ($entity->code ?? ''));
            $name = trim((string) ($entity->name ?? ''));
            return $code !== '' && $name !== '' && strcasecmp($code, $name) !== 0 ? $code . ' · ' . $name : ($name ?: $code);
        };
        $siteLabels = $buildingLabels = $floorLabels = [];
        $siteCustomerIds = $buildingSiteIds = $floorBuildingIds = $roomFloorIds = [];
        foreach ($sites as $site) $siteLabels[(int) $site->id] = $entityLabel($site);
        foreach ($sites as $site) $siteCustomerIds[(int) $site->id] = (int) $site->customer_id;
        foreach ($buildings as $building) { $buildingLabels[(int) $building->id] = $entityLabel($building); $buildingSiteIds[(int) $building->id] = (int) $building->site_id; }
        foreach ($floors as $floor) { $floorLabels[(int) $floor->id] = $entityLabel($floor); $floorBuildingIds[(int) $floor->id] = (int) $floor->building_id; }
        foreach ($rooms as $room) $roomFloorIds[(int) $room->id] = (int) $room->floor_id;
        $vocabularyOptions = DeviceVocabularyService::options();
        $manufacturerOptions = $vocabularyOptions['manufacturer'];
        $manufacturerSeen = array_fill_keys($manufacturerOptions, true);
        $modelOptions = $vocabularyOptions['device_model'];
        $nameOptions = $vocabularyOptions['name'];
        $modelOptionsByManufacturer = [];
        $nameOptionsByManufacturerModel = [];
        foreach (R::getAll("SELECT manufacturer, device_model FROM device WHERE TRIM(COALESCE(manufacturer, '')) <> '' ORDER BY manufacturer, device_model") as $row) {
            $manufacturer = trim((string) ($row['manufacturer'] ?? ''));
            $model = trim((string) ($row['device_model'] ?? ''));
            if ($manufacturer === '') continue;
            $manufacturerSeen[DeviceVocabularyService::canonicalize('manufacturer', $manufacturer)] = true;
            if ($model !== '') $modelOptionsByManufacturer[$manufacturer][$model] = true;
        }
        foreach (R::getAll("SELECT manufacturer, device_model, name FROM device WHERE TRIM(COALESCE(manufacturer, '')) <> '' AND TRIM(COALESCE(device_model, '')) <> '' AND TRIM(COALESCE(name, '')) <> '' ORDER BY manufacturer, device_model, name") as $row) {
            $manufacturer = trim((string) ($row['manufacturer'] ?? ''));
            $model = trim((string) ($row['device_model'] ?? ''));
            $name = trim((string) ($row['name'] ?? ''));
            if ($manufacturer !== '' && $model !== '' && $name !== '') $nameOptionsByManufacturerModel[strtolower($manufacturer) . '|' . strtolower($model)][$name] = true;
        }
        $manufacturerOptions = array_values(array_keys($manufacturerSeen));
        usort($manufacturerOptions, static fn(string $a, string $b): int => $a === DeviceVocabularyService::NOT_RECOGNIZABLE ? -1 : ($b === DeviceVocabularyService::NOT_RECOGNIZABLE ? 1 : strnatcasecmp($a, $b)));
        foreach ($modelOptionsByManufacturer as $manufacturer => $models) { $modelOptionsByManufacturer[$manufacturer] = array_keys($models); natcasesort($modelOptionsByManufacturer[$manufacturer]); $modelOptionsByManufacturer[$manufacturer] = array_values($modelOptionsByManufacturer[$manufacturer]); }
        $suggestedDeviceNumber = '';
        foreach (R::getAll("SELECT external_number FROM device WHERE TRIM(COALESCE(external_number, '')) <> '' ORDER BY id DESC LIMIT 100") as $row) {
            $candidate = trim((string) ($row['external_number'] ?? ''));
            if (preg_match('/^\d+$/', $candidate)) { $suggestedDeviceNumber = (string) ((int) $candidate + 1); break; }
        }
        $selectedDeviceIds = array_values(array_unique(array_filter(array_map('intval', (array) ($_SESSION['device_selection'] ?? [])), static fn(int $id): bool => $id > 0)));
        $examinerOptions = InspectionFilterService::examinerOptions(
            $allowedCustomers,
            !current_user_has_role('admin')
        );
        $examinerUsers = [];
        if (current_user_has_role('admin')) {
            $examinerUsers = array_map(static function ($user): array {
                $name = trim((string) ($user->name ?? ''));
                $email = trim((string) ($user->email ?? ''));
                return [
                    'value' => $email !== '' ? $email : $name,
                    'label' => $name !== '' ? $name : $email,
                    'email' => $email,
                ];
            }, R::findAll('oauthuser', ' ORDER BY LOWER(name), LOWER(email), id '));
            $examinerUsers = array_values(array_filter($examinerUsers, static fn(array $user): bool => $user['value'] !== ''));
        }
        $zipJob = trim((string) ($_GET['zip_job'] ?? ''));
        $zipJobStatus = null;
        if (preg_match('/^[a-f0-9]{24}$/', $zipJob)) {
            $zipJobStatus = BackgroundJobService::find($zipJob);
        }
        $inspectionTypes = InspectionTypeService::active();
        $lastRoom = R::getRow("SELECT d.room_id, r.name FROM device d LEFT JOIN room r ON r.id = d.room_id WHERE d.room_id > 0 ORDER BY COALESCE(d.updated_at, d.created_at, '') DESC, d.id DESC LIMIT 1");
        $lastRoomId = (int) ($lastRoom['room_id'] ?? 0);
        $lastRoomLabel = trim((string) ($roomLabels[$lastRoomId] ?? ($lastRoom['name'] ?? '')));
        $user = current_user();
        $companionConnectionCount = $user ? count(InspectionCompanionService::activeForUser((int) $user->id)) : 0;
        foreach ($inspectionTypes as &$inspectionType) {
            $permission = InspectionTypeService::permissionForUser($user, (string) $inspectionType['code']);
            $inspectionType['allowed'] = $permission['allowed'];
            $inspectionType['permission_message'] = $permission['message'];
        }
        unset($inspectionType);
        $mediaByDevice = [];
        $visibleDeviceIds = array_map(static fn($device): int => (int) $device->id, $devices);
        if ($visibleDeviceIds !== []) {
            $marks = implode(',', array_fill(0, count($visibleDeviceIds), '?'));
            foreach (R::getAll("SELECT m.*, a.status AS analysis_status, a.proposal_json, a.error_message, a.provider_model FROM device_media m LEFT JOIN device_media_analysis a ON a.media_id = m.id WHERE m.device_id IN ($marks) ORDER BY m.created_at DESC, m.id DESC", $visibleDeviceIds) as $media) {
                $mediaByDevice[(int) $media['device_id']][] = $media;
            }
        }
        $cableLengths = [];
        if (current_user_has_role('admin', 'editor')) {
            $electricalAttributes = InspectionTypeService::deviceAttributesById(
                array_keys($inspections),
                InspectionTypeService::ELECTRICAL
            );
            foreach ($devices as $device) {
                $rowDeviceId = (int) $device->id;
                $attributes = $electricalAttributes[$rowDeviceId] ?? [];
                $cableLengths[$rowDeviceId] = InspectionTypeService::electricalCableLength(
                    $rowDeviceId,
                    $attributes,
                    $inspections[$rowDeviceId]
                );
            }
        }
        $content = render_template('device_index.php', [
                'devices' => $devices,
                'recentTypePlate' => !$listOnly && InspectionTypeService::canCreateDevices()
                    ? DeviceDraftMediaService::recentTypePlateProposal((int) current_user()->id)
                    : null,
                'cableLengths' => $cableLengths,
                'inspections' => $inspections,
                'rooms' => $rooms,
                'roomLabels' => $roomLabels,
                'customers' => $customers,
                'filterCustomers' => $filterCustomers,
                'sites' => $sites,
                'buildings' => $buildings,
                'floors' => $floors,
                'siteLabels' => $siteLabels,
                'buildingLabels' => $buildingLabels,
                'floorLabels' => $floorLabels,
                'siteCustomerIds' => $siteCustomerIds,
                'buildingSiteIds' => $buildingSiteIds,
                'floorBuildingIds' => $floorBuildingIds,
                'roomFloorIds' => $roomFloorIds,
                'canManage' => current_user_has_role('admin', 'editor'),
                'canCreate' => InspectionTypeService::canCreateDevices(),
                'canStartInspection' => current_user_has_role('admin', 'editor', 'inspector')
                    || InspectionTypeService::technicianCanStartInspection(),
                'canBulkManage' => current_user_is_superadmin(),
                'showArchived' => $showArchived,
                'manufacturerOptions' => $manufacturerOptions,
                'modelOptions' => $modelOptions,
                'nameOptions' => $nameOptions,
                'modelOptionsByManufacturer' => $modelOptionsByManufacturer,
                'nameOptionsByManufacturerModel' => array_map(static fn(array $names): array => array_keys($names), $nameOptionsByManufacturerModel),
                'inspectionReportUrl' => static fn(int $id): string => url_for('pruefungen/' . $id . '/bericht'),
                'page' => $page,
                'pages' => $pages,
                'total' => $total,
                'filters' => ['q' => $query, 'year' => $year, 'from' => $from, 'to' => $to, 'customer_id' => $customerId, 'site_id' => $siteId, 'building_id' => $buildingId, 'floor_id' => $floorId, 'room_id' => $roomId, 'inspection_status' => $inspectionStatus, 'examiner' => $examiner, 'due_status' => $dueStatus, 'billing_status' => $billingStatus, 'billing_eligibility' => $billingEligibility, 'per_page' => $perPage, 'sort' => $sort],
                'newNumber' => $newNumber,
                'suggestedDeviceNumber' => $suggestedDeviceNumber,
                'selectedDeviceIds' => $selectedDeviceIds,
                'examinerUsers' => $examinerUsers,
                'examinerOptions' => $examinerOptions,
                'zipJob' => $zipJob,
                'zipJobStatus' => $zipJobStatus,
                'selectedDeviceId' => $deviceId,
                'inspectionTypes' => $inspectionTypes,
                'lastRoomId' => $lastRoomId,
                'lastRoomLabel' => $lastRoomLabel,
                'companionConnectionCount' => $companionConnectionCount,
                'mediaByDevice' => $mediaByDevice,
                'listOnly' => $listOnly,
            ]);
        if ($isHx) return [200, ['Content-Type' => 'text/html; charset=utf-8'], $content];
        return [200, [], render_template('layout.php', [
            'title' => 'Geräte',
            'showCompanySubtitle' => false,
            'content' => $content,
        ])];
    }

    public static function selection(array $params, bool $isHx): array
    {
        if (!current_user_has_role('admin')) return [403, ['Content-Type' => 'application/json'], json_encode(['ok' => false])];
        $action = (string) ($_POST['action'] ?? 'set');
        $current = array_values(array_unique(array_filter(array_map('intval', (array) ($_SESSION['device_selection'] ?? [])), static fn(int $id): bool => $id > 0)));
        if ($action === 'clear') $current = [];
        else { $id = (int) ($_POST['id'] ?? 0); if ($id > 0 && $action === 'remove') $current = array_values(array_diff($current, [$id])); elseif ($id > 0 && $action === 'add' && !in_array($id, $current, true)) $current[] = $id; }
        $_SESSION['device_selection'] = $current;
        return [200, ['Content-Type' => 'application/json'], json_encode(['ok' => true, 'ids' => $current])];
    }

    public static function save(array $params, bool $isHx): array
    {
        $id = max(0, (int) ($_POST['id'] ?? 0));
        if ($id > 0 ? !current_user_has_role('admin', 'editor') : !InspectionTypeService::canCreateDevices()) {
            return forbidden_response();
        }
        $device = $id > 0 ? R::load('device', $id) : R::dispense('device');
        if ($id === 0) {
            $externalNumber = trim((string) ($_POST['external_number'] ?? ''));
            if ($externalNumber === '') { $_SESSION['fehlermeldung'] = 'Die Gerätenummer ist erforderlich.'; return [303, ['Location' => url_for('geraete')], '']; }
            if (R::findOne('device', ' external_number = ? ', [$externalNumber])) { $_SESSION['fehlermeldung'] = 'Diese Gerätenummer ist bereits vorhanden.'; return [303, ['Location' => url_for('geraete?device_id=' . (int) R::findOne('device', ' external_number = ? ', [$externalNumber])->id)], '']; }
            $device->external_number = $externalNumber;
        }
        $vocabulary = DeviceVocabularyService::canonicalizeDeviceValues([
            'name' => (string) ($_POST['name'] ?? ''),
            'manufacturer' => (string) ($_POST['manufacturer'] ?? ''),
            'device_model' => (string) ($_POST['device_model'] ?? ''),
        ]);
        $name = $vocabulary['name'];
        $roomId = (int) ($_POST['room_id'] ?? 0);
        $room = R::load('room', $roomId);
        if ($name === '' || !$roomId || !$room->id) {
            $_SESSION['fehlermeldung'] = 'Gerätename und Raum sind erforderlich.';
            return [303, ['Location' => url_for('geraete')], ''];
        }
        if (!current_user_can_access_customer(device_customer_id((object) ['room_id' => $roomId]))
            || ($id > 0 && (!$device->id || !current_user_can_access_customer(device_customer_id($device))))) {
            return forbidden_response();
        }
        $metadata = trim((string) ($_POST['metadata_json'] ?? ''));
        $decoded = $metadata === '' ? new \stdClass() : json_decode($metadata);
        if (!$decoded instanceof \stdClass) {
            $_SESSION['fehlermeldung'] = 'Metadaten müssen ein JSON-Objekt sein.';
            return [303, ['Location' => url_for('geraete')], ''];
        }
        $hasCableLength = array_key_exists('cable_length_m', $_POST);
        $cableLength = InspectionTypeService::normalizeCableLength($_POST['cable_length_m'] ?? null);
        if ($hasCableLength && $_POST['cable_length_m'] !== '' && $cableLength === null) {
            $_SESSION['fehlermeldung'] = 'Bitte gib eine gültige Kabellänge in Metern an.';
            return [303, ['Location' => url_for('geraete' . ($id > 0 ? '?device_id=' . $id : ''))], ''];
        }

        $device->name = $name;
        $device->room_id = $roomId;
        $device->serial_number = trim((string) ($_POST['serial_number'] ?? ''));
        $device->device_model = $vocabulary['device_model'];
        $device->manufacturer = $vocabulary['manufacturer'];
        $device->warming_device = isset($_POST['warming_device']) ? 1 : 0;
        $device->inventory_number = trim((string) ($_POST['inventory_number'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        if (mb_strlen($description) > 240) {
            $_SESSION['fehlermeldung'] = 'Die Kurzbeschreibung darf maximal 240 Zeichen enthalten.';
            return [303, ['Location' => url_for('geraete')], ''];
        }
        $device->description = $description;
        $device->comment = trim((string) ($_POST['comment'] ?? ''));
        $device->metadata_json = json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $device->updated_at = date(DATE_ATOM);
        if (!$device->created_at) $device->created_at = $device->updated_at;
        R::store($device);
        if ($hasCableLength && ($id > 0 || $cableLength !== null)) {
            InspectionTypeService::saveDeviceAttributes((int) $device->id, InspectionTypeService::ELECTRICAL, [
                'cable_length_m' => $cableLength ?? '',
            ]);
        }
        $draftPhotoToken = trim((string) ($_POST['new_device_draft_token'] ?? ''));
        if ($id === 0 && $draftPhotoToken !== '') {
            try { DeviceDraftMediaService::consume($draftPhotoToken, (int) (current_user()->id ?? 0), (int) $device->id); }
            catch (Throwable $photoError) { $_SESSION['fehlermeldung'] = 'Gerät gespeichert, vorab hochgeladenes Foto konnte nicht übernommen werden: ' . $photoError->getMessage(); }
        }
        $newPhoto = $_FILES['new_device_photo'] ?? null;
        if ($id === 0 && $draftPhotoToken === '' && is_array($newPhoto) && (int) ($newPhoto['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            try {
                $mediaType = trim((string) ($_POST['new_device_photo_type'] ?? 'type_plate'));
                $mediaId = DeviceMediaService::storeUpload((int) $device->id, null, $newPhoto, $mediaType, (string) ($_POST['new_device_photo_caption'] ?? ''), (int) (current_user()->id ?? 0));
                if ($mediaType === 'type_plate') {
                    try { DeviceMediaService::analyseTypePlate($mediaId); } catch (Throwable $analysisError) { DeviceMediaService::recordAnalysisError($mediaId, $analysisError->getMessage()); }
                }
            } catch (Throwable $photoError) {
                $_SESSION['fehlermeldung'] = 'Gerät gespeichert, Foto konnte nicht übernommen werden: ' . $photoError->getMessage();
            }
        }
        DeviceVocabularyService::enqueueReview($vocabulary, (int) (current_user()->id ?? 0));
        audit_log('geraet_gespeichert', ['id' => (int) $device->id, 'name' => $name]);
        if (isset($_POST['save_and_inspect'])) {
            $requestedType = (string) $_POST['save_and_inspect'];
            $selection = InspectionTypeService::permittedTypeForUser(current_user(), $requestedType);
            if (empty($selection['selected'])) {
                $_SESSION['fehlermeldung'] = (string) (($selection['requested_permission']['message'] ?? '') ?: 'Für diese Prüfart fehlt aktuell die Berechtigung.');
                return [303, ['Location' => url_for('geraete?device_id=' . (int) $device->id . '#geraet-' . (int) $device->id)], ''];
            }
            return [303, ['Location' => url_for('geraete/' . (int) $device->id . '/pruefungen/neu?inspection_type_code=' . rawurlencode((string) $selection['selected']['code']))], ''];
        }
        $_SESSION['meldung'] = 'Gerät gespeichert.';
        return [303, ['Location' => url_for('geraete?device_id=' . (int) $device->id . '#geraet-' . (int) $device->id)], ''];
    }

    /** Copies only non-empty device master data from the latest inspection. */
    public static function copyLatestInspectionData(array $params, bool $isHx): array
    {
        if (!current_user_has_role('admin', 'editor')) return forbidden_response();
        $id = (int) ($params['id'] ?? 0);
        $device = $id > 0 ? R::load('device', $id) : null;
        $location = url_for('geraete?device_id=' . $id . '#geraet-' . $id);
        if ($device === null || !$device->id) {
            $_SESSION['fehlermeldung'] = 'Gerät nicht gefunden.';
            return [303, ['Location' => url_for('geraete')], ''];
        }
        $latest = R::findOne('inspection', "device_id = ? AND COALESCE(archived_at, '')='' AND result_status IN ('passed', 'failed', 'bestanden', 'nicht bestanden') ORDER BY test_date DESC, id DESC", [$id]);
        $latest ??= R::findOne('inspection', " device_id = ? AND COALESCE(archived_at, '')='' ORDER BY test_date DESC, id DESC ", [$id]);
        if ($latest === null) {
            $_SESSION['fehlermeldung'] = 'Für dieses Gerät gibt es noch keine Prüfung, aus der Stammdaten übernommen werden können.';
            return [303, ['Location' => $location], ''];
        }
        $copied = [];
        foreach (['name' => 'device_type', 'manufacturer' => 'manufacturer', 'device_model' => 'device_model'] as $target => $source) {
            $value = trim((string) ($latest->$source ?? ''));
            if ($value === '') continue;
            $device->$target = DeviceVocabularyService::canonicalize($target, $value);
            $copied[] = $target;
        }
        if ($copied === []) {
            $_SESSION['fehlermeldung'] = 'Die letzte Prüfung enthält keine übernehmbaren Stammdaten.';
            return [303, ['Location' => $location], ''];
        }
        $device->updated_at = date(DATE_ATOM);
        R::store($device);
        audit_log('geraet_stammdaten_aus_pruefung_uebernommen', [
            'device_id' => $id,
            'inspection_id' => (int) $latest->id,
            'inspection_number' => (string) $latest->external_number,
            'fields' => $copied,
        ]);
        $_SESSION['meldung'] = 'Stammdaten aus Prüfung ' . ((string) ($latest->external_number ?: $latest->id)) . ' übernommen.';
        return [303, ['Location' => $location], ''];
    }

    public static function bulkAction(array $params, bool $isHx): array
    {
        if (!current_user_is_superadmin()) return forbidden_response();
        $ids = array_values(array_unique(array_filter(array_map('intval', (array) ($_POST['device_ids'] ?? [])), static fn(int $id): bool => $id > 0)));
        if ((string) ($_POST['selection_scope'] ?? '') === 'all') {
            $ids = self::filteredDeviceIds((string) ($_POST['filter_query'] ?? ''));
        }
        $action = trim((string) ($_POST['bulk_action'] ?? ''));
        if ($action === 'billing') {
            if ($ids === []) { $_SESSION['fehlermeldung'] = 'Keine Geräte ausgewählt.'; return [303, ['Location' => url_for('geraete')], '']; }
            $marks = implode(',', array_fill(0, count($ids), '?'));
            $eligible = array_map('intval', R::getCol("SELECT id FROM inspection i WHERE device_id IN ($marks) AND test_date >= '2025-01-01' AND " . InspectionEvaluationService::sqlStatusExpression('i') . " IN ('passed','failed') AND COALESCE(i.archived_at,'')='' AND COALESCE(i.duplicate_of_inspection_id,0)=0 AND NOT EXISTS (SELECT 1 FROM billinginvoiceitem bi WHERE bi.inspection_id=i.id AND bi.active=1) AND COALESCE(billing_status, CASE WHEN billing_exported_at IS NULL OR billing_exported_at = '' THEN 'not_exported' ELSE 'exported' END) IN ('not_exported','manually_unexported','export_failed')", $ids));
            if ($eligible === []) { $_SESSION['fehlermeldung'] = 'Für die Auswahl gibt es keine offene, noch nicht abgerechnete Prüfung ab 2025.'; return [303, ['Location' => url_for('geraete')], '']; }
            $_SESSION['billing_preselect_inspection_ids'] = $eligible;
            $_SESSION['billing_message'] = count($eligible) . ' Prüfung(en) für die Abrechnung vorbereitet. Bitte Auswahl und Status vor dem Export prüfen.';
            return [303, ['Location' => url_for('admin/abrechnung?'.http_build_query(['preselect'=>'1','inspection_ids'=>$eligible]))], ''];
        }
        if ($ids === [] || !in_array($action, ['archive', 'delete'], true)) {
            $_SESSION['fehlermeldung'] = 'Bitte mindestens ein Gerät und eine gültige Aktion auswählen.';
            return [303, ['Location' => url_for('geraete')], ''];
        }
        $marks = implode(',', array_fill(0, count($ids), '?'));
        if ($action === 'archive') {
            R::exec("UPDATE device SET archived_at = ?, updated_at = ? WHERE id IN ($marks)", array_merge([date(DATE_ATOM), date(DATE_ATOM)], $ids));
            audit_log('geraete_archiviert', ['ids' => $ids]);
            $_SESSION['meldung'] = count($ids) . ' Gerät(e) archiviert.';
        } else {
            R::exec("DELETE FROM inspection WHERE device_id IN ($marks)", $ids);
            R::exec("DELETE FROM device WHERE id IN ($marks)", $ids);
            audit_log('geraete_geloescht', ['ids' => $ids]);
            $_SESSION['meldung'] = count($ids) . ' Gerät(e) und zugehörige Prüfungen gelöscht.';
        }
        return [303, ['Location' => url_for('geraete')], ''];
    }

    /** Resolve the complete current filter, independent of pagination. */
    private static function filteredDeviceIds(string $queryString): array
    {
        parse_str(ltrim($queryString, '?'), $filters);
        $where = [];
        $params = [];
        if (!(current_user_is_superadmin() && (string) ($filters['show_archived'] ?? '') === '1')) $where[] = "(d.archived_at IS NULL OR TRIM(d.archived_at) = '')";
        $allowed = current_user_customer_ids();
        if (!current_user_has_role('admin')) {
            if ($allowed === []) return [];
            $where[] = 'c.id IN (' . implode(',', array_fill(0, count($allowed), '?')) . ')';
            array_push($params, ...$allowed);
        }
        foreach ([['customer_id', 'c.id'], ['site_id', 's.id'], ['building_id', 'b.id'], ['floor_id', 'f.id'], ['room_id', 'r.id']] as [$key, $column]) {
            $value = (int) ($filters[$key] ?? 0);
            if ($value > 0) { $where[] = $column . ' = ?'; $params[] = $value; }
        }
        $search = trim((string) ($filters['q'] ?? ''));
        if ($search !== '') {
            $where[] = '(LOWER(d.name) LIKE ? OR LOWER(d.external_number) LIKE ? OR LOWER(d.inventory_number) LIKE ? OR LOWER(d.description) LIKE ? OR LOWER(d.comment) LIKE ?)';
            $like = '%' . strtolower($search) . '%'; array_push($params, $like, $like, $like, $like, $like);
        }
        $status = trim((string) ($filters['inspection_status'] ?? ''));
        $latestStatus = '(SELECT ' . InspectionEvaluationService::sqlStatusExpression('i2') . ' FROM inspection i2 WHERE i2.device_id = d.id ORDER BY i2.test_date DESC, i2.id DESC LIMIT 1)';
        if (in_array($status, ['failed', 'passed', 'in_progress', 'data_missing', 'legacy'], true)) {
            $where[] = $latestStatus . ' = ?';
            $params[] = $status;
        } elseif ($status === 'pending') $where[] = $latestStatus . " IN ('in_progress','data_missing')";
        elseif ($status === 'completed') $where[] = $latestStatus . " IN ('passed','failed','legacy')";
        $examiner = trim((string) ($filters['examiner'] ?? ''));
        if ($examiner !== '') {
            $latestExaminer = InspectionFilterService::latestValueExpression('examiner');
            $where[] = "LOWER(TRIM(COALESCE({$latestExaminer}, ''))) = LOWER(?)";
            $params[] = $examiner;
        }
        $dueCondition = InspectionFilterService::dueCondition(
            trim((string) ($filters['due_status'] ?? '')),
            InspectionFilterService::latestValueExpression('next_due_date')
        );
        if ($dueCondition['sql'] !== '') {
            $where[] = '(' . $dueCondition['sql'] . ')';
            array_push($params, ...$dueCondition['params']);
        }
        $billingStatus = trim((string) ($filters['billing_status'] ?? ''));
        if (in_array($billingStatus, ['not_exported', 'export_pending', 'exported', 'export_failed', 'manually_unexported'], true)) { $where[] = "EXISTS (SELECT 1 FROM inspection ib WHERE ib.device_id = d.id AND ib.test_date >= '2025-01-01' AND COALESCE(ib.billing_status, CASE WHEN ib.billing_exported_at IS NULL OR ib.billing_exported_at = '' THEN 'not_exported' ELSE 'exported' END) = ?)"; $params[] = $billingStatus; }
        $billingEligibility = trim((string) ($filters['billing_eligibility'] ?? ''));
        if (in_array($billingEligibility, ['billable', 'not_billable'], true)) { $where[] = "EXISTS (SELECT 1 FROM inspection ie WHERE ie.device_id = d.id AND ie.test_date >= '2025-01-01' AND COALESCE(ie.billing_eligibility, CASE WHEN ie.billable = 1 THEN 'billable' ELSE 'not_billable' END) = ?)"; $params[] = $billingEligibility; }
        $dateWhere = [];
        $year = trim((string) ($filters['year'] ?? ''));
        if (preg_match('/^\d{4}$/', $year)) { $dateWhere[] = 'i.test_date >= ? AND i.test_date < ?'; $params[] = $year . '-01-01'; $params[] = ((int) $year + 1) . '-01-01'; }
        if (trim((string) ($filters['from'] ?? '')) !== '') { $dateWhere[] = 'i.test_date >= ?'; $params[] = trim((string) $filters['from']); }
        if (trim((string) ($filters['to'] ?? '')) !== '') { $dateWhere[] = 'i.test_date <= ?'; $params[] = trim((string) $filters['to']); }
        $join = ' LEFT JOIN room r ON r.id=d.room_id LEFT JOIN floor f ON f.id=r.floor_id LEFT JOIN building b ON b.id=f.building_id LEFT JOIN site s ON s.id=b.site_id LEFT JOIN customer c ON c.id=s.customer_id ';
        if ($dateWhere !== []) { $join .= ' JOIN inspection i ON i.device_id=d.id '; $where[] = '(' . implode(' AND ', $dateWhere) . ')'; }
        $sql = 'SELECT DISTINCT d.id FROM device d' . $join . ($where !== [] ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY d.id';
        return array_map('intval', R::getCol($sql, $params));
    }

    public static function lookup(array $params, bool $isHx): array
    {
        $startedAt = microtime(true);
        $headers = ['Content-Type' => 'application/json; charset=utf-8', 'Cache-Control' => 'no-store'];
        if (!current_user()) return [401, $headers, json_encode(['error' => 'Nicht angemeldet'])];
        $number = trim((string) ($_GET['number'] ?? ''));
        if ($number === '') return [200, $headers, json_encode(['found' => false])];
        $queryStartedAt = microtime(true);
        $device = R::findOne('device', ' external_number = ? OR legacy_number = ? ', [$number, $number]);
        $queryFinishedAt = microtime(true);
        if (!$device || (!current_user_has_role('admin') && !current_user_can_access_customer(device_customer_id($device)))) {
            $headers['Server-Timing'] = self::lookupTiming($startedAt, $queryStartedAt, $queryFinishedAt);
            return [200, $headers, json_encode(['found' => false], JSON_UNESCAPED_UNICODE)];
        }
        $headers['Server-Timing'] = self::lookupTiming($startedAt, $queryStartedAt, $queryFinishedAt);
        return [200, $headers, json_encode([
            'found' => true,
            'id' => (int) $device->id,
            'number' => (string) $device->external_number,
            'name' => (string) $device->name,
            'manufacturer' => (string) ($device->manufacturer ?? ''),
            'model' => (string) ($device->device_model ?? ''),
            'inventory_number' => (string) ($device->inventory_number ?? ''),
            'url' => url_for('geraete/' . (int) $device->id . '/pruefungen/neu'),
        ], JSON_UNESCAPED_UNICODE)];
    }

    private static function lookupTiming(float $startedAt, float $queryStartedAt, float $queryFinishedAt): string
    {
        $requestStartedAt = (float) ($GLOBALS['pruefapp_request_started_at'] ?? $startedAt);
        return sprintf(
            'bootstrap;dur=%.1f, auth;dur=%.1f, db;dur=%.1f, access;dur=%.1f',
            max(0, ($startedAt - $requestStartedAt) * 1000),
            max(0, ($queryStartedAt - $startedAt) * 1000),
            max(0, ($queryFinishedAt - $queryStartedAt) * 1000),
            max(0, (microtime(true) - $queryFinishedAt) * 1000)
        );
    }

    private static function token($bean): string
    {
        return trim((string) ($bean->code ?? '')) ?: (string) ($bean->name ?? '');
    }
}
