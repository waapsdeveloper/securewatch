<?php

namespace App\Support;

class DemoCatalog
{
    public static function sites(): array
    {
        return self::siteRows();
    }

    public static function weapons(): array
    {
        return self::weaponRows();
    }

    public static function incidents(): array
    {
        return self::incidentRows();
    }

    public static function audit(): array
    {
        return self::auditRows();
    }

    public static function guards(): array
    {
        $weapons = [];
        foreach (self::weaponRows() as $weapon) {
            $weapons[$weapon['id']] = $weapon;
        }

        return array_map(function (array $guard) use ($weapons) {
            $weapon = $guard['assignedWeaponId'] ? ($weapons[$guard['assignedWeaponId']] ?? null) : null;
            $guard['weaponLabel'] = $weapon
                ? $weapon['serial'].' · '.$weapon['model']
                : 'Unarmed / Non-Weapon Post';
            $guard['mapStatus'] = self::mapStatus($guard['status']);
            $guard['routeHex'] = self::routeColor($guard['routeColor']);

            return $guard;
        }, self::guardRows());
    }

    public static function featuredWeapons(): array
    {
        return array_slice(self::weapons(), 0, 5);
    }

    public static function feed(): array
    {
        return array_values(array_filter(
            self::guards(),
            fn (array $guard) => $guard['status'] !== 'Off Duty'
        ));
    }

    public static function chrome(): array
    {
        $guards = self::guards();
        $weapons = self::weapons();
        $incidents = array_values(array_filter(
            self::incidents(),
            fn (array $incident) => $incident['status'] !== 'Resolved'
        ));

        $checkedOut = count(array_filter($weapons, fn (array $weapon) => $weapon['status'] === 'Checked Out'));

        return [
            'activePersonnel' => count(array_filter($guards, fn (array $guard) => $guard['status'] !== 'Off Duty')),
            'checkedOut' => $checkedOut,
            'weaponTotal' => count($weapons),
            'activeIncidents' => $incidents,
            'activeIncidentCount' => count($incidents),
            'shiftLabel' => '07h 32m / 8h shift',
        ];
    }

    public static function mapSummary(): array
    {
        $guards = self::guards();

        return [
            'active' => count(array_filter($guards, fn (array $guard) => in_array($guard['status'], ['Patrolling', 'Stationary', 'Responding to Alert'], true))),
            'break' => count(array_filter($guards, fn (array $guard) => $guard['status'] === 'On Break')),
            'alert' => count(array_filter($guards, fn (array $guard) => $guard['status'] === 'Responding to Alert')),
        ];
    }

    public static function deployment(): array
    {
        $sites = self::sites();
        $active = array_values(array_filter($sites, fn (array $site) => $site['status'] !== 'Standby'));

        $sum = fn (array $rows) => array_sum(array_column($rows, 'guardsAssigned'));
        $secureGuards = $sum(array_filter($active, fn (array $site) => in_array($site['status'], ['Secure', 'Active'], true)));
        $alertGuards = $sum(array_filter($active, fn (array $site) => $site['status'] === 'Alert'));
        $criticalGuards = $sum(array_filter($active, fn (array $site) => $site['status'] === 'Critical'));
        $totalGuards = $secureGuards + $alertGuards + $criticalGuards;

        $circumference = 2 * M_PI * 42;
        $total = max(1, $totalGuards);
        $secureArc = ($secureGuards / $total) * $circumference;
        $alertArc = ($alertGuards / $total) * $circumference;
        $criticalArc = ($criticalGuards / $total) * $circumference;

        return [
            'activeCount' => count($active),
            'totalCount' => count($sites),
            'secureGuards' => $secureGuards,
            'alertGuards' => $alertGuards,
            'criticalGuards' => $criticalGuards,
            'securePct' => $totalGuards > 0 ? (int) round(($secureGuards / $totalGuards) * 100) : 100,
            'circumference' => round($circumference, 3),
            'secureArc' => round($secureArc, 3),
            'alertArc' => round($alertArc, 3),
            'criticalArc' => round($criticalArc, 3),
            'alertOffset' => round(-$secureArc, 3),
            'criticalOffset' => round(-($secureArc + $alertArc), 3),
            'rows' => $active,
        ];
    }

