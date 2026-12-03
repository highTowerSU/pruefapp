<?php

declare(strict_types=1);

use Ceneos\PhpBase\Auth\RolePolicy;
use RedBeanPHP\R;

/** Shared backend authority for inspection types and examiner eligibility. */
final class InspectionTypeService
{
    public const ELECTRICAL = 'electrical';
    public const LADDER = 'ladder';

    /** @return list<array<string,mixed>> */
    public static function active(): array
    {
        $types = R::getAll('SELECT * FROM inspection_type WHERE active = 1 ORDER BY sort_order, name');
        foreach ($types as &$type) {
            $type['icon'] = match ((string) ($type['code'] ?? '')) {
                self::LADDER => 'fa-stairs',
                self::ELECTRICAL => 'fa-bolt',
                default => trim((string) ($type['icon'] ?? '')) ?: 'fa-clipboard-check',
            };
        }
        unset($type);
        return $types;
    }

    /** @return array<string,mixed>|null */
    public static function find(string $code): ?array
    {
        $row = R::getRow('SELECT * FROM inspection_type WHERE code = ? AND active = 1 LIMIT 1', [trim($code)]);
        return $row === [] ? null : $row;
    }

    public static function normalize(string $code): string
    {
        return self::find($code) !== null ? trim($code) : self::ELECTRICAL;
    }

    public static function defaultCatalogId(string $type): int
    {
        return (int) R::getCell(
            'SELECT id FROM inspection_catalog_version WHERE inspection_type_code = ? AND active = 1 ORDER BY id DESC LIMIT 1',
            [self::normalize($type)]
        );
    }

    public static function defaultQualificationExpiry(string $issuedAt, array $requirement): string
    {
        $validity = (int) ($requirement['validity_days'] ?? 0);
        if ($issuedAt === '' || $validity < 1) {
            return '';
        }
        $issued = DateTimeImmutable::createFromFormat('!Y-m-d', $issuedAt);
        if ($issued === false || $issued->format('Y-m-d') !== $issuedAt) {
            return '';
        }
        // The standard two-year period was previously stored as an approximation of 700 days.
        if ($validity === 700 && in_array($requirement['code'] ?? '', ['electrical_basic', 'ladder_basic'], true)) {
            return $issued->modify('+2 years')->modify('-1 day')->format('Y-m-d');
        }
        return $issued->modify('+' . $validity . ' days')->format('Y-m-d');
    }

    /**
     * Determine the expiry state of a qualification.  A quarter of the
     * configured validity is retained as a clearly labelled grace period;
     * this is not an automatic renewal.
     *
     * @return array{expires_at:string,grace_until:string,state:string,grace_days:int}
     */
    public static function qualificationExpiry(array $qualification, array $requirement, ?string $today = null): array
    {
        $validity = (int) ($requirement['validity_days'] ?? 0);
        $expiry = trim((string) ($qualification['expires_at'] ?? ''));
        if ($expiry === '') {
            $expiry = self::defaultQualificationExpiry(trim((string) ($qualification['issued_at'] ?? '')), $requirement);
        }
        if ($validity < 1 || $expiry === '') return ['expires_at' => $expiry, 'grace_until' => '', 'state' => 'valid', 'grace_days' => 0];
        $graceDays = max(1, (int) ceil($validity * 0.25));
        $graceUntil = (new DateTimeImmutable($expiry))->modify('+' . $graceDays . ' days')->format('Y-m-d');
        $current = $today ?: date('Y-m-d');
        $state = $current <= $expiry ? 'valid' : ($current <= $graceUntil ? 'grace' : 'expired');
        return ['expires_at' => $expiry, 'grace_until' => $graceUntil, 'state' => $state, 'grace_days' => $graceDays];
    }

    /** @return array{allowed:bool,message:string,requirements:list<array<string,mixed>>,missing:list<string>,warnings:list<string>,grace:bool} */
    public static function examinerEligibility(object $user, string $type): array
    {
        $type = self::normalize($type);
        $requirements = R::getAll('SELECT * FROM inspection_type_requirement WHERE inspection_type_code = ? AND active = 1 ORDER BY sort_order, id', [$type]);
        if ($requirements === []) {
            return ['allowed' => true, 'message' => '', 'requirements' => [], 'missing' => [], 'warnings' => [], 'grace' => false];
        }
        $missing = [];
        $warnings = [];
        $inGrace = false;
        foreach ($requirements as $requirement) {
            $qualification = R::getRow(
                'SELECT * FROM user_qualification WHERE oauthuser_id = ? AND requirement_code = ? ORDER BY confirmed_at DESC, id DESC LIMIT 1',
                [(int) $user->id, (string) $requirement['code']]
            );
            if ($qualification === []) {
                $missing[] = (string) $requirement['name'];
                continue;
            }
            $confirmed = empty($requirement['requires_confirmation']) || !empty($qualification['confirmed_at']);
            $expiryState = self::qualificationExpiry($qualification, $requirement);
            if (!$confirmed) $missing[] = (string) $requirement['name'];
            elseif ($expiryState['state'] === 'expired') $missing[] = (string) $requirement['name'];
            elseif ($expiryState['state'] === 'grace') { $inGrace = true; $warnings[] = (string) $requirement['name'] . ' ist seit ' . date('d.m.Y', strtotime($expiryState['expires_at'])) . ' abgelaufen; Kulanzfrist bis ' . date('d.m.Y', strtotime($expiryState['grace_until'])) . '.'; }
        }
        return $missing === []
            ? ['allowed' => true, 'message' => $warnings === [] ? '' : implode(' ', $warnings), 'requirements' => $requirements, 'missing' => [], 'warnings' => $warnings, 'grace' => $inGrace]
            : ['allowed' => false, 'message' => 'Für diese Prüfart fehlen bestätigte oder gültige Nachweise: ' . implode(', ', $missing) . '.', 'requirements' => $requirements, 'missing' => $missing, 'warnings' => $warnings, 'grace' => false];
    }

