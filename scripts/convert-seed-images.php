<?php

/**
 * Converts the PNG files produced by scripts/generate-seed-images.sh (in /tmp/gen)
 * into optimized JPEGs at the paths the DatabaseSeeder looks for
 * (storage/app/public/seed/...). Run: php scripts/convert-seed-images.php [source-dir]
 */

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

use Illuminate\Contracts\Console\Kernel;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

$source = $argv[1] ?? '/tmp/gen';
$target = __DIR__.'/../storage/app/public/seed';
$manager = new ImageManager(new Driver);

if (! is_dir($source)) {
    fwrite(STDERR, "Source directory not found: {$source}\n");
    exit(1);
}
@mkdir($target, 0775, true);

$saved = 0;
$save = function (string $from, string $to, int $maxWidth, int $quality = 82) use ($manager, $target, &$saved): void {
    $path = "{$target}/".ltrim($to, '/');
    if (! is_file($from)) {
        return;
    }
    @mkdir(dirname($path), 0775, true);
    $manager->read($from)->scaleDown($maxWidth, 10000)->toJpeg($quality)->save($path);
    $saved++;
    echo basename($to), "\n";
};

// Banners
$save("{$source}/hero1.png", 'banners/hero1.jpg', 1600);
$save("{$source}/hero2.png", 'banners/hero2.jpg', 1600);
$save("{$source}/promo1.png", 'banners/promo1.jpg', 1200);

// Food photos keyed by the dish slug the seeder derives from its Persian name
$foods = [
    'ghormeh' => 'قورمه‌سبزی با گوشت',
    'ash-reshteh' => 'آش رشته',
    'fesenjan' => 'خورشت فسنجان با مرغ',
    'tahchin' => 'ته‌چین مرغ',
    'kuku-sabzi' => 'کوکو سبزی',
    'koobideh' => 'کباب کوبیدهٔ خانگی',
    'jujeh' => 'جوجه‌کباب زعفرانی',
    'shirazi-salad' => 'سالاد شیرازی',
    'doogh' => 'دوغ خانگی گازدار (۱ لیتر)',
    'kashke-bademjan' => 'حلیم بادمجان',
    'kalam-polo' => 'کلم‌پلو شیرازی',
    'sholeh-zard' => 'شلهٔ زرد (پرس ۳۰۰ گرمی)',
    'kookoo-sibzamini' => 'کوکو سیب‌زمینی',
    'dami-gojeh' => 'دمی گوجه‌سبز',
    'kolocheh' => 'کلوچهٔ زنجبیلی عسلی (بستهٔ ۱۲ عددی)',
    'gheimeh' => 'خورشت قیمه',
    'tahchin-bademjan' => 'ته‌چین بادمجان',
    'bamieh' => 'خورشت بامیه',
    'ash-kashk' => 'آش کشک',
    'mast-moosir' => 'ماست‌موسیخانی با نان سنگک',
    'ash-kadoo' => 'آش کدو حلوایی',
    'kuku-loobia' => 'کوکو لوبیا',
    'khoresht-aloo-esfahan' => 'خورشت آلو اصفهان',
    'polo-mahi' => 'پلو ماهی',
    'biryani' => 'بریانی اصفهانی (پرس کوچک)',
    'mast-khiar' => 'ماست و خیار با گردو',
    'estanboli' => 'استانبولی پلو با سویا',
    'khoresht-aloo-morgh' => 'خورشت آلو با مرغ',
    'loobia-sabz' => 'خوراک لوبیا سبز',
    'soup-jo' => 'سوپ جو با قارچ',
    'sabzi-polo-mahi' => 'سبزی‌پلو با ماهی',
];
foreach ($foods as $file => $name) {
    $save("{$source}/{$file}.png", 'food/'.slug_fa($name).'.jpg', 1000);
}
$save("{$source}/ghormeh-pot.png", 'menus/'.slug_fa('قورمه‌سبزی با گوشت').'.jpg', 1000);
$save("{$source}/shirazi-salad.png", 'food/'.slug_fa('سالاد شیرازیٔ ویژه').'.jpg', 1000);

// Cook logos and cover photos (user ids 2–7 are the seeded cooks)
for ($id = 2; $id <= 7; $id++) {
    $save("{$source}/cook-{$id}.png", "cooks/{$id}.jpg", 500, 84);
    $save("{$source}/cover-{$id}.png", "covers/{$id}.jpg", 1400);
}

// Article covers
foreach (['ghormeh', 'tahchin', 'ash', 'howto', 'photo'] as $post) {
    $save("{$source}/post-{$post}.png", "posts/{$post}.jpg", 1200);
}

echo "Saved {$saved} images.\n";
