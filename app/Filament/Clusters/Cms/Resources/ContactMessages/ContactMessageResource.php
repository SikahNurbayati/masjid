<?php

namespace App\Filament\Clusters\Cms\Resources\ContactMessages;

use App\Filament\Clusters\Cms\CmsCluster;
use App\Filament\Clusters\Cms\Resources\ContactMessages\Pages\ListContactMessages;
use App\Filament\Clusters\Cms\Resources\ContactMessages\Pages\ViewContactMessage;
use App\Filament\Clusters\Cms\Resources\ContactMessages\Schemas\ContactMessageForm;
use App\Filament\Clusters\Cms\Resources\ContactMessages\Tables\ContactMessagesTable;
use App\Filament\Concerns\ChecksCmsAccess;
use App\Models\ContactMessage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ContactMessageResource extends Resource
{
    use ChecksCmsAccess;

    protected static ?string $model = ContactMessage::class;

    protected static ?string $slug = 'pesan-kontak';

    protected static ?string $navigationLabel = 'Pesan kontak';

    protected static ?string $modelLabel = 'Pesan kontak';

    protected static ?string $pluralModelLabel = 'Pesan kontak';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 50;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $cluster = CmsCluster::class;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return ContactMessageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContactMessagesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContactMessages::route('/'),
            'view' => ViewContactMessage::route('/{record}'),
        ];
    }
}
