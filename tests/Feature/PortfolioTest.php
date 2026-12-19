<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_home_page_shows_the_portfolio(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Yaptıtevik')
            ->assertSee('Prom (Prometheus University)')
            ->assertSee('data-api="server"', false);
    }

    public function test_projects_endpoint_returns_json(): void
    {
        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonPath('source', 'laravel')
            ->assertJsonPath('count', 7)
            ->assertJsonPath('projects.0.id', 'prom');
    }

    public function test_assistant_answers_in_turkish_and_english(): void
    {
        $this->getJson('/api/ask?lang=tr&q='.urlencode('Bu site nerede çalışıyor?'))
            ->assertOk()
            ->assertJsonPath('intent', 'runtime')
            ->assertJsonPath('source', 'laravel');

        $this->getJson('/api/ask?lang=en&q='.urlencode('What is his best project?'))
            ->assertOk()
            ->assertJsonPath('intent', 'prom');
    }

    public function test_assistant_requires_a_question(): void
    {
        $this->getJson('/api/ask')->assertStatus(422);
    }

    public function test_health_endpoint(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('runtime', 'laravel');
    }
}
