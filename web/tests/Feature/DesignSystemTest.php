<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use Tests\TestCase;

class DesignSystemTest extends TestCase
{
    public function test_home_page_uses_the_rtl_layout(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false)
            ->assertSee('css/civix.css')
            ->assertSee('صوّرها، ')
            ->assertSee('بلّغ الآن')
            ->assertSee('بلاغ بصورة وحدة')
            ->assertSee('بدون اسم')
            ->assertSee('تتبع البلاغ')
            ->assertSee('دخول الموظفين');
    }

    public function test_ui_page_shows_every_component(): void
    {
        $response = $this->get('/ui')->assertOk();

        foreach (ReportStatus::cases() as $status) {
            $response->assertSee('badge--'.$status->value)->assertSee($status->label());
        }

        $response
            ->assertSee('btn--primary')
            ->assertSee('btn--secondary')
            ->assertSee('btn--danger')
            ->assertSee('class="card', false)
            ->assertSee('class="input', false)
            ->assertSee('class="select', false)
            ->assertSee('logo__mark');
    }
}
