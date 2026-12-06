<?php

namespace App\Support;

class WorkUnits
{
    /**
     * Work units and branches grouped by region.
     *
     * @return array<string, array<int, string>>
     */
    public static function grouped(): array
    {
        return [
            'Jawa Barat' => [
                'BRI Unit Karanganyar Subang',
                'BRI Unit Kota Subang',
                'BRI Unit Pagaden Subang',
                'BRI Unit Pamanukan Subang',
                'BRI Unit Ciasem Subang',
                'BRI Unit Kalijati Subang',
                'BRI Unit Jalancagak Subang',
                'BRI Kantor Cabang Subang',
                'BRI Kantor Cabang Bandung Asia Afrika',
                'BRI Kantor Cabang Bandung Soekarno Hatta',
                'BRI Unit Cimahi',
                'BRI Kantor Cabang Bekasi',
                'BRI Kantor Cabang Bogor',
                'BRI Kantor Cabang Karawang',
                'BRI Kantor Cabang Purwakarta',
                'BRI Kantor Cabang Cirebon',
                'BRI Kantor Cabang Tasikmalaya',
                'BRI Kantor Cabang Garut',
                'BRI Kantor Cabang Sukabumi',
                'BRI Kantor Cabang Depok',
            ],
            'Luar Jawa Barat' => [
                'BRI Kantor Cabang Jakarta Selatan',
                'BRI Kantor Cabang Jakarta Pusat',
                'BRI Kantor Cabang Tangerang',
                'BRI Kantor Cabang Semarang',
                'BRI Kantor Cabang Yogyakarta',
                'BRI Kantor Cabang Surakarta (Solo)',
                'BRI Kantor Cabang Surabaya',
                'BRI Kantor Cabang Malang',
                'BRI Kantor Cabang Denpasar',
                'BRI Kantor Cabang Medan',
                'BRI Kantor Cabang Palembang',
                'BRI Kantor Cabang Lampung',
                'BRI Kantor Cabang Balikpapan',
                'BRI Kantor Cabang Banjarmasin',
                'BRI Kantor Cabang Makassar',
                'BRI Kantor Cabang Manado',
            ],
        ];
    }

    /**
     * Flat list of all valid work unit names.
     *
     * @return array<int, string>
     */
    public static function all(): array
    {
        $units = [];
        foreach (self::grouped() as $regionUnits) {
            foreach ($regionUnits as $unit) {
                $units[] = $unit;
            }
        }
        return $units;
    }

    /**
     * Resolve region label for a given unit name.
     */
    public static function regionOf(?string $unit): ?string
    {
        if (!$unit) {
            return null;
        }

        foreach (self::grouped() as $region => $units) {
            if (in_array($unit, $units, true)) {
                return $region;
            }
        }

        return null;
    }
}