    public static function inventory(): array
    {
        $weapons = self::weapons();
        $firearms = array_values(array_filter($weapons, fn (array $weapon) => $weapon['category'] === 'Firearm'));
        $nonLethal = array_values(array_filter($weapons, fn (array $weapon) => $weapon['category'] === 'Non-Lethal'));

        $countStatus = fn (array $rows, string $status) => count(array_filter($rows, fn (array $weapon) => $weapon['status'] === $status));

        $firearmsAssigned = $countStatus($firearms, 'Checked Out');
        $nonLethalAssigned = $countStatus($nonLethal, 'Checked Out');

        return [
            'firearmsTotal' => count($firearms),
            'firearmsAssigned' => $firearmsAssigned,
            'firearmsAvailable' => $countStatus($firearms, 'Available'),
            'firearmsAssignedPct' => count($firearms) > 0 ? (int) round(($firearmsAssigned / count($firearms)) * 100) : 0,
            'nonLethalTotal' => count($nonLethal),
            'nonLethalAssigned' => $nonLethalAssigned,
            'nonLethalAvailable' => $countStatus($nonLethal, 'Available'),
            'nonLethalAssignedPct' => count($nonLethal) > 0 ? (int) round(($nonLethalAssigned / count($nonLethal)) * 100) : 0,
            'checkedOut' => $countStatus($weapons, 'Checked Out'),
            'available' => $countStatus($weapons, 'Available'),
            'maintenance' => $countStatus($weapons, 'Maintenance'),
            'total' => count($weapons),
        ];
    }

    public static function routeColor(string $name): string
    {
        return match ($name) {
            'emerald' => '#22C55E',
            'amber' => '#F59E0B',
            'crimson' => '#EF4444',
            'violet' => '#A78BFA',
            default => '#38BDF8',
        };
    }

    public static function mapStatus(string $status): string
    {
        return match ($status) {
            'Patrolling' => 'Active',
            'Responding to Alert' => 'Alert',
            'On Break' => 'Break',
            default => 'Post',
        };
    }

    private static function siteRows(): array
    {
        return [
            ['id' => 'site-city-center', 'name' => 'City Center Complex', 'shortName' => 'City Center', 'code' => 'CCC-01', 'address' => '420 Meridian Plaza, Sector 1', 'status' => 'Secure', 'guardsAssigned' => 42, 'targetGuards' => 42, 'activeZones' => ['Zone A', 'Zone B', 'Zone C', 'Zone D', 'Main Atrium'], 'supervisor' => 'L. Reed', 'lastSweep' => '14:22 GMT'],
            ['id' => 'site-north-warehouse', 'name' => 'North Warehouse', 'shortName' => 'North Warehouse', 'code' => 'NWH-02', 'address' => '118 Freight Corridor, North Dock', 'status' => 'Active', 'guardsAssigned' => 15, 'targetGuards' => 16, 'activeZones' => ['Post 1', 'Post 2', 'Post 3', 'Loading Bay'], 'supervisor' => 'M. Khan', 'lastSweep' => '14:15 GMT'],
            ['id' => 'site-tech-park', 'name' => 'Tech Park', 'shortName' => 'Tech Park', 'code' => 'TPK-03', 'address' => '890 Innovation Drive, East Campus', 'status' => 'Alert', 'guardsAssigned' => 22, 'targetGuards' => 24, 'activeZones' => ['Zone A', 'Zone D', 'Server Annex', 'South Gate'], 'supervisor' => 'S. Chen', 'lastSweep' => '14:29 GMT'],
            ['id' => 'site-west-mall', 'name' => 'West Mall', 'shortName' => 'West Mall', 'code' => 'WML-04', 'address' => '55 Westgate Promenade', 'status' => 'Secure', 'guardsAssigned' => 19, 'targetGuards' => 20, 'activeZones' => ['Concourse 1', 'Parking Level B2', 'Service Tunnel'], 'supervisor' => 'A. Patel', 'lastSweep' => '14:10 GMT'],
            ['id' => 'site-harbor-terminal', 'name' => 'Harbor Terminal 4', 'shortName' => 'Harbor Term 4', 'code' => 'HT4-05', 'address' => 'Pier 14 Maritime District', 'status' => 'Active', 'guardsAssigned' => 12, 'targetGuards' => 12, 'activeZones' => ['Berth A', 'Customs Gate', 'Container Yard'], 'supervisor' => 'D. Kowalski', 'lastSweep' => '14:04 GMT'],
            ['id' => 'site-central-vault', 'name' => 'Central Vault Annex', 'shortName' => 'Central Vault', 'code' => 'CVA-06', 'address' => '18 Reserve Row, Lower Vault', 'status' => 'Critical', 'guardsAssigned' => 14, 'targetGuards' => 14, 'activeZones' => ['Vault Perimeter', 'Sally Port', 'Control Room'], 'supervisor' => 'E. Vance', 'lastSweep' => '14:31 GMT'],
            ['id' => 'site-south-substation', 'name' => 'South Grid Substation', 'shortName' => 'South Grid', 'code' => 'SGS-07', 'address' => '710 Powerline Way', 'status' => 'Standby', 'guardsAssigned' => 4, 'targetGuards' => 6, 'activeZones' => ['Perimeter Fence', 'Transformer Yard'], 'supervisor' => 'R. Novak', 'lastSweep' => '13:45 GMT'],
            ['id' => 'site-metro-hub', 'name' => 'Metro Transit Hub', 'shortName' => 'Metro Hub', 'code' => 'MTH-08', 'address' => '200 Union Concourse', 'status' => 'Standby', 'guardsAssigned' => 6, 'targetGuards' => 8, 'activeZones' => ['North Platform', 'Ticketing Hall'], 'supervisor' => 'T. Morales', 'lastSweep' => '13:30 GMT'],
        ];
    }

