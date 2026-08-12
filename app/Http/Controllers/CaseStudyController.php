<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CaseStudyController extends Controller
{
    public function retailPos(): View
    {
        return view('case-studies.show', [
            'title' => 'Retail POS & Inventory System',
            'client_industry' => 'Retail Business',
            'challenge' => 'The client operated multiple retail outlets using manual registers and spreadsheets, leading to inconsistent stock counts, slow checkout lines, and no unified view of sales across branches.',
            'solution' => 'Shadownic Soft implemented a centralized POS and inventory platform covering billing, purchasing, stock management, supplier management, and multi-branch reporting.',
            'technology' => ['Laravel', 'Vue.js', 'MySQL', 'REST API'],
            'results' => [
                'Faster billing at checkout counters',
                'Accurate, real-time stock management',
                'Consolidated business reporting across branches',
            ],
        ]);
    }

    public function courierManagement(): View
    {
        return view('case-studies.show', [
            'title' => 'Courier Management System',
            'client_industry' => 'Logistics & Delivery',
            'challenge' => 'Parcel bookings and delivery status updates were tracked manually across phone calls and paper logs, making it difficult for the client to give customers reliable delivery information.',
            'solution' => 'We built a digital courier booking, tracking, and reporting platform that centralizes customer records, parcel status, and delivery performance.',
            'technology' => ['Laravel', 'MySQL', 'REST API'],
            'results' => [
                'Centralized customer management',
                'Real-time parcel tracking',
                'Automated delivery reports',
            ],
        ]);
    }

    public function ecommercePlatform(): View
    {
        return view('case-studies.show', [
            'title' => 'E-Commerce Platform',
            'client_industry' => 'Online Retail',
            'challenge' => 'The client needed to move from in-store-only sales to a reliable online storefront that could handle product listings, orders, and payments without adding operational overhead.',
            'solution' => 'Shadownic Soft developed a mobile-responsive e-commerce platform with product management, shopping cart, online payment, and order management.',
            'technology' => ['Laravel', 'Vue.js', 'MySQL'],
            'results' => [
                'Launched a fully functional online storefront',
                'Streamlined order management workflow',
                'Integrated online payment processing',
            ],
        ]);
    }
}
