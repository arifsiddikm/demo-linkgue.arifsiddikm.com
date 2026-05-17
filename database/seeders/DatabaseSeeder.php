<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Page;
use App\Models\Link;
use App\Models\Analytics;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\Setting;

class DatabaseSeeder extends Seeder {
    public function run(): void {

        // ADMIN
        User::create([
            'name'      => 'Admin LinkGue',
            'username'  => 'admin',
            'email'     => 'admin@linkgue.com',
            'password'  => Hash::make('admin123456'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        $users = [
            [
                'name'=>'Demo User', 'username'=>'demo', 'email'=>'demo@linkgue.com', 'pass'=>'demo123456',
                'bio'=>'Halo! Ini halaman demo LinkGue 👋 Klik link di bawah!',
                'bg1'=>'#eff6ff','bg2'=>'#dbeafe','accent'=>'#3b82f6',
                'social_icons'=>true,
                'social'=>[
                    ['Instagram','https://instagram.com/demo','fab fa-instagram','#fdf2f8','#a855f7'],
                    ['Twitter/X','https://twitter.com/demo','fab fa-twitter','#eff6ff','#0ea5e9'],
                    ['YouTube','https://youtube.com/@demo','fab fa-youtube','#fef2f2','#ef4444'],
                    ['GitHub','https://github.com/demo','fab fa-github','#f8fafc','#1e293b'],
                ],
                'links'=>[
                    ['Portfolio Website','https://example.com','fas fa-globe','#eff6ff','#3b82f6',1,'zoom'],
                    ['TikTok','https://tiktok.com/@demo','fab fa-tiktok','#f0fdf4','#10b981',2,'bounce'],
                    ['WhatsApp','https://wa.me/6281234567890','fab fa-whatsapp','#f0fdf4','#10b981',3,'pulse'],
                    ['Toko Shopee','https://shopee.co.id','fas fa-shopping-bag','#fef3c7','#f59e0b',4,'tada'],
                ],
            ],
            [
                'name'=>'Arif Siddik', 'username'=>'arifsiddik', 'email'=>'arif@linkgue.com', 'pass'=>'password123',
                'bio'=>'Full-Stack Developer & Content Creator 🚀 | Tips coding & produktivitas',
                'bg1'=>'#eff6ff','bg2'=>'#dbeafe','accent'=>'#3b82f6',
                'social_icons'=>true,
                'social'=>[
                    ['Instagram','https://instagram.com/arifsiddikm','fab fa-instagram','#fdf2f8','#a855f7'],
                    ['GitHub','https://github.com/arifsiddik','fab fa-github','#f8fafc','#1e293b'],
                    ['LinkedIn','https://linkedin.com/in/arifsiddik','fab fa-linkedin','#eff6ff','#0a66c2'],
                    ['Twitter/X','https://twitter.com/arifsiddik','fab fa-twitter','#eff6ff','#0ea5e9'],
                ],
                'links'=>[
                    ['YouTube Channel','https://youtube.com','fab fa-youtube','#fef2f2','#ef4444',1,'tada'],
                    ['Portfolio','https://arifsiddikm.com','fas fa-globe','#eff6ff','#3b82f6',2,'zoom'],
                    ['TikTok','https://tiktok.com','fab fa-tiktok','#f0fdf4','#10b981',3,'bounce'],
                    ['Artikel Blog','https://example.com/blog','fas fa-rss','#fef3c7','#f59e0b',4,'none'],
                ],
            ],
            [
                'name'=>'Siti Nurhaliza', 'username'=>'sitinur', 'email'=>'siti@linkgue.com', 'pass'=>'password123',
                'bio'=>'Beauty & Lifestyle Influencer ✨ | Shopee & Tokopedia | DM for collab',
                'bg1'=>'#fdf2f8','bg2'=>'#fce7f3','accent'=>'#a855f7',
                'social_icons'=>true,
                'social'=>[
                    ['Instagram','https://instagram.com/sitinur','fab fa-instagram','#fdf2f8','#a855f7'],
                    ['TikTok','https://tiktok.com/@sitinur','fab fa-tiktok','#f0fdf4','#10b981'],
                    ['Facebook','https://facebook.com/sitinur','fab fa-facebook','#eff6ff','#1877f2'],
                ],
                'links'=>[
                    ['Toko Shopee','https://shopee.co.id','fas fa-shopping-bag','#fef2f2','#ef4444',1,'pulse'],
                    ['Toko Tokopedia','https://tokopedia.com','fas fa-store','#fef3c7','#f59e0b',2,'tada'],
                    ['WhatsApp Order','https://wa.me/6281234567890','fab fa-whatsapp','#f0fdf4','#10b981',3,'zoom'],
                    ['YouTube Beauty','https://youtube.com','fab fa-youtube','#fef2f2','#ef4444',4,'bounce'],
                ],
            ],
            [
                'name'=>'Budi Santoso', 'username'=>'budisantoso', 'email'=>'budi@linkgue.com', 'pass'=>'password123',
                'bio'=>'UI/UX & Graphic Designer 🎨 | Freelance available | Portofolio di bawah!',
                'bg1'=>'#f0fdf4','bg2'=>'#dcfce7','accent'=>'#10b981',
                'social_icons'=>true,
                'social'=>[
                    ['Dribbble','https://dribbble.com/budisantoso','fab fa-dribbble','#fff1f2','#ef4444'],
                    ['Instagram','https://instagram.com/budisantoso','fab fa-instagram','#fdf2f8','#a855f7'],
                    ['LinkedIn','https://linkedin.com/in/budisantoso','fab fa-linkedin','#eff6ff','#0a66c2'],
                ],
                'links'=>[
                    ['Behance Portfolio','https://behance.net','fab fa-behance','#eff6ff','#1d4ed8',1,'none'],
                    ['Figma Community','https://figma.com','fas fa-pencil-ruler','#f0fdf4','#10b981',2,'zoom'],
                    ['Email Saya','mailto:budi@example.com','fas fa-envelope','#fef3c7','#f59e0b',3,'shake'],
                    ['Rate & Paket','https://example.com/harga','fas fa-tag','#eff6ff','#3b82f6',4,'none'],
                ],
            ],
            [
                'name'=>'Ahmad Fauzi', 'username'=>'ahmadfauzi', 'email'=>'ahmad@linkgue.com', 'pass'=>'password123',
                'bio'=>'Musisi & Produser 🎵 | Stream musik saya di Spotify | Booking: DM',
                'bg1'=>'#fefce8','bg2'=>'#fef3c7','accent'=>'#f59e0b',
                'social_icons'=>true,
                'social'=>[
                    ['Spotify','https://open.spotify.com','fab fa-spotify','#f0fdf4','#10b981'],
                    ['Instagram','https://instagram.com/ahmadfauzi','fab fa-instagram','#fdf2f8','#a855f7'],
                    ['YouTube','https://youtube.com','fab fa-youtube','#fef2f2','#ef4444'],
                ],
                'links'=>[
                    ['Dengarkan di Spotify','https://open.spotify.com','fab fa-spotify','#f0fdf4','#10b981',1,'pulse'],
                    ['Apple Music','https://music.apple.com','fab fa-apple','#f8fafc','#1e293b',2,'none'],
                    ['YouTube Music','https://youtube.com','fab fa-youtube','#fef2f2','#ef4444',3,'tada'],
                    ['Booking Show','https://wa.me/6281234567890','fab fa-whatsapp','#f0fdf4','#10b981',4,'zoom'],
                ],
            ],
            [
                'name'=>'Raka Pratama', 'username'=>'rakatech', 'email'=>'raka@linkgue.com', 'pass'=>'password123',
                'bio'=>'Tech Reviewer & Blogger 💻 | Laptop | HP | Gadget | Review jujur tiap minggu',
                'bg1'=>'#f0f9ff','bg2'=>'#e0f2fe','accent'=>'#0284c7',
                'social_icons'=>true,
                'social'=>[
                    ['YouTube','https://youtube.com/@rakatech','fab fa-youtube','#fef2f2','#ef4444'],
                    ['Instagram','https://instagram.com/rakatech','fab fa-instagram','#fdf2f8','#a855f7'],
                    ['Telegram','https://t.me/rakatech','fab fa-telegram','#eff6ff','#0ea5e9'],
                ],
                'links'=>[
                    ['Blog Teknologi','https://example.com','fas fa-rss','#eff6ff','#3b82f6',1,'none'],
                    ['YouTube Review','https://youtube.com','fab fa-youtube','#fef2f2','#ef4444',2,'tada'],
                    ['Affiliate Tokopedia','https://tokopedia.com','fas fa-store','#fef3c7','#f59e0b',3,'zoom'],
                    ['Channel Telegram','https://t.me/rakatech','fab fa-telegram','#eff6ff','#0ea5e9',4,'pulse'],
                ],
            ],
        ];

        foreach ($users as $ud) {
            $user = User::create([
                'name'      => $ud['name'],
                'username'  => $ud['username'],
                'email'     => $ud['email'],
                'password'  => Hash::make($ud['pass']),
                'role'      => 'user',
                'is_active' => true,
            ]);

            $page = Page::create([
                'user_id'           => $user->id,
                'title'             => $ud['name'],
                'bio'               => $ud['bio'],
                'is_published'      => true,
                'bg_color_1'        => $ud['bg1'],
                'bg_color_2'        => $ud['bg2'],
                'accent_color'      => $ud['accent'],
                'card_style'        => 'rounded',
                'show_branding'     => true,
                'show_social_icons' => $ud['social_icons'],
                'total_views'       => rand(100, 3000),
                'total_clicks'      => rand(50, 900),
            ]);

            // Social icon links
            $sortOrder = 1;
            foreach ($ud['social'] as $s) {
                Link::create([
                    'page_id'     => $page->id,
                    'title'       => $s[0],
                    'url'         => $s[1],
                    'icon'        => $s[2],
                    'icon_bg'     => $s[3],
                    'icon_color'  => $s[4],
                    'is_active'   => true,
                    'is_social'   => true,
                    'sort_order'  => $sortOrder++,
                    'total_clicks'=> rand(5, 100),
                ]);
            }

            // Regular links
            foreach ($ud['links'] as $l) {
                Link::create([
                    'page_id'         => $page->id,
                    'title'           => $l[0],
                    'url'             => $l[1],
                    'icon'            => $l[2],
                    'icon_bg'         => $l[3],
                    'icon_color'      => $l[4],
                    'sort_order'      => $l[5],
                    'hover_animation' => $l[6] ?? 'none',
                    'is_active'       => true,
                    'is_social'       => false,
                    'total_clicks'    => rand(5, 250),
                ]);
            }

            // 30 days analytics
            for ($i = 0; $i < 30; $i++) {
                $day = Carbon::now()->subDays($i);
                for ($v = 0; $v < rand(5,120); $v++) {
                    Analytics::create(['page_id'=>$page->id,'type'=>'view','ip_address'=>long2ip(rand(0,4294967295)),'created_at'=>$day->copy()->addMinutes(rand(0,1439))]);
                }
                $linkIds = $page->links->pluck('id')->toArray();
                for ($c = 0; $c < rand(2,40); $c++) {
                    $lid = $linkIds[array_rand($linkIds)];
                    Analytics::create(['page_id'=>$page->id,'link_id'=>$lid,'type'=>'click','ip_address'=>long2ip(rand(0,4294967295)),'created_at'=>$day->copy()->addMinutes(rand(0,1439))]);
                }
            }
        }

        $this->command->info('✅ Seeder selesai!');
        $this->command->info('📧 Admin: admin@linkgue.com / admin123456');
        $this->command->info('📧 Demo:  demo@linkgue.com / demo123456');

        // Default settings
        $defaults = [
            'app_name'           => 'LinkGue',
            'app_description'    => 'Platform page maker untuk semua kebutuhan link-mu.',
            'admin_email'        => 'admin@linkgue.com',
            'allow_registration' => '1',
            'email_verification' => '0',
            'maintenance_mode'   => '0',
            'mail_host'          => 'smtp.hostinger.com',
            'mail_port'          => '465',
            'mail_from'          => 'noreply@arifsiddikm.com',
            'mail_encryption'    => 'ssl',
        ];
        foreach ($defaults as $k => $v) {
            Setting::set($k, $v);
        }
        $this->command->info('⚙️  Default settings seeded.');
    }
}
