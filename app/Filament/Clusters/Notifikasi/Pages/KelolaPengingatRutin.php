<?php

namespace App\Filament\Clusters\Notifikasi\Pages;

use App\Filament\Clusters\Notifikasi\NotifikasiPage;
use App\Filament\Clusters\Notifikasi\RoutineReminderForm;
use App\Models\ActivitiesPageContent;
use App\Support\RoutineProgramSchedule;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;

class KelolaPengingatRutin extends NotifikasiPage
{
    protected static ?string $title = 'Pengingat kegiatan H-1';

    protected static ?string $navigationLabel = 'Pengingat H-1';

    protected static ?int $navigationSort = 15;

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
        return $schema->components(RoutineReminderForm::components());
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('routine-reminder-form')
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
                            ->key('routine-reminder-form-actions'),
                    ]),
            ]);
    }

    public function fillForm(): void
    {
        $programs = ActivitiesPageContent::instance()->rawRoutinePrograms();

        $reminders = collect($programs)
            ->filter(fn ($p): bool => is_array($p))
            ->map(function (array $p): array {
                $hydrated = RoutineProgramSchedule::hydrateFormRow($p);

                return [
                    'push_reminder_enabled' => (bool) ($p['push_reminder_enabled'] ?? false),
                    'id' => (string) ($p['id'] ?? ''),
                    'title' => (string) ($p['title'] ?? ''),
                    'day_of_week' => $p['day_of_week'] ?? null,
                    'schedule_start' => $hydrated['schedule_start'] ?? null,
                    'schedule_end' => $hydrated['schedule_end'] ?? null,
                    'speaker' => (string) ($p['speaker'] ?? ''),
                ];
            })
            ->values()
            ->all();

        $this->form->fill(['reminders' => $reminders]);
    }

    public function reloadForm(): void
    {
        $this->fillForm();

        Notification::make()
            ->title('Daftar pengingat dimuat ulang.')
            ->info()
            ->send();
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $rows = is_array($state['reminders'] ?? null) ? $state['reminders'] : [];

        ActivitiesPageContent::instance()->mergeRoutinePushReminders($rows);

        Notification::make()
            ->title('Pengingat kegiatan H-1 disimpan.')
            ->body('Hanya kegiatan dengan toggle aktif yang akan menerima notifikasi otomatis.')
            ->success()
            ->send();

        $this->fillForm();
    }
}