    private static function guardRows(): array
    {
        return [
            ['id' => 'guard-g1', 'callsign' => 'G1', 'name' => 'Liam Reed', 'shortName' => 'L. Reed', 'initials' => 'LR', 'avatarColor' => '#2563EB', 'role' => 'Lead Patrol Officer', 'siteId' => 'site-city-center', 'siteName' => 'City Center', 'status' => 'Patrolling', 'location' => 'Zone A', 'radioChannel' => 'CH-01 Alpha', 'shiftStart' => '07:00', 'mapX' => 168, 'mapY' => 228, 'routeColor' => 'blue', 'assignedWeaponId' => 'wpn-p226-01', 'phone' => '+44 20 7946 0182', 'certificationLevel' => 'Armed Class III'],
            ['id' => 'guard-g2', 'callsign' => 'G2', 'name' => 'Sarah Chen', 'shortName' => 'S. Chen', 'initials' => 'SC', 'avatarColor' => '#D97706', 'role' => 'Rapid Response Lead', 'siteId' => 'site-tech-park', 'siteName' => 'Tech Park', 'status' => 'Responding to Alert', 'location' => 'Zone D', 'radioChannel' => 'CH-04 Tactical', 'shiftStart' => '06:45', 'mapX' => 280, 'mapY' => 382, 'routeColor' => 'amber', 'assignedWeaponId' => 'wpn-g19-45', 'phone' => '+44 20 7946 0244', 'certificationLevel' => 'Armed Class III'],
            ['id' => 'guard-g3', 'callsign' => 'G3', 'name' => 'Tariq Al-Mansoor', 'shortName' => 'T. Mansoor', 'initials' => 'TM', 'avatarColor' => '#16A34A', 'role' => 'Perimeter Specialist', 'siteId' => 'site-city-center', 'siteName' => 'City Center', 'status' => 'Patrolling', 'location' => 'Zone B', 'radioChannel' => 'CH-01 Alpha', 'shiftStart' => '07:00', 'mapX' => 375, 'mapY' => 120, 'routeColor' => 'emerald', 'assignedWeaponId' => 'wpn-p226-09', 'phone' => '+44 20 7946 0319', 'certificationLevel' => 'Armed Class II'],
            ['id' => 'guard-g4', 'callsign' => 'G4', 'name' => 'Bram Beak', 'shortName' => 'B. Beak', 'initials' => 'BB', 'avatarColor' => '#DC2626', 'role' => 'Gate Sentinel', 'siteId' => 'site-city-center', 'siteName' => 'City Center', 'status' => 'On Break', 'location' => 'Break Room 2', 'radioChannel' => 'CH-01 Alpha', 'shiftStart' => '06:30', 'mapX' => 405, 'mapY' => 365, 'routeColor' => 'crimson', 'assignedWeaponId' => 'wpn-tas-14', 'phone' => '+44 20 7946 0402', 'certificationLevel' => 'Non-Lethal Cert'],
            ['id' => 'guard-g5', 'callsign' => 'G5', 'name' => 'Asha Patel', 'shortName' => 'A. Patel', 'initials' => 'AP', 'avatarColor' => '#16A34A', 'role' => 'Sector Supervisor', 'siteId' => 'site-west-mall', 'siteName' => 'West Mall', 'status' => 'Patrolling', 'location' => 'Concourse 1', 'radioChannel' => 'CH-02 Bravo', 'shiftStart' => '07:00', 'mapX' => 256, 'mapY' => 222, 'routeColor' => 'emerald', 'assignedWeaponId' => 'wpn-g19-12', 'phone' => '+44 20 7946 0511', 'certificationLevel' => 'Armed Class III'],
            ['id' => 'guard-g6', 'callsign' => 'G6', 'name' => 'Roman Novak', 'shortName' => 'R. Novak', 'initials' => 'RN', 'avatarColor' => '#7C3AED', 'role' => 'K9 Mobile Unit', 'siteId' => 'site-city-center', 'siteName' => 'City Center', 'status' => 'Patrolling', 'location' => 'Zone C', 'radioChannel' => 'CH-01 Alpha', 'shiftStart' => '07:15', 'mapX' => 486, 'mapY' => 256, 'routeColor' => 'violet', 'assignedWeaponId' => 'wpn-mp5-04', 'phone' => '+44 20 7946 0623', 'certificationLevel' => 'Tactical Rifle Cert'],
            ['id' => 'guard-g7', 'callsign' => 'G7', 'name' => 'Elena Vance', 'shortName' => 'E. Vance', 'initials' => 'EV', 'avatarColor' => '#16A34A', 'role' => 'Vault Watch Lead', 'siteId' => 'site-central-vault', 'siteName' => 'Central Vault', 'status' => 'Responding to Alert', 'location' => 'Sally Port', 'radioChannel' => 'CH-05 Vault', 'shiftStart' => '06:00', 'mapX' => 605, 'mapY' => 218, 'routeColor' => 'emerald', 'assignedWeaponId' => 'wpn-mp5-02', 'phone' => '+44 20 7946 0740', 'certificationLevel' => 'Armed Class III'],
            ['id' => 'guard-g8', 'callsign' => 'G8', 'name' => 'Damian Kowalski', 'shortName' => 'D. Kowalski', 'initials' => 'DK', 'avatarColor' => '#16A34A', 'role' => 'Dock Perimeter Officer', 'siteId' => 'site-harbor-terminal', 'siteName' => 'Harbor Term 4', 'status' => 'Patrolling', 'location' => 'Berth A', 'radioChannel' => 'CH-03 Harbor', 'shiftStart' => '07:00', 'mapX' => 545, 'mapY' => 368, 'routeColor' => 'emerald', 'assignedWeaponId' => 'wpn-p226-18', 'phone' => '+44 20 7946 0887', 'certificationLevel' => 'Armed Class II'],
            ['id' => 'guard-g9', 'callsign' => 'G9', 'name' => 'Malik Khan', 'shortName' => 'M. Khan', 'initials' => 'MK', 'avatarColor' => '#DC2626', 'role' => 'Post Sentinel', 'siteId' => 'site-north-warehouse', 'siteName' => 'North Warehouse', 'status' => 'Stationary', 'location' => 'Post 3', 'radioChannel' => 'CH-02 Bravo', 'shiftStart' => '07:00', 'mapX' => 726, 'mapY' => 162, 'routeColor' => 'crimson', 'assignedWeaponId' => null, 'phone' => '+44 20 7946 0954', 'certificationLevel' => 'Non-Lethal Cert'],
        ];
    }

