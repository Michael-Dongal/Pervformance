<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

/**
 * Image handling shared by Product and ProductVariant.
 *
 * Two kinds of values can be stored in the "image" column:
 *  - a plain file name ("STARLIGHT.jpg")  -> an old image that lives in public/images (never deleted by code)
 *  - a path with a folder ("products/x.jpg") -> an image uploaded from the admin panel,
 *    stored on the "uploads" disk (public/uploads)
 */
trait HasImage
{
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->image) {
                return null;
            }

            return str_contains($this->image, '/')
                ? asset('uploads/'.$this->image)
                : asset('images/'.$this->image);
        });
    }

    /** Delete an uploaded image file. Files in public/images are left alone. */
    public static function forgetUploaded(?string $path): void
    {
        if ($path && str_contains($path, '/')) {
            Storage::disk('uploads')->delete($path);
        }
    }
}
