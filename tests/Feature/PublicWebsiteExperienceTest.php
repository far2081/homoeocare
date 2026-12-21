<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicWebsiteExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_website_pages_and_exact_footer_credit_render_properly(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Popular Cities')
            ->assertSee('Created by farhana Aamir')
            ->assertSee('farzunmir@gmail.com');

        $this->get('/how-it-works')
            ->assertOk()
            ->assertSee('How HOMEOCARE Pakistan Works')
            ->assertSee('For Patients')
            ->assertSee('For Practitioners')
            ->assertSee('Created by farhana Aamir');

        $this->get('/about')
            ->assertOk()
            ->assertSee('Registered HOMEOCARE Doctors vs. External Clinic Listings')
            ->assertSee('Created by farhana Aamir');

        $this->get('/contact')
            ->assertOk()
            ->assertSee('Frequently Asked Questions')
            ->assertSee('Created by farhana Aamir');

        $this->get('/privacy-policy')
            ->assertOk()
            ->assertSee('Privacy Policy')
            ->assertSee('Private Document Storage')
            ->assertSee('Created by farhana Aamir');

        $this->get('/terms-and-conditions')
            ->assertOk()
            ->assertSee('Terms and Conditions')
            ->assertSee('not a medical authority')
            ->assertSee('External Listing – Not Verified by HOMEOCARE')
            ->assertSee('Created by farhana Aamir');
    }
}