    /**
     * Single backend authority for whether a user may start an inspection.
     * UI elements only display this decision; they do not reimplement it.
     *
     * @return array{allowed:bool,message:string,requirements:list<array<string,mixed>>,missing:list<string>}
     */
    public static function permissionForUser(object $user, string $type): array
    {
        $eligibility = self::examinerEligibility($user, $type);
        $missing = $eligibility['missing'];
        $roles = [(string) ($user->role ?? '')];
        if ((int) ($user->ceneos_identity_id ?? 0) > 0) {
            $groups = json_decode((string) ($user->ceneos_groups_json ?? '[]'), true) ?: [];
            $roles = (new \Ceneos\PhpBase\Central\IdentityRepository())->rolesForClaims((int) $user->ceneos_identity_id, 'pruefapp', $groups) ?: $roles;
        }
        $isCurrent = function_exists('current_user') && current_user() && (int) current_user()->id === (int) ($user->id ?? 0);
        $canInspect = $isCurrent ? current_user_has_role('editor', 'inspector', 'technician') : RolePolicy::allows($roles, RolePolicy::EDITOR, RolePolicy::INSPECTOR, RolePolicy::TECHNICIAN);
        if (!$canInspect) {
            array_unshift($missing, 'Technischer Prüfzugang (Techniker/in, Prüfer/in, Editor/in oder Administration)');
        }
        $identity = trim((string) (($user->email ?? '') ?: ($user->name ?? '') ?: ($user->preferred_username ?? '')));
        if ($identity === '' || !examiner_has_report_signature($identity)) {
            $missing[] = 'Unterschrift im Profil';
        }
        $missing = array_values(array_unique($missing));
        return [
            'allowed' => $missing === [],
            'message' => $missing === [] ? ($eligibility['message'] ?? '') : 'Für diese Prüfart fehlen: ' . implode(', ', $missing) . '.',
            'requirements' => $eligibility['requirements'],
            'missing' => $missing,
            'warnings' => $eligibility['warnings'] ?? [],
            'grace' => (bool) ($eligibility['grace'] ?? false),
        ];
    }

    public static function technicianCanStartInspection(): bool
    {
        if (current_user_has_role('admin', 'editor', 'inspector')
            || !current_user_has_role('technician') || !($user = current_user())) {
            return false;
        }
        foreach (self::active() as $type) {
            if (self::permissionForUser($user, (string) $type['code'])['allowed']) {
                return true;
            }
        }
        return false;
    }

    public static function canCreateDevices(): bool
    {
        return current_user_has_role('admin', 'editor') || self::technicianCanStartInspection();
    }

    /**
     * Resolve a requested/default inspection type to one the current user can
     * actually start.  Controllers use this same decision as the device UI.
     *
     * @return array{requested:array<string,mixed>|null,requested_permission:array<string,mixed>,selected:array<string,mixed>|null,used_fallback:bool}
     */
    public static function permittedTypeForUser(object $user, string $requestedCode): array
    {
        $requestedCode = self::normalize($requestedCode);
        $requested = self::find($requestedCode);
        $requestedPermission = self::permissionForUser($user, $requestedCode);
        if ($requested !== null && $requestedPermission['allowed']) {
            return ['requested' => $requested, 'requested_permission' => $requestedPermission, 'selected' => $requested, 'used_fallback' => false];
        }
        foreach (self::active() as $type) {
            if (self::permissionForUser($user, (string) $type['code'])['allowed']) {
                return ['requested' => $requested, 'requested_permission' => $requestedPermission, 'selected' => $type, 'used_fallback' => true];
            }
        }
        return ['requested' => $requested, 'requested_permission' => $requestedPermission, 'selected' => null, 'used_fallback' => false];
    }

    /** @return array<string,mixed> */
    public static function deviceAttributes(int $deviceId, string $type): array
    {
        return self::deviceAttributesById([$deviceId], $type)[$deviceId] ?? [];
    }

