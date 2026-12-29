<?php

namespace App\Support;

final class Permissions
{
    public const ITEMS_VIEW = 'items.view';
    public const ITEMS_MANAGE = 'items.manage';
    public const POS_OPERATE = 'pos.operate';
    public const WAREHOUSE_OPERATE = 'warehouse.operate';
    public const REPORTS_VIEW = 'reports.view';

    /**
     * Daftar izin baku beserta label ramah pengguna untuk checklist Manager.
     *
     * @return array<string, array{label: string, description: string}>
     */
    public static function catalog(): array
    {
        return [
            self::ITEMS_VIEW => [
                'label' => 'Lihat Daftar & Stok Barang',
                'description' => 'Melihat katalog barang, harga, dan jumlah stok saat ini.',
            ],
            self::ITEMS_MANAGE => [
                'label' => 'Kelola Master Barang',
                'description' => 'Menambah, mengubah, dan menghapus data barang.',
            ],
            self::POS_OPERATE => [
                'label' => 'Operasional Kasir (Penjualan)',
                'description' => 'Mencatat transaksi penjualan dan mengurangi stok otomatis.',
            ],
            self::WAREHOUSE_OPERATE => [
                'label' => 'Operasional Gudang (Restock & Stock Opname)',
                'description' => 'Mencatat barang masuk dan melakukan penyesuaian stok fisik.',
            ],
            self::REPORTS_VIEW => [
                'label' => 'Lihat Laporan & Statistik',
                'description' => 'Melihat ringkasan nilai stok, penjualan, dan barang menipis.',
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function all(): array
    {
        return array_keys(self::catalog());
    }

    /**
     * Preset peran bawaan untuk dropdown Manager.
     *
     * @return array<string, list<string>>
     */
    public static function rolePresets(): array
    {
        return [
            'Kasir' => [self::ITEMS_VIEW, self::POS_OPERATE],
            'Staf Gudang' => [self::ITEMS_VIEW, self::ITEMS_MANAGE, self::WAREHOUSE_OPERATE],
            'Admin Stok' => [self::ITEMS_VIEW, self::ITEMS_MANAGE, self::REPORTS_VIEW],
            'Supervisor' => [self::ITEMS_VIEW, self::ITEMS_MANAGE, self::POS_OPERATE, self::WAREHOUSE_OPERATE, self::REPORTS_VIEW],
        ];
    }
}