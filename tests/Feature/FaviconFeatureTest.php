<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaviconFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_renders_circular_favicon_links(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<link rel="icon" type="image/png" sizes="32x32" href="'.asset('images/favicon-32x32.png').'">', false);
        $response->assertSee('<link rel="icon" type="image/png" sizes="256x256" href="'.asset('images/favicon.png').'">', false);
        $response->assertSee('<link rel="apple-touch-icon" sizes="180x180" href="'.asset('images/apple-touch-icon.png').'">', false);
        $response->assertSee('<link rel="shortcut icon" href="'.asset('favicon.ico').'">', false);
    }

    public function test_admin_login_renders_circular_favicon_links(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertSee('<link rel="icon" type="image/png" sizes="32x32" href="'.asset('images/favicon-32x32.png').'">', false);
        $response->assertSee('<link rel="icon" type="image/png" sizes="256x256" href="'.asset('images/favicon.png').'">', false);
        $response->assertSee('<link rel="apple-touch-icon" sizes="180x180" href="'.asset('images/apple-touch-icon.png').'">', false);
        $response->assertSee('<link rel="shortcut icon" href="'.asset('favicon.ico').'">', false);
    }

    public function test_authenticated_admin_dashboard_renders_circular_favicon_links(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertOk();
        $response->assertSee('<link rel="icon" type="image/png" sizes="32x32" href="'.asset('images/favicon-32x32.png').'">', false);
        $response->assertSee('<link rel="icon" type="image/png" sizes="256x256" href="'.asset('images/favicon.png').'">', false);
        $response->assertSee('<link rel="apple-touch-icon" sizes="180x180" href="'.asset('images/apple-touch-icon.png').'">', false);
        $response->assertSee('<link rel="shortcut icon" href="'.asset('favicon.ico').'">', false);
    }

    public function test_circular_favicon_assets_exist_and_preserve_transparent_circular_mask(): void
    {
        $icoPath = public_path('favicon.ico');

        $this->assertFileExists($icoPath);
        $icoBytes = file_get_contents($icoPath);
        $this->assertNotFalse($icoBytes);
        $this->assertGreaterThan(0, strlen($icoBytes));
        $this->assertSame("\x00\x00\x01\x00", substr($icoBytes, 0, 4));

        $expectedPngs = [
            public_path('images/favicon-32x32.png') => 32,
            public_path('images/apple-touch-icon.png') => 180,
            public_path('images/favicon.png') => 256,
        ];

        foreach ($expectedPngs as $path => $expectedDimension) {
            $this->assertFileExists($path);
            $image = imagecreatefrompng($path);
            $this->assertNotFalse($image);
            $this->assertSame($expectedDimension, imagesx($image));
            $this->assertSame($expectedDimension, imagesy($image));

            $corners = [
                [0, 0],
                [$expectedDimension - 1, 0],
                [0, $expectedDimension - 1],
                [$expectedDimension - 1, $expectedDimension - 1],
            ];

            foreach ($corners as [$x, $y]) {
                $cornerPixel = imagecolorsforindex($image, imagecolorat($image, $x, $y));
                $this->assertSame(127, $cornerPixel['alpha']);
            }

            $centerPixel = imagecolorsforindex($image, imagecolorat($image, intdiv($expectedDimension, 2), intdiv($expectedDimension, 2)));
            $this->assertSame(0, $centerPixel['alpha']);

            imagedestroy($image);
        }
    }
}
