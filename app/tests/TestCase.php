<?php

namespace Tests;

use App\Enums\PublishStatus;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('uploads');
        $this->withoutVite();
        app(Settings::class)->flush();
    }

    protected function admin(): User
    {
        return User::factory()->admin()->create();
    }

    protected function editor(): User
    {
        return User::factory()->create();
    }

    protected function makeService(array $attributes = []): Service
    {
        return Service::create(array_merge([
            'title' => 'Fiscalização de obras',
            'excerpt' => 'Fiscalização técnica.',
            'status' => PublishStatus::Published,
        ], $attributes));
    }

    protected function makeProject(array $attributes = []): Project
    {
        return Project::create(array_merge([
            'title' => 'Projecto de teste',
            'excerpt' => 'Resumo do projecto.',
            'location' => 'Luanda',
            'status' => PublishStatus::Published,
        ], $attributes));
    }
}
