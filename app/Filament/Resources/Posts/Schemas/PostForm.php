<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Grid;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Meta Information
                Select::make('category_id')
                    ->relationship('category', 'name_en') // Use name_en for the admin selection
                    ->required()
                    ->preload()
                    ->searchable(),

                Select::make('tags')
                    // Dynamic label: shows Arabic name if admin is using the panel in Arabic
                    ->relationship('tags', app()->getLocale() === 'ar' ? 'name_ar' : 'name_en')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->createOptionForm([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('name_en')
                                    ->label('Tag Name (EN)')
                                    ->required()
                                    ->live(debounce: 500)
                                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                                TextInput::make('name_fr')
                                    ->label('Tag Name (FR)')
                                    ->required(),

                                TextInput::make('name_ar')
                                    ->label('Tag Name (AR)')
                                    ->required()
                                // ->rtl(), // Essential for Arabic typing
                            ]),

                        TextInput::make('slug')
                            ->required()
                            ->unique('tags', 'slug')
                            ->disabled()
                            ->dehydrated(), // Ensures the slug is still sent to the DB
                    ]),

                FileUpload::make('thumbnail')
                    ->image()
                    ->disk('public')
                    ->directory('posts/thumbnails')
                    ->columnSpanFull(),

                // Bilingual Content Tabs
                Tabs::make('Content Translations')
                    ->tabs([
                        Tab::make('English Content')
                            ->icon('heroicon-m-language')
                            ->schema([
                                TextInput::make('title_en')
                                    ->required()
                                    ->live(debounce: 500)
                                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                                // Using Tiptap or RichEditor for the JSON content
                                RichEditor::make('content_en')
                                    ->required()
                                    ->extraInputAttributes([
                                        'style' => 'height: 400px; overflow-y : auto; resize:vertical',
                                        'class' => 'prose dark:prose-invert max-w-none'
                                    ])
                                    ->columnSpanFull(),
                            ]),
                    ])->columnSpanFull(),

                // Administrative Fields
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),

                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ])->default('draft'),

                DateTimePicker::make('published_at')->required(),
            ]);
    }

}
