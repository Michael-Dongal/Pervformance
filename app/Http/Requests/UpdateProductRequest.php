<?php

namespace App\Http\Requests;

class UpdateProductRequest extends StoreProductRequest
{
    // Same rules as creating a product; the image is optional (no new image = keep the old one).
}
