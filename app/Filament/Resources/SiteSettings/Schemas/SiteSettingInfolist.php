<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SiteSettingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // =====================================================
                // Personal Information
                // =====================================================
                Section::make('Personal Information')
                    ->icon('heroicon-o-user')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Name')
                            ->placeholder('-'),

                        TextEntry::make('headline')
                            ->label('Professional Headline')
                            ->placeholder('-'),

                        TextEntry::make('short_bio')
                            ->label('Short Bio')
                            ->placeholder('-'),

                        ImageEntry::make('resume')
                            ->label('Resume / CV')
                            ->disk('public')
                            ->height(100)
                            ->placeholder('-'),

                        TextEntry::make('about')
                            ->label('About')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                

                // =====================================================
                // Contact Information
                // =====================================================
                Section::make('Contact Information')
                    ->icon('heroicon-o-envelope')
                    ->schema([
                        TextEntry::make('email')
                            ->label('Email Address')
                            ->placeholder('-'),

                        TextEntry::make('phone')
                            ->label('Phone')
                            ->placeholder('-'),

                        TextEntry::make('location')
                            ->label('Location')
                            ->placeholder('-'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                // =====================================================
                // Social Links
                // =====================================================
                Section::make('Social Links')
                    ->icon('heroicon-o-share')
                    ->schema([
                        TextEntry::make('github_url')
                            ->label('GitHub')
                            ->placeholder('-')
                            ->url(fn ($record) => $record->github_url, shouldOpenInNewTab: true),

                        TextEntry::make('linkedin_url')
                            ->label('LinkedIn')
                            ->placeholder('-')
                            ->url(fn ($record) => $record->linkedin_url, shouldOpenInNewTab: true),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // =====================================================
                // Branding & Hero
                // =====================================================
                Section::make('Branding & Hero')
                    ->icon('heroicon-o-photo')
                    ->schema([
                        ImageEntry::make('logo')
                            ->label('Logo')
                            ->disk('public')
                            ->height(100)
                            ->placeholder('-'),

                        ImageEntry::make('profile_image')
                            ->label('Hero Background Image')
                            ->disk('public')
                            ->height(180)
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                // =====================================================
                // Timestamps
                // =====================================================
                Section::make('System Information')
                    ->icon('heroicon-o-clock')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime()
                            ->placeholder('-'),

                        TextEntry::make('updated_at')
                            ->label('Last Updated')
                            ->dateTime()
                            ->placeholder('-'),
                    ])
                    ->columns(2),
            ]);
    }
}