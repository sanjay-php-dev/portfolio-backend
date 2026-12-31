<?php

namespace App\Filament\Resources\Skills\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SkillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Skill Information')
                    ->description(
                        'Manage your skill category and associated skills.'
                    )
                    ->icon('heroicon-o-code-bracket')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('category')
                            ->label('Category Name')
                            ->placeholder('e.g. Backend Development')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('icon')
                            ->label('Icon Name')
                            ->placeholder('e.g. bi bi-code-slash')
                            ->maxLength(255)
                            ->helperText('Enter the icon class name.'),

                        Textarea::make('skills')
                            ->label('Skills')
                            ->placeholder('e.g. PHP, Laravel, CodeIgniter')
                            ->helperText(
                                'Enter multiple skills separated by commas.'
                            )
                            ->rows(3)
                            ->required()
                            ->columnSpanFull(),

                        Textarea::make('short_description')
                            ->label('Short Description')
                            ->placeholder('Enter a brief category description')
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Publishing')
                    ->description(
                        'Control visibility and display order.'
                    )
                    ->icon('heroicon-o-eye')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('sort_order')
                            ->label('Sort Order')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required()
                            ->helperText('Lower numbers appear first.'),

                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}