<?php
declare(strict_types=1);

namespace App\Support;

use App\Models\Setting;

/**
 * Every editable text and photo on the public website, grouped by admin tab.
 * Values are stored in the settings table; an empty value falls back to the default below.
 *
 * Field: key => [label, type, default, hint (opt)]
 * Types: text, textarea, lines (one item per line), pairs ("Title | text" per line), image.
 * In titles and short texts, *words between stars* are shown in gold italics.
 */
final class SiteContent
{
    public const PAGES = [
        'home' => ['Homepage', [
            '_hero'                  => ['Top of the page (hero)', 'heading'],
            'hero_eyebrow'           => ['Small line above the headline', 'text', 'FF&E · OS&E · Bespoke hospitality products'],
            'hero_title'             => ['Headline', 'text', 'Hospitality products, thoughtfully sourced', 'The last word is shown in gold italics.'],
            'hero_subtitle'          => ['Text under the headline', 'textarea', 'From guest rooms to banquet halls, LIVAH sources, customises and delivers the operating supplies and equipment that bring hotels, resorts and restaurants to life.'],
            'hero_button_1'          => ['First button', 'text', 'Explore collections'],
            'hero_button_2'          => ['Second button', 'text', 'Customise a product'],
            'hero_image'             => ['Slideshow photo 1', 'image', '', 'Wide landscape photos, at least 1920 px wide. They change every 10 seconds; empty slots are skipped.'],
            'hero_image_2'           => ['Slideshow photo 2', 'image', ''],
            'hero_image_3'           => ['Slideshow photo 3', 'image', ''],
            'hero_image_4'           => ['Slideshow photo 4', 'image', ''],
            'home_marquee'           => ['Scrolling words band', 'pairs', "Guest rooms | guest-room-products\nBanqueting | banqueting-and-meeting-rooms\nFood & beverage | food-and-beverage\nSpa & wellness | spa-and-fitness\nPool & outdoor | pool-amenities\nBespoke FF&E | customize\nSignage | signage\nEco-friendly | eco-friendly-products", 'One per line: word | where it opens. After the | put a collection’s web address name (e.g. guest-room-products, see Categories) or "customize" for the Bespoke page. Without it, the word opens a product search.'],

            '_intro'                 => ['Welcome section', 'heading'],
            'home_intro_eyebrow'     => ['Small heading', 'text', 'Welcome to LIVAH'],
            'home_intro_text'        => ['Statement', 'textarea', 'We bring sourcing, craftsmanship and project delivery together, so every space your guests touch feels *considered*.'],
            'home_intro_link'        => ['Link text', 'text', 'Discover our story'],
            'home_stats'             => ['Numbers', 'pairs', "11 | Product collections\n8 | Project services\n100% | Customisable", 'One per line: number | label. Example: 100% | Customisable'],

            '_collections'           => ['Collections section', 'heading'],
            'home_collections_eyebrow' => ['Small heading', 'text', 'Our collections'],
            'home_collections_title' => ['Title', 'text', 'Everything a property *needs*'],
            'home_collections_text'  => ['Text', 'textarea', 'Browse by area of your hotel, resort or restaurant. Every product can be adapted to your brand.'],

            '_featured'              => ['Featured products section', 'heading'],
            'home_featured_eyebrow'  => ['Small heading', 'text', 'Featured'],
            'home_featured_title'    => ['Title', 'text', 'Selected *pieces*', 'Choose which products appear here with "Featured" on each product.'],

            '_bespoke'               => ['Bespoke section', 'heading'],
            'home_bespoke_eyebrow'   => ['Small heading', 'text', 'Bespoke'],
            'home_bespoke_title'     => ['Title', 'text', 'Can’t find it? *We’ll make it.*'],
            'home_bespoke_text'      => ['Text', 'textarea', 'Every property has its own character. Share a sketch, a reference photo or simply an idea. We develop custom finishes, sizes, materials and branding with our manufacturing partners, and present samples before production.'],
            'home_bespoke_list'      => ['Tick list', 'lines', "Custom colours, materials and finishes\nLogo engraving, embossing and printing\nSamples and mock-ups before you commit", 'One item per line.'],
            'home_bespoke_button'    => ['Button', 'text', 'Start a custom request'],
            'home_bespoke_image_1'   => ['Large photo', 'image', '', 'Empty: collection photos are used.'],
            'home_bespoke_image_2'   => ['Small photo', 'image', ''],

            '_sections'              => ['Other section headings', 'heading'],
            'home_services_eyebrow'  => ['Services: small heading', 'text', 'What we do'],
            'home_services_title'    => ['Services: title', 'text', 'More than *procurement*'],
            'home_services_text'     => ['Services: text', 'textarea', 'End-to-end project support that keeps your opening on time and on budget.'],
            'home_steps_eyebrow'     => ['Process: small heading', 'text', 'How we work'],
            'home_steps_title'       => ['Process: title', 'text', 'From brief to *first guest*'],
            'home_sectors_eyebrow'   => ['Sectors: small heading', 'text', 'Who we serve'],
            'home_sectors_title'     => ['Sectors: title', 'text', 'Made for *hospitality*'],

            '_cta'                   => ['Closing banner', 'heading'],
            'home_cta_title'         => ['Title', 'text', 'Planning a new opening or refurbishment?'],
            'home_cta_text'          => ['Text', 'textarea', 'Tell us about your project and we’ll prepare a tailored proposal.'],
            'home_cta_button_1'      => ['First button', 'text', 'Start a conversation'],
            'home_cta_button_2'      => ['Second button', 'text', 'Browse collections'],
            'cta_image'              => ['Banner background photo (also on the About page)', 'image', '', 'Empty: the first slideshow photo is used.'],
        ]],

        'about' => ['About page', [
            'about_eyebrow'          => ['Small heading', 'text', 'About LIVAH'],
            'about_title'            => ['Page title', 'text', 'Everything your hospitality project needs'],
            'about_intro'            => ['Introduction', 'textarea', 'LIVAH Hospitality Solutions LLP delivers comprehensive FF&E and OS&E solutions for hotels, resorts, restaurants and hospitality spaces.'],
            '_story'                 => ['Our story', 'heading'],
            'about_story_title'      => ['Title', 'text', 'One partner, from concept to *completion*'],
            'about_story_text'       => ['Text', 'textarea', "From sourcing and procurement to logistics, installation and project handover, we bring products and services together under one coordinated approach — so owners, operators and designers deal with a single, accountable team.\n\nWe work with a trusted network of manufacturers to supply both ready ranges and fully bespoke pieces, matched to your brand standards, budget and opening date.", 'Leave an empty line between paragraphs.'],
            'about_highlights'       => ['Highlights', 'pairs', "FF&E | Furniture, fixtures & equipment\nOS&E | Operating supplies & equipment", 'One per line: short title | description.'],
            'about_image_1'          => ['Large photo', 'image', '', 'Empty: collection photos are used.'],
            'about_image_2'          => ['Small photo', 'image', ''],
            '_about_sections'        => ['Section headings', 'heading'],
            'about_sectors_eyebrow'  => ['Sectors: small heading', 'text', 'Who we serve'],
            'about_sectors_title'    => ['Sectors: title', 'text', 'Our *sectors*'],
            'about_services_eyebrow' => ['Services: small heading', 'text', 'What we do'],
            'about_services_title'   => ['Services: title', 'text', 'Our *services*'],
            'about_steps_eyebrow'    => ['Process: small heading', 'text', 'Our approach'],
            'about_steps_title'      => ['Process: title', 'text', 'How we *work*'],
            '_about_cta'             => ['Closing banner', 'heading'],
            'about_cta_title'        => ['Title', 'text', 'Let’s talk about your project'],
            'about_cta_text'         => ['Text', 'textarea', 'Share your brief and we’ll come back with ideas, samples and a proposal.'],
            'about_cta_button'       => ['Button', 'text', 'Contact us'],
        ]],

        'services' => ['Services, process & sectors', [
            'services_list'          => ['Services (homepage and About)', 'pairs', "BOQ & Estimating | Detailed bills of quantities and budgets prepared from your drawings and brand standards.\nCustom OEM / ODM Manufacturing | Products made to your specification by vetted manufacturers, or adapted from proven designs.\nMock-Up Room Creation | Full-scale sample rooms so owners and operators can approve every detail before roll-out.\nValue Engineering | Alternatives that protect the look and the guest experience while respecting the budget.\nGlobal Freight & Customs | Consolidated shipping, documentation and customs clearance handled end to end.\nWarehousing & JIT Delivery | Secure storage and phased, just-in-time delivery to match your site programme.\nTurnkey Installation | White-glove placement and installation by teams who understand hospitality finishes.\nSnagging, Handover & Warranty | Punch lists closed, handover documented and after-sales support that continues after opening.", 'One service per line: name | description.'],
            'steps_list'             => ['Process steps', 'pairs', "Understand | We study your brief, brand standards, budget and opening date.\nSource | We find, sample and customise the right products from trusted makers.\nCoordinate | We manage production, quality checks, freight and documentation.\nDeliver | We deliver, install and hand over — ready for your first guest.", 'One step per line: name | description. Four steps look best.'],
            'sectors_list'           => ['Sectors', 'pairs', "Hotels & Resorts | Guest rooms, suites, lobbies, pools and back-of-house, delivered to brand standard.\nRestaurants & F&B | Tableware, bar equipment and furniture for dining rooms, bars and banqueting.\nHospitality Spaces | Serviced apartments, clubs, spas and corporate hospitality environments.", 'One sector per line: name | description.'],
        ]],

        'contact' => ['Contact page', [
            'contact_eyebrow'        => ['Small heading', 'text', 'Contact'],
            'contact_title'          => ['Page title', 'text', 'Start a conversation'],
            'contact_intro'          => ['Introduction', 'textarea', 'Tell us about your property and project. We’ll get back to you within one business day.'],
            'contact_custom_title'   => ['Custom box: heading', 'text', 'Need something custom?'],
            'contact_custom_link'    => ['Custom box: link text', 'text', 'Use our customisation form'],
            'contact_message_label'  => ['Message field label', 'text', 'How can we help?'],
            'contact_button'         => ['Send button', 'text', 'Send message'],
        ]],

        'bespoke' => ['Bespoke page', [
            'bespoke_eyebrow'        => ['Small heading', 'text', 'Bespoke'],
            'bespoke_title'          => ['Page title', 'text', 'Customise your product'],
            'bespoke_intro'          => ['Introduction', 'textarea', 'Tell us what you need — sizes, finishes, branding and quantities — and our team will design and source it for your property.'],
            'bespoke_list_title'     => ['List heading', 'text', 'What we can customise'],
            'bespoke_list'           => ['Tick list', 'lines', "Dimensions, shapes and capacities\nMaterials, colours and finishes\nLogos — engraved, embossed or printed\nPackaging and in-room presentation\nEntirely new products from your sketch", 'One item per line.'],
            'bespoke_note'           => ['Note under the list', 'textarea', 'Have drawings or reference images? Mention it in your message and we’ll reply with an email address to send them to.'],
            'bespoke_message_label'  => ['Message field label', 'text', 'Describe what you need (sizes, finishes, branding, quantities, timeline)'],
            'bespoke_button'         => ['Send button', 'text', 'Send customisation request'],
        ]],

        'collections' => ['Collections & thank-you', [
            'collections_eyebrow'    => ['Collections: small heading', 'text', 'Our collections'],
            'collections_title'      => ['Collections: page title', 'text', 'Collections'],
            'collections_intro'      => ['Collections: introduction', 'textarea', 'Explore our range by area of your property. Select a collection to see its product types.'],
            'thanks_title'           => ['Thank-you page: title', 'text', 'Thank you'],
            'thanks_text'            => ['Thank-you page: text', 'textarea', 'Your enquiry has been sent to the LIVAH team. We will reply to your email shortly — usually within one business day.'],
        ]],

        'footer' => ['Footer, contact button & SEO', [
            '_footer'                => ['Footer', 'heading'],
            'footer_lead'            => ['Footer text', 'textarea', 'Sourcing, customising and delivering *FF&E* and *OS&E* for hotels, resorts and restaurants.'],
            'footer_button'          => ['Footer button', 'text', 'Start a project'],
            'footer_tagline'         => ['Bottom line', 'text', 'FF&E · OS&E · Bespoke'],
            '_fab'                   => ['Floating contact button (bottom-right on every page)', 'heading'],
            'fab_title'              => ['Welcome card: title', 'text', 'Welcome to *LIVAH*'],
            'fab_text'               => ['Welcome card: text', 'textarea', 'Planning a new property or refurbishment? Tell us what you need and our team will reply within one business day.'],
            'fab_button'             => ['Welcome card: main button', 'text', 'Send an enquiry'],
            '_footer_other'          => ['Other', 'heading'],
            'intro_tagline'          => ['Text under the logo in the opening animation', 'text', 'Hospitality Solutions'],
            'seo_description'        => ['Google description (pages without their own)', 'textarea', 'LIVAH Hospitality Solutions LLP sources, customises and delivers FF&E and OS&E for hotels, resorts and restaurants.', 'Shown in Google results and link previews. About 150 characters.'],
        ]],
    ];

    /** Limits per field type (characters). */
    public const MAX = ['text' => 300, 'textarea' => 3000, 'lines' => 3000, 'pairs' => 6000];

    /** @return array<string, array> key => field spec, for one tab (headings included) */
    public static function fields(string $page): array
    {
        return self::PAGES[$page][1] ?? [];
    }

    public static function field(string $key): ?array
    {
        foreach (self::PAGES as [, $fields]) {
            if (isset($fields[$key])) {
                return $fields[$key];
            }
        }
        return null;
    }

    /** Stored value, or the default text when it was never set or emptied. */
    public static function get(string $key): string
    {
        return Setting::get($key, (string) (self::field($key)[2] ?? ''));
    }

    /** @return string[] non-empty lines */
    public static function lines(string $key): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', self::get($key)) ?: [])));
    }

    /** @return array<int, array{0: string, 1: string}> "a | b" lines */
    public static function pairs(string $key): array
    {
        return array_map(static function (string $line): array {
            [$a, $b] = array_pad(explode('|', $line, 2), 2, '');
            return [trim($a), trim($b)];
        }, self::lines($key));
    }
}
