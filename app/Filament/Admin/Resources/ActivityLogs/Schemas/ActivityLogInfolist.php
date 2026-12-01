<?php

namespace App\Filament\Admin\Resources\ActivityLogs\Schemas;

use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ActivityLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('activity.sections.summary'))
                    ->schema([
                        TextEntry::make('created_at')
                            ->label(__('activity.fields.created_at'))
                            ->dateTime(),
                        TextEntry::make('log_name')
                            ->label(__('activity.fields.log_name'))
                            ->badge(),
                        TextEntry::make('event')
                            ->label(__('activity.fields.event'))
                            ->badge(),
                        TextEntry::make('description')
                            ->label(__('activity.fields.description')),
                        TextEntry::make('causer.name')
                            ->label(__('activity.fields.causer'))
                            ->placeholder('—'),
                        TextEntry::make('subject')
                            ->label(__('activity.fields.subject'))
                            ->state(fn ($record): string => $record->subject_type
                                ? class_basename($record->subject_type).' #'.$record->subject_id
                                : '—'),
                    ])
                    ->columns(2),
                Section::make(__('activity.sections.changes'))
                    ->schema([
                        KeyValueEntry::make('properties.old')
                            ->label(__('activity.fields.old')),
                        KeyValueEntry::make('properties.attributes')
                            ->label(__('activity.fields.new')),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }
}
