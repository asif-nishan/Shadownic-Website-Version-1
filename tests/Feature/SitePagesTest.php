<?php

namespace Tests\Feature;

use Tests\TestCase;

class SitePagesTest extends TestCase
{
    public function test_home_page_loads(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Shadownic Soft');
    }

    public function test_about_page_loads(): void
    {
        $this->get(route('about'))->assertOk();
    }

    public function test_services_index_loads(): void
    {
        $this->get(route('services.index'))->assertOk();
    }

    public function test_single_service_page_loads(): void
    {
        $this->get(route('services.show', 'inventory-pos-software'))->assertOk();
    }

    public function test_solutions_index_loads(): void
    {
        $this->get(route('solutions.index'))->assertOk();
    }

    public function test_portfolio_page_loads(): void
    {
        $this->get(route('portfolio.index'))->assertOk();
    }

    public function test_case_study_pages_load(): void
    {
        $this->get(route('case-study.retail-pos'))->assertOk();
        $this->get(route('case-study.courier-management'))->assertOk();
        $this->get(route('case-study.ecommerce-platform'))->assertOk();
    }

    public function test_blog_pages_load(): void
    {
        $this->get(route('blog.index'))->assertOk();
        $this->get(route('blog.show', 'benefits-of-inventory-management-software'))->assertOk();
    }

    public function test_contact_page_loads_and_accepts_submission(): void
    {
        $this->get(route('contact.index'))->assertOk();

        $this->post(route('contact.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'message' => 'Hello, I would like a demo.',
        ])->assertRedirect(route('contact.index'));
    }
}