    /** @return array<int,array<string,mixed>> */
    public static function deviceAttributesById(array $deviceIds, string $type): array
    {
        if ($deviceIds === []) {
            return [];
        }
        $marks = implode(',', array_fill(0, count($deviceIds), '?'));
        $rows = R::getAll(
            "SELECT device_id, attribute_key, value_json FROM device_attribute
             WHERE inspection_type_code = ? AND device_id IN ($marks)",
            [self::normalize($type), ...$deviceIds]
        );
        $values = [];
        foreach ($rows as $row) {
            $decoded = json_decode((string) $row['value_json'], true);
            $values[(int) $row['device_id']][(string) $row['attribute_key']] =
                is_array($decoded) ? ($decoded['value'] ?? null) : $decoded;
        }
        return $values;
    }

    public static function electricalCableLength(int $deviceId, array $attributes, ?array $inspections = null): ?float
    {
        if (array_key_exists('cable_length_m', $attributes)) {
            return self::normalizeCableLength($attributes['cable_length_m']);
        }

        $inspections ??= R::getAll(
            "SELECT cable_length_m FROM inspection WHERE device_id = ? AND COALESCE(archived_at, '') = ''
             AND cable_length_m > 0 ORDER BY test_date DESC, id DESC LIMIT 1",
            [$deviceId]
        );
        foreach ($inspections as $inspection) {
            $value = is_array($inspection) ? ($inspection['cable_length_m'] ?? null) : ($inspection->cable_length_m ?? null);
            $length = self::normalizeCableLength($value);
            if ($length !== null && $length > 0) {
                return $length;
            }
        }
        return null;
    }

    public static function normalizeCableLength(mixed $value): ?float
    {
        if (!is_string($value) && !is_int($value) && !is_float($value)) {
            return null;
        }
        $text = str_replace(',', '.', trim((string) $value));
        if (!is_numeric($text)) {
            return null;
        }
        $length = (float) $text;
        return is_finite($length) && $length >= 0 ? $length : null;
    }

    /** @param array<string,mixed> $attributes */
    public static function saveDeviceAttributes(int $deviceId, string $type, array $attributes): void
    {
        $type = self::normalize($type);
        foreach (self::attributeDefinitions($type) as $key => $definition) {
            if (!array_key_exists($key, $attributes)) continue;
            $value = is_bool($attributes[$key]) ? $attributes[$key] : trim((string) $attributes[$key]);
            $row = R::getRow('SELECT id FROM device_attribute WHERE device_id = ? AND inspection_type_code = ? AND attribute_key = ?', [$deviceId, $type, $key]);
            $payload = json_encode(['value' => $value, 'label' => $definition['label']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($row === []) {
                R::exec('INSERT INTO device_attribute (device_id, inspection_type_code, attribute_key, value_json, updated_at) VALUES (?, ?, ?, ?, ?)', [$deviceId, $type, $key, $payload, date(DATE_ATOM)]);
            } else {
                R::exec('UPDATE device_attribute SET value_json = ?, updated_at = ? WHERE id = ?', [$payload, date(DATE_ATOM), (int) $row['id']]);
            }
        }
    }

    /** @return array<string,array{label:string,type:string,options?:array<string,string>}> */
    public static function attributeDefinitions(string $type): array
    {
        return match (self::normalize($type)) {
            self::LADDER => [
                'ladder_kind' => ['label' => 'Leiterart', 'type' => 'select', 'options' => ['stehleiter' => 'Stehleiter', 'anlegeleiter' => 'Anlegeleiter', 'schiebleiter' => 'Schiebeleiter', 'teleskopleiter' => 'Teleskopleiter', 'steckleiter' => 'Steckleiter', 'mehrzweckleiter' => 'Mehrzweckleiter', 'podestleiter' => 'Podestleiter', 'tritt' => 'Tritt', 'sonstige' => 'Sonstige']],
                'material' => ['label' => 'Werkstoff', 'type' => 'select', 'options' => ['aluminium' => 'Aluminium', 'kunststoff' => 'Kunststoff', 'holz' => 'Holz', 'stahl' => 'Stahl', 'edelstahl' => 'Edelstahl']],
                'ladder_length_cm' => ['label' => 'Leiterlänge (cm)', 'type' => 'number'],
                'rung_count' => ['label' => 'Sprossen/Stufen', 'type' => 'number'],
                'article_number' => ['label' => 'Artikel-/Typnummer', 'type' => 'text'],
                'purchased_on' => ['label' => 'Anschaffungsdatum', 'type' => 'date'],
                'retired_on' => ['label' => 'Aussonderungsdatum', 'type' => 'date'],
            ],
            default => [
                'warming_device' => ['label' => 'Wärmegerät', 'type' => 'boolean'],
                'cable_length_m' => ['label' => 'Kabellänge (m)', 'type' => 'number'],
            ],
        };
    }
}
