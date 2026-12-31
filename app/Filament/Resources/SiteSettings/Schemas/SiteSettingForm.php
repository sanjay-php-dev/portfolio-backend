<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SiteSettingForm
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
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Your full name'),

                        TextInput::make('headline')
                            ->label('Professional Headline')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('PHP & Laravel Developer | React Native Developer'),

                        Textarea::make('short_bio')
                            ->label('Short Bio')
                            ->rows(4)
                            ->maxLength(1000)
                            ->placeholder('A short introduction about yourself.'),

                        FileUpload::make('resume')
                            ->label('Upload Resume / CV')
                            ->disk('public')
                            ->directory('site-settings/resume')
                            ->visibility('public')
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            ])
                            ->maxSize(5120)
                            ->downloadable()
                            ->openable()
                            ->helperText('Formats: PDF, DOC, DOCX. Maximum file size: 5 MB.'),

                        Textarea::make('about')
                            ->label('About')
                            ->rows(8)
                            ->maxLength(5000)
                            ->placeholder('Detailed information about your professional background and experience.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                // =====================================================
                // Branding & Hero
                // =====================================================
                Section::make('Branding & Hero')
                    ->icon('heroicon-o-photo')
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Logo')
                            ->image()
                            ->disk('public')
                            ->directory('site-settings/logo')
                            ->imageEditor()
                            ->imagePreviewHeight('120')
                            ->maxSize(2048)
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                                'image/svg+xml',
                            ]),

                        FileUpload::make('profile_image')
                            ->label('Hero Background Image')
                            ->image()
                            ->disk('public')
                            ->directory('site-settings/hero')
                            ->imageEditor()
                            ->imagePreviewHeight('180')
                            ->maxSize(5120)
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                            ]),
                            // ->columnSpanFull(),
                    ])
                    ->columns(2),


                // =====================================================
                // Contact Information
                // =====================================================
                Section::make('Contact Information')
                    ->icon('heroicon-o-envelope')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('email')
                            ->label('Email Address')
                            ->email()
                            ->maxLength(255)
                            ->placeholder('your@email.com'),

                        TextInput::make('phone')
                            ->label('Phone')
                            ->tel()
                            ->maxLength(50)
                            ->placeholder('+91 98765 43210'),

                        TextInput::make('location')
                            ->label('Location')
                            ->maxLength(255)
                            ->placeholder('Ahmedabad, Gujarat, India'),
                    ])
                    ->columns(3),

                // =====================================================
                // Social Links
                // =====================================================
                Section::make('Social Links')
                    ->icon('heroicon-o-share')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('github_url')
                            ->label('GitHub')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://github.com/username'),

                        TextInput::make('linkedin_url')
                            ->label('LinkedIn')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://www.linkedin.com/in/username'),

                    ])
                    ->columns(2),
            ]);
    }
}
