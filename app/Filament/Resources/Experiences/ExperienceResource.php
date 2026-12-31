<?php

namespace App\Filament\Resources\Experiences;

use App\Filament\Resources\Experiences\Pages;
use App\Models\Experience;
use BackedEnum;
use UnitEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class ExperienceResource extends Resource
{
    protected static ?string $model = Experience::class;

    protected static string|BackedEnum|null $navigationIcon =
        'heroicon-o-briefcase';

    protected static string|UnitEnum|null $navigationGroup =
        'Portfolio Management';

    protected static ?string $navigationLabel = 'Experiences';

    protected static ?string $modelLabel = 'Experience';

    protected static ?string $pluralModelLabel = 'Experiences';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Professional Experience')
                    ->description('Manage your employment history.')
                    ->schema([
                        TextInput::make('job_title')
                            ->label('Job Title')
                            ->placeholder('PHP Laravel Developer')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('company_name')
                            ->label('Company Name')
                            ->required()
                            ->maxLength(255),

                        DatePicker::make('start_date')
                            ->label('Start Date')
                            ->required()
                            ->native(false),

                        DatePicker::make('end_date')
                            ->label('End Date')
                            ->native(false)
                            ->visible(fn (Get $get): bool =>
                                ! $get('is_current')
                            )
                            ->required(fn (Get $get): bool =>
                                ! $get('is_current')
                            )
                            ->afterOrEqual('start_date'),

                        Toggle::make('is_current')
                            ->label('Currently Working Here')
                            ->default(false)
                            ->live(),

                    ])
                    ->columns(2),

                Section::make('Responsibilities')
                    ->description('Add your responsibilities individually.')
                    ->schema([
                        Repeater::make('responsibilities')
                            ->label('Job Responsibilities')
                            ->simple(
                                TextInput::make('responsibility')
                                    ->placeholder('Enter responsibility')
                                    ->required()
                            )
                            ->defaultItems(1)
                            ->addActionLabel('Add Responsibility')
                            ->reorderable()
                            ->columnSpanFull(),
                    ]),

                Section::make('Display Settings')
                    ->schema([
                        TextInput::make('sort_order')
                            ->label('Sort Order')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('job_title')
                    ->label('Job Title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('company_name')
                    ->label('Company')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->label('Start Date')
                    ->date('M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_date')
                    ->label('End Date')
                    ->formatStateUsing(fn ($state, $record) =>
                        $record->is_current
                            ? 'Present'
                            : ($state
                                ? \Carbon\Carbon::parse($state)->format('M Y')
                                : '-')
                    ),

                Tables\Columns\IconColumn::make('is_current')
                    ->label('Current')
                    ->boolean(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active'),

                Tables\Filters\TernaryFilter::make('is_current')
                    ->label('Current Employment'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExperiences::route('/'),
            'create' => Pages\CreateExperience::route('/create'),
            'edit' => Pages\EditExperience::route('/{record}/edit'),
        ];
    }
}