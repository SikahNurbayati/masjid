<?php

namespace App\Filament\Clusters\Cms\Pages;

use App\Filament\Clusters\Cms\CmsPage;
use App\Filament\Clusters\Cms\HomePageContentForm;
use App\Models\HomeAbout;
use App\Models\HomeActivitySection;
use App\Models\HomeConstructionHighlight;
use App\Models\HomeDonationPitch;
use App\Models\HomeEventSection;
use App\Models\HomeHero;
use App\Models\HomeOfficerRoster;
use App\Models\HomePageMedia;
use App\Models\HomeSupportSection;
use App\Support\CmsMediaPath;
use App\Support\CmsPublishedDefaults;
use App\Support\CmsStorage;
use App\Support\PublicPageCache;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ManageBeranda extends CmsPage
{
    protected static ?string $title = 'Beranda';

    protected static ?string $navigationLabel = 'Beranda';

    protected static ?int $navigationSort = 10;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->fillForm();
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components(HomePageContentForm::components());
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('home-page-form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Simpan')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                            Action::make('reloadForm')
                                ->label('Muat ulang')
                                ->color('gray')
                                ->action('reloadForm'),
                        ])
                            ->alignment(Alignment::Start)
                            ->key('home-page-form-actions'),
                    ]),
            ]);
    }

    public function fillForm(): void
    {
        $hero = HomeHero::instance();
        $about = HomeAbout::instance();
        $officers = HomeOfficerRoster::instance();
        $actSection = HomeActivitySection::instance();
        $support = HomeSupportSection::instance();
        $events = HomeEventSection::instance();
        $construction = HomeConstructionHighlight::instance();
        $pitch = HomeDonationPitch::instance();
        $media = HomePageMedia::instance();

        $state = [
            'hero_kicker' => $hero->hero_kicker,
            'hero_subtitle' => $hero->hero_subtitle,
            'hero_image' => $hero->hero_image,
            'hero_verse_translation' => $hero->hero_verse_translation,
            'hero_verse_ref' => $hero->hero_verse_ref,
            'hero_verse_arabic' => $hero->hero_verse_arabic,
            'hero_title' => $hero->hero_title,
            'hero_cta_label' => $hero->hero_cta_label,
            'hero_cta_route' => $hero->hero_cta_route ?? 'profile',

            'about_kicker' => $about->kicker,
            'about_title' => $about->title,
            'about_body' => $about->body,
            'about_images' => $about->about_images,
            'about_cta_primary_label' => $about->cta_primary_label,
            'about_cta_primary_route' => $about->cta_primary_route ?? 'profile',
            'about_cta_secondary_label' => $about->cta_secondary_label,
            'about_cta_secondary_route' => $about->cta_secondary_route ?? 'donation',

            'officers_section_kicker' => $officers->section_kicker,
            'officers_section_title' => $officers->section_title,
            'officers' => is_array($officers->officers) ? $officers->officers : [],

            'activities_kicker' => $actSection->kicker,
            'activities_heading' => $actSection->heading,
            'activities' => $actSection->items()->orderBy('sort_order')->get()->map(fn ($i): array => [
                'activity_type' => $i->activity_type ?? 'general',
                'image' => $i->image,
                'title' => $i->title,
                'description' => $i->description,
            ])->values()->all(),

            'support_kicker' => $support->kicker,
            'support_heading' => $support->heading,
            'support_image' => $support->side_image,
            'support_cards' => $support->cards()->orderBy('sort_order')->get()->map(fn ($c): array => [
                'image' => $c->image,
                'title' => $c->title,
                'description' => $c->description,
                'cta_label' => $c->cta_label,
                'cta_link' => $c->cta_link,
            ])->values()->all(),

            'events_kicker' => $events->kicker,
            'events_heading' => $events->heading,
            'events_image' => $events->side_image,
            'upcoming_events' => $events->events()->orderBy('sort_order')->get()->map(fn ($e): array => [
                'title' => $e->title,
                'starts_at' => $e->starts_at,
                'summary' => $e->summary,
            ])->values()->all(),

            'construction_kicker' => $construction->kicker,
            'construction_heading' => $construction->heading,
            'construction_total_caption' => $construction->total_caption,
            'construction_goal_amount' => $construction->goal_amount,
            'construction_cta_label' => $construction->cta_label,

            'donation_pitch_kicker' => $pitch->kicker,
            'donation_pitch_title' => $pitch->title,
            'donation_pitch_body' => $pitch->body,
            'donation_cta_primary_label' => $pitch->cta_primary_label,
            'donation_cta_primary_route' => $pitch->cta_primary_route ?? 'donation',
            'donation_cta_secondary_label' => $pitch->cta_secondary_label,
            'donation_cta_secondary_route' => $pitch->cta_secondary_route ?? 'contact',

            'video_section_title' => $media->video_section_title,
            'video_url' => $media->video_url,
            'video_file' => $media->video_file,
            'video_embed_html' => $media->video_embed_html,
            'map_section_title' => $media->map_section_title,
            'map_embed_url' => $media->map_embed_url,
        ];

        $this->form->fill(CmsPublishedDefaults::mergeFormState(
            $state,
            CmsPublishedDefaults::berandaFormDefaults(),
        ));
    }

    public function reloadForm(): void
    {
        $this->fillForm();
        Notification::make()
            ->title('Form dimuat ulang dari database.')
            ->info()
            ->send();
    }

    public function save(): void
    {
        try {
            $state = $this->form->getState();
            CmsPublishedDefaults::assertRequiredStrings($state, CmsPublishedDefaults::berandaRequiredStringFields());
            CmsPublishedDefaults::assertRequiredRepeaters($state, CmsPublishedDefaults::berandaRequiredRepeaters());

            if ((int) ($state['construction_goal_amount'] ?? 0) < 1) {
                throw ValidationException::withMessages([
                    'construction_goal_amount' => 'Target nominal pembangunan wajib diisi (minimal 1).',
                ]);
            }
        } catch (ValidationException $exception) {
            Notification::make()
                ->title('Konten wajib tidak boleh dikosongkan')
                ->body(collect($exception->errors())->flatten()->first() ?? 'Periksa kembali form beranda.')
                ->danger()
                ->send();

            throw $exception;
        }

        DB::transaction(function () use ($state): void {
            $hero = HomeHero::instance();
            $hero->fill([
                'hero_kicker' => $state['hero_kicker'] ?? null,
                'hero_subtitle' => $state['hero_subtitle'] ?? null,
                'hero_image' => $state['hero_image'] ?? null,
                'hero_verse_translation' => $state['hero_verse_translation'] ?? null,
                'hero_verse_ref' => $state['hero_verse_ref'] ?? null,
                'hero_verse_arabic' => $state['hero_verse_arabic'] ?? null,
                'hero_title' => $state['hero_title'] ?? null,
                'hero_cta_label' => $state['hero_cta_label'] ?? null,
                'hero_cta_route' => $state['hero_cta_route'] ?? 'profile',
            ]);
            $hero->save();

            $about = HomeAbout::instance();
            $about->fill([
                'kicker' => $state['about_kicker'] ?? null,
                'title' => $state['about_title'] ?? null,
                'body' => $state['about_body'] ?? null,
                'about_images' => $state['about_images'] ?? null,
                'cta_primary_label' => $state['about_cta_primary_label'] ?? null,
                'cta_primary_route' => $state['about_cta_primary_route'] ?? 'profile',
                'cta_secondary_label' => $state['about_cta_secondary_label'] ?? null,
                'cta_secondary_route' => $state['about_cta_secondary_route'] ?? 'donation',
            ]);
            $about->save();

            $roster = HomeOfficerRoster::instance();
            $roster->fill([
                'section_kicker' => $state['officers_section_kicker'] ?? null,
                'section_title' => $state['officers_section_title'] ?? null,
                'officers' => is_array($state['officers'] ?? null) ? $state['officers'] : [],
            ]);
            $roster->save();

            $actSection = HomeActivitySection::instance();
            $actSection->fill([
                'kicker' => $state['activities_kicker'] ?? null,
                'heading' => $state['activities_heading'] ?? null,
            ]);
            $actSection->save();
            $actSection->items()->delete();
            foreach ($state['activities'] ?? [] as $idx => $row) {
                if (! is_array($row)) {
                    continue;
                }
                $actSection->items()->create([
                    'sort_order' => (int) $idx,
                    'activity_type' => (string) ($row['activity_type'] ?? 'general'),
                    'image' => $row['image'] ?? null,
                    'title' => (string) ($row['title'] ?? ''),
                    'description' => (string) ($row['description'] ?? ''),
                ]);
            }

            $support = HomeSupportSection::instance();
            $support->fill([
                'kicker' => $state['support_kicker'] ?? null,
                'heading' => $state['support_heading'] ?? null,
                'side_image' => $state['support_image'] ?? null,
            ]);
            $support->save();
            $support->cards()->delete();
            foreach ($state['support_cards'] ?? [] as $idx => $row) {
                if (! is_array($row)) {
                    continue;
                }
                $support->cards()->create([
                    'sort_order' => (int) $idx,
                    'image' => $row['image'] ?? null,
                    'title' => (string) ($row['title'] ?? ''),
                    'description' => (string) ($row['description'] ?? ''),
                    'cta_label' => $row['cta_label'] ?? null,
                    'cta_link' => $row['cta_link'] ?? null,
                ]);
            }

            $evSection = HomeEventSection::instance();
            $evSection->fill([
                'kicker' => $state['events_kicker'] ?? null,
                'heading' => $state['events_heading'] ?? null,
                'side_image' => $state['events_image'] ?? null,
            ]);
            $evSection->save();
            $evSection->events()->delete();
            foreach ($state['upcoming_events'] ?? [] as $idx => $row) {
                if (! is_array($row)) {
                    continue;
                }
                $evSection->events()->create([
                    'sort_order' => (int) $idx,
                    'title' => (string) ($row['title'] ?? ''),
                    'starts_at' => $row['starts_at'] ?? null,
                    'summary' => (string) ($row['summary'] ?? ''),
                ]);
            }

            $construction = HomeConstructionHighlight::instance();
            $construction->fill([
                'kicker' => $state['construction_kicker'] ?? null,
                'heading' => $state['construction_heading'] ?? null,
                'total_caption' => $state['construction_total_caption'] ?? null,
                'goal_amount' => (int) ($state['construction_goal_amount'] ?? 500_000_000),
                'cta_label' => $state['construction_cta_label'] ?? null,
            ]);
            $construction->save();

            $pitch = HomeDonationPitch::instance();
            $pitch->fill([
                'kicker' => $state['donation_pitch_kicker'] ?? null,
                'title' => $state['donation_pitch_title'] ?? null,
                'body' => $state['donation_pitch_body'] ?? null,
                'cta_primary_label' => $state['donation_cta_primary_label'] ?? null,
                'cta_primary_route' => $state['donation_cta_primary_route'] ?? 'donation',
                'cta_secondary_label' => $state['donation_cta_secondary_label'] ?? null,
                'cta_secondary_route' => $state['donation_cta_secondary_route'] ?? 'contact',
            ]);
            $pitch->save();

            $media = HomePageMedia::instance();
            $embedRaw = isset($state['video_embed_html']) ? trim((string) $state['video_embed_html']) : '';
            $media->fill([
                'video_section_title' => $state['video_section_title'] ?? null,
                'video_url' => $state['video_url'] ?? null,
                'video_file' => CmsMediaPath::normalizeStoredPath($state['video_file'] ?? null),
                'video_embed_html' => $embedRaw !== '' ? $embedRaw : null,
                'map_section_title' => $state['map_section_title'] ?? null,
                'map_embed_url' => $state['map_embed_url'] ?? null,
            ]);
            $media->save();
        });

        $heroAfter = HomeHero::query()->first();
        $heroPath = is_string($heroAfter?->hero_image ?? null) ? trim((string) $heroAfter->hero_image) : '';
        if ($heroPath !== '' && ! CmsStorage::storedPublicMediaExists($heroPath)) {
            Notification::make()
                ->title('Gambar hero tidak tersimpan dengan benar')
                ->body('Berkas tidak ditemukan di server setelah simpan. Coba unggah lagi, periksa `php artisan storage:link`, izin folder `storage/app/public`, dan batas unggah web server (mis. Nginx: client_max_body_size).')
                ->danger()
                ->persistent()
                ->send();

            return;
        }

        Notification::make()
            ->title('Konten beranda disimpan.')
            ->success()
            ->send();

        PublicPageCache::forgetHome();
    }
}
