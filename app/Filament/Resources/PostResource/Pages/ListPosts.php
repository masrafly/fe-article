<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListPosts extends ListRecords
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label($this->getCreateButtonLabel())
                ->visible(fn() => $this->activeTab == 'all' || $this->activeTab === null)
                ->mutateFormDataUsing(function (array $data): array {
                    return $this->mutateCreateFormData($data);
                }),
        ];
    }

    protected function getCreateButtonLabel(): string
    {
        return match($this->activeTab ?? 'all') {
            default => 'New Post'
        };
    }

    protected function mutateCreateFormData(array $data): array
    {
        return match($this->activeTab ?? 'all') {
            default => $data,
        };
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Posts')
                ->badge(static::$resource::getModel()::count()),

            'published' => Tab::make('Published')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'published'))
                ->badge(static::$resource::getModel()::where('status', 'published')->count()),
            'drafts' => Tab::make('Drafts')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'draft'))
                ->badge(static::$resource::getModel()::where('status', 'draft')->count()),

            'trashed' => Tab::make('Trashed')
                ->modifyQueryUsing(fn(Builder $query) => $query->onlyTrashed())
                ->badge(static::$resource::getModel()::onlyTrashed()->count()),
        ];
    }
}
