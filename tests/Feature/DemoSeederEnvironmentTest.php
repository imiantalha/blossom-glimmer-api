<?php

namespace Tests\\Feature;

use Database\\Seeders\\MarketplaceLifecycleDemoSeeder;
use Database\\Seeders\\StorefrontDemoSeeder;
use Database\\Seeders\\StorefrontScenarioSeeder;
use Illuminate\\Support\\Facades\\DB;
use Tests\\TestCase;

class DemoSeederEnvironmentTest extends TestCase
{
    public function test_demo_fixture_seeders_refuse_non_local_environments_even_when_enabled(): void
    {
        $this->app->instance('env', 'staging');
        config(['storefront.seed_demo_catalog' => true]);

        DB::shouldReceive('transaction')->never();

        (new StorefrontDemoSeeder())->run();
        (new StorefrontScenarioSeeder())->run();
        (new MarketplaceLifecycleDemoSeeder())->run();

        $this->assertSame('staging', app()->environment());
    }
}
