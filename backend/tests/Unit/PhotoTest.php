<?php

namespace Tests\Unit;

use App\Models\Photo;
use Tests\TestCase;

class PhotoTest extends TestCase
{
    public function test_demo_photo_url_points_to_public_folder(): void
    {
        $photo = new Photo(['image_path' => 'images/gallery/photo-01.svg']);

        $this->assertSame(asset('images/gallery/photo-01.svg'), $photo->url);
    }

    public function test_uploaded_photo_url_points_to_storage(): void
    {
        $photo = new Photo(['image_path' => 'photos/abc.jpg']);

        $this->assertStringEndsWith('/storage/photos/abc.jpg', $photo->url);
    }

    public function test_category_name_is_human_readable(): void
    {
        $photo = new Photo(['category' => 'gym']);

        $this->assertSame('Залы', $photo->category_name);
    }
}
