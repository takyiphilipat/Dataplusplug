<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;

    // ✅ Holds the uploaded filename until form saves
    public ?string $uploadedImageFilename = null;

    // ✅ Listen for AJAX upload event from JS
    #[On('category-image-uploaded')]
    public function handleImageUploaded(string $filename): void
    {
        $this->uploadedImageFilename = $filename;

        $this->form->fill([
            ...$this->form->getState(),
            'image' => $filename,
        ]);

        Log::info('Category image upload received on create', ['filename' => $filename]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if ($this->uploadedImageFilename) {
            $data['image'] = $this->uploadedImageFilename;
        }

        return $data;
    }
}