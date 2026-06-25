<?php

namespace App\Support;

use App\Filament\Clusters\Cms\CmsCluster;
use App\Filament\Clusters\Cms\Pages\ManageDonasi;
use App\Filament\Clusters\Cms\Pages\ManageBeranda;
use App\Filament\Clusters\Cms\Pages\ManageHeaderNavigasi;
use App\Filament\Clusters\Cms\Pages\ManageKegiatanJadwal;
use App\Filament\Clusters\Cms\Pages\ManageProfilSejarah;
use App\Filament\Clusters\Keuangan\KeuanganCluster;
use App\Filament\Clusters\Keuangan\Pages\KeuanganRingkasan;
use App\Filament\Clusters\Keuangan\Pages\PembangunanRingkasan;
use App\Filament\Clusters\Keuangan\Pages\SaldoKeuangan;
use App\Filament\Clusters\Keuangan\Resources\ConstructionExpenses\ConstructionExpenseResource;
use App\Filament\Clusters\Keuangan\Resources\Expenses\ExpenseResource;
use App\Filament\Clusters\KelolaAkun\KelolaAkunCluster;
use App\Filament\Clusters\KelolaAkun\Resources\PanelUsers\PanelUserResource;
use App\Filament\Clusters\Notifikasi\NotifikasiCluster;
use App\Filament\Clusters\Notifikasi\Pages\KelolaPengingatRutin;
use App\Filament\Clusters\Notifikasi\Pages\KirimNotifikasi;
use App\Filament\Clusters\Notifikasi\Pages\PengaturanNotifikasi;
use App\Filament\Resources\Donations\InfaqDonationResource;
use App\Filament\Resources\Donations\PembangunanDonationResource;
use App\Filament\Resources\Donations\SantunanYatimDonationResource;
use App\Models\User;
use Filament\Support\Icons\Heroicon;

final class PanelOverviewSections
{
    /**
     * @return list<array{
     *     key: string,
     *     title: string,
     *     description: string,
     *     icon: Heroicon,
     *     color: string,
     *     url: string,
     *     items: list<array{label: string, description: string, url: string}>
     * }>
     */
    public static function forUser(?User $user): array
    {
        $sections = [
            self::cmsSection(),
            self::keuanganSection(),
            self::notifikasiSection(),
            self::kelolaAkunSection(),
        ];

        return array_values(array_filter(
            $sections,
            static fn (?array $section): bool => $section !== null,
        ));
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function cmsSection(): ?array
    {
        if (! CmsCluster::canAccess()) {
            return null;
        }

        return self::buildSection(
            key: 'cms',
            title: UserRole::KONTEN_MANAJEMEN_LABEL,
            description: 'Kelola konten website masjid',
            icon: Heroicon::OutlinedDocumentText,
            color: 'primary',
            clusterUrl: CmsCluster::getUrl(),
            items: [
                [ManageBeranda::class, 'Beranda', 'Hero, donasi, kegiatan di halaman utama'],
                [ManageProfilSejarah::class, 'Profil & sejarah', 'Tentang masjid dan timeline'],
                [ManageDonasi::class, 'Donasi', 'Konten halaman donasi dan metode pembayaran'],
                [ManageHeaderNavigasi::class, 'Header & navigasi', 'Menu dan identitas situs'],
                [ManageKegiatanJadwal::class, 'Kegiatan & jadwal', 'Agenda dan kalender kegiatan'],
            ],
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function keuanganSection(): ?array
    {
        if (! KeuanganCluster::canAccess()) {
            return null;
        }

        return self::buildSection(
            key: 'keuangan',
            title: 'Keuangan',
            description: 'Infaq, santunan, pembangunan, dan pengeluaran',
            icon: Heroicon::OutlinedBanknotes,
            color: 'success',
            clusterUrl: KeuanganCluster::getUrl(),
            items: [
                [KeuanganRingkasan::class, 'Ringkasan', 'Grafik dan statistik keuangan masjid'],
                [PembangunanRingkasan::class, 'Ringkasan pembangunan', 'Statistik dan export rekap pembangunan'],
                [SaldoKeuangan::class, 'Saldo', 'Posisi saldo infaq, santunan, dan pembangunan'],
                [InfaqDonationResource::class, 'Infaq', 'Data donasi infaq'],
                [SantunanYatimDonationResource::class, 'Santunan yatim', 'Donasi santunan yatim'],
                [PembangunanDonationResource::class, 'Pembangunan', 'Data donasi kategori pembangunan'],
                [ExpenseResource::class, 'Pengeluaran operasional', 'Catat pengeluaran operasional masjid'],
                [ConstructionExpenseResource::class, 'Pengeluaran pembangunan', 'Pengeluaran khusus proyek pembangunan'],
            ],
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function notifikasiSection(): ?array
    {
        if (! NotifikasiCluster::canAccess()) {
            return null;
        }

        return self::buildSection(
            key: 'notifikasi',
            title: 'Notifikasi',
            description: 'Push notification ke jamaah',
            icon: Heroicon::OutlinedBell,
            color: 'warning',
            clusterUrl: NotifikasiCluster::getUrl(),
            items: [
                [KirimNotifikasi::class, 'Kirim notifikasi', 'Broadcast kegiatan atau pengumuman'],
                [KelolaPengingatRutin::class, 'Pengingat rutin', 'Jadwal pengingat otomatis'],
                [PengaturanNotifikasi::class, 'Pengaturan', 'Preferensi dan konfigurasi push'],
            ],
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function kelolaAkunSection(): ?array
    {
        if (! KelolaAkunCluster::canAccess()) {
            return null;
        }

        return self::buildSection(
            key: 'kelola-akun',
            title: 'Kelola akun',
            description: 'Akun admin panel (super admin)',
            icon: Heroicon::OutlinedUserGroup,
            color: 'danger',
            clusterUrl: KelolaAkunCluster::getUrl(),
            items: [
                [PanelUserResource::class, 'Akun panel', 'Tambah dan atur peran pengguna panel'],
            ],
        );
    }

    /**
     * @param  list<array{0: class-string, 1: string, 2: string}>  $items
     * @return array<string, mixed>
     */
    private static function buildSection(
        string $key,
        string $title,
        string $description,
        Heroicon $icon,
        string $color,
        string $clusterUrl,
        array $items,
    ): ?array {
        $links = [];

        foreach ($items as [$class, $label, $itemDescription]) {
            if (! self::canAccessClass($class)) {
                continue;
            }

            $links[] = [
                'label' => $label,
                'description' => $itemDescription,
                'url' => $class::getUrl(),
            ];
        }

        if ($links === []) {
            return null;
        }

        return [
            'key' => $key,
            'title' => $title,
            'description' => $description,
            'icon' => $icon,
            'color' => $color,
            'url' => $clusterUrl,
            'items' => $links,
        ];
    }

    private static function canAccessClass(string $class): bool
    {
        if (method_exists($class, 'shouldRegisterNavigation') && ! $class::shouldRegisterNavigation()) {
            return false;
        }

        if (method_exists($class, 'canAccess')) {
            return $class::canAccess();
        }

        return true;
    }
}
