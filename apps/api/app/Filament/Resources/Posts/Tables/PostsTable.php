<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Models\Announcement;
use App\Models\Post;
use App\Support\Moderation;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ulid')->label('ULID')->searchable()->limit(12)->copyable(),
                TextColumn::make('type')->badge()->sortable(),
                TextColumn::make('profile.handle')->label('Author')->searchable()->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('likes_count')->label('Likes')->sortable(),
                TextColumn::make('comments_count')->label('Comments')->sortable(),
                IconColumn::make('sensitive')->boolean()->sortable(),
                TextColumn::make('created_at')->dateTime()->label('Created')->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')->options(fn () => Post::query()
                    ->distinct()->orderBy('type')->pluck('type', 'type')->all()),
                SelectFilter::make('status')->options([
                    Post::STATUS_DRAFT => 'Draft',
                    Post::STATUS_SCHEDULED => 'Scheduled',
                    Post::STATUS_PUBLISHED => 'Published',
                ]),
                TernaryFilter::make('sensitive'),
            ])
            ->recordActions([
                Action::make('view_payload')
                    ->label('Payload')
                    ->icon(Heroicon::OutlinedEye)
                    ->modalHeading('Post content')
                    ->modalSubmitAction(false)
                    ->fillForm(fn (Post $record) => [
                        'body' => $record->body,
                        'payload' => json_encode($record->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
                    ])
                    ->schema([
                        Textarea::make('body')->disabled()->rows(3),
                        Textarea::make('payload')->disabled()->rows(12),
                    ]),

                Action::make('toggle_sensitive')
                    ->label(fn (Post $record) => $record->sensitive ? 'Unmark sensitive' : 'Mark sensitive')
                    ->icon(Heroicon::OutlinedExclamationTriangle)
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function (Post $record): void {
                        $record->forceFill(['sensitive' => ! $record->sensitive])->save();

                        Moderation::log('post.toggle_sensitive', $record, ['sensitive' => $record->sensitive]);

                        Notification::make()->title('Sensitivity updated')->success()->send();
                    }),

                // Promote a post (typically an event) to a feed-pinned announcement.
                Action::make('make_announcement')
                    ->label('Make announcement')
                    ->icon(Heroicon::OutlinedMegaphone)
                    ->color('primary')
                    ->visible(fn (Post $record) => $record->isPublished())
                    ->modalHeading('Pin to the top of everyone\'s feed')
                    ->fillForm(function (Post $record): array {
                        $record->loadMissing('event');
                        $event = $record->type === 'event' ? $record->event : null;

                        return [
                            'title' => $event?->title ?? Str::limit((string) $record->body, 100, ''),
                            'body' => null,
                            'ends_at' => $event ? ($event->ends_at ?? $event->starts_at) : null,
                        ];
                    })
                    ->schema([
                        TextInput::make('title')->required()->maxLength(120),
                        Textarea::make('body')->label('Message (optional)')->rows(3)->maxLength(1000),
                        DateTimePicker::make('ends_at')->label('Show until')->seconds(false)
                            ->helperText('Events default to when the event ends. Blank = until switched off.'),
                    ])
                    ->action(function (Post $record, array $data): void {
                        Announcement::create([
                            'title' => $data['title'],
                            'body' => $data['body'] ?? null,
                            'post_id' => $record->id,
                            'ends_at' => $data['ends_at'] ?? null,
                            'is_active' => true,
                            'created_by' => auth()->id(),
                        ]);

                        Moderation::log('post.make_announcement', $record);

                        Notification::make()->title('Pinned as an announcement')
                            ->body('Manage it under Content → Announcements.')->success()->send();
                    }),

                DeleteAction::make()
                    ->after(fn (Post $record) => Moderation::log('post.delete', $record)),
            ]);
    }
}