    private static function weaponRows(): array
    {
        return [
            ['id' => 'wpn-p226-01', 'serial' => 'P226-01', 'model' => 'SIG Sauer P226', 'category' => 'Firearm', 'subType' => 'pistol', 'caliberOrSpec' => '9x19mm · 15+1', 'status' => 'Checked Out', 'assignedGuardName' => 'L. Reed', 'checkedOutAt' => '07:00', 'armoryVault' => 'Vault A · Rack 1'],
            ['id' => 'wpn-g19-45', 'serial' => 'G19-45', 'model' => 'Glock 19 Gen5', 'category' => 'Firearm', 'subType' => 'pistol', 'caliberOrSpec' => '9x19mm · 15+1', 'status' => 'Checked Out', 'assignedGuardName' => 'S. Chen', 'checkedOutAt' => '06:45', 'armoryVault' => 'Vault A · Rack 3'],
            ['id' => 'wpn-tas-11', 'serial' => 'TAS-11', 'model' => 'TASER X26P', 'category' => 'Non-Lethal', 'subType' => 'taser', 'caliberOrSpec' => 'Dual Cartridge · 25ft', 'status' => 'Available', 'assignedGuardName' => null, 'checkedOutAt' => null, 'armoryVault' => 'Vault B · Drawer 2'],
            ['id' => 'wpn-p226-09', 'serial' => 'P226-09', 'model' => 'SIG Sauer P226', 'category' => 'Firearm', 'subType' => 'pistol', 'caliberOrSpec' => '9x19mm · 15+1', 'status' => 'Checked Out', 'assignedGuardName' => 'T. Mansoor', 'checkedOutAt' => '07:00', 'armoryVault' => 'Vault A · Rack 1'],
            ['id' => 'wpn-tas-14', 'serial' => 'TAS-14', 'model' => 'TASER X26P', 'category' => 'Non-Lethal', 'subType' => 'taser', 'caliberOrSpec' => 'Dual Cartridge · 25ft', 'status' => 'Checked Out', 'assignedGuardName' => 'B. Beak', 'checkedOutAt' => '06:30', 'armoryVault' => 'Vault B · Drawer 2'],
            ['id' => 'wpn-g19-12', 'serial' => 'G19-12', 'model' => 'Glock 19 Gen5', 'category' => 'Firearm', 'subType' => 'pistol', 'caliberOrSpec' => '9x19mm · 15+1', 'status' => 'Checked Out', 'assignedGuardName' => 'A. Patel', 'checkedOutAt' => '07:00', 'armoryVault' => 'Vault A · Rack 2'],
            ['id' => 'wpn-mp5-04', 'serial' => 'MP5-04', 'model' => 'HK MP5A3 Tactical', 'category' => 'Firearm', 'subType' => 'carbine', 'caliberOrSpec' => '9x19mm · 30rd', 'status' => 'Checked Out', 'assignedGuardName' => 'R. Novak', 'checkedOutAt' => '07:15', 'armoryVault' => 'Vault A · Cage 1'],
            ['id' => 'wpn-mp5-02', 'serial' => 'MP5-02', 'model' => 'HK MP5A3 Tactical', 'category' => 'Firearm', 'subType' => 'carbine', 'caliberOrSpec' => '9x19mm · 30rd', 'status' => 'Checked Out', 'assignedGuardName' => 'E. Vance', 'checkedOutAt' => '06:00', 'armoryVault' => 'Vault A · Cage 1'],
            ['id' => 'wpn-p226-18', 'serial' => 'P226-18', 'model' => 'SIG Sauer P226', 'category' => 'Firearm', 'subType' => 'pistol', 'caliberOrSpec' => '9x19mm · 15+1', 'status' => 'Checked Out', 'assignedGuardName' => 'D. Kowalski', 'checkedOutAt' => '07:00', 'armoryVault' => 'Vault A · Rack 2'],
            ['id' => 'wpn-g19-52', 'serial' => 'G19-52', 'model' => 'Glock 19 Gen5', 'category' => 'Firearm', 'subType' => 'pistol', 'caliberOrSpec' => '9x19mm · 15+1', 'status' => 'Available', 'assignedGuardName' => null, 'checkedOutAt' => null, 'armoryVault' => 'Vault A · Rack 3'],
            ['id' => 'wpn-tas-22', 'serial' => 'TAS-22', 'model' => 'TASER 7 CQ', 'category' => 'Non-Lethal', 'subType' => 'taser', 'caliberOrSpec' => 'Close Quarter · 12ft', 'status' => 'Available', 'assignedGuardName' => null, 'checkedOutAt' => null, 'armoryVault' => 'Vault B · Drawer 4'],
            ['id' => 'wpn-oc-08', 'serial' => 'OC-08', 'model' => 'Sabre MK-4 Stream', 'category' => 'Non-Lethal', 'subType' => 'spray', 'caliberOrSpec' => '1.33% MC · 12ft', 'status' => 'Available', 'assignedGuardName' => null, 'checkedOutAt' => null, 'armoryVault' => 'Vault B · Shelf 1'],
            ['id' => 'wpn-p226-04', 'serial' => 'P226-04', 'model' => 'SIG Sauer P226', 'category' => 'Firearm', 'subType' => 'pistol', 'caliberOrSpec' => '9x19mm · Optic Sight', 'status' => 'Maintenance', 'assignedGuardName' => null, 'checkedOutAt' => null, 'armoryVault' => 'Armory Bench 2'],
            ['id' => 'wpn-rad-31', 'serial' => 'RAD-31', 'model' => 'Motorola APX 6000', 'category' => 'Tactical Gear', 'subType' => 'radio', 'caliberOrSpec' => 'AES-256 Encrypted', 'status' => 'Available', 'assignedGuardName' => null, 'checkedOutAt' => null, 'armoryVault' => 'Comms Bay 1'],
        ];
    }

