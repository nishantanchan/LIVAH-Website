<?php
declare(strict_types=1);

namespace App\Support;

/** Fixed marketing copy shared by several pages. */
final class Content
{
    public const SERVICES = [
        ['BOQ & Estimating', 'Detailed bills of quantities and budgets prepared from your drawings and brand standards.'],
        ['Custom OEM / ODM Manufacturing', 'Products made to your specification by vetted manufacturers, or adapted from proven designs.'],
        ['Mock-Up Room Creation', 'Full-scale sample rooms so owners and operators can approve every detail before roll-out.'],
        ['Value Engineering', 'Alternatives that protect the look and the guest experience while respecting the budget.'],
        ['Global Freight & Customs', 'Consolidated shipping, documentation and customs clearance handled end to end.'],
        ['Warehousing & JIT Delivery', 'Secure storage and phased, just-in-time delivery to match your site programme.'],
        ['Turnkey Installation', 'White-glove placement and installation by teams who understand hospitality finishes.'],
        ['Snagging, Handover & Warranty', 'Punch lists closed, handover documented and after-sales support that continues after opening.'],
    ];

    public const STEPS = [
        ['Understand', 'We study your brief, brand standards, budget and opening date.'],
        ['Source', 'We find, sample and customise the right products from trusted makers.'],
        ['Coordinate', 'We manage production, quality checks, freight and documentation.'],
        ['Deliver', 'We deliver, install and hand over — ready for your first guest.'],
    ];

    public const SECTORS = [
        ['Hotels & Resorts', 'Guest rooms, suites, lobbies, pools and back-of-house, delivered to brand standard.'],
        ['Restaurants & F&B', 'Tableware, bar equipment and furniture for dining rooms, bars and banqueting.'],
        ['Hospitality Spaces', 'Serviced apartments, clubs, spas and corporate hospitality environments.'],
    ];
}
