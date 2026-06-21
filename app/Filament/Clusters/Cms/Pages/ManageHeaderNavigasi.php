<?php

namespace App\Filament\Clusters\Cms\Pages;

use App\Filament\Clusters\Cms\CmsPage;
use App\Filament\Clusters\Cms\SiteSettingsForm;
use App\Models\SiteSettings;
use App\Support\CmsPublishedDefaults;
use App\Support\PublicPageCache;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class ManageHeaderNavigasi extends CmsPage
{
    protected static ?string $title = 'Header & navigasi';

    protected static ?string $navigationLabel = 'Header & navigasi';

    protected static ?int $navigationSort = 5;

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
        return $schema->components(SiteSettingsForm::components());
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('site-settings-form')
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
                            ->key('site-settings-form-actions'),
                    ]),
            ]);
    }

    public function fillForm(): void
    {
        $record = SiteSettings::instance();
        $data = $record->attributesToArray();
        $data = CmsPublishedDefaults::mergeFormState(
            $data,
            CmsPublishedDefaults::siteSettingsFormDefaults(),
        );
        $data['main_navigation'] = SiteSettings::navigationForForm(
            is_array($data['main_navigation'] ?? null) ? $data['main_navigation'] : [],
        );

        $this->form->fill($data);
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
            CmsPublishedDefaults::assertRequiredStrings($state, CmsPublishedDefaults::siteSettingsRequiredStringFields());
            CmsPublishedDefaults::assertRequiredRepeaters($state, CmsPublishedDefaults::siteSettingsRequiredRepeaters());
            CmsPublishedDefaults::assertNavigationItems(is_array($state['main_navigation'] ?? null) ? $state['main_navigation'] : []);
        } catch (ValidationException $exception) {
            Notification::make()
                ->title('Konten wajib tidak boleh dikosongkan')
                ->body(collect($exception->errors())->flatten()->first() ?? 'Periksa kembali form header & navigasi.')
                ->danger()
                ->send();

            throw $exception;
        }

        $fillable = (new SiteSettings)->getFillable();
        $payload = Arr::only($state, $fillable);
        $payload['main_navigation'] = SiteSettings::sanitizeMainNavigation(
            is_array($payload['main_navigation'] ?? null) ? $payload['main_navigation'] : [],
        );
        $payload['page_headers'] = SiteSettings::sanitizePageHeaders(
            is_array($payload['page_headers'] ?? null) ? $payload['page_headers'] : [],
        );

        $record = SiteSettings::instance();
        $record->fill($payload);
        $record->save();

        SiteSettings::flushCachedInstance();
        PublicPageCache::forgetSiteSettings();

        Notification::make()
            ->title('Header & navigasi disimpan.')
            ->success()
            ->send();
    }
}
