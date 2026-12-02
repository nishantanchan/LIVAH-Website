<?php
declare(strict_types=1);

/**
 * Fills the site with sample content (photos, sub-categories, products) so it can be previewed.
 * Photos are free-licence images from Unsplash (https://unsplash.com/license).
 *
 * Run from the project folder:  php database/demo/seed.php
 * Safe to run more than once: existing items are skipped. Delete demo items from the admin panel when real content is ready.
 */

if (PHP_SAPI !== 'cli') {
    exit('Run this from the command line.');
}

require dirname(__DIR__, 2) . '/app/bootstrap.php';

use App\Core\Database;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;

const DEMO_DIR = __DIR__ . '/images';

/** Copy a demo image into public/uploads/demo/ and return its relative upload path. */
function demo_image(string $name): string
{
    $target = UPLOAD_PATH . '/demo';
    if (!is_dir($target)) {
        mkdir($target, 0755, true);
    }
    copy(DEMO_DIR . "/$name.webp", "$target/$name.webp");
    return "demo/$name.webp";
}

function category_id(string $slug): int
{
    return (int) Database::value('SELECT id FROM categories WHERE slug = ?', [$slug]);
}

// 1. Homepage slideshow: hero, hero-2, hero-3, hero-4
// (the demo photos are always re-copied so updated versions replace old ones; real uploads are never touched)
foreach (Setting::HERO_IMAGES as $n => $key) {
    $path = demo_image($n === 0 ? 'hero' : 'hero-' . ($n + 1));
    if (Setting::get($key) === '') {
        Setting::set($key, $path);
    }
}

// 2. Images for the 11 collections
$collectionImages = [
    'banqueting-and-meeting-rooms'     => 'banqueting',
    'food-and-beverage'                => 'food-beverage',
    'guest-room-products'              => 'guest-room',
    'public-area'                      => 'public-area',
    'pool-amenities'                   => 'pool',
    'signage'                          => 'signage',
    'spa-and-fitness'                  => 'spa',
    'furniture-fixtures-and-equipment' => 'ffe',
    'bathroom-amenities'               => 'bathroom',
    'decorative-items'                 => 'decorative',
    'eco-friendly-products'            => 'eco',
];
foreach ($collectionImages as $slug => $image) {
    Database::run('UPDATE categories SET image = ? WHERE slug = ? AND (image IS NULL OR image = "")', [demo_image($image), $slug]);
}

// 3. Sub-categories: [parent slug, name, image]
$subcategories = [
    ['guest-room-products', 'Bed & Linen', 'bed-linen'],
    ['guest-room-products', 'Room Furniture', 'suite'],
    ['bathroom-amenities', 'Bathroom Sets', 'bathroom-2'],
    ['bathroom-amenities', 'Spa Toiletries', 'spa'],
    ['banqueting-and-meeting-rooms', 'Banquet Furniture', 'banqueting'],
    ['banqueting-and-meeting-rooms', 'Conference & AV', 'conference'],
    ['spa-and-fitness', 'Fitness Centre', 'gym'],
    ['spa-and-fitness', 'Treatment Rooms', 'massage'],
];
foreach ($subcategories as $i => [$parent, $name, $image]) {
    if (!category_id(slugify($name))) {
        Category::create([
            'parent_id'  => category_id($parent),
            'name'       => $name,
            'slug'       => slugify($name),
            'image'      => demo_image($image),
            'sort_order' => $i + 1,
        ]);
    }
}

