<?php

namespace App\Models;

use App\Support\CmsStorage;
use Illuminate\Database\Eloquent\Model;

class ProfilePageContent extends Model
{
    protected $table = 'profile_page_contents';

    protected $fillable = [
        'hero_image',
        'hero_kicker',
        'mosque_name',
        'address_short',
        'history',
        'history_timeline',
        'history_story_kicker',
        'history_section_title',
        'history_summary_card_title',
        'history_timeline_card_title',
        'vision',
        'vision_note',
        'missions',
        'vision_section_kicker',
        'vision_section_title',
        'structure',
        'structure_section_kicker',
        'structure_section_title',
        'structure_subnote',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'history_timeline' => 'array',
            'missions' => 'array',
            'structure' => 'array',
        ];
    }

    public static function instance(): self
    {
        $row = static::query()->first();
        if ($row) {
            return $row;
        }

        return static::query()->create(self::defaultAttributes());
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultAttributes(): array
    {
        return [
            'hero_image' => null,
            'hero_kicker' => 'Profile',
            'mosque_name' => 'Masjid Jami Arrahmah',
            'address_short' => 'Jakarta, Indonesia',
            'history' => 'Masjid didirikan untuk memfasilitasi ibadah umat dan pembinaan keluarga muslim di lingkungan sekitar. Seiring waktu, pengurus dan jamaah bersama-sama membangun program pendidikan, sosial, dan layanan yang menjadikan masjid sebagai pusat kemaslahatan.',
            'history_timeline' => [
                [
                    'year' => '1990',
                    'title' => 'Awal Berdiri',
                    'desc' => 'Masjid mulai dibangun sebagai pusat ibadah dan pembinaan jamaah di lingkungan sekitar.',
                ],
                [
                    'year' => '2005',
                    'title' => 'Perluasan Fasilitas',
                    'desc' => 'Penambahan ruang serbaguna, perbaikan sanitasi, dan peningkatan kenyamanan jamaah.',
                ],
                [
                    'year' => '2018',
                    'title' => 'Program Sosial & Pendidikan',
                    'desc' => 'Mulai berjalan kelas tahsin, kajian rutin, santunan yatim, dan pemberdayaan warga.',
                ],
                [
                    'year' => 'Sekarang',
                    'title' => 'Modernisasi Pengelolaan',
                    'desc' => 'Pengelolaan yang lebih transparan, rapi, dan terintegrasi dengan informasi digital.',
                ],
            ],
            'history_story_kicker' => 'Story',
            'history_section_title' => 'Sejarah Masjid',
            'history_summary_card_title' => 'Ringkasan',
            'history_timeline_card_title' => 'Perjalanan',
            'vision' => 'Menjadi pusat ibadah, ilmu, dan kemaslahatan.',
            'vision_note' => 'Menjadi fondasi arah program dan layanan untuk jamaah.',
            'missions' => [
                'Menyelenggarakan ibadah yang khusyuk dan tertib',
                'Meningkatkan literasi keislaman',
                'Memberdayakan masyarakat sekitar',
            ],
            'vision_section_kicker' => 'Direction',
            'vision_section_title' => 'Visi & Misi',
            'structure' => [
                ['role' => 'Ketua DKM', 'name' => 'H. Abdullah', 'group' => 'Inti'],
                ['role' => 'Wakil Ketua', 'name' => 'Bpk. Rizwan', 'group' => 'Inti'],
                ['role' => 'Sekretaris', 'name' => 'Bpk. Salman', 'group' => 'Inti'],
                ['role' => 'Bendahara', 'name' => 'Ibu Aisyah', 'group' => 'Inti'],
                ['role' => 'Seksi Ibadah', 'name' => 'Ust. Ali', 'group' => 'Bidang'],
                ['role' => 'Seksi Pendidikan', 'name' => 'Ust. Yusuf', 'group' => 'Bidang'],
                ['role' => 'Seksi Sosial', 'name' => 'Bpk. Fajar', 'group' => 'Bidang'],
                ['role' => 'Seksi Humas', 'name' => 'Sdr. Hendra', 'group' => 'Bidang'],
            ],
            'structure_section_kicker' => 'Team',
            'structure_section_title' => 'Struktur Organisasi',
            'structure_subnote' => 'Susunan pengurus untuk memastikan layanan masjid berjalan tertib dan amanah.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toPublicViewArray(): array
    {
        $d = self::defaultAttributes();

        return [
            'heroImage' => filled($this->hero_image)
                ? CmsStorage::publicUrl($this->hero_image)
                : asset('img/hero1.jpg'),
            'heroKicker' => $this->hero_kicker ?: $d['hero_kicker'],
            'mosqueName' => $this->mosque_name ?: $d['mosque_name'],
            'addressShort' => $this->address_short ?: $d['address_short'],
            'history' => $this->history ?: $d['history'],
            'historyTimeline' => $this->resolvedTimeline(),
            'historyStoryKicker' => $this->history_story_kicker ?: $d['history_story_kicker'],
            'historySectionTitle' => $this->history_section_title ?: $d['history_section_title'],
            'historySummaryCardTitle' => $this->history_summary_card_title ?: $d['history_summary_card_title'],
            'historyTimelineCardTitle' => $this->history_timeline_card_title ?: $d['history_timeline_card_title'],
            'vision' => $this->vision ?: $d['vision'],
            'visionNote' => $this->vision_note ?: $d['vision_note'],
            'missions' => $this->resolvedMissions(),
            'visionSectionKicker' => $this->vision_section_kicker ?: $d['vision_section_kicker'],
            'visionSectionTitle' => $this->vision_section_title ?: $d['vision_section_title'],
            'structure' => $this->resolvedStructure(),
            'structureSectionKicker' => $this->structure_section_kicker ?: $d['structure_section_kicker'],
            'structureSectionTitle' => $this->structure_section_title ?: $d['structure_section_title'],
            'structureSubnote' => $this->structure_subnote ?: $d['structure_subnote'],
        ];
    }

    /**
     * @return list<array{year: string, title: string, desc: string}>
     */
    protected function resolvedTimeline(): array
    {
        $rows = is_array($this->history_timeline) ? $this->history_timeline : [];
        $out = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $out[] = [
                'year' => (string) ($row['year'] ?? ''),
                'title' => (string) ($row['title'] ?? ''),
                'desc' => (string) ($row['desc'] ?? ''),
            ];
        }

        return $out !== [] ? $out : self::defaultAttributes()['history_timeline'];
    }

    /**
     * @return list<string>
     */
    protected function resolvedMissions(): array
    {
        $m = is_array($this->missions) ? $this->missions : [];
        $flat = [];
        foreach ($m as $item) {
            if (is_string($item) && $item !== '') {
                $flat[] = $item;
            } elseif (is_array($item) && isset($item['line']) && is_string($item['line']) && $item['line'] !== '') {
                $flat[] = $item['line'];
            }
        }

        return $flat !== [] ? $flat : self::defaultAttributes()['missions'];
    }

    /**
     * @return list<array{role: string, name: string, group: string}>
     */
    protected function resolvedStructure(): array
    {
        $rows = is_array($this->structure) ? $this->structure : [];
        $out = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $out[] = [
                'role' => (string) ($row['role'] ?? ''),
                'name' => (string) ($row['name'] ?? ''),
                'group' => (string) ($row['group'] ?? 'Lainnya'),
            ];
        }

        return $out !== [] ? $out : self::defaultAttributes()['structure'];
    }
}
