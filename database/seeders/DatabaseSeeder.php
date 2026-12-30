<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Http\Controllers\Customer\ReviewController;
use App\Models\Address;
use App\Models\Banner;
use App\Models\Category;
use App\Models\City;
use App\Models\CookProfile;
use App\Models\Coupon;
use App\Models\CourierProfile;
use App\Models\Dish;
use App\Models\Favorite;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Review;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Services\Settings;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    private array $cities = [];

    private array $categories = [];

    private array $cooks = [];

    private array $dishes = [];

    public function run(): void
    {
        DB::transaction(function () {
            $this->seedCities();
            $this->seedCategories();
            $admin = $this->seedUsers();
            $this->seedDishes();
            $this->seedMenu();
            $sara = User::query()->where('mobile', '09120000010')->first();
            $ali = User::query()->where('mobile', '09120000011')->first();
            $this->seedOrders($sara, $ali, $admin);
            $this->seedReviews();
            $this->seedCoupons();
            $this->seedContent($admin);
            $this->seedSettings();
        });
    }

    private function seedCities(): void
    {
        $rows = [
            ['name' => 'تهران', 'province' => 'تهران', 'lat' => 35.7219, 'lng' => 51.3347, 'sort' => 1],
            ['name' => 'شیراز', 'province' => 'فارس', 'lat' => 29.5918, 'lng' => 52.5837, 'sort' => 2],
            ['name' => 'اصفهان', 'province' => 'اصفهان', 'lat' => 32.6546, 'lng' => 51.6680, 'sort' => 3],
            ['name' => 'مشهد', 'province' => 'خراسان رضوی', 'lat' => 36.2972, 'lng' => 59.6067, 'sort' => 4],
            ['name' => 'تبریز', 'province' => 'آذربایجان شرقی', 'lat' => 38.0962, 'lng' => 46.2738, 'sort' => 5],
        ];
        foreach ($rows as $row) {
            $this->cities[$row['name']] = City::query()->create($row);
        }
    }

    private function seedCategories(): void
    {
        $rows = [
            ['name' => 'خورشت‌ها', 'icon' => 'fire', 'sort' => 1],
            ['name' => 'پلو و چلو', 'icon' => 'square-3-stack-3d', 'sort' => 2],
            ['name' => 'کباب و گریل', 'icon' => 'bolt', 'sort' => 3],
            ['name' => 'آش و سوپ', 'icon' => 'beaker', 'sort' => 4],
            ['name' => 'کوکو و کتلت', 'icon' => 'rectangle-stack', 'sort' => 5],
            ['name' => 'سالاد و دوران', 'icon' => 'leaf', 'sort' => 6],
            ['name' => 'نان و شیرینی', 'icon' => 'cake', 'sort' => 7],
            ['name' => 'نوشیدنی', 'icon' => 'sparkles', 'sort' => 8],
        ];
        foreach ($rows as $row) {
            $this->categories[$row['name']] = Category::query()->create($row + ['slug' => slug_fa($row['name'])]);
        }
    }

    private function seedUsers(): User
    {
        $make = function (array $data, array $roles): User {
            $user = User::query()->create($data + ['status' => 'active', 'mobile_verified_at' => now(), 'password' => 'password']);
            foreach ($roles as $role) {
                $user->assignRole($role);
            }

            return $user;
        };

        $admin = $make(['name' => 'مدیر نوش‌جان', 'mobile' => '09120000001', 'email' => 'admin@nooshjan.ir', 'city_id' => $this->cities['تهران']->id], ['admin', 'customer']);

        $cooks = [
            ['name' => 'مریم احمدی', 'mobile' => '09120000002', 'kitchen_name' => 'آشپزخانهٔ مریم', 'city' => 'تهران', 'address' => 'تهران، پونک، خیابان سرو شرقی، پلاک ۴۸', 'lat' => 35.7757, 'lng' => 51.3450,
                'bio' => 'سی سال است که برای خانواده‌ام می‌پزم و حالا برای همسایه‌ها. همه‌چیز با روغن کم و مواد تازهٔ روز آماده می‌شود؛ قورمه‌سبزی من با سبزیِ خودم سرخ می‌شود و آش رشته‌ام کشک محلی دارد.',
                'specialties' => 'خورشت‌های سنتی، آش رشته، ته‌چین', 'modes' => ['pickup', 'courier'], 'payments' => ['cash', 'wallet', 'online'], 'fee' => 30000, 'free' => 350000, 'auto' => true],
            ['name' => 'نرگس رضایی', 'mobile' => '09120000003', 'kitchen_name' => 'آشپزخانهٔ نرگس', 'city' => 'تهران', 'address' => 'تهران، سعادت‌آباد، بلوار دریا، کوچهٔ نیلوفر، پلاک ۱۲', 'lat' => 35.7900, 'lng' => 51.3700,
                'bio' => 'کباب‌های خانگی با گوشت تازهٔ روز؛ هر سفارش را همان روز آماده می‌کنم. جوجه‌کباب زعفرانی من با مرغ خانگی ماکشیده در ماست است.',
                'specialties' => 'کباب خانگی، جوجه‌کباب، خورشت قیمه', 'modes' => ['courier'], 'payments' => ['wallet', 'online'], 'fee' => 35000, 'free' => null, 'auto' => false],
            ['name' => 'زهرا کریمی', 'mobile' => '09120000004', 'kitchen_name' => 'آشپزخانهٔ زهرا', 'city' => 'تهران', 'address' => 'تهران، ولیعصر، بالاتر از پارک‌وی، خیابان میرزایی، پلاک ۷', 'lat' => 35.7119, 'lng' => 51.3894,
                'bio' => 'عاشق آش‌ها و کوکوهای قدیمی‌ام. آش کشک و کوکو سیب‌زمینی من با تخم‌مرغٔ محلی و سبزی بازار روز است.',
                'specialties' => 'آش کشک، کوکو، دمی', 'modes' => ['pickup'], 'payments' => ['cash'], 'fee' => 30000, 'free' => null, 'auto' => false],
            ['name' => 'الهام موسوی', 'mobile' => '09120000005', 'kitchen_name' => 'آشپزخانهٔ الهام', 'city' => 'شیراز', 'address' => 'شیراز، معالی‌آباد، خیابان ۱۲، پلاک ۳۰', 'lat' => 29.6040, 'lng' => 52.5300,
                'bio' => 'شیرازی‌ام و کلم‌پلو و آش‌های شیرازی را همان‌طور که مادرم می‌پخت آماده می‌کنم؛ با گردوی تازه و سبزی شیرازی.',
                'specialties' => 'کلم‌پلو، آش کدو، شلهٔ زرد', 'modes' => ['pickup', 'courier'], 'payments' => ['cash', 'online'], 'fee' => 30000, 'free' => null, 'auto' => false],
            ['name' => 'فاطمه صادقی', 'mobile' => '09120000006', 'kitchen_name' => 'آشپزخانهٔ فاطمه', 'city' => 'اصفهان', 'address' => 'اصفهان، خیابان آمادگاه، کوچهٔ شهیدان، پلاک ۲۲', 'lat' => 32.6400, 'lng' => 51.6700,
                'bio' => 'غذاهای اصفهانی با دستور خانوادگی؛ خورشت آلو، پلو ماهی و بریانی در روزهای خاص.',
                'specialties' => 'خورشت آلو، پلو ماهی، بریانی', 'modes' => ['pickup'], 'payments' => ['cash'], 'fee' => 30000, 'free' => null, 'auto' => false],
            ['name' => 'سمیرا حسینی', 'mobile' => '09120000007', 'kitchen_name' => 'غذای سمیرا', 'city' => 'تهران', 'address' => 'تهران، تهرانپارس، خیابان هفتم، پلاک ۸۸', 'lat' => 35.7300, 'lng' => 51.4800,
                'bio' => 'غذاهای گیاهی و کم‌کالری برای روزهای شلوغ؛ همه‌چیز با روغن زیتون و بدون شکر اضافه.',
                'specialties' => 'گیاهی، کم‌کالری، خوراک لوبیا', 'modes' => ['pickup', 'courier'], 'payments' => ['cash', 'wallet', 'online'], 'fee' => 25000, 'free' => 300000, 'auto' => true],
        ];

        foreach ($cooks as $c) {
            $user = $make(['name' => $c['name'], 'mobile' => $c['mobile'], 'city_id' => $this->cities[$c['city']]->id], ['cook', 'customer']);
            $profile = CookProfile::query()->create([
                'user_id' => $user->id, 'kitchen_name' => $c['kitchen_name'], 'slug' => slug_fa($c['kitchen_name']), 'bio' => $c['bio'], 'specialties' => $c['specialties'],
                'city_id' => $this->cities[$c['city']]->id, 'address' => $c['address'], 'lat' => $c['lat'], 'lng' => $c['lng'],
                'national_id' => '00123'.str_pad((string) $user->id, 5, '0', STR_PAD_LEFT), 'sheba' => 'IR'.str_pad((string) random_int(1, 999999999), 24, '0', STR_PAD_LEFT),
                'card_number' => '60379971'.random_int(10000000, 99999999),
                'delivery_modes' => $c['modes'], 'payment_methods' => $c['payments'], 'delivery_fee' => $c['fee'], 'free_delivery_min' => $c['free'],
                'delivery_radius_km' => 8, 'preparation_minutes' => 45, 'auto_accept' => $c['auto'], 'is_open' => true, 'status' => 'approved', 'verified_at' => now()->subDays(60),
                'logo' => $this->seedImage("cooks/{$user->id}.jpg"), 'cover_image' => $this->seedImage("covers/{$user->id}.jpg"),
            ]);
            $this->cooks[$c['kitchen_name']] = $profile;
        }

        $courier = $make(['name' => 'رضا محمدی', 'mobile' => '09120000008', 'city_id' => $this->cities['تهران']->id], ['courier', 'customer']);
        CourierProfile::query()->create(['user_id' => $courier->id, 'vehicle_type' => 'motorcycle', 'plate_number' => '۱۲۳۴۵۶۷۸', 'national_id' => '0045678901', 'city_id' => $this->cities['تهران']->id, 'lat' => 35.7600, 'lng' => 51.3800, 'status' => 'approved', 'is_on_duty' => true, 'last_location_at' => now()]);

        $make(['name' => 'سارا کریمی', 'mobile' => '09120000010', 'email' => 'sara@example.com', 'city_id' => $this->cities['تهران']->id, 'wallet_balance' => 450000, 'loyalty_points' => 135], ['customer']);
        $make(['name' => 'علی رستمی', 'mobile' => '09120000011', 'city_id' => $this->cities['تهران']->id, 'wallet_balance' => 120000], ['customer']);
        $make(['name' => 'نگار احدی', 'mobile' => '09120000014', 'city_id' => $this->cities['شیراز']->id], ['customer']);

        // Applications waiting for admin review
        $pendingCook = $make(['name' => 'کاوه نادری', 'mobile' => '09120000012', 'city_id' => $this->cities['تهران']->id], ['customer']);
        CookProfile::query()->create(['user_id' => $pendingCook->id, 'kitchen_name' => 'آشپزخانهٔ کاوه', 'slug' => 'ashpazkhaneh-kaveh', 'bio' => 'شیرینی‌پز خانگی؛ کیک و شیرینی خشک برای مهمانی‌ها می‌پزم.', 'city_id' => $this->cities['تهران']->id, 'address' => 'تهران، تجریش، پلاک ۱۰', 'national_id' => '0098765432', 'sheba' => 'IR8201200100000012345678', 'delivery_modes' => ['pickup'], 'payment_methods' => ['cash'], 'status' => 'pending', 'is_open' => false]);
        $pendingCourier = $make(['name' => 'حسین یاری', 'mobile' => '09120000013', 'city_id' => $this->cities['تهران']->id], ['customer']);
        CourierProfile::query()->create(['user_id' => $pendingCourier->id, 'vehicle_type' => 'bicycle', 'national_id' => '0011122233', 'city_id' => $this->cities['تهران']->id, 'status' => 'pending']);

        return $admin;
    }

    private function seedDishes(): void
    {
        $defs = [
            'آشپزخانهٔ مریم' => [
                ['قورمه‌سبزی با گوشت', 'خورشت‌ها', 185000, 'سبزی تازهٔ سرخ‌شده با گوشت گوسفندی تازهٔ روز و لوبی قرمز؛ همان طعمی که از مادربزرگ به یاد دارید. با برنج زعفرانی سرو می‌شود.', 'گوشت گوسفندی، سبزی قورمه (گشنیز، جعفری، تره، شنبلیله)، لوبی قرمز، لیمو عمانی، پیاز، زعفران، برنج', [], ['traditional'], 0, 620],
                ['خورشت فسنجان با مرغ', 'خورشت‌ها', 165000, 'فسنجان گردوی تازهٔ مازندران با مرغ خانگی؛ غلیظ، با رب انار اصیل.', 'گردوی تازه، مرغ خانگی، رب انار، پیاز، دارچین', ['آجیل'], ['traditional'], 0, 540],
                ['آش رشته', 'آش و سوپ', 95000, 'آش رشتهٔ مجلسی با کشک محلی، نعنا‌داغ و سیر داغ؛ سیرکننده و کاملاً گیاهی.', 'سبزی آش، رشتهٔ آش، کشک، نخود، لوبیا، عدس، نعنا، سیر', ['گلوتن', 'لبنیات'], ['vegetarian'], 0, 410],
                ['ته‌چین مرغ', 'پلو و چلو', 145000, 'ته‌چین مرغ با بادمجان سرخ‌شده، زرشک و خلال پسته؛ لایهٔ تهِ ترد و طلایی.', 'برنج، مرغ، بادمجان، ماست، زعفران، زرشک، پسته', ['لبنیات', 'آجیل'], ['traditional'], 0, 580],
                ['کوکو سبزی', 'کوکو و کتلت', 85000, 'کوکو سبزی با تخم‌مرغٔ محلی و سبزی تازهٔ بازار؛ با نان تازه و گوجه.', 'سبزی کوکو، تخم‌مرغ، آرد نخودچی، گردو، زرشک، ادویه', ['تخم‌مرغ', 'آجیل'], ['vegetarian'], 0, 320],
                ['کلوچهٔ زنجبیلی عسلی (بستهٔ ۱۲ عددی)', 'نان و شیرینی', 120000, 'کلوچهٔ زنجبیلی نرم با عسل و دارچین؛ همراه عالی برای چای عصرانه.', 'آرد گندم، عسل، زنجبیل تازه، دارچین، جوانهٔ گندم', ['گلوتن'], ['vegetarian'], 0, 240],
            ],
            'آشپزخانهٔ نرگس' => [
                ['کباب کوبیدهٔ خانگی', 'کباب و گریل', 210000, 'کوبیدهٔ گوشت گوسالهٔ تازهٔ چرخ‌کرده با پیاز رنده‌شده؛ روی چلو زعفرانی با گوجهٔ کبابی.', 'گوشت گوسالهٔ چرخ‌کرده، پیاز، زعفران، برنج، گوجه، دارچین', [], [], 1, 720],
                ['جوجه‌کباب زعفرانی', 'کباب و گریل', 195000, 'جوجهٔ خانگی ماکشیده در زعفران و ماست؛ با برنج و کرهٔ محلی.', 'مرغ خانگی، زعفران، ماست، لیموترش، برنج، کره', ['لبنیات'], [], 0, 680],
                ['خورشت قیمه', 'خورشت‌ها', 150000, 'قیمه با سیب‌زمینی سرخ‌کردهٔ ترد و لیمو عمانی؛ غلیظ و خانگی.', 'گوشت گوساله، نخود، سیب‌زمینی، گوجه، لیمو عمانی، پیاز', [], ['traditional'], 0, 560],
                ['سالاد شیرازی', 'سالاد و دوران', 65000, 'خیار، گوجه و پیاز ریزخورش با آب‌غوره؛ تازه و سبک.', 'خیار، گوجه، پیاز، آب‌غوره، نعنا', [], ['vegetarian', 'vegan', 'gluten_free', 'low_calorie'], 0, 90],
                ['دوغ خانگی گازدار (۱ لیتر)', 'نوشیدنی', 45000, 'دوغ گازدار خانگی با نعنا و گلپر؛ خنک و طبیعی.', 'ماست محلی، آب، نمک، نعنا، گلپر', ['لبنیات'], ['vegetarian', 'gluten_free'], 0, 60],
                ['ته‌چین بادمجان', 'پلو و چلو', 135000, 'ته‌چین بادمجان با زعفران و ماست؛ مناسب یک شام سبک با سالاد شیرازی.', 'برنج، بادمجان، ماست، زعفران، نعنا', ['لبنیات'], ['vegetarian'], 0, 520],
            ],
            'آشپزخانهٔ زهرا' => [
                ['دمی گوجه‌سبز', 'پلو و چلو', 140000, 'استانبولی پلو با گوجه‌سبز تازه، گوشت چرخ‌کرده و خلال پسته؛ عطر بهار.', 'برنج، گوجه‌سبز، گوشت چرخ‌کرده، پیاز، شکر، پسته', ['آجیل'], [], 0, 590],
                ['خورشت بامیه', 'خورشت‌ها', 145000, 'بامیهٔ تازه با گوشت گوساله و رب گوجهٔ خانگی؛ غلیظ و معطر.', 'بامیه، گوشت گوساله، رب گوجه، پیاز، لیموترش', [], [], 0, 480],
                ['آش کشک', 'آش و سوپ', 90000, 'آش کشک با سبزی تازه، نعنا‌داغ و سیر داغ؛ کشک محلی و بدون additives.', 'سبزی آش، کشک، نخود، عدس، رشتهٔ آش، نعنا، سیر', ['لبنیات', 'گلوتن'], ['vegetarian'], 0, 380],
                ['کوکو سیب‌زمینی', 'کوکو و کتلت', 75000, 'کوکو سیب‌زمینی با تخم‌مرغٔ محلی و کمی زردچوبه؛ ترد از بیرون، نرم از داخل.', 'سیب‌زمینی، تخم‌مرغ، آرد، زردچوبه، فلفل', ['تخم‌مرغ', 'گلوتن'], ['vegetarian'], 1, 300],
                ['حلیم بادمجان', 'سالاد و دوران', 65000, 'بادمجان کبابی با کشک، گردو و نعنا‌داغ؛ به‌عنوان پیش‌غذا یا دوران.', 'بادمجان، کشک، گردو، نعنا، سیر', ['لبنیات', 'آجیل'], ['vegetarian', 'gluten_free'], 0, 210],
                ['ماست‌موسیخانی با نان سنگک', 'سالاد و دوران', 70000, 'ماست چکیده با خیار، گردو و گلپر؛ با نان سنگک تازه.', 'ماست چکیده، خیار، گردو، گلپر، نان سنگک', ['لبنیات', 'آجیل', 'گلوتن'], ['vegetarian'], 0, 260],
            ],
            'آشپزخانهٔ الهام' => [
                ['کلم‌پلو شیرازی', 'پلو و چلو', 155000, 'کلم‌پلو با گوشت چرخ‌کرده، سبزی شیرازی و گردوی تازه؛ دستور مادرم.', 'برنج، کلم، گوشت چرخ‌کرده، سبزی شیرازی، گردو', ['آجیل'], ['traditional'], 0, 610],
                ['آش کدو حلوایی', 'آش و سوپ', 85000, 'آش کدو حلوایی شیرازی با لوبیا، برنج و نعنا؛ شیرین و مقوی.', 'کدو حلوایی، برنج، لوبیا، عدس، نعنا، پیاز', [], ['vegetarian', 'vegan', 'traditional'], 0, 330],
                ['کوکو لوبیا', 'کوکو و کتلت', 78000, 'کوکو لوبیا سبز با تخم‌مرغ و ادویهٔ شیرازی؛ با نان و گوجه.', 'لوبیا سبز، تخم‌مرغ، آرد، ادویه', ['تخم‌مرغ', 'گلوتن'], ['vegetarian'], 0, 290],
                ['شلهٔ زرد (پرس ۳۰۰ گرمی)', 'نان و شیرینی', 95000, 'دسر سنتی شیراز با گلاب، زعفران و خلال بادام؛ سرد سرو شود.', 'گندم، شکر، گلاب، زعفران، بادام', ['آجیل', 'گلوتن'], ['vegetarian'], 0, 410],
                ['سالاد شیرازیٔ ویژه', 'سالاد و دوران', 55000, 'سالاد شیرازی با خیار بی‌دانه، آب‌غورهٔ محلی و نعنأ تازه.', 'خیار، گوجه، پیاز، آب‌غوره، نعنا', [], ['vegetarian', 'vegan', 'gluten_free', 'low_calorie'], 0, 80],
            ],
            'آشپزخانهٔ فاطمه' => [
                ['خورشت آلو اصفهان', 'خورشت‌ها', 160000, 'آلوی خوشه‌ای با گوشت گوساله و شکر؛ شیرین‌تر از رسم اصفهان نمی‌شود!', 'آلوی خوشه‌ای، گوشت گوساله، شکر، پیاز، دارچین', [], ['traditional'], 0, 520],
                ['پلو ماهی', 'پلو و چلو', 190000, 'ماهی کپور سرخ‌شده با برنج و سبزی؛ غذای شب عید در خانهٔ ما.', 'ماهی کپور، برنج، سبزی، زعفران، سیر', ['ماهی'], [], 0, 640],
                ['بریانی اصفهانی (پرس کوچک)', 'کباب و گریل', 250000, 'برگ‌های نان با مخلوط گوشت و دارچین؛ با ماست و نان تازه.', 'گوشت گوساله، دارچین، نان، ماست', ['گلوتن', 'لبنیات'], [], 1, 700],
                ['ماست و خیار با گردو', 'سالاد و دوران', 60000, 'ماست محلی با خیار، گردو و گلپر؛ ساده و خوشمزه.', 'ماست، خیار، گردو، گلپر', ['لبنیات', 'آجیل'], ['vegetarian', 'gluten_free'], 0, 180],
            ],
            'غذای سمیرا' => [
                ['استانبولی پلو با سویا', 'پلو و چلو', 95000, 'استانبولی پلو گیاهی با سویا، گوجه‌سبز و خلال پسته؛ پروتئین گیاهی کامل.', 'برنج، سویا، گوجه‌سبز، پیاز، پسته', ['سویا', 'آجیل'], ['vegetarian'], 0, 470],
                ['خورشت آلو با مرغ', 'خورشت‌ها', 150000, 'آلوی قرمز با مرغ خانگی و شکر؛ شیرین‌ورزهٔ خانگی.', 'آلو، مرغ، شکر، پیاز، زعفران', [], [], 0, 500],
                ['خوراک لوبیا سبز', 'خورشت‌ها', 115000, 'لوبیای سبز تازه با گوجه و سیب‌زمینی؛ کاملاً گیاهی و بدون گلوتن.', 'لوبیا سبز، گوجه، سیب‌زمینی، پیاز، ادویه', [], ['vegetarian', 'vegan', 'gluten_free', 'low_calorie'], 0, 350],
                ['سوپ جو با قارچ', 'آش و سوپ', 70000, 'سوپ جو با قارچ و سبزی؛ با نان سنگک تازه.', 'جو، قارچ، هویج، پیاز، سبزی', ['گلوتن'], ['vegetarian'], 0, 260],
                ['سبزی‌پلو با ماهی', 'پلو و چلو', 165000, 'سبزی‌پلو با فیلهٔ ماهی سرخ‌شده و زعفران؛ سبک و معطر.', 'برنج، سبزی، فیلهٔ ماهی، زعفران، سیر', ['ماهی'], [], 0, 560],
            ],
        ];

        foreach ($defs as $kitchen => $rows) {
            $cook = $this->cooks[$kitchen];
            foreach ($rows as [$name, $cat, $price, $desc, $ingredients, $allergens, $dietary, $spice, $cal]) {
                $slug = slug_fa($name);
                $image = $this->seedImage("food/{$slug}.jpg");
                $dish = Dish::query()->create([
                    'cook_id' => $cook->id, 'category_id' => $this->categories[$cat]->id, 'name' => $name, 'slug' => $slug, 'description' => $desc,
                    'ingredients' => $ingredients, 'allergens' => $allergens, 'dietary' => $dietary, 'spice_level' => $spice, 'images' => $image ? [$image] : [],
                    'price' => $price, 'calories' => $cal, 'prep_minutes' => 45, 'serving_desc' => 'هر پرس برای یک نفر، با نان تازه', 'status' => 'approved', 'approved_at' => now()->subDays(40),
                    'is_active' => true, 'sales_count' => random_int(5, 60),
                ]);
                $this->dishes[$kitchen][$name] = $dish;
            }
        }
    }

    private function seedMenu(): void
    {
        $today = today();
        $defs = [
            'آشپزخانهٔ مریم' => [
                ['قورمه‌سبزی با گوشت', 3, '13:00', '16:00', null, 'امروز با گوشت تادهٔ روز و لیموی عمانی تازه'],
                ['آش رشته', 6, '12:30', '16:00', null, null],
                ['کلوچهٔ زنجبیلی عسلی (بستهٔ ۱۲ عددی)', 10, '13:00', '20:00', null, null],
                ['خورشت فسنجان با مرغ', 1, '18:00', '21:00', 1, 'فقط یک پرس باقی مانده!'],
            ],
            'آشپزخانهٔ نرگس' => [
                ['کباب کوبیدهٔ خانگی', 8, '12:30', '15:30', null, 'گوشت تازهٔ صبح'],
                ['جوجه‌کباب زعفرانی', 5, '12:30', '15:30', null, null],
                ['خورشت قیمه', 6, '18:00', '21:30', null, null],
                ['سالاد شیرازی', 12, '12:30', '21:30', null, null],
            ],
            'آشپزخانهٔ زهرا' => [
                ['آش کشک', 5, '12:00', '15:00', null, null],
                ['کوکو سیب‌زمینی', 4, '12:00', '16:00', null, null],
                ['ماست‌موسیخانی با نان سنگک', 7, '12:00', '19:00', null, null],
                ['دمی گوجه‌سبز', 1, '18:30', '21:00', 1, null],
            ],
            'آشپزخانهٔ الهام' => [
                ['کلم‌پلو شیرازی', 6, '12:30', '16:00', null, null],
                ['آش کدو حلوایی', 4, '12:30', '18:00', null, null],
                ['شلهٔ زرد (پرس ۳۰۰ گرمی)', 9, '12:30', '20:00', null, null],
            ],
            'آشپزخانهٔ فاطمه' => [
                ['خورشت آلو اصفهان', 4, '13:00', '16:00', null, null],
                ['ماست و خیار با گردو', 8, '13:00', '20:00', null, null],
            ],
            'غذای سمیرا' => [
                ['خوراک لوبیا سبز', 7, '12:00', '14:00', null, 'منوی گیاهی امروز'],
                ['استانبولی پلو با سویا', 5, '12:00', '14:00', null, null],
                ['سوپ جو با قارچ', 6, '18:00', '21:00', null, null],
                ['سبزی‌پلو با ماهی', 2, '18:00', '21:00', 1, null],
            ],
        ];

        // Time-aware demo: a menu whose ready window has already passed today (with a 20-minute margin so it
        // stays orderable for a while) is served tomorrow instead, so the storefront never looks empty.
        $tomorrow = $today->copy()->addDay();
        $cutoff = now()->addMinutes(20)->format('H:i:s');

        foreach ($defs as $kitchen => $rows) {
            $cook = $this->cooks[$kitchen];
            foreach ($rows as [$dishName, $portions, $from, $until, $hasTomorrow, $note]) {
                $dish = $this->dishes[$kitchen][$dishName];
                $firstDate = $cutoff >= $until ? $tomorrow : $today;
                MenuItem::query()->create([
                    'cook_id' => $cook->id, 'dish_id' => $dish->id, 'serve_date' => $firstDate->toDateString(), 'ready_from' => $from, 'ready_until' => $until,
                    'portions_total' => $portions, 'price' => $dish->price, 'note' => $note, 'status' => 'available', 'photo' => $note ? $this->seedImage("menus/{$dish->slug}.jpg") : null,
                ]);
                if ($hasTomorrow && $firstDate->isSameDay($tomorrow)) {
                    continue; // the main item already rolled to tomorrow
                }
                if ($hasTomorrow) {
                    MenuItem::query()->create([
                        'cook_id' => $cook->id, 'dish_id' => $dish->id, 'serve_date' => $today->copy()->addDay()->toDateString(), 'ready_from' => $from, 'ready_until' => $until,
                        'portions_total' => $portions + 2, 'price' => $dish->price, 'status' => 'available',
                    ]);
                }
            }
        }

        // Weekly recurring template for Maryam's Ghormeh Sabzi (Saturdays, Mondays, Wednesdays = Jalali day indexes 0, 2, 4)
        MenuItem::query()->create([
            'cook_id' => $this->cooks['آشپزخانهٔ مریم']->id, 'dish_id' => $this->dishes['آشپزخانهٔ مریم']['قورمه‌سبزی با گوشت']->id,
            'serve_date' => $today->toDateString(), 'ready_from' => '13:00', 'ready_until' => '16:00', 'portions_total' => 4, 'price' => 185000,
            'status' => 'available', 'is_recurring' => true, 'repeat_days' => [0, 2, 4],
        ]);
    }

    private function seedOrders(?User $sara, ?User $ali, User $admin): void
    {
        $sara ??= User::query()->create(['name' => 'سارا کریمی', 'mobile' => '09120000010', 'password' => 'password', 'city_id' => $this->cities['تهران']->id, 'wallet_balance' => 450000]);
        $sara->assignRole('customer');
        Address::query()->firstOrCreate(['user_id' => $sara->id], [
            'label' => 'خانه', 'recipient_name' => $sara->name, 'recipient_mobile' => $sara->mobile, 'city_id' => $this->cities['تهران']->id,
            'address' => 'تهران، سعادت‌آباد، بلوار کوهستان، خیابان بنفشه، پلاک ۲۱، واحد ۳', 'postal_code' => '1998765432', 'lat' => 35.7820, 'lng' => 51.3760, 'is_default' => true,
        ]);

        $address = Address::query()->where('user_id', $sara->id)->first();
        $courier = User::query()->where('mobile', '09120000008')->first();

        // 1) Completed cash pickup order from Maryam, 5 days ago
        $o1 = $this->order($sara, $this->cooks['آشپزخانهٔ مریم'], ['قورمه‌سبزی با گوشت' => 2], OrderStatus::Completed, 'cash', 'pickup', now()->subDays(5)->setTime(11, 20), null, $address);
        // 2) Delivered online courier order from Narges, 2 days ago (courier Reza), unrated
        $o2 = $this->order($sara, $this->cooks['آشپزخانهٔ نرگس'], ['کباب کوبیدهٔ خانگی' => 1, 'سالاد شیرازی' => 1], OrderStatus::Delivered, 'online', 'courier', now()->subDays(2)->setTime(12, 5), $courier, $address);
        // 3) On the way, paid online, courier assigned – today
        $o3 = $this->order($sara, $this->cooks['آشپزخانهٔ نرگس'], ['جوجه‌کباب زعفرانی' => 2], OrderStatus::OnTheWay, 'online', 'courier', now()->subMinutes(95), $courier, $address);
        // 4) Pending, cash pickup – today (waiting for cook)
        $o4 = $this->order($sara, $this->cooks['آشپزخانهٔ زهرا'], ['آش کشک' => 1, 'کوکو سیب‌زمینی' => 1], OrderStatus::Pending, 'cash', 'pickup', now()->subMinutes(12), null, $address);
        // 5) Cancelled
        $o5 = $this->order($sara, $this->cooks['غذای سمیرا'], ['خوراک لوبیا سبز' => 1], OrderStatus::Cancelled, 'wallet', 'pickup', now()->subDays(9), null, $address, 'لغو توسط مشتری');
        // 6) Pending online order with a pending payment (payment not completed)
        $o6 = $this->order($ali, $this->cooks['آشپزخانهٔ مریم'], ['آش رشته' => 2], OrderStatus::Pending, 'online', 'pickup', now()->subMinutes(4), null, null);

        // History for the on-the-way order
        $o3->update(['history' => [
            ['status' => 'pending', 'at' => now()->subMinutes(95)->toDateTimeString(), 'by' => 'user', 'note' => 'سفارش ثبت شد'],
            ['status' => 'paid', 'at' => now()->subMinutes(94)->toDateTimeString(), 'by' => 'system', 'note' => null],
            ['status' => 'accepted', 'at' => now()->subMinutes(90)->toDateTimeString(), 'by' => 'system', 'note' => 'تأیید خودکار'],
            ['status' => 'preparing', 'at' => now()->subMinutes(70)->toDateTimeString(), 'by' => 'user', 'note' => null],
            ['status' => 'ready', 'at' => now()->subMinutes(25)->toDateTimeString(), 'by' => 'user', 'note' => null],
            ['status' => 'courier_assigned', 'at' => now()->subMinutes(20)->toDateTimeString(), 'by' => 'system', 'note' => 'پیک: رضا محمدی'],
            ['status' => 'on_the_way', 'at' => now()->subMinutes(10)->toDateTimeString(), 'by' => 'user', 'note' => null],
        ], 'accepted_at' => now()->subMinutes(90), 'ready_marked_at' => now()->subMinutes(25), 'courier_assigned_at' => now()->subMinutes(20), 'payment_status' => 'paid', 'paid_at' => now()->subMinutes(94)]);

        // Payments for the online orders
        foreach ([$o2, $o3, $o6] as $order) {
            Payment::query()->create([
                'group_id' => $order->group_id, 'user_id' => $order->user_id, 'payable_type' => 'order_group', 'amount' => $order->total, 'driver' => 'sandbox',
                'status' => $order === $o6 ? 'pending' : 'paid', 'token' => Str::random(48), 'reference' => $order === $o6 ? null : 'SANDBOX-'.now()->format('ymdHis'),
                'card_pan' => $order === $o6 ? null : '****-****-****-4821', 'paid_at' => $order === $o6 ? null : $order->created_at,
            ]);
        }
        // Wallet transactions for the cancelled wallet order
        WalletTransaction::query()->create(['user_id' => $sara->id, 'amount' => -115000, 'type' => 'payment', 'balance_after' => 565000, 'description' => 'پرداخت سفارش از کیف پول', 'order_id' => $o5->id, 'created_at' => now()->subDays(9)]);
        WalletTransaction::query()->create(['user_id' => $sara->id, 'amount' => 115000, 'type' => 'refund', 'balance_after' => 680000, 'description' => 'بازگشت وجه سفارش '.$o5->number, 'order_id' => $o5->id, 'created_at' => now()->subDays(9)->addMinutes(5)]);
        WalletTransaction::query()->create(['user_id' => $sara->id, 'amount' => 500000, 'type' => 'topup', 'balance_after' => 450000, 'description' => 'شارژ کیف پول از درگاه پرداخت', 'created_at' => now()->subDays(20)]);

        // Background orders for other customers (stats, payouts)
        $others = User::query()->where('mobile', '09120000014')->first();
        $cookKeys = array_keys($this->cooks);
        for ($i = 0; $i < 14; $i++) {
            $kitchen = $cookKeys[$i % count($cookKeys)];
            $dishName = array_key_first($this->dishes[$kitchen]);
            $status = [OrderStatus::Completed, OrderStatus::Completed, OrderStatus::Delivered, OrderStatus::OnTheWay, OrderStatus::Preparing][$i % 5];
            $this->order($i % 2 ? $others : $ali, $this->cooks[$kitchen], [$dishName => random_int(1, 2)], $status, ['cash', 'online', 'wallet'][$i % 3], ['pickup', 'courier'][$i % 2], now()->subDays($i + 1)->setTime(12, 30), $i % 2 ? $courier : null, null);
        }

        // Favourites
        Favorite::query()->create(['user_id' => $sara->id, 'favorable_type' => Dish::class, 'favorable_id' => $this->dishes['آشپزخانهٔ مریم']['قورمه‌سبزی با گوشت']->id]);
        Favorite::query()->create(['user_id' => $sara->id, 'favorable_type' => CookProfile::class, 'favorable_id' => $this->cooks['آشپزخانهٔ مریم']->id]);
        $this->cooks['آشپزخانهٔ مریم']->increment('followers_count');

        $admin->forceFill(['last_active_at' => now()])->saveQuietly();
    }

    private function order(User $customer, CookProfile $cook, array $items, OrderStatus $status, string $payment, string $mode, Carbon $at, ?User $courier, ?Address $address, ?string $cancelReason = null): Order
    {
        $kitchen = $cook->kitchen_name;
        $subtotal = 0;
        $lines = [];
        foreach ($items as $dishName => $qty) {
            $dish = $this->dishes[$kitchen][$dishName] ?? null;
            if (! $dish) {
                continue;
            }
            $subtotal += $dish->price * $qty;
            $lines[] = [$dish, $qty];
        }

        $fee = $mode === 'courier' ? ($cook->delivery_fee ?: 35000) : 0;
        $commission = (int) round($subtotal * $cook->commissionRate() / 100);
        $serveDate = $at->copy()->startOfDay();

        $order = Order::query()->create([
            'group_id' => (string) Str::uuid(),
            'number' => 'NJ-'.$at->format('ymd').'-'.random_int(1000, 9999),
            'user_id' => $customer->id,
            'cook_id' => $cook->id,
            'courier_id' => $courier?->id,
            'status' => $status->value,
            'delivery_mode' => $mode,
            'payment_method' => $payment,
            'payment_status' => $payment === 'cash' ? ($status === OrderStatus::Completed ? 'paid' : 'unpaid') : (in_array($status, [OrderStatus::Pending]) && $payment === 'online' ? 'unpaid' : 'paid'),
            'subtotal' => $subtotal,
            'discount' => 0,
            'delivery_fee' => $fee,
            'total' => $subtotal + $fee,
            'commission' => $commission,
            'cook_payout' => $subtotal - $commission,
            'address' => $mode === 'courier' ? $address?->toSnapshot() : ['label' => 'تحویل حضوری', 'recipient_name' => $customer->name, 'recipient_mobile' => $customer->mobile, 'city' => $cook->city?->name, 'address' => $cook->address, 'lat' => $cook->lat, 'lng' => $cook->lng],
            'recipient_name' => $address?->recipient_name ?: $customer->name,
            'recipient_mobile' => $address?->recipient_mobile ?: $customer->mobile,
            'note' => null,
            'cancel_reason' => $cancelReason,
            'cancelled_by' => $cancelReason ? 'user' : null,
            'cancelled_at' => $cancelReason ? $at->copy()->addMinutes(10) : null,
            'serve_date' => $serveDate,
            'ready_at' => $serveDate->copy()->setTime(13, 0),
            'accepted_at' => $status !== OrderStatus::Pending ? $at->copy()->addMinutes(5) : null,
            'ready_marked_at' => in_array($status, [OrderStatus::Ready, OrderStatus::OnTheWay, OrderStatus::Delivered, OrderStatus::Completed]) ? $at->copy()->addMinutes(50) : null,
            'courier_assigned_at' => $courier ? $at->copy()->addMinutes(55) : null,
            'delivered_at' => in_array($status, [OrderStatus::Delivered, OrderStatus::Completed]) ? $at->copy()->addMinutes(80) : null,
            'completed_at' => $status === OrderStatus::Completed ? $at->copy()->addHours(3) : null,
            'paid_at' => $payment !== 'cash' ? $at->copy()->addMinutes(2) : ($status === OrderStatus::Completed ? $at->copy()->addMinutes(80) : null),
            'cash_collected' => $payment === 'cash' && $status === OrderStatus::Completed,
            'history' => [['status' => 'pending', 'at' => $at->toDateTimeString(), 'by' => 'user', 'note' => 'سفارش ثبت شد']],
            'created_at' => $at,
            'updated_at' => $at,
        ]);

        foreach ($lines as [$dish, $qty]) {
            OrderItem::query()->create(['order_id' => $order->id, 'menu_item_id' => null, 'dish_id' => $dish->id, 'name' => $dish->name, 'image' => $dish->images[0] ?? null, 'price' => $dish->price, 'qty' => $qty, 'total' => $dish->price * $qty, 'created_at' => $at, 'updated_at' => $at]);
        }

        if (in_array($status, [OrderStatus::Delivered, OrderStatus::Completed])) {
            $cook->increment('orders_count');
            $courier?->courierProfile?->increment('deliveries_count');
        }

        return $order;
    }

    private function seedReviews(): void
    {
        $sara = User::query()->where('mobile', '09120000010')->first();
        $ali = User::query()->where('mobile', '09120000011')->first();
        $negin = User::query()->where('mobile', '09120000014')->first();
        $rows = [
            [$sara, 'آشپزخانهٔ مریم', 5, 'قورمه‌سبزی', 'واقعاً طعم خانگی داشت؛ سبزی‌اش تازه بود و با برنج زعفرانی سرو شد. بسته‌بندی تمیز و هنوز گرم بود.'],
            [$ali, 'آشپزخانهٔ مریم', 4, 'آش رشته', 'آش رشتهٔ عالی، فقط کمی برای ذائقهٔ من شور بود. کشکش خیلی خوب بود.'],
            [$negin, 'آشپزخانهٔ الهام', 5, 'کلم‌پلو', 'کلم‌پلوی واقعاً شیرازی! سبزی‌اش تازه بود و با گردو سرو شد. حتماً دوباره سفارش می‌دهم.'],
            [$sara, 'آشپزخانهٔ نرگس', 5, 'کباب کوبیده', 'کباب‌ها گرم و آبدار بودند و گوجهٔ کبابی عالی. پیک هم خیلی سریع رسید.'],
            [$ali, 'آشپزخانهٔ زهرا', 4, 'کوکو سیب‌زمینی', 'کوکو ترد و خوشمزه بود. مقدارش برای قیمت مناسب است.'],
            [$negin, 'غذای سمیرا', 5, 'خوراک لوبیا سبز', 'برای یک روز رژیمی عالی بود؛ سبک و باروغن کم.'],
        ];
        foreach ($rows as $i => [$user, $kitchen, $rating, $title, $comment]) {
            if (! $user) {
                continue;
            }
            $cook = $this->cooks[$kitchen];
            $dishName = array_key_first(array_filter($this->dishes[$kitchen], fn ($d) => str_contains($d->name, $title)));
            $dishName ??= array_key_first($this->dishes[$kitchen]);
            $order = $this->order($user, $cook, [$dishName => 1], OrderStatus::Completed, 'cash', 'pickup', now()->subDays(15 + $i)->setTime(12, 30), null, null);
            $order->update(['is_rated' => true]);
            Review::query()->create([
                'order_id' => $order->id, 'user_id' => $user->id, 'cook_id' => $cook->id, 'rating' => $rating,
                'food_rating' => $rating, 'packaging_rating' => min(5, $rating + ($rating < 5 ? 1 : 0)), 'comment' => $comment,
                'status' => 'approved', 'created_at' => $order->completed_at,
            ]);
        }
        foreach ($this->cooks as $cook) {
            ReviewController::recalculateCookRating($cook->id);
        }
    }

    private function seedCoupons(): void
    {
        Coupon::query()->create(['code' => 'WELCOME20', 'type' => 'percent', 'value' => 20, 'min_order' => 150000, 'max_discount' => 60000, 'per_user_limit' => 1, 'first_order_only' => true, 'is_active' => true, 'expires_at' => now()->addMonths(6)]);
        Coupon::query()->create(['code' => 'NOOSHJAN', 'type' => 'fixed', 'value' => 30000, 'min_order' => 200000, 'per_user_limit' => 3, 'is_active' => true, 'expires_at' => now()->addMonths(3)]);
        Coupon::query()->create(['code' => 'MARYAM10', 'type' => 'percent', 'value' => 10, 'min_order' => 100000, 'max_discount' => 30000, 'per_user_limit' => 5, 'cook_id' => $this->cooks['آشپزخانهٔ مریم']->id, 'is_active' => true]);
        Coupon::query()->create(['code' => 'EXPIRED', 'type' => 'fixed', 'value' => 50000, 'per_user_limit' => 1, 'is_active' => false, 'expires_at' => now()->subDays(3)]);
    }

    private function seedContent(User $admin): void
    {
        $p = fn (array $data) => Post::query()->create($data + ['author_id' => $admin->id, 'status' => 'published', 'published_at' => now()->subDays(random_int(1, 20))]);
        $p(['type' => 'recipe', 'title' => 'قورمه‌سبزی خوشمزه در ۵ گام؛ رازهای خانم مریم', 'slug' => 'ghormeh-sabzi-5-steps', 'excerpt' => 'سبزی را چطور سرخ کنیم که تلخ نشود؟ چه زمانی لوبیا را اضافه کنیم؟ خانم مریم از آشپزخانهٔ مریم رازهایش را می‌گوید.', 'tags' => ['قورمه‌سبزی', 'خورشت', 'سنتی'], 'cover' => $this->seedImage('posts/ghormeh.jpg'), 'prep_minutes' => 30, 'cook_minutes' => 150, 'servings' => 4,
            'ingredients' => ['گوشت خورشتی ۵۰۰ گرم', 'سبزی قورمه ۷۰۰ گرم (گشنیز، جعفری، تره، شنبلیله)', 'لوبی قرمز خیس‌شده ۱۵۰ گرم', 'لیمو عمانی ۴ عدد', 'پیاز متوسط ۲ عدد', 'زعفران ساییده و نمک و فلفل'],
            'steps' => ['لوبیا را از شب قبل خیس کنید و ۲۰ دقیقه بپزید تا نیم‌پز شود.', 'سبزی را خرد کنید و با کمی روغن روی حرارت ملایم ۳۰ تا ۴۰ دقیقه تفت دهید تا عطرش بلند شود؛ عجله نکنید، این مهم‌ترین گام است.', 'پیاز را طلایی سرخ کنید، گوشت را اضافه کنید و با زردچوبه تفت دهید تا رنگش عوض شود.', 'سبزی، لوبیا، لیمو عمانی و گوجهٔ رنده‌شده را اضافه کنید، آب جوش بریزید و روی شعلهٔ کم ۲ ساعت بگذارید.', 'نمک را در نیم ساعت آخر اضافه کنید و با برنج زعفرانی سرو کنید.'],
            'body' => '<p>قورمه‌سبزی شاه خورشت‌های ایرانی است و هر خانواده راز خودش را دارد. در این دستور، خانم مریم از آشپزخانهٔ مریم روش خودش را قدم‌به‌قدم توضیح می‌دهد.</p><h2>چرا سبزی را جدا سرخ می‌کنیم؟</h2><p>سبزی قورمه باید روی حرارت ملایم و زمان کافی تفت بخورد تا عطرش آزاد شود و رنگ خورشت بماند. سرخ‌کردن عجولانه باعث تلخ‌شدن خورشت می‌شود.</p><blockquote>نکتهٔ خانم مریم: اگر وقت ندارید، سبزی را از شب قبل سرخ کنید و در یخچال بگذارید.</blockquote><h2>زمان‌بندی</h2><ul><li>آماده‌سازی: ۳۰ دقیقه</li><li>پخت: حدود ۲ ساعت</li></ul>']);
        $p(['type' => 'recipe', 'title' => 'ته‌چین مرغ با تهِ ترد؛ آموزش تصویری', 'slug' => 'tah-chin-morgh', 'excerpt' => 'لایهٔ طلایی و ترد ته‌چین با ماست و زعفران؛ همراه با سس زرشک.', 'tags' => ['ته‌چین', 'مرغ'], 'cover' => $this->seedImage('posts/tahchin.jpg'), 'prep_minutes' => 40, 'cook_minutes' => 90, 'servings' => 6,
            'ingredients' => ['برنج ۳ پیمانه', 'مرغ ۷۰۰ گرم', 'ماست چکیده ۲۰۰ گرم', 'زعفران ۱ قاشق چای‌خوری', 'بادمجان ۲ عدد', 'زرشک و خلال پسته'],
            'steps' => ['مرغ را با پیاز و زعفران بپزید و ریش‌ریش کنید.', 'برنج را تا نیمه بپزید و آبکش کنید.', 'ماست، زعفران، کمی برنج و زردهٔ تخم‌مرغ را مخلوط کنید؛ این لایهٔ ته است.', 'در قابلمه روغن بریزید، لایهٔ ته را بگذارید، سپس برنج و مرغ را لایه‌لایه اضافه کنید و روی شعلهٔ ملایم ۴۵ دقیقه دم بکشید.'],
            'body' => '<p>ته‌چین یکی از آن غذاهایی است که ظاهرش به اندازهٔ طعمش مهم است. با این روش تهِ شما ترد و طلایی می‌شود.</p>']);
        $p(['type' => 'recipe', 'title' => 'آش رشتهٔ مجلسی برای روزهای سرد', 'slug' => 'ash-reshteh-majlesi', 'excerpt' => 'با کشک محلی، نعنا‌داغ و سیر داغ؛ سیرکننده و گیاهی.', 'tags' => ['آش', 'گیاهی'], 'cover' => $this->seedImage('posts/ash.jpg'), 'prep_minutes' => 30, 'cook_minutes' => 120, 'servings' => 6,
            'ingredients' => ['سبزی آش ۵۰۰ گرم', 'رشتهٔ آش ۲۰۰ گرم', 'نخود و لوبیا و عدس از هرکدام ۵۰ گرم', 'کشک ۲۰۰ گرم', 'نعنا و سیر برای داغ'],
            'steps' => ['حبوبات خیس‌شده را بپزید.', 'سبزی را اضافه کنید و ۳۰ دقیقه بجوشد.', 'رشته را بریزید و مرتب هم بزنید تا نچسبد.', 'با کشک، نعنا‌داغ و سیر داغ سرو کنید.'],
            'body' => '<p>آش رشته غذای کامل و مقوی برای روزهای سرد است. کشک را جدا سرو کنید تا هرکس به میل خودش اضافه کند.</p>']);
        $p(['type' => 'post', 'title' => 'چطور در نوش‌جان سفارش دهیم؟ راهنمای گام‌به‌گام', 'slug' => 'how-to-order', 'excerpt' => 'از انتخاب غذا تا ردیابی لحظه‌ای پیک؛ در دو دقیقه یاد بگیرید.', 'tags' => ['راهنما'], 'cover' => $this->seedImage('posts/how-to.jpg'),
            'body' => '<p>سفارش غذای خانگی در نوش‌جان ساده است:</p><ol><li>از صفحهٔ «غذاهای امروز» غذایی که هوس کرده‌اید را انتخاب کنید.</li><li>تعداد پرس را مشخص کنید و به سبد اضافه کنید.</li><li>در مرحلهٔ تسویه، آدرس (برای ارسال با پیک) و روش پرداخت را انتخاب کنید.</li><li>پس از تأیید آشپز، وضعیت سفارش را در صفحهٔ «سفارش‌های من» لحظه‌به‌لحظه دنبال کنید.</li></ol><h2>نکته‌ها</h2><ul><li>پرس‌ها محدودند؛ اگر غذایی «تمام شد» شد، فردا زودتر سفارش دهید.</li><li>با دنبال‌کردن آشپزخانه، از غذاهای جدید زودتر باخبر می‌شوید.</li><li>با هر سفارش امتیاز وفاداری می‌گیرید که به اعتبار کیف پول تبدیل می‌شود.</li></ul>']);
        $p(['type' => 'post', 'title' => 'راهنمای آشپزها: عکس غذای خوش‌عکس بگیرید', 'slug' => 'food-photography-for-cooks', 'excerpt' => 'با همین موبایل، غذایتان را طوری نشان دهید که همه هوس کنند.', 'tags' => ['آشپزها', 'عکاسی'], 'cover' => $this->seedImage('posts/photo.jpg'),
            'body' => '<p>عکس اولین چیزی است که مشتری می‌بیند. چند نکتهٔ ساده:</p><ul><li>نور طبیعی کنار پنجره، بدون فلاش.</li><li>از بالای غذا یا با زاویهٔ ۴۵ درجه عکس بگیرید.</li><li>غذا را در بشقاب تمیز و ساده بچینید و پس‌زمینه را خلوت نگه دارید.</li><li>همین‌که غذا آماده شد عکس بگیرید؛ بخار غذای تازه در عکس دیده می‌شود.</li></ul>']);
        $p(['type' => 'announcement', 'title' => 'ساعت کاری پیک‌ها در روزهای پایانی هفته', 'slug' => 'courier-hours-announcement', 'excerpt' => 'جمعه‌ها ارسال با پیک از ساعت ۱۱ تا ۲۲ انجام می‌شود.', 'tags' => ['اطلاعیه'], 'body' => '<p>با سلام. از این هفته، روزهای جمعه ارسال با پیک از ساعت ۱۱ تا ۲۲ فعال است. سفارش‌های تحویل حضوری طبق ساعت اعلام‌شدهٔ هر آشپزخانه انجام می‌شود.</p>']);

        $ghormeh = MenuItem::query()->where('is_recurring', false)->whereHas('dish', fn ($q) => $q->where('name', 'قورمه‌سبزی با گوشت'))->orderBy('serve_date')->first();
        $ghormehSubtitle = match (true) {
            $ghormeh?->serve_date?->isToday() => 'امروز خانم مریم ۳ پرس قورمه‌سبزی گذاشته است؛ آماده از ۱۳ تا ۱۶',
            $ghormeh?->serve_date?->isTomorrow() => 'فردا خانم مریم ۳ پرس قورمه‌سبزی می‌گذارد؛ آماده از ۱۳ تا ۱۶',
            default => 'قورمه‌سبزی خانم مریم؛ آماده از ۱۳ تا ۱۶',
        };
        Banner::query()->create(['title' => 'غذای خانگی، از آشپزخانهٔ همسایه', 'subtitle' => $ghormehSubtitle, 'image' => $this->seedImage('banners/hero1.jpg'), 'link' => '/explore', 'position' => 'hero', 'sort' => 1]);
        Banner::query()->create(['title' => '۲۰٪ تخفیف اولین سفارش', 'subtitle' => 'با کد WELCOME20؛ تا ۶۰ هزار تومان', 'image' => $this->seedImage('banners/hero2.jpg'), 'link' => '/explore', 'position' => 'hero', 'sort' => 2]);
        Banner::query()->create(['title' => 'آشپزخانگی دارید؟', 'subtitle' => 'چند پرس اضافه بگذارید و درآمد داشته باشید', 'image' => $this->seedImage('banners/promo1.jpg'), 'link' => '/become-a-cook', 'position' => 'promo', 'sort' => 1]);
    }

    private function seedSettings(): void
    {
        Settings::set([
            'about_text' => '<p>نوش‌جان بستری برای سفارش غذای خانگی از آشپزهای همان محله است. ما باور داریم بهترین غذاها در خانه‌ها پخته می‌شوند و آشپزهای ماهر باید بتوانند از هنرشان درآمد داشته باشند.</p><h2>چطور کار می‌کند؟</h2><ul><li>آشپزها منوی امروز را با تعداد پرس و ساعت آماده‌شدن ثبت می‌کنند.</li><li>مشتریان سفارش می‌دهند و حضوری یا با پیک تحویل می‌گیرند.</li><li>پرداخت نقدی، از کیف پول یا آنلاین انجام می‌شود.</li></ul>',
            'terms_text' => '<h2>قوانین استفاده</h2><p>با ثبت‌نام در نوش‌جان تأیید می‌کنید که اطلاعات خود را صحیح وارد کرده‌اید. سفارش‌ها تا پیش از تأیید آشپز قابل لغو هستند. مبلغ سفارش‌های لغوشدهٔ پرداخت‌شده به کیف پول کاربر بازگردانده می‌شود. آشپزخانه‌ها متعهد هستند غذا را با مواد تازه و شرایط بهداشتی آماده کنند.</p>',
            'privacy_text' => '<p>اطلاعات شما (نام، شمارهٔ موبایل و آدرس) فقط برای انجام سفارش و ارتباط با شما استفاده می‌شود و در اختیار اشخاص ثالث قرار نمی‌گیرد. شمارهٔ موبایل شما تنها پس از ثبت سفارش و برای هماهنگی تحویل در اختیار آشپز و پیک قرار می‌گیرد.</p>',
        ]);
    }

    /** Use a seeded image when one exists in storage/app/public/seed, otherwise null (placeholder is shown). */
    private function seedImage(string $relative): ?string
    {
        $path = 'seed/'.ltrim($relative, '/');
        $absolute = storage_path('app/public/'.$path);

        return is_file($absolute) ? $path : null;
    }
}
