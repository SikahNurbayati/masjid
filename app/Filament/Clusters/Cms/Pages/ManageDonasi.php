<?php

namespace App\Filament\Clusters\Cms\Pages;

use App\Filament\Clusters\Cms\CmsPage;
use App\Filament\Clusters\Cms\DonationPageContentForm;
use App\Models\DonationPageContent;
use App\Support\Rupiah;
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

class ManageDonasi extends CmsPage
{
    protected static ?string $title = 'Donasi';

    protected static ?string $navigationLabel = 'Donasi';

    protected static ?int $navigationSort = 25;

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
        return $schema->components(DonationPageContentForm::components());
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('donation-page-form')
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
                            ->key('donation-page-form-actions'),
                    ]),
            ]);
    }

    public function fillForm(): void
    {
        $record = DonationPageContent::instance();
        $state = $this->mutateFormDataBeforeFill($record->attributesToArray());
        $state = CmsPublishedDefaults::mergeFormState(
            $state,
            CmsPublishedDefaults::donationFormDefaults(),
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
        if (isset($data['categories']) && is_array($data['categories'])) {
            $data['categories'] = collect($data['categories'])
                ->filter(fn ($row): bool => is_array($row))
                ->map(fn (array $row): array => [
                    ...$row,
                    'goal_amount' => max(1, Rupiah::parse((string) ($row['goal_amount'] ?? 1))),
                ])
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
        if (isset($data['categories']) && is_array($data['categories'])) {
            $data['categories'] = collect($data['categories'])
                ->filter(fn ($row): bool => is_array($row))
                ->map(fn (array $row): array => [
                    'key' => (string) ($row['key'] ?? ''),
                    'title' => (string) ($row['title'] ?? ''),
                    'goal_amount' => max(1, Rupiah::parse((string) ($row['goal_amount'] ?? 1))),
                ])
                ->filter(fn (array $row): bool => $row['key'] !== '')
                ->values()
                ->all();
        }

        if (isset($data['payment_methods']) && is_array($data['payment_methods'])) {
            $data['payment_methods'] = collect($data['payment_methods'])
                ->filter(fn ($row): bool => is_array($row))
                ->map(fn (array $row): array => [
                    'key' => strtolower(trim((string) ($row['key'] ?? ''))),
                    'label' => trim((string) ($row['label'] ?? '')),
                    'account' => trim((string) ($row['account'] ?? '')),
                ])
                ->filter(fn (array $row): bool => $row['key'] !== '' && $row['label'] !== '')
                ->values()
                ->all();
        }

        return $data;
    }

    public function save(): void
    {
        try {
            $state = $this->form->getState();
            $state = $this->mutateFormDataBeforeSave($state);
            CmsPublishedDefaults::assertRequiredStrings($state, CmsPublishedDefaults::donationRequiredStringFields());
            CmsPublishedDefaults::assertRequiredRepeaters($state, CmsPublishedDefaults::donationRequiredRepeaters());
        } catch (ValidationException $exception) {
            Notification::make()
                ->title('Konten wajib tidak boleh dikosongkan')
                ->body(collect($exception->errors())->flatten()->first() ?? 'Periksa kembali form donasi.')
                ->danger()
                ->send();

            throw $exception;
        }

        $fillable = (new DonationPageContent)->getFillable();
        $payload = Arr::only($state, $fillable);

        $record = DonationPageContent::instance();
        $record->fill($payload);
        $record->save();

        Notification::make()
            ->title('Halaman donasi disimpan.')
            ->success()
            ->send();

        PublicPageCache::forgetDonationStats();
    }
}
