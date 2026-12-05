<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Support\BlogHtml;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'How to Build a Pret Wardrobe That Travels From Mehndi to Monday',
                'excerpt' => 'A practical edit of Pakistani pret silhouettes that work for festive evenings and office mornings without a second closet.',
                'cover_image' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1400&h=900&fit=crop',
                'cover_alt' => 'Woman in tailored pret wearing sunglasses',
                'body' => <<<'HTML'
<h2>Start with three silhouettes</h2>
<p>A strong pret wardrobe is not a wall of occasion wear. Keep a wide-leg co-ord, a breathable lawn kurta, and one embroidered two-piece you can restyle with a plain dupatta. Those three shapes cover most of the Pakistani calendar.</p>
<blockquote>If a piece cannot survive a lunch, a car ride, and a family dinner, it does not belong in daily rotation.</blockquote>
<h3>Fabric over trend</h3>
<p>Choose crepe, lawn, and linen blends that recover after sitting. Heavy net looks beautiful in photos and uncomfortable by 9pm. For nationwide summers, unlined cotton with a clean hem always outlasts novelty weaves.</p>
<ul>
<li>Keep jewellery small on embroidered pieces so the fabric stays the story.</li>
<li>Use a structured bag to make lawn feel office-ready.</li>
<li>Steam, do not iron, on embellished panels.</li>
</ul>
<h2>Where Revecart fits</h2>
<p>Our Women edit is built around pieces you can reorder in a second colour. Shop the latest drops, then add one festive layer rather than a whole new outfit.</p>
HTML,
            ],
            [
                'title' => 'Men’s Formal Shirts: Collar, Cloth, and the Cut That Lasts',
                'excerpt' => 'A buyer’s guide to poplin, twill, and collar geometry so a white shirt still looks considered after ten washes.',
                'cover_image' => 'https://images.unsplash.com/photo-1594938291221-94f18dd2c0d0?w=1400&h=900&fit=crop',
                'cover_alt' => 'Man adjusting a navy formal suit and shirt',
                'body' => <<<'HTML'
<h2>Read the collar first</h2>
<p>Spread collars open the face and sit well with a knit or a jacket. Cutaway collars want a structured shoulder. Pinpoint collars are the quiet everyday choice for Lahore offices and Karachi client meetings.</p>
<h3>Poplin vs twill</h3>
<p>Poplin stays crisp in photographs. Twill hides creases between meetings. If you travel, keep one of each in white and a second in a mid blue.</p>
<ol>
<li>Check the placket is fused, not floppy.</li>
<li>Cuffs should close without a gap on the wrist bone.</li>
<li>Length should stay tucked when you raise both arms.</li>
</ol>
<p>Revecart’s Men collection is merchandised around those three checks so you can order by collar, not by guesswork.</p>
HTML,
            ],
            [
                'title' => 'Kids’ Festive Wear That Survives the Function',
                'excerpt' => 'Soft nets, smocked cottons, and colour stories that photograph well and still let children sit, eat, and run.',
                'cover_image' => 'https://images.unsplash.com/photo-1503454537195-1f0d75063043?w=1400&h=900&fit=crop',
                'cover_alt' => 'Smiling child in a blue festive cardigan and bow tie',
                'body' => <<<'HTML'
<h2>Comfort is the real luxury</h2>
<p>Kids’ festive clothes fail when the lining itches or the skirt will not sit in a car seat. Look for cotton lawn with a light net overlay, elastic waists, and sleeves that actually bend.</p>
<h3>Colour that photographs</h3>
<p>Lilac, mint, and blush stay true under indoor lights. Neon dyes blow out in phone cameras. Pair a printed frock with plain shoes so the outfit does not compete with the stage décor.</p>
<p>Keep a spare dupatta or cardigan in the bag. Functions run long, halls run cold, and a simple layer saves the evening.</p>
HTML,
            ],
            [
                'title' => 'Fine Jewelry, Everyday: How to Wear Sets Without Saving Them for Eid',
                'excerpt' => 'Layered pearls, small gold-tone studs, and one statement pair that still works with a white shirt.',
                'cover_image' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=1400&h=900&fit=crop',
                'cover_alt' => 'Pearl necklace in a jewelry box',
                'body' => <<<'HTML'
<h2>One hero, everything else quiet</h2>
<p>If the earrings carry stones, skip the heavy necklace. If the necklace is the story, keep studs. This is how jewelry reads expensive even when the rest of the look is a plain kurta.</p>
<h3>Care that actually matters</h3>
<ul>
<li>Put jewelry on after perfume and hair spray.</li>
<li>Store sets in separate pouches so plating does not scratch.</li>
<li>Wipe with a dry cloth after every wear in humid weather.</li>
</ul>
<p>Browse Revecart’s jewelry edit for sets designed to mix with both pret and western shirts.</p>
HTML,
            ],
            [
                'title' => 'Nationwide Delivery, Unboxed: How Revecart Ships Across Pakistan',
                'excerpt' => 'What to expect from dispatch windows, packing, and returns when you order lawn, formals, or accessories online.',
                'cover_image' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=1400&h=900&fit=crop',
                'cover_alt' => 'Warehouse packing and nationwide delivery cartons',
                'body' => <<<'HTML'
<h2>Dispatch is a promise, not a slogan</h2>
<p>We pack embroidered pieces in garment-friendly wraps, jewelry in rigid boxes, and shirts so collars do not crush. Tracking goes out as soon as the courier scans the bag.</p>
<h3>If something is not right</h3>
<p>Photograph the parcel before you discard the outer bag. Size exchanges follow the returns page. Festive weeks run busier, so order a few days earlier than the function date.</p>
<p>Questions before you buy? Write to support or open WhatsApp from any product page with the item already attached to your message.</p>
HTML,
            ],
        ];

        foreach ($posts as $index => $post) {
            $body = BlogHtml::sanitize($post['body']);
            $publishedAt = Carbon::now()->subDays(12 - ($index * 2))->setTime(10, 0);

            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $body,
                    'cover_image' => $post['cover_image'],
                    'cover_alt' => $post['cover_alt'],
                    'meta_title' => str($post['title'])->limit(60)->toString(),
                    'meta_description' => str($post['excerpt'])->limit(155)->toString(),
                    'author_name' => 'Revecart Editorial',
                    'reading_time_minutes' => BlogHtml::readingMinutes($body),
                    'is_published' => true,
                    'published_at' => $publishedAt,
                ]
            );
        }
    }
}