// 4. Products: [category slug, name, sku, summary, specifications, min qty, featured, images]
$products = [
    ['bed-and-linen', 'Signature Hotel Bed Set', 'LV-GR-101', 'Pocket-sprung mattress, upholstered headboard and 400-thread-count linen.',
        "Sizes: King, Queen, Twin\nLinen: 400 TC cotton sateen\nHeadboard: Upholstered, custom fabric\nLead time: 6–8 weeks", 10, true, ['bed-linen', 'guest-room']],
    ['room-furniture', 'Luxury Suite Furniture Package', 'LV-GR-205', 'Coordinated bed, lounge and storage pieces for suites and premium rooms.',
        "Includes: Bed base, sofa, side tables, wardrobe\nFinish: Oak veneer or lacquer\nCustomisation: Dimensions and fabrics", 5, true, ['suite', 'teak-room']],
    ['room-furniture', 'Tropical Teak Room Collection', 'LV-GR-310', 'Solid teak furniture designed for resort villas and beach properties.',
        "Material: Grade-A plantation teak\nFinish: Natural oil\nSuitable for: Villas, bungalows", 5, false, ['teak-room']],
    ['bathroom-sets', 'Bathroom Fit-out Package', 'LV-BA-120', 'Vanity, mirror and accessories coordinated in brushed brass or matte black.',
        "Finish: Brushed brass, matte black, chrome\nIncludes: Vanity, mirror, towel rails, hooks\nCustomisation: Logo-etched mirror", 10, true, ['bathroom-2', 'bathroom']],
    ['spa-toiletries', 'Spa Amenity Collection', 'LV-BA-210', 'Refillable dispensers, organic toiletries and plush towels for a spa-quality bathroom.',
        "Dispensers: 300 ml refillable, wall-mounted\nToiletries: Paraben-free, custom fragrance\nTowels: 600 GSM cotton", 50, true, ['spa']],
    ['banquet-furniture', 'Banquet Round Table & Chiavari Chairs', 'LV-BQ-100', 'Folding round tables with gold Chiavari chairs for weddings and gala dinners.',
        "Table: 1.8 m round, folding\nChairs: Aluminium Chiavari, gold\nSeats: 10 per table", 10, true, ['banqueting']],
    ['conference-and-av', 'Conference Staging & AV Set', 'LV-BQ-220', 'Modular stage, lectern and projection set for meeting rooms and ballrooms.',
        "Stage: Modular 1 × 2 m decks\nScreen: Up to 4 m\nIncludes: Lectern, skirting, cabling", 1, false, ['conference']],
    ['food-and-beverage', 'Fine Dining Table Setting', 'LV-FB-110', 'Porcelain, crystal and cutlery curated for fine-dining restaurants.',
        "Porcelain: Bone china, 12-piece setting\nGlassware: Lead-free crystal\nCutlery: 18/10 stainless steel", 24, true, ['food-beverage', 'cafe']],
    ['food-and-beverage', 'Restaurant Seating Collection', 'LV-FB-240', 'Upholstered dining chairs and banquettes built for heavy daily use.',
        "Frame: Solid beech\nUpholstery: Contract-grade fabric or leather\nFire rating: BS 5852", 20, false, ['restaurant']],
    ['furniture-fixtures-and-equipment', 'Velvet Lounge Sofa', 'LV-FF-130', 'A deep-seated three-seater for lobbies, lounges and suites.',
        "Width: 220 cm\nFabric: Performance velvet, 20 colours\nLegs: Solid walnut", 2, true, ['sofa', 'ffe']],
    ['pool-amenities', 'Teak Pool Lounger', 'LV-PL-100', 'Adjustable sun lounger with quick-dry cushions for pools and beaches.',
        "Material: Teak and marine-grade steel\nCushion: Quick-dry foam, UV-resistant fabric\nBackrest: 5 positions", 10, true, ['pool', 'pool-deck', 'resort-pool']],
    ['fitness-centre', 'Hotel Gym Equipment Package', 'LV-SF-200', 'Commercial-grade cardio and strength equipment sized for hotel fitness rooms.',
        "Includes: Treadmills, dumbbell rack, benches\nGrade: Commercial\nService: Installation and maintenance", 1, false, ['gym']],
    ['treatment-rooms', 'Treatment Room Essentials', 'LV-SF-310', 'Massage beds, linen and accessories for spa treatment rooms.',
        "Bed: Electric height adjustment\nLinen: Cotton, custom colour\nIncludes: Trolley, towel warmer", 2, false, ['massage']],
];
foreach ($products as $i => [$cat, $name, $sku, $summary, $specs, $minQty, $featured, $images]) {
    $slug = slugify($name);
    if (Database::value('SELECT id FROM products WHERE slug = ?', [$slug])) {
        continue;
    }
    $id = Product::create([
        'category_id'    => category_id($cat),
        'name'           => $name,
        'slug'           => $slug,
        'sku'            => $sku,
        'summary'        => $summary,
        'description'    => "$summary\n\nEvery piece can be customised in size, finish and branding to suit your property. Contact us for samples, pricing and lead times.",
        'specifications' => $specs,
        'min_quantity'   => $minQty,
        'is_featured'    => $featured ? 1 : 0,
        'sort_order'     => $i + 1,
    ]);
    foreach ($images as $image) {
        Product::addImage($id, demo_image($image));
    }
}

echo "Demo content added: " . Category::count() . " categories, " . Product::count() . " products.\n";
