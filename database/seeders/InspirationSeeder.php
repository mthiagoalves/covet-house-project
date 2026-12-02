<?php

namespace Database\Seeders;

use App\Models\Inspiration;
use Illuminate\Database\Seeder;

class InspirationSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            ['A Pop of Colour: The Power of Colourful Interior Design', 'a-pop-of-colourful-interior-design', 'Trends', '/images/projects/thumbnails/contemporary-oasis.webp', true],
            ['Eden Center Table: An Iconic Nature Creation of Gold', 'eden-center-table-iconic-nature-creation', 'Living Room', '/images/projects/thumbnails/a-modern-haven-by-the-lake.webp', false],
            ['Newton Bathtub: Bathing In Sculpture', 'newton-bathtub-bathing-in-sculpture', 'Bathroom', '/images/anchor-menu/bathrooms.webp', false],
            ['Newton Console: Exquisite Details and High-quality Materials', 'newton-console-exquisite-details', 'Entryway', '/images/projects/thumbnails/opulence-revealed-a-journey-inside-a-classic-dubai-villa.webp', false],
            ['A New Perspective on the Contemporary Dining Room', 'contemporary-dining-room-perspective', 'Dining Room', '/images/products/inspirations-section/dining-rooms.webp', false],
            ['A Serene Bedroom Designed for Everyday Rituals', 'serene-bedroom-everyday-rituals', 'Bedroom', '/images/products/inspirations-section/bedrooms.webp', false],
            ['Creative Spaces: The Art of a Refined Home Office', 'refined-home-office-design', 'Office', '/images/projects/thumbnails/sky-high-dwelling.webp', false],
            ['Playful Luxury: Designing a World for Little Ones', 'playful-luxury-kids-interiors', 'Kids', '/images/projects/thumbnails/an-outer-space-mission-room.webp', false],
            ['The Art of Welcoming: A Considered Entryway', 'art-of-welcoming-entryway', 'Entryway', '/images/products/inspirations-section/entryways.webp', false],
            ['Inside a Timeless Villa: Craft, Comfort and Character', 'timeless-villa-craft-comfort-character', 'Trends & Projects', '/images/projects/thumbnails/timeless-mansion.webp', false],
            ['The Art of Sculptural Design', 'the-art-of-sculptural-design', 'Trends', '/images/products/thumbnails/glance-mirror-luxury-piece.webp', false],
        ];

        $genericStories = [
            ['A Softer Side of Modern Living', 'a-softer-side-of-modern-living', 'Living Room'],
            ['The New Language of Sculptural Seating', 'new-language-of-sculptural-seating', 'Living Room'],
            ['A Living Room Framed by Natural Light', 'living-room-framed-by-natural-light', 'Living Room'],
            ['The Art of Gathering Around the Table', 'art-of-gathering-around-the-table', 'Dining Room'],
            ['A Dining Room Made for Memorable Evenings', 'dining-room-for-memorable-evenings', 'Dining Room'],
            ['Material Stories for the Contemporary Home', 'material-stories-for-the-contemporary-home', 'Trends'],
            ['A Quiet Retreat in Warm Neutral Tones', 'quiet-retreat-warm-neutral-tones', 'Bedroom'],
            ['The Bedroom as a Personal Sanctuary', 'bedroom-as-a-personal-sanctuary', 'Bedroom'],
            ['Sculptural Lighting, Atmosphere and Emotion', 'sculptural-lighting-atmosphere-emotion', 'Trends'],
            ['A Bathroom Defined by Contrast', 'bathroom-defined-by-contrast', 'Bathroom'],
            ['The Ritual of a Beautifully Designed Bath', 'ritual-of-a-beautifully-designed-bath', 'Bathroom'],
            ['A Refined Home Office with Character', 'refined-home-office-with-character', 'Office'],
            ['Creative Spaces for Inspired Thinking', 'creative-spaces-for-inspired-thinking', 'Office'],
            ['First Impressions: Designing the Entryway', 'first-impressions-designing-the-entryway', 'Entryway'],
            ['An Entryway with a Sense of Arrival', 'entryway-with-a-sense-of-arrival', 'Entryway'],
            ['A World of Imagination for Children', 'world-of-imagination-for-children', 'Kids'],
            ['Playful Details in a Thoughtful Kids Room', 'playful-details-thoughtful-kids-room', 'Kids'],
            ['The Beauty of Brass in Modern Interiors', 'beauty-of-brass-in-modern-interiors', 'Trends'],
            ['Curves That Bring a Room to Life', 'curves-that-bring-a-room-to-life', 'Trends'],
            ['The Lasting Appeal of Natural Stone', 'lasting-appeal-of-natural-stone', 'Trends'],
            ['A Contemporary Villa with Timeless Soul', 'contemporary-villa-with-timeless-soul', 'Trends & Projects'],
            ['Inside a Residence Shaped by Art', 'residence-shaped-by-art', 'Trends & Projects'],
            ['A Private Retreat Above the City', 'private-retreat-above-the-city', 'Trends & Projects'],
            ['Layering Textures for a Considered Home', 'layering-textures-for-a-considered-home', 'Trends'],
            ['A Dialogue Between Craft and Design', 'dialogue-between-craft-and-design', 'Trends'],
            ['The New Perspective on Contemporary Luxury', 'new-perspective-on-contemporary-luxury', 'Trends'],
            ['Designing a Home for Slow Living', 'designing-a-home-for-slow-living', 'Living Room'],
            ['A Collected Interior with a Global Spirit', 'collected-interior-with-global-spirit', 'Trends & Projects'],
            ['An Artful Approach to Everyday Living', 'artful-approach-to-everyday-living', 'Trends'],
        ];

        $imagePool = [
            '/images/products/inspirations-section/living-rooms.webp',
            '/images/products/inspirations-section/dining-rooms.webp',
            '/images/products/inspirations-section/bedrooms.webp',
            '/images/products/inspirations-section/entryways.webp',
            '/images/anchor-menu/bathrooms.webp',
            '/images/homepage/category-grid/offices.webp',
            '/images/homepage/category-grid/kids.webp',
            '/images/projects/thumbnails/contemporary-oasis.webp',
            '/images/projects/thumbnails/a-modern-haven-by-the-lake.webp',
            '/images/projects/thumbnails/timeless-mansion.webp',
        ];

        foreach ($genericStories as [$title, $slug, $category]) {
            $imageIndex = abs((int) crc32($slug)) % count($imagePool);
            $articles[] = [$title, $slug, $category, $imagePool[$imageIndex], false];
        }

        foreach ($articles as $index => [$title, $slug, $category, $image, $featured]) {
            $escapedTitle = e($title);
            $escapedCategory = e($category);
            $paragraphs = [
                "<p>{$escapedTitle} explores how thoughtful proportions, tactile materials and sculptural forms can give a {$escapedCategory} a distinctive sense of place.</p>",
                '<p>Layering is essential to the composition: carefully chosen furniture creates a focal point, while considered lighting and refined finishes bring depth to every view. Each element has a purpose and space to breathe.</p>',
                '<p>The result is an inviting interior made for living. Discover the details, craftsmanship and design ideas behind this Covet House perspective, created to feel both timeless and distinctly contemporary.</p>',
            ];

            $isSculpturalStory = $slug === 'the-art-of-sculptural-design';
            $subtitle = $isSculpturalStory
                ? 'Where Furniture Becomes Art and Interiors Become Extraordinary'
                : "Explore {$category} design through considered materials, sculptural forms and refined details";
            $contentBlocks = $isSculpturalStory
                ? [
                    [
                        'heading' => 'Glance Mirror',
                        'image' => '/images/products/thumbnails/glance-mirror-luxury-piece.webp',
                        'caption' => 'Glance Mirror by Boca do Lobo',
                        'body' => '<p>Glance Mirror transforms a familiar object into a sculptural focal point. Its expressive silhouette and crafted finish bring movement, reflection and a distinct artistic presence to the room.</p>',
                    ],
                    [
                        'heading' => 'Lapiaz Sideboard',
                        'image' => '/images/products/thumbnails/lapiaz-sideboard-luxury-piece.webp',
                        'caption' => 'Lapiaz Sideboard by Boca do Lobo',
                        'body' => '<p>The Lapiaz Sideboard draws on the beauty of natural forms. Polished brass details and a dramatic façade turn storage into a conversation piece, while its generous proportions anchor an elegant interior.</p>',
                    ],
                    [
                        'heading' => 'Sky One Plane Bed',
                        'image' => '/images/products/thumbnails/sky-one-plane-bed-luxury-piece.webp',
                        'caption' => 'Sky One Plane Bed by Circu',
                        'body' => '<p>Designed as an imaginative retreat, Sky One Plane Bed brings a sense of wonder to a child’s bedroom. Its generous upholstered form balances playful character with the comfort and detail of a crafted design piece.</p>',
                    ],
                ]
                : [
                    [
                        'heading' => $title,
                        'image' => $image,
                        'caption' => 'A Covet House interior design story',
                        'body' => $paragraphs[1],
                    ],
                ];

            Inspiration::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'subtitle' => $subtitle,
                    'category' => $category,
                    'excerpt' => $isSculpturalStory
                        ? 'Discover a world where sculptural furniture transforms interiors into extraordinary works of art, featuring Glance Mirror, Lapiaz Sideboard and Sky One Plane Bed.'
                        : "Explore {$category} interiors, sculptural forms and expressive details in this Covet House design story.",
                    'content' => implode('', $paragraphs),
                    'content_blocks' => $contentBlocks,
                    'featured_product_slugs' => $isSculpturalStory
                        ? ['glance-mirror', 'lapiaz-sideboard', 'sky-one-plane-bed']
                        : [],
                    'featured_image' => $image,
                    'gallery_images' => [$image],
                    'tags' => ['luxury interiors', 'interior design', 'Covet House'],
                    'author_name' => 'Covet House Editorial',
                    'is_featured' => $featured,
                    'status' => 'published',
                    'published_at' => now()->subDays($index * 12 + 1),
                    'meta_title' => $title.' | Covet House Inspirations',
                    'meta_description' => 'Discover '.$title.' in this Covet House editorial on luxury interior design.',
                ]
            );
        }
    }
}
