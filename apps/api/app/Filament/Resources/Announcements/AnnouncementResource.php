<?php

namespace App\Filament\Resources\Announcements;

use App\Filament\Resources\Announcements\Pages\CreateAnnouncement;
use App\Filament\Resources\Announcements\Pages\EditAnnouncement;
use App\Filament\Resources\Announcements\Pages\ListAnnouncements;
use App\Models\Announcement;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

/**
 * Announcements pinned to the top of every member's feed. Standalone
 * (title + message + optional link) or highlighting an existing post —
 * typically an event — chosen here or via "Make announcement" on Posts.
 */
class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 0;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(120)
                ->helperText('Shown in bold at the top of the feed.'),
            Textarea::make('body')->label('Message')->rows(4)->maxLength(1000),
            Select::make('post_id')
                ->label('Highlight an event or post (optional)')
                ->searchable()
                ->getSearchResultsUsing(fn (string $search): array => self::postOptions($search))
                ->getOptionLabelUsing(fn ($value): ?string => ($p = Post::with('event')->find($value)) ? self::postLabel($p) : null)
                ->helperText('Pins that post\'s card (e.g. an event with its RSVP button) under this announcement. Search by event title or post text.'),
            TextInput::make('link_url')->label('Link')->url()->maxLength(500)
                ->helperText('Optional. Where the button takes people (in-app path like /events or a full https:// URL).'),
            TextInput::make('link_label')->label('Button text')->maxLength(60)->placeholder('Learn more'),
            DateTimePicker::make('starts_at')->label('Show from')->seconds(false)
                ->helperText('Leave blank to show immediately.'),
            DateTimePicker::make('ends_at')->label('Show until')->seconds(false)->after('starts_at')
                ->helperText('Leave blank to keep it pinned until you switch it off.'),
            TextInput::make('sort_order')->label('Priority')->numeric()->default(0)
                ->helperText('Higher shows first when several are live (max 5 shown).'),
            Toggle::make('is_active')->label('Live')->default(true)
                ->helperText('Off hides it from the app without deleting it.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->limit(50)->sortable(),
                TextColumn::make('post_id')->label('Highlights')
                    ->state(fn (Announcement $r): ?string => $r->post ? self::postLabel($r->post) : null)
                    ->placeholder('—')->limit(40),
                TextColumn::make('status')->badge()
                    ->state(fn (Announcement $r): string => match (true) {
                        ! $r->is_active => 'Off',
                        $r->isLive() => 'Live',
                        $r->ends_at?->isPast() ?? false => 'Ended',
                        default => 'Scheduled',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Live' => 'success',
                        'Scheduled' => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('starts_at')->label('From')->dateTime()->placeholder('Now')->sortable(),
                TextColumn::make('ends_at')->label('Until')->dateTime()->placeholder('Until switched off')->sortable(),
                TextColumn::make('sort_order')->label('Priority')->sortable(),
                IconColumn::make('is_active')->boolean()->label('On')->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('On'),
            ])
            ->recordActions([
                Action::make('toggle')
                    ->label(fn (Announcement $r) => $r->is_active ? 'Switch off' : 'Switch on')
                    ->icon(fn (Announcement $r) => $r->is_active ? Heroicon::OutlinedEyeSlash : Heroicon::OutlinedEye)
                    ->action(fn (Announcement $r) => $r->update(['is_active' => ! $r->is_active])),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    /** @return array<int, string> */
    public static function postOptions(string $search): array
    {
        $term = '%'.$search.'%';

        return Post::query()
            ->with('event')
            ->published()
            ->where(fn ($q) => $q->where('body', 'like', $term)
                ->orWhereHas('event', fn ($e) => $e->where('title', 'like', $term)))
            ->orderByRaw("type = 'event' desc")
            ->latest('published_at')
            ->limit(25)
            ->get()
            ->mapWithKeys(fn (Post $p) => [$p->id => self::postLabel($p)])
            ->all();
    }

    public static function postLabel(Post $post): string
    {
        if ($post->type === 'event' && $post->event) {
            return 'Event: '.$post->event->title.($post->event->starts_at ? ' ('.$post->event->starts_at->format('j M Y').')' : '');
        }

        return Str::headline($post->type).': '.Str::limit((string) $post->body, 60);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnnouncements::route('/'),
            'create' => CreateAnnouncement::route('/create'),
            'edit' => EditAnnouncement::route('/{record}/edit'),
        ];
    }
}
