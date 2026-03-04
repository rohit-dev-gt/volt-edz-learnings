<?php

namespace App\Filament\Concerns;

use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

trait HasSeoFields
{
    public static function seoSection(): Section
    {
        return Section::make('SEO & Meta')
            ->schema([
                TextInput::make('seo_title')
                    ->label('SEO Title')
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('seo_description')
                    ->label('SEO Description')
                    ->rows(3)
                    ->columnSpanFull(),

                TagsInput::make('seo_keywords')
                    ->label('SEO Keywords')
                    ->placeholder('Add keyword and press Enter')
                    ->columnSpanFull(),

                Textarea::make('json_schema')
                    ->label('JSON Schema (Structured Data)')
                    ->rows(5)
                    ->placeholder('{ "@context": "https://schema.org", ... }')
                    ->columnSpanFull(),
            ])
            ->collapsible()
            ->collapsed();
    }
}