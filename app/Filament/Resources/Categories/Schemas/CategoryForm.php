<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Network')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (Set $set, $state) {
                        if ($state) {
                            $set('slug', Str::slug($state));
                        }
                    }),

                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->disabled()
                    ->dehydrated()
                    ->helperText('Auto-generated'),

                // ✅ Stores filename in DB
                Hidden::make('image'),

                // ✅ Shows current image preview
                Placeholder::make('current_image')
                    ->label('Current Image')
                    ->content(function (Get $get): HtmlString {
                        $image = $get('image');
                        if ($image) {
                            $url = asset('assets/images/categories/' . basename($image));
                            return new HtmlString(
                                "<img src='{$url}' style='height:100px;border-radius:8px;object-fit:cover;margin-top:8px;'>"
                            );
                        }
                        return new HtmlString('<span style="color:#9ca3af;">No image uploaded yet</span>');
                    })
                    ->live(),

                // ✅ AJAX upload — bypasses Livewire temp storage entirely
                Placeholder::make('image_picker')
                    ->label('Upload Image')
                    ->content(new HtmlString('
                        <div>
                            <input
                                type="file"
                                id="category_image_input"
                                accept="image/jpeg,image/png,image/gif,image/webp"
                                style="padding:8px;border:1px solid #e5e7eb;border-radius:8px;width:100%;font-size:14px;"
                            >
                            <p style="margin-top:4px;font-size:12px;color:#6b7280;">
                                JPG, PNG, GIF, WebP — max 10MB
                            </p>
                            <div id="upload_status" style="margin-top:8px;display:none;font-size:13px;"></div>
                            <div id="image_preview_box" style="margin-top:10px;display:none;">
                                <img id="image_preview_img"
                                     style="height:100px;border-radius:8px;object-fit:cover;">
                            </div>
                        </div>

                        <script>
                        document.addEventListener("DOMContentLoaded", function () {
                            const input  = document.getElementById("category_image_input");
                            const status = document.getElementById("upload_status");
                            if (!input) return;

                            input.addEventListener("change", function () {
                                const file = this.files[0];
                                if (!file) return;

                                // Show local preview immediately
                                const reader = new FileReader();
                                reader.onload = function (e) {
                                    document.getElementById("image_preview_img").src = e.target.result;
                                    document.getElementById("image_preview_box").style.display = "block";
                                };
                                reader.readAsDataURL(file);

                                // Upload via AJAX
                                status.style.display = "block";
                                status.innerHTML = "<span style=\"color:#6b7280;\">Uploading...</span>";

                                const formData = new FormData();
                                formData.append("image", file);
                                formData.append("_token", document.querySelector("meta[name=csrf-token]").getAttribute("content"));

                                fetch("/admin/upload-category-image", {
                                    method: "POST",
                                    body: formData,
                                })
                                .then(res => res.json())
                                .then(data => {
                                    if (data.success) {
                                        // ✅ Dispatch event to Livewire
                                        window.dispatchEvent(new CustomEvent("category-image-uploaded", {
                                            detail: { filename: data.filename }
                                        }));
                                        status.innerHTML = "<span style=\"color:#16a34a;\">✅ Uploaded: " + data.filename + "</span>";
                                    } else {
                                        status.innerHTML = "<span style=\"color:#dc2626;\">❌ Upload failed</span>";
                                    }
                                })
                                .catch(() => {
                                    status.innerHTML = "<span style=\"color:#dc2626;\">❌ Upload error. Try again.</span>";
                                });
                            });
                        });
                        </script>
                    ')),
            ]);
    }
}