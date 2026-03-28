<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

    public ?string $uploadedImageFilename = null;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    #[On('category-image-uploaded')]
    public function handleImageUploaded(string $filename): void
    {
        $this->uploadedImageFilename = $filename;

        $this->form->fill([
            ...$this->form->getState(),
            'image' => $filename,
        ]);

        Log::info('Category image upload received', ['filename' => $filename]);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($this->uploadedImageFilename) {
            // ✅ Delete old image from disk before replacing
            $oldImage = $this->record->image;

            if ($oldImage) {
                $oldPath = public_path('assets/images/categories/' . basename($oldImage));

                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                    Log::info('Old category image deleted', ['path' => $oldPath]);
                }
            }

            $data['image'] = $this->uploadedImageFilename;
        }

        return $data;
    }
}