    private static function incidentRows(): array
    {
        return [
            ['id' => 'inc-204', 'title' => 'Unauthorized Badge Attempt — Server Annex Door 4', 'siteName' => 'Tech Park', 'zone' => 'Zone D', 'severity' => 'Alert', 'status' => 'Dispatched', 'reportedAt' => '14:26 GMT', 'assignedGuardName' => 'S. Chen', 'description' => 'Three consecutive rejected RFID credential scans at East Server Annex vestibule. Guard G2 (S. Chen) dispatched for physical sweep.'],
            ['id' => 'inc-205', 'title' => 'Perimeter Motion Sensor Trip — Sally Port Gate B', 'siteName' => 'Central Vault Annex', 'zone' => 'Sally Port', 'severity' => 'Critical', 'status' => 'Open', 'reportedAt' => '14:31 GMT', 'assignedGuardName' => 'E. Vance', 'description' => 'Thermal motion sensor triggered in restricted inner sally port buffer during non-transfer window. Visual verification in progress.'],
            ['id' => 'inc-199', 'title' => 'Loading Bay Shutter Sensor Fault', 'siteName' => 'North Warehouse', 'zone' => 'Loading Bay', 'severity' => 'Advisory', 'status' => 'Resolved', 'reportedAt' => '11:40 GMT', 'assignedGuardName' => 'M. Khan', 'description' => 'Magnetic reed switch misaligned on Bay 3 shutter. Facilities tech recalibrated and Post 3 verified secure.'],
        ];
    }

    private static function auditRows(): array
    {
        return [
            ['id' => 'aud-1', 'timestamp' => '14:31 GMT', 'actor' => 'System Sensor', 'action' => 'Raised Critical Alert', 'target' => 'Central Vault Annex · Sally Port', 'category' => 'Incident'],
            ['id' => 'aud-2', 'timestamp' => '14:26 GMT', 'actor' => 'A. Davies (Admin)', 'action' => 'Dispatched Unit G2', 'target' => 'Tech Park · Zone D', 'category' => 'Personnel'],
            ['id' => 'aud-3', 'timestamp' => '07:15 GMT', 'actor' => 'Armory Desk', 'action' => 'Checked Out HK MP5A3 (MP5-04)', 'target' => 'R. Novak (G6)', 'category' => 'Armory'],
            ['id' => 'aud-4', 'timestamp' => '07:00 GMT', 'actor' => 'Armory Desk', 'action' => 'Checked Out SIG P226 (P226-01)', 'target' => 'L. Reed (G1)', 'category' => 'Armory'],
            ['id' => 'aud-5', 'timestamp' => '06:45 GMT', 'actor' => 'Armory Desk', 'action' => 'Checked Out Glock 19 (G19-45)', 'target' => 'S. Chen (G2)', 'category' => 'Armory'],
        ];
    }
}
