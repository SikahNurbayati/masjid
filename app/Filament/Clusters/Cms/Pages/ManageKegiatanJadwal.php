<?php

namespace App\Filament\Clusters\Cms\Pages;

use App\Filament\Clusters\Cms\ActivitiesPageContentForm;
use App\Filament\Clusters\Cms\CmsPage;
use App\Models\ActivitiesPageContent;
use App\Support\ActivityImageSync;
use App\Support\ActivityNormalizedSync;
use App\Support\CmsMediaPath;
use App\Support\CmsPublishedDefaults;
use App\Support\CmsStorage;
use App\Support\HolidayEventSlug;
use App\Support\HomepageActivityCatalog;
use App\Support\PublicPageCache;
use App\Support\RoutineProgramSchedule;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ManageKegiatanJadwal extends CmsPage
{
    protected static ?string $title = 'Kegiatan & jadwal';

    protected static ?string $navigationLabel = 'Kegiatan & jadwal';

    protected static ?int $navigationSort = 30;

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
        return $schema->components(ActivitiesPageContentForm::components());
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('activities-page-form')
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
                            ->key('activities-page-form-actions'),
                    ]),
            ]);
    }

    public function fillForm(): void
    {
        $record = ActivitiesPageContent::instance();
        $state = $this->mutateFormDataBeforeFill($record->attributesToArray());
        $state = CmsPublishedDefaults::mergeFormState(
            $state,
            CmsPublishedDefaults::activitiesFormDefaults(),
        );
        $state = $this->mutateFormDataBeforeFill($state);
        $this->form->fill($state);
    }

    public function reloadForm(): void
    {
        $this->fillForm();
        Notification::make()
            ->title('Form dimuat ulang dari database.')
            ->info()
            ->send();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (isset($data['routine_programs']) && is_array($data['routine_programs'])) {
            $data['routine_programs'] = collect($data['routine_programs'])
                ->filter(fn ($row): bool => is_array($row))
                ->map(fn (array $row): array => RoutineProgramSchedule::hydrateFormRow($row))
                ->values()
                ->all();
        }

        if (isset($data['holiday_events']) && is_array($data['holiday_events'])) {
            $data['holiday_events'] = collect($data['holiday_events'])
                ->filter(fn ($row): bool => is_array($row))
                ->map(fn (array $row): array => $this->hydrateHolidayFormRow($row))
                ->values()
                ->all();
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $record = ActivitiesPageContent::instance();
        $previousPrograms = collect($record->rawRoutinePrograms())
            ->filter(fn ($p): bool => is_array($p))
            ->keyBy(fn (array $p): string => (string) ($p['id'] ?? ''));

        if (isset($data['routine_programs']) && is_array($data['routine_programs'])) {
            $usedIds = [];
            $data['routine_programs'] = collect($data['routine_programs'])
                ->filter(fn ($row): bool => is_array($row))
                ->map(function (array $row) use ($previousPrograms, &$usedIds): array {
                    $previous = null;
                    $rawId = trim((string) ($row['id'] ?? ''));
                    if ($rawId !== '' && $previousPrograms->has($rawId)) {
                        $previous = $previousPrograms->get($rawId);
                    }

                    $row = RoutineProgramSchedule::normalizeForSave($row, $usedIds, $previous);
                    $usedIds[] = (string) $row['id'];

                    return $row;
                })
                ->values()
                ->all();
        }

        if (isset($data['holiday_events']) && is_array($data['holiday_events'])) {
            $usedIds = [];
            $previousHolidays = collect($record->rawHolidayEvents())
                ->filter(fn ($e): bool => is_array($e))
                ->keyBy(fn (array $e): string => (string) ($e['id'] ?? ''));

            $data['holiday_events'] = collect($data['holiday_events'])
                ->filter(fn ($row): bool => is_array($row))
                ->map(function (array $row) use ($previousHolidays, &$usedIds): array {
                    $rawId = trim((string) ($row['id'] ?? ''));
                    $previous = $rawId !== '' && $previousHolidays->has($rawId)
                        ? $previousHolidays->get($rawId)
                        : null;

                    return $this->normalizeHolidayForSave($row, $usedIds, $previous);
                })
                ->values()
                ->all();
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    protected function hydrateHolidayFormRow(array $row): array
    {
        $row['gallery_uploads'] = RoutineProgramSchedule::storagePathsForFileUpload($row['images'] ?? []);
        $image = CmsMediaPath::normalizeStoredPath($row['image'] ?? null);
        if ($image !== null && str_starts_with($image, 'img/')) {
            $row['image'] = null;
        } elseif ($image !== null && ! CmsStorage::storedPublicMediaExists($image)) {
            $row['image'] = null;
        } else {
            $row['image'] = $image;
        }

        return $row;
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  list<string>  $usedIds
     * @param  array<string, mixed>|null  $previous
     * @return array<string, mixed>
     */
    protected function normalizeHolidayForSave(array $row, array &$usedIds, ?array $previous): array
    {
        $title = trim((string) ($row['title'] ?? ''));
        $year = (int) ($row['year'] ?? 0);
        $exceptId = trim((string) ($row['id'] ?? ''));

        $id = $exceptId !== '' ? $exceptId : HolidayEventSlug::ensure($title, $year, $usedIds);
        if (! in_array($id, $usedIds, true)) {
            $usedIds[] = $id;
        }

        $row['id'] = $id;
        $row['title'] = $title;
        $row['year'] = $year;
        $explicitCover = CmsMediaPath::normalizeStoredPath($row['image'] ?? null);

        $uploaded = RoutineProgramSchedule::normalizeGalleryPaths($row['gallery_uploads'] ?? []);
        unset($row['gallery_uploads']);

        $previousImages = is_array($previous['images'] ?? null) ? $previous['images'] : [];
        $legacyImages = ActivityImageSync::legacyBundledPaths($previousImages);

        $resolved = ActivityImageSync::resolveHolidayImages(
            $uploaded,
            $legacyImages,
            $explicitCover,
            $previousImages,
        );

        $row['image'] = $resolved['cover'];
        $row['images'] = $resolved['images'];

        return $row;
    }

    public function save(): void
    {
        try {
            $state = $this->form->getState();
            $state = $this->mutateFormDataBeforeSave($state);
            CmsPublishedDefaults::assertRequiredStrings($state, CmsPublishedDefaults::activitiesRequiredStringFields());
            CmsPublishedDefaults::assertRequiredRepeaters($state, CmsPublishedDefaults::activitiesRequiredRepeaters());

            $featuredCount = HomepageActivityCatalog::countFeatured(
                is_array($state['routine_programs'] ?? null) ? $state['routine_programs'] : [],
                is_array($state['holiday_events'] ?? null) ? $state['holiday_events'] : [],
            );
            if ($featuredCount < HomepageActivityCatalog::MIN_FEATURED) {
                throw ValidationException::withMessages([
                    'routine_programs' => 'Centang "Tampil di beranda" pada minimal '
                        .HomepageActivityCatalog::MIN_FEATURED
                        .' kegiatan (rutin atau hari besar). Saat ini: '.$featuredCount.'.',
                ]);
            }
        } catch (ValidationException $exception) {
            Notification::make()
                ->title('Konten wajib tidak boleh dikosongkan')
                ->body(collect($exception->errors())->flatten()->first() ?? 'Periksa kembali form kegiatan.')
                ->danger()
                ->send();

            throw $exception;
        }

        $fillable = (new ActivitiesPageContent)->getFillable();
        $payload = Arr::only($state, $fillable);

        DB::transaction(function () use ($payload): void {
            $record = ActivitiesPageContent::instance();
            $record->fill($payload);
            $record->save();

            ActivityNormalizedSync::sync($record);
        });

        Notification::make()
            ->title('Kegiatan & jadwal disimpan.')
            ->success()
            ->send();

        PublicPageCache::forgetHome();
    }
}
