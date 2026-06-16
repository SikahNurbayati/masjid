<?php

namespace App\Filament\Clusters\Cms\Pages;

use App\Filament\Clusters\Cms\CmsPage;
use App\Filament\Clusters\Cms\ProfilePageContentForm;
use App\Models\ProfilePageContent;
use App\Support\CmsPublishedDefaults;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;

class ManageProfilSejarah extends CmsPage
{
    protected static ?string $title = 'Profil & sejarah masjid';

    protected static ?string $navigationLabel = 'Profil & sejarah';

    protected static ?int $navigationSort = 20;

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
        return $schema->components(ProfilePageContentForm::components());
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('profile-page-form')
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
                            ->key('profile-page-form-actions'),
                    ]),
            ]);
    }

    public function fillForm(): void
    {
        $record = ProfilePageContent::instance();
        $state = $this->mutateFormDataBeforeFill($record->attributesToArray());
        $state = CmsPublishedDefaults::mergeFormState(
            $state,
            CmsPublishedDefaults::profileFormDefaults(),
        );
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
        if (isset($data['missions']) && is_array($data['missions'])) {
            $data['missions'] = self::normalizeMissionsForForm($data['missions']);
        }

        return $data;
    }

    /**
     * @param  array<int, mixed>  $missions
     * @return list<string>
     */
    public static function normalizeMissionsForForm(array $missions): array
    {
        return collect($missions)
            ->map(function (mixed $item): ?string {
                if (is_string($item)) {
                    $text = trim($item);

                    return $text !== '' && $text !== '[object Object]' ? $text : null;
                }

                if (! is_array($item)) {
                    return null;
                }

                $line = $item['line'] ?? null;
                if (is_string($line)) {
                    $text = trim($line);

                    return $text !== '' && $text !== '[object Object]' ? $text : null;
                }

                return null;
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['missions']) && is_array($data['missions'])) {
            $data['missions'] = self::normalizeMissionsForForm($data['missions']);
        }

        return $data;
    }

    public function save(): void
    {
        try {
            $state = $this->form->getState();
            $state = $this->mutateFormDataBeforeSave($state);
            CmsPublishedDefaults::assertRequiredStrings($state, CmsPublishedDefaults::profileRequiredStringFields());
            CmsPublishedDefaults::assertRequiredRepeaters($state, CmsPublishedDefaults::profileRequiredRepeaters());
        } catch (ValidationException $exception) {
            Notification::make()
                ->title('Konten wajib tidak boleh dikosongkan')
                ->body(collect($exception->errors())->flatten()->first() ?? 'Periksa kembali form profil.')
                ->danger()
                ->send();

            throw $exception;
        }

        $fillable = (new ProfilePageContent)->getFillable();
        $payload = Arr::only($state, $fillable);

        $record = ProfilePageContent::instance();
        $record->fill($payload);
        $record->save();

        Notification::make()
            ->title('Profil & sejarah disimpan.')
            ->success()
            ->send();
    }
}
