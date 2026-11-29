<?php

namespace App\Support;

class CatalogExpansion
{
    /**
     * Distinct catalog rows used to grow the store to 200 products.
     *
     * @return list<array{category: string, subcategory: string, name: string, price: int, compare: int, kind: string}>
     */
    public static function products(): array
    {
        $rows = [];

        foreach (self::groups() as $subcategory => $group) {
            $index = 0;

            foreach ($group['finishes'] as $finish) {
                foreach ($group['tones'] as $tone) {
                    if ($index >= $group['count']) {
                        break 2;
                    }

                    $fabric = $group['fabrics'][$index % count($group['fabrics'])];
                    $piece = $group['pieces'][$index % count($group['pieces'])];
                    $price = $group['prices'][$index % count($group['prices'])];

                    $rows[] = [
                        'category' => $group['category'],
                        'subcategory' => $subcategory,
                        'name' => "{$finish} {$tone} {$fabric} {$piece}",
                        'price' => $price,
                        'compare' => $price + $group['markup'],
                        'kind' => $group['kind'],
                    ];
                    $index++;
                }
            }
        }

        return $rows;
    }

    /**
     * @return array<string, array{category: string, count: int, kind: string, markup: int, pieces: list<string>, fabrics: list<string>, finishes: list<string>, tones: list<string>, prices: list<int>}>
     */
    private static function groups(): array
    {
        return [
            'kurtas-kurtis' => self::group('women', 'apparel', 16, 800, ['Kurta', 'Kurti', 'Angrakha'], ['Lawn', 'Cotton', 'Cambric', 'Khaddar'], ['Schiffli', 'Straight', 'Pleated', 'A-Line'], ['Ivory', 'Sage', 'Blush', 'Navy'], [2799, 3299, 3899, 4499]),
            'lawn-suits' => self::group('women', 'apparel', 16, 1000, ['Lawn Suit', '2pc Lawn', '3pc Lawn'], ['Printed', 'Digital', 'Summer', 'Classic'], ['Floral', 'Botanical', 'Paisley', 'Abstract'], ['Coral', 'Mint', 'Mustard', 'Lilac'], [4299, 4899, 5499, 6199]),
            'formal-wear' => self::group('women', 'apparel', 14, 1800, ['Formal Suit', 'Silk Shirt', 'Evening Gown'], ['Silk', 'Chiffon', 'Organza', 'Raw Silk'], ['Embroidered', 'Beaded', 'Draped', 'Tailored'], ['Gold', 'Maroon', 'Emerald', 'Black'], [7999, 9499, 11999, 14999]),
            'unstitched' => self::group('women', 'apparel', 12, 700, ['Unstitched Suit', 'Fabric Bundle'], ['Lawn', 'Khaddar', 'Linen', 'Viscose'], ['Dyed', 'Jacquard', 'Self Print', 'Textured'], ['Sand', 'Olive', 'Rose', 'Ivory'], [2499, 2999, 3599, 4199]),
            'co-ords' => self::group('women', 'apparel', 12, 900, ['Co-ord Set', 'Two Piece'], ['Linen', 'Cotton', 'Crepe'], ['Relaxed', 'Cropped', 'Wide Leg', 'Boxy'], ['Stone', 'Cocoa', 'Sky', 'Cream'], [4599, 5299, 5999]),
            'men-kurtas' => self::group('men', 'apparel', 12, 800, ['Kurta', 'Kurta Shalwar'], ['Cotton', 'Wash Wear', 'Khaddar'], ['Tailored', 'Embroidered', 'Plain', 'Festive'], ['White', 'Charcoal', 'Navy', 'Beige'], [3999, 4699, 5499]),
            'men-casuals' => self::group('men', 'apparel', 12, 600, ['Casual Shirt', 'Polo'], ['Oxford', 'Cotton', 'Linen'], ['Slim', 'Relaxed', 'Checked', 'Solid'], ['Sky', 'Olive', 'Stone', 'Ink'], [3299, 3799, 4299]),
            'waistcoats' => self::group('men', 'apparel', 10, 900, ['Waistcoat'], ['Jamawar', 'Cotton', 'Raw Silk'], ['Patterned', 'Plain', 'Festive', 'Quilted'], ['Maroon', 'Navy', 'Gold', 'Black'], [4999, 6499, 7999]),
            'men-formals' => self::group('men', 'apparel', 10, 700, ['Formal Shirt'], ['Poplin', 'Twill', 'Cotton'], ['Spread Collar', 'Cutaway', 'Pinpoint'], ['White', 'Blue', 'Grey', 'Black'], [3499, 4199, 4899]),
            'kids-festive' => self::group('kids', 'kids', 10, 500, ['Festive Set'], ['Cotton', 'Lawn', 'Jamawar'], ['Mirror Work', 'Embroidered', 'Printed'], ['Pink', 'Gold', 'Turquoise', 'Ivory'], [2499, 2999, 3499]),
            'kids-everyday' => self::group('kids', 'kids', 10, 400, ['Everyday Set'], ['Jersey', 'Cotton', 'Denim'], ['Soft', 'Play', 'Striped'], ['Blue', 'Yellow', 'Grey', 'Red'], [1899, 2299, 2699]),
            'kids-boys' => self::group('kids', 'kids', 10, 450, ['Boys Kurta', 'Boys Shirt'], ['Cotton', 'Wash Wear'], ['Plain', 'Checked', 'Festive'], ['Navy', 'White', 'Green', 'Sand'], [2199, 2699, 3199]),
            'kids-girls' => self::group('kids', 'kids', 10, 450, ['Girls Frock', 'Girls Kurti'], ['Cotton', 'Lawn', 'Net'], ['Floral', 'Smocked', 'Party'], ['Blush', 'Lilac', 'Mint', 'Peach'], [2299, 2799, 3399]),
            'earrings' => self::group('jewelry', 'jewelry', 10, 400, ['Earrings'], ['Gold Tone', 'Pearl', 'Crystal'], ['Drop', 'Stud', 'Hoop', 'Chandelier'], ['Gold', 'Ivory', 'Rose', 'Silver'], [1899, 2499, 3299]),
            'necklaces' => self::group('jewelry', 'jewelry', 10, 500, ['Necklace'], ['Pearl', 'Gold Tone', 'Chain'], ['Pendant', 'Layered', 'Choker', 'Lariat'], ['Pearl', 'Gold', 'Black', 'Ivory'], [2499, 3299, 4199]),
            'bangles' => self::group('jewelry', 'jewelry', 8, 350, ['Bangle Set'], ['Metal', 'Kundan', 'Enamel'], ['Stack', 'Open', 'Classic'], ['Gold', 'Emerald', 'Ruby', 'Ivory'], [1599, 2199, 2899]),
            'rings' => self::group('jewelry', 'jewelry', 8, 300, ['Ring'], ['Gold Tone', 'Silver Tone'], ['Signet', 'Stack', 'Stone', 'Band'], ['Gold', 'Silver', 'Black', 'Pearl'], [1299, 1799, 2499]),
            'dupattas-shawls' => self::group('accessories', 'accessory', 10, 600, ['Dupatta', 'Shawl'], ['Chiffon', 'Velvet', 'Cotton', 'Pashmina'], ['Bordered', 'Printed', 'Plain', 'Embroidered'], ['Ivory', 'Midnight', 'Blush', 'Sage'], [1899, 2899, 4499, 6499]),
            'bags' => self::group('accessories', 'accessory', 10, 800, ['Handbag', 'Clutch'], ['Leather', 'Canvas', 'Satin'], ['Structured', 'Soft', 'Mini', 'Evening'], ['Black', 'Tan', 'Ivory', 'Burgundy'], [3999, 5499, 6999, 8999]),
        ];
    }

    /**
     * @param  list<string>  $pieces
     * @param  list<string>  $fabrics
     * @param  list<string>  $finishes
     * @param  list<string>  $tones
     * @param  list<int>  $prices
     * @return array{category: string, count: int, kind: string, markup: int, pieces: list<string>, fabrics: list<string>, finishes: list<string>, tones: list<string>, prices: list<int>}
     */
    private static function group(string $category, string $kind, int $count, int $markup, array $pieces, array $fabrics, array $finishes, array $tones, array $prices): array
    {
        return compact('category', 'kind', 'count', 'markup', 'pieces', 'fabrics', 'finishes', 'tones', 'prices');
    }
}
