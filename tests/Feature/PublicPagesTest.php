<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_public_demo_pages_render(): void
    {
        $pages = [
            '/' => 'public/Home',
            '/kecamatan' => 'public/DistrictDirectory',
            '/kecamatan/DEMO-KEC-SUMBEREJO' => 'public/DistrictShow',
            '/desa/DEMO-DES-MULYOSARI' => 'public/VillageProfile',
            '/kelurahan/DEMO-KEL-KRAJAN' => 'public/VillageProfile',
            '/desa/DEMO-DES-MULYOSARI/layanan' => 'public/ServiceList',
            '/layanan/DEMO-LAY-SKU' => 'public/ServiceStandard',
            '/survei' => 'public/SurveyList',
            '/survei/demo-7f3a9c-mulyosari' => 'public/SurveyForm',
            '/survei/demo-2a8f55-tegalrejo' => 'public/SurveyForm',
            '/tentang' => 'public/About',
            '/faq' => 'public/Faq',
            '/kontak' => 'public/Contact',
            '/privasi' => 'public/Privacy',
        ];

        foreach ($pages as $uri => $component) {
            $this->get($uri)
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page->component($component));
        }
    }

    public function test_survey_page_does_not_receive_a_nik_prop(): void
    {
        $this->get('/survei/demo-7f3a9c-mulyosari')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('public/SurveyForm')
                ->where('token', 'demo-7f3a9c-mulyosari')
                ->missing('nik'));
    }
}
