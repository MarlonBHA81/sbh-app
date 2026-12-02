<?php

namespace Database\Seeders;

use App\Models\BusinessCategory;
use App\Models\Conversation;
use App\Models\Media;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Topic;
use App\Models\TopicFollow;
use App\Models\User;
use App\Services\Engagement\CommentService;
use App\Services\Engagement\ReactionService;
use App\Services\MediaService;
use App\Services\MessagingService;
use App\Services\Posts\EventRsvpService;
use App\Services\Posts\PollVoteService;
use App\Services\Posts\PostService;
use App\Services\ProfileService;
use App\Support\Geohash;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Laravel\Facades\Image;
use Throwable;

/**
 * A large "showcase" layer on top of DemoContentSeeder, for demo/staging sites
 * only. It adds more members and businesses, ~100 extra posts with real
 * photos, real YouTube/Vimeo videos and real South African business links,
 * a calendar of events, conversations and broad engagement, spread over the
 * last three weeks so every screen of the app looks lived-in.
 *
 * Needs network access at seed time: photos come from the CC0 / public-domain
 * list in data/demo-photos.json (StockSnap and rawpixel via Openverse), video
 * titles and posters from YouTube/Vimeo oEmbed, and link previews from each
 * site's Open Graph tags. Every fetch is best-effort; a failure skips that
 * asset instead of aborting the run.
 *
 * Run after DemoContentSeeder:  php artisan db:seed --class=DemoShowcaseSeeder
 * It refuses to run twice (it checks for its own marker user).
 */
class DemoShowcaseSeeder extends DemoContentSeeder
{
    private const MARKER_EMAIL = 'nomsa@demo.sbh';

    private const PLACES = [
        'soweto' => ['lat' => -26.2485, 'lng' => 27.8540, 'city' => 'Soweto'],
        'pretoria' => ['lat' => -25.7479, 'lng' => 28.2293, 'city' => 'Pretoria'],
        'stellenbosch' => ['lat' => -33.9321, 'lng' => 18.8602, 'city' => 'Stellenbosch'],
        'gqeberha' => ['lat' => -33.9608, 'lng' => 25.6022, 'city' => 'Gqeberha'],
        'durban' => ['lat' => -29.8587, 'lng' => 31.0218, 'city' => 'Durban'],
        'polokwane' => ['lat' => -23.9045, 'lng' => 29.4689, 'city' => 'Polokwane'],
        'bloemfontein' => ['lat' => -29.0852, 'lng' => 26.1596, 'city' => 'Bloemfontein'],
        'johannesburg' => ['lat' => -26.2041, 'lng' => 28.0473, 'city' => 'Johannesburg'],
        'cape_town' => ['lat' => -33.9249, 'lng' => 18.4241, 'city' => 'Cape Town'],
    ];

    /** @var array<string, User> new users keyed by handle */
    private array $u = [];

    /** @var array<string, Profile> all demo profiles keyed by handle */
    private array $p = [];

    /** @var array<string, Post> */
    private array $made = [];

    /** @var array<string, int> post key => days ago */
    private array $ages = [];

    /** @var array<string, list<array<string, string>>> */
    private array $photoPool = [];

    /** @var array<string, int> */
    private array $photoCursor = [];

    /** @var array<string, string> url => local path */
    private array $downloaded = [];

    private PostService $postsSvc;

    private CommentService $commentsSvc;

    private ReactionService $reactionsSvc;

    private ProfileService $profilesSvc;

    private MessagingService $messagingSvc;

    private MediaService $mediaSvc;

    private EventRsvpService $rsvpSvc;

    private PollVoteService $pollSvc;

    public function run(): void
    {
        if (User::query()->where('email', self::MARKER_EMAIL)->exists()) {
            $this->command?->warn('Showcase content already present; skipping.');

            return;
        }

        if (! User::query()->where('email', 'thabo@demo.sbh')->exists()) {
            $this->command?->error('Run DemoContentSeeder (php artisan demo:seed) first.');

            return;
        }

        $this->postsSvc = app(PostService::class);
        $this->commentsSvc = app(CommentService::class);
        $this->reactionsSvc = app(ReactionService::class);
        $this->profilesSvc = app(ProfileService::class);
        $this->messagingSvc = app(MessagingService::class);
        $this->mediaSvc = app(MediaService::class);
        $this->rsvpSvc = app(EventRsvpService::class);
        $this->pollSvc = app(PollVoteService::class);

        mt_srand(20261201);

        $this->photoPool = json_decode(
            (string) file_get_contents(__DIR__.'/data/demo-photos.json'),
            true,
        ) ?: [];

        $this->loadExisting();
        $this->createPeople();
        $this->createBusinesses();
        $this->connect();

        $this->photoPosts();
        $this->videoPosts();
        $this->linkPosts();
        $this->events();
        $this->conversationalPosts();
        $this->jobsAndPolls();

        $this->engage();
        $this->messages();
        $this->backdate();

        $this->command?->info('Showcase: '.count($this->made).' posts, '.count($this->u).' new members.');
    }

    // ------------------------------------------------------------------
    // People
    // ------------------------------------------------------------------

    private function loadExisting(): void
    {
        $profiles = Profile::query()
            ->whereHas('user', fn ($q) => $q->where('email', 'like', '%@demo.sbh'))
            ->get();

        foreach ($profiles as $profile) {
            $this->p[$profile->handle] = $profile;
        }
    }

    private function createPeople(): void
    {
        $people = [
            // handle, name, place, bio
            ['nomsa', 'Nomsa Radebe', 'soweto', 'Baker, mom of three, Mama Afrika Bakes since 2019. Vetkoek is a love language. 🍞'],
            ['lwazi', 'Lwazi Dube', 'soweto', 'Barista turned roaster. Kasi Kofi on Vilakazi Street. ☕'],
            ['marike', 'Marike Steyn', 'stellenbosch', 'Third-generation winemaker trying new things with old vines. 🍇'],
            ['luke', 'Luke Pillay', 'gqeberha', 'Surf coach, ocean nerd, runs Bay Surf School. 🌊'],
            ['fatima', 'Fatima Ebrahim', 'durban', 'Tailor and pattern-maker. Matric dances are my Olympics. 🧵'],
            ['tshepo', 'Tshepo Maake', 'polokwane', 'Hydroponic farmer. Spinach, peppers and big dreams. 🌱'],
            ['kagiso', 'Kagiso Mokwena', 'bloemfontein', 'Mechanic. If it has an engine I have probably fixed it twice. 🔧'],
            ['refilwe', 'Refilwe Sebola', 'pretoria', 'Florist and event stylist. Jacaranda season is my season. 💐'],
            ['jabu', 'Jabulani Nkosi', 'johannesburg', 'Builder. Tiling, paving, renovations. On time, on budget.'],
            ['amahle', 'Amahle Zungu', 'durban', 'Marketing student, part-time barista, full-time hustler.'],
            ['ruan', 'Ruan Botha', 'cape_town', 'Bookkeeper by day, trail runner by weekend. Ask me about VAT.'],
            ['palesa', 'Palesa Mofokeng', 'johannesburg', 'Photographer and content creator for small brands. 📸'],
        ];

        foreach ($people as [$handle, $name, $placeKey, $bio]) {
            $place = self::PLACES[$placeKey];

            $user = User::query()->create([
                'name' => $name,
                'email' => $handle.'@demo.sbh',
                'password' => Hash::make('password'),
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();

            $profile = $user->profiles()->create([
                'kind' => Profile::KIND_PERSONAL,
                'handle' => $handle,
                'name' => $name,
                'bio' => $bio,
                'lat' => $place['lat'],
                'lng' => $place['lng'],
                'geohash' => Geohash::encode($place['lat'], $place['lng']),
                'city' => $place['city'],
                'country_code' => 'ZA',
                'share_location' => true,
                'is_private' => false,
                'location' => $place['city'].', South Africa',
            ]);

            $this->attachProfileImages($profile);

            $this->u[$handle] = $user;
            $this->p[$handle] = $profile;
        }
    }

    private function createBusinesses(): void
    {
        $businesses = [
            // owner, handle, name, category, place, photo pool, bio
            ['nomsa', 'mama_afrika_bakes', 'Mama Afrika Bakes', 'food-beverage', 'soweto', 'bakery',
                'Fresh bread, vetkoek and celebration cakes, baked daily in Orlando West. Orders via WhatsApp.'],
            ['lwazi', 'kasi_kofi', 'Kasi Kofi', 'food-beverage', 'soweto', 'coffee',
                'Small-batch coffee roasted in Soweto. Espresso bar on Vilakazi Street, open from 6am.'],
            ['marike', 'steyn_family_wines', 'Steyn Family Wines', 'agriculture', 'stellenbosch', 'vineyard',
                'Family vineyard since 1961. Tastings Thursday to Sunday, cellar-door prices for locals.'],
            ['luke', 'bay_surf_school', 'Bay Surf School', 'tourism-hospitality', 'gqeberha', 'surf',
                'Beginner and kids surf lessons at Pollok Beach. Boards and wetsuits included.'],
            ['fatima', 'thread_and_needle', 'Thread & Needle Tailoring', 'retail', 'durban', 'sewing',
                'Alterations, suits and matric dance dresses made to measure in Overport.'],
            ['tshepo', 'green_roots_farm', 'Green Roots Hydroponics', 'agriculture', 'polokwane', 'farm',
                'Pesticide-free greens for Limpopo restaurants and spaza shops. Weekly veg boxes.'],
            ['kagiso', 'fix_it_motors', 'Fix-It Motors', 'automotive', 'bloemfontein', 'workshop',
                'Honest servicing, diagnostics and bakkie repairs. Free quotes, no surprises.'],
            ['refilwe', 'bloom_and_petal', 'Bloom & Petal', 'events-entertainment', 'pretoria', 'florist',
                'Wedding and event florals, weekly office flowers and same-day bouquets in Pretoria East.'],
            ['jabu', 'nkosi_builders', 'Nkosi Builders', 'construction-trades', 'johannesburg', 'construction',
                'Renovations, tiling and paving across Gauteng. NHBRC registered. Free site visits.'],
        ];

        foreach ($businesses as [$owner, $handle, $name, $category, $placeKey, $pool, $bio]) {
            $place = self::PLACES[$placeKey];
            $categoryId = BusinessCategory::query()->where('slug', $category)->value('id');

            $profile = $this->u[$owner]->profiles()->create([
                'kind' => Profile::KIND_BUSINESS,
                'handle' => $handle,
                'name' => $name,
                'bio' => $bio,
                'category' => $category,
                'business_category_id' => $categoryId,
                'lat' => $place['lat'],
                'lng' => $place['lng'],
                'geohash' => Geohash::encode($place['lat'], $place['lng']),
                'city' => $place['city'],
                'country_code' => 'ZA',
                'share_location' => true,
                'location' => $place['city'].', South Africa',
            ]);

            // Real photo avatar + cover; fall back to generated initials.
            $avatar = $this->cropPhoto($pool, 512, 512, 'media/avatars/'.$handle.'.webp');
            $cover = $this->cropPhoto($pool, 1500, 500, 'media/covers/'.$handle.'.webp');

            if ($avatar === null || $cover === null) {
                $this->attachProfileImages($profile, withCover: true);
            }

            $profile->forceFill(array_filter([
                'avatar_path' => $avatar,
                'cover_path' => $cover,
            ]))->save();

            $this->p[$handle] = $profile;
        }
    }

    private function connect(): void
    {
        $everyone = array_keys($this->p);
        $personal = $this->personalHandles();

        foreach (array_keys($this->u) as $handle) {
            foreach ($this->pick(array_diff($everyone, [$handle]), 9, 16) as $target) {
                $this->safely(fn () => $this->profilesSvc->follow($this->p[$handle], $this->p[$target]));
            }
        }

        // Existing members discover the new businesses and people.
        $newcomers = ['mama_afrika_bakes', 'kasi_kofi', 'steyn_family_wines', 'bay_surf_school',
            'thread_and_needle', 'green_roots_farm', 'fix_it_motors', 'bloom_and_petal', 'nkosi_builders',
            'nomsa', 'lwazi', 'palesa', 'refilwe'];

        foreach ($personal as $handle) {
            if (isset($this->u[$handle])) {
                continue;
            }

            foreach ($this->pick($newcomers, 3, 7) as $target) {
                $this->safely(fn () => $this->profilesSvc->follow($this->p[$handle], $this->p[$target]));
            }
        }

        $topicSlugs = ['small-business', 'entrepreneurship', 'recipes', 'baking', 'photography', 'branding',
            'social-media', 'restaurants', 'wellness', 'networking', 'taxes', 'startups'];

        foreach (array_keys($this->u) as $handle) {
            foreach ($this->pick($topicSlugs, 2, 5) as $slug) {
                $topic = Topic::query()->where('slug', $slug)->first();
                if ($topic === null) {
                    continue;
                }

                $follow = TopicFollow::query()->firstOrCreate([
                    'profile_id' => $this->p[$handle]->id,
                    'topic_id' => $topic->id,
                ]);

                if ($follow->wasRecentlyCreated) {
                    $topic->increment('followers_count');
                }
            }
        }
    }

    // ------------------------------------------------------------------
    // Posts
    // ------------------------------------------------------------------

    private function photoPosts(): void
    {
        $posts = [
            // key, author, photo pool, count, days ago, topics, body
            ['ph_bread', 'mama_afrika_bakes', 'bakery', 3, 1, ['baking'], 'Saturday bake is out of the oven! 🍞 Brown loaves, raisin bread and the first batch of Christmas cake. Orders close Thursday 6pm.'],
            ['ph_cake', 'nomsa', 'bakery', 2, 6, ['baking', 'small-business'], 'Made my daughter\'s 7th birthday cake at 2am after a full order day. Worth it. 🎂 Who else bakes for everyone but themselves?'],
            ['ph_coffee', 'kasi_kofi', 'coffee', 2, 2, ['restaurants'], 'New single origin from Rwanda just landed. Notes of red berry and honey. ☕ First 20 flat whites on us tomorrow morning!'],
            ['ph_latte', 'lwazi', 'coffee', 1, 9, ['entrepreneurship'], 'Two years ago I was making coffee in my mom\'s kitchen. Today we served our 10,000th cup. Thank you Soweto. 🙏'],
            ['ph_vines', 'steyn_family_wines', 'vineyard', 3, 4, ['small-business'], 'Harvest prep has started 🍇 The 1961 Chenin block is looking healthy. Tastings this weekend: book via the link in bio.'],
            ['ph_surf', 'bay_surf_school', 'surf', 3, 3, ['wellness'], 'Perfect beginner waves this morning at Pollok. 🌊 12 first-timers stood up today. December holiday camps are 70% booked.'],
            ['ph_surf2', 'luke', 'surf', 1, 12, [], 'Dawn patrol before the lessons start. This is the office. 🏄'],
            ['ph_sewing', 'thread_and_needle', 'sewing', 3, 5, ['retail'], 'Matric dance season is HERE. 👗 Three dresses on the cutting table this week. Fittings by appointment only.'],
            ['ph_farm', 'green_roots_farm', 'farm', 3, 2, ['small-business'], 'Tunnel #3 is producing! 🌶️ Red peppers and spinach going to 6 restaurants and 14 spaza shops this week.'],
            ['ph_workshop', 'fix_it_motors', 'workshop', 2, 7, [], 'Busy week in the workshop: 14 services, 3 clutch jobs and one very sad Corolla that just needed a battery. 🔧'],
            ['ph_engine', 'kagiso', 'workshop', 1, 15, [], 'Rebuilt this V8 for a client\'s restoration project. Six weeks of weekends. She roars. 🔥'],
            ['ph_florals', 'bloom_and_petal', 'florist', 3, 1, ['wellness'], 'Wedding florals for Thandi & Sello at Irene Farm 💐 Proteas, white roses and a lot of eucalyptus.'],
            ['ph_shop', 'refilwe', 'florist', 1, 10, ['entrepreneurship'], 'Opened the shop doors at 6am, sold out of sunflowers by 10. Pretoria, you have taste. 🌻'],
            ['ph_build', 'nkosi_builders', 'construction', 2, 8, [], 'Kitchen reno in Randburg: before and during. Tiling goes in Monday. 🏗️'],
            ['ph_braai', 'braai_bros', 'grill', 4, 0, ['recipes'], 'Corporate year-end for 120 people done and dusted 🔥🥩 Boerewors, sosaties and lamb chops all day.'],
            ['ph_spice', 'durban_spice', 'spices', 3, 3, ['retail', 'recipes'], 'Restocked the full masala wall 🌶️ Mother-in-law, Durban curry, garam masala and our new braai rub.'],
            ['ph_nails', 'protea_beauty', 'nails', 2, 4, ['wellness'], 'December nails are booking fast 💅 Chrome, French tips and festive glitter. Book online.'],
            ['ph_salon', 'zanele', 'salon', 1, 14, ['entrepreneurship'], 'One year in the new studio today. From one chair to four stations and three staff. Proud of us. 🥹'],
            ['ph_market', 'aisha', 'market', 2, 11, ['retail'], 'Saturday market energy is unmatched. Sold out of chilli paste by 9:30 again. 🌶️'],
            ['ph_kitchen', 'thabo', 'kitchen', 2, 13, ['restaurants'], 'Visited a friend\'s restaurant kitchen to learn how they run 200 covers a night. So much to steal for Braai Bros. 👨🏾‍🍳'],
            ['ph_photo', 'palesa', 'camera', 2, 2, ['photography'], 'Behind the scenes from a product shoot for @kasi_kofi ☕📸 Natural light, one reflector, no excuses.'],
            ['ph_desk', 'lerato', 'laptop', 1, 5, ['web-dev'], 'Late night shipping a new online ordering page for @mama_afrika_bakes. Launch tomorrow! 🚀'],
            ['ph_meeting', 'joburg_creatives', 'meeting', 2, 6, ['branding'], 'Brand workshop with three new clients today. Sticky notes everywhere = good day. 📝'],
            ['ph_truck', 'karoo_logistics', 'truck', 1, 9, [], 'Fleet update: new refrigerated truck on the N1 route from Monday. More capacity for Cape produce into Gauteng. 🚚'],
            ['ph_warehouse', 'pieter', 'warehouse', 2, 16, [], 'Our new Midrand depot is racked and ready. 1,200 pallet positions. Logistics nerds, rate the racking. 😄'],
            ['ph_fashion', 'amahle', 'fashion', 2, 7, ['branding'], 'Thrift haul for a styling shoot for a local brand. Total spend: R380. Total vibe: priceless. 🛍️'],
            ['ph_crafts', 'dineo', 'crafts', 2, 17, [], 'Weekend pottery class to clear my head between bakes. Made one bowl and two disasters. 😂'],
            ['ph_cafe', 'amahle', 'cafe', 1, 19, ['restaurants'], 'Found the most beautiful café in Glenwood for study sessions. Wi-Fi, plugs and good flat whites. ✨'],
            ['ph_tea', 'ruan', 'tea', 1, 18, ['taxes'], 'VAT return submitted, rooibos earned. ☕ Small reminder: the next VAT period closes end of the month.'],
            ['ph_street', 'sipho', 'market', 2, 8, ['restaurants'], 'Durban street food tour with the family: bunny chow, samoosas, then more bunny chow. 🍛'],
            ['ph_office', 'ubuntu_tech', 'office', 2, 12, ['web-dev'], 'New office, same mission: tech that works for township businesses. Come say hi in Braamfontein. 💻'],
            ['ph_planning', 'precious', 'planning', 1, 20, ['taxes'], 'Year-end planning session with clients this week. Bring your receipts, leave with a plan. 📒'],
            ['ph_phone', 'nadia', 'phone', 1, 3, ['social-media'], 'Your phone is a full content studio. 3 Reels shot and edited on the train today for clients. 📱'],
            ['ph_conf', 'karabo', 'conference', 2, 15, ['networking'], 'Spoke at a design conference in Sandton today about branding for SMEs. Full room! 🎤'],
            ['ph_vine2', 'marike', 'vineyard', 1, 20, [], 'Sunset walk through the old blocks. My grandfather planted these in 1961. 🌅'],
        ];

        foreach ($posts as [$key, $author, $pool, $count, $days, $topics, $body]) {
            $mediaIds = [];
            for ($i = 0; $i < $count; $i++) {
                $media = $this->photoMedia($author, $pool);
                if ($media !== null) {
                    $mediaIds[] = $media->ulid;
                }
            }

            $this->make($key, $author, $days, $mediaIds === []
                ? ['type' => 'text', 'body' => $body, 'topic_ids' => $topics]
                : ['type' => 'image', 'body' => $body, 'media_ids' => $mediaIds, 'topic_ids' => $topics]);
        }

        // A portfolio with real work photos.
        $ids = array_values(array_filter(array_map(
            fn ($pool) => $this->photoMedia('palesa', $pool)?->ulid,
            ['coffee', 'bakery', 'florist', 'fashion', 'grill', 'vineyard'],
        )));

        if ($ids !== []) {
            $this->make('ph_portfolio', 'palesa', 4, [
                'type' => 'portfolio',
                'payload' => [
                    'title' => 'Small brand shoots, 2026',
                    'description' => 'Product and lifestyle photography for South African small businesses: coffee, bakeries, florists, fashion and food.',
                ],
                'media_ids' => $ids,
                'topic_ids' => ['photography'],
            ]);
        }
    }

    private function videoPosts(): void
    {
        $videos = [
            // key, author, url, days, topics, body, fallback title
            ['yt_sinek', 'lerato', 'https://www.youtube.com/watch?v=qp0HIF3SfI4', 2, ['entrepreneurship'],
                'If you only watch one talk this year, make it this one. "People don\'t buy what you do, they buy why you do it." Changed how I pitch to clients.',
                'How Great Leaders Inspire Action | Simon Sinek | TED'],
            ['yt_gross', 'thabo', 'https://www.youtube.com/watch?v=bNpx7gpSqbY', 6, ['startups'],
                'Timing beats everything, apparently. Interesting data on why some start-ups make it. What do you think: timing or team? ⏱️',
                'The single biggest reason why start-ups succeed | Bill Gross | TED'],
            ['yt_urban', 'dineo', 'https://www.youtube.com/watch?v=arj7oStGLkU', 9, [],
                'Watching this instead of doing my licence paperwork. The irony is not lost on me. 😂🐒',
                'Inside the Mind of a Master Procrastinator | Tim Urban | TED'],
            ['yt_cuddy', 'zanele', 'https://www.youtube.com/watch?v=Ks-_Mh1QhMc', 13, ['wellness'],
                'Watched this before my first bank meeting for the salon loan. Two minutes of power posing in the bathroom. Got the loan. 💪',
                'Your Body Language May Shape Who You Are | Amy Cuddy | TED'],
            ['yt_brown', 'nomsa', 'https://www.youtube.com/watch?v=iCvmsMzlF7o', 16, ['wellness'],
                'For every owner who feels they must have it all figured out. You don\'t. None of us do. ❤️',
                'The Power of Vulnerability | Brené Brown | TED'],
            ['yt_treasure', 'nadia', 'https://www.youtube.com/watch?v=eIho2S0ZahI', 5, ['branding'],
                'Every sales person, founder and market trader should watch this. How you say it matters as much as what you say. 🎙️',
                'How to Speak So That People Want to Listen | Julian Treasure | TED'],
            ['yt_grit', 'luke', 'https://www.youtube.com/watch?v=H14bBuluwB8', 11, ['entrepreneurship'],
                'Surfing taught me this before any TED talk did: you fall off 100 times, you paddle back 101. 🌊',
                'Grit: The Power of Passion and Perseverance | Angela Lee Duckworth | TED'],
            ['yt_mit', 'karabo', 'https://www.youtube.com/watch?v=Unzc731iCUY', 18, ['networking'],
                'An hour long, but this lecture on how to speak and present is the best free training out there. Bookmark it for your next pitch.',
                'How to Speak | MIT OpenCourseWare'],
            ['vm_player', 'ubuntu_tech', 'https://vimeo.com/76979871', 14, ['web-dev'],
                'Building a product demo video for a client and studying how the pros do short explainer videos. This one still holds up.',
                'The New Vimeo Player (You Know, For Videos)'],
            ['vm_mountain', 'palesa', 'https://vimeo.com/22439234', 8, ['photography'],
                'Timelapse inspiration for a winery shoot with @steyn_family_wines next month. The stars in this are unreal. 🌌',
                'The Mountain'],
            ['vm_turkey', 'mandla', 'https://vimeo.com/108018156', 19, ['photography'],
                'The editing pace in this travel film is a masterclass. Studying it for a tourism client reel.',
                'Watchtower of Turkey'],
            ['vm_bunny', 'lwazi', 'https://vimeo.com/1084537', 17, [],
                'Showed this to the kids at our coffee shop\'s Saturday movie corner. Big hit. 🐰',
                'Big Buck Bunny'],
        ];

        foreach ($videos as [$key, $author, $url, $days, $topics, $body, $fallback]) {
            $meta = $this->oembed($url);

            $this->make($key, $author, $days, [
                'type' => 'link',
                'body' => $body,
                'payload' => array_filter([
                    'url' => $url,
                    'title' => $meta['title'] ?? $fallback,
                    'image' => $this->httpsOnly($meta['thumbnail_url'] ?? null),
                ]),
                'topic_ids' => $topics,
            ]);
        }
    }

    private function linkPosts(): void
    {
        $links = [
            // key, author, url, days, topics, body, title, description
            ['ln_sars', 'ruan', 'https://www.sars.gov.za/businesses-and-employers/small-businesses-taxpayers/', 3, ['taxes'],
                'SARS has a whole section just for small businesses that most owners never find. Turnover tax could save some of you a fortune.',
                'Small Businesses – Taxpayers | SARS', 'Tax types, turnover tax and registration guidance for small businesses in South Africa.'],
            ['ln_cipc', 'precious', 'https://www.cipc.co.za', 7, ['small-business'],
                'Annual returns! If your company is registered with CIPC, check your filing date this week. Late fees add up and deregistration is a pain.',
                'CIPC | Your business, our focus', 'Companies and Intellectual Property Commission: register and maintain companies, trade marks and annual returns.'],
            ['ln_bp', 'tshepo', 'https://www.businesspartners.co.za/en-za/entrepreneurs-growth-centre', 10, ['entrepreneurship'],
                'Used the Business Partners growth centre articles while writing my funding application for tunnel #4. Really practical.',
                'Entrepreneurs Growth Centre | Business Partners', 'Free articles, tools and templates for South African entrepreneurs growing their businesses.'],
            ['ln_yoco', 'zanele', 'https://www.yoco.com/za/blog/', 12, ['small-business'],
                'The Yoco blog has some solid small business stories and tips. The pricing article helped me rework my lash menu.',
                'Yoco Blog: Small Business Stories, Insights & News', 'Stories, guides and news for South African small business owners.'],
            ['ln_sme', 'nadia', 'https://www.smesouthafrica.co.za', 15, ['entrepreneurship'],
                'Good resource for funding lists, events and how-to guides aimed at SA SMEs. Worth a bookmark.',
                'SME South Africa', 'Resources, funding and news for South African small and medium enterprises.'],
            ['ln_dsbd', 'jabu', 'https://www.dsbd.gov.za', 9, ['small-business'],
                'Looking at the Department of Small Business Development programmes for equipment funding. Anyone been through the process?',
                'Department of Small Business Development', 'Government programmes and support for small businesses and co-operatives in South Africa.'],
            ['ln_techcentral', 'lerato', 'https://techcentral.co.za', 4, ['startups'],
                'My morning read for SA tech news. If you run anything digital, worth following.',
                'TechCentral', 'Technology news and analysis from South Africa.'],
            ['ln_biz', 'karabo', 'https://www.bizcommunity.com', 6, ['advertising'],
                'Bizcommunity is still the best place to keep up with SA marketing and media news. Our latest campaign got a mention! 🙌',
                'Bizcommunity', 'Daily business news, companies, jobs and events across South African industries.'],
            ['ln_investsa', 'marike', 'https://www.investsa.gov.za', 20, [],
                'Exploring export support for our wines. InvestSA has a surprising amount of practical info on incentives.',
                'InvestSA', 'The investment promotion and facilitation agency of the dtic.'],
            ['ln_ted', 'amahle', 'https://www.ted.com/talks', 16, [],
                'Doing a 30-day challenge: one TED talk every morning with coffee. Drop your favourite below! 👇',
                'TED Talks', 'Ideas worth spreading: talks on business, design, science and more.'],
        ];

        foreach ($links as [$key, $author, $url, $days, $topics, $body, $title, $description]) {
            $this->make($key, $author, $days, [
                'type' => 'link',
                'body' => $body,
                'payload' => array_filter([
                    'url' => $url,
                    'title' => $title,
                    'description' => $description,
                    'image' => $this->openGraphImage($url),
                ]),
                'topic_ids' => $topics,
            ]);
        }
    }

    private function events(): void
    {
        $events = [
            // key, host, title, days from now, start hour, hours, venue, pool, posted days ago, body, rsvps
            ['ev_market', 'mama_afrika_bakes', 'Soweto Festive Makers Market', 9, 9, 6, 'Orlando Stadium Precinct, Soweto', 'market', 3,
                'Over 40 local makers, live music, food stalls and a kids corner. Free entry! 🎉 Come support Soweto small businesses before the festive season.',
                ['lwazi' => 'going', 'thabo' => 'going', 'palesa' => 'going', 'dineo' => 'interested', 'amahle' => 'going', 'jabu' => 'interested', 'lerato' => 'going']],
            ['ev_tasting', 'steyn_family_wines', 'Summer Release Tasting', 12, 15, 3, 'Steyn Family Wines cellar, Stellenbosch', 'vineyard', 2,
                'Taste our new Chenin and Rosé releases with the winemaker. Cheese boards from local farms. 🍷 Limited to 40 guests.',
                ['zanele' => 'going', 'pieter' => 'going', 'nadia' => 'interested', 'ruan' => 'going']],
            ['ev_surf', 'bay_surf_school', 'Kids Surf Camp: December Holidays', 15, 8, 4, 'Pollok Beach, Gqeberha', 'surf', 4,
                'Five mornings of surf lessons for ages 7-14. Qualified coaches, all gear included, lifeguard on duty. 🌊',
                ['sipho' => 'interested', 'amahle' => 'interested', 'luke' => 'going']],
            ['ev_coffee', 'kasi_kofi', 'Home Brewing Masterclass', 6, 10, 2, 'Kasi Kofi, Vilakazi Street, Soweto', 'coffee', 1,
                'Learn to make café-quality coffee at home with a plunger, a moka pot and a pour-over. R150 including a bag of beans. ☕',
                ['nomsa' => 'going', 'palesa' => 'going', 'dineo' => 'going', 'karabo' => 'interested']],
            ['ev_funding', 'ubuntu_tech', 'Funding Your Small Business: Online Q&A', 4, 18, 1, 'Online (Zoom link sent after RSVP)', 'meeting', 2,
                'A free online session with two funders and a bookkeeper. Bring your questions about loans, grants and getting investor-ready. 💰',
                ['tshepo' => 'going', 'jabu' => 'going', 'kagiso' => 'going', 'nomsa' => 'interested', 'fatima' => 'going', 'precious' => 'going', 'ruan' => 'interested', 'refilwe' => 'going']],
            ['ev_bridal', 'bloom_and_petal', 'Pretoria Bridal Showcase', 20, 10, 5, 'Irene Farm, Centurion', 'florist', 5,
                'Meet florists, caterers, photographers and tailors under one roof. Free for couples, R250 vendor tables still available. 💐',
                ['fatima' => 'going', 'palesa' => 'going', 'zanele' => 'interested']],
            ['ev_farm', 'green_roots_farm', 'Open Farm Day: Hydroponics 101', 11, 9, 4, 'Green Roots Hydroponics, Polokwane', 'farm', 3,
                'See how we grow without soil, ask anything and take home seedlings. Great for anyone thinking of starting a small farm. 🌱',
                ['kagiso' => 'interested', 'jabu' => 'interested', 'aisha' => 'interested']],
            ['ev_photo', 'joburg_creatives', 'Phone Photography for Products', 8, 14, 3, 'Victoria Yards, Johannesburg', 'camera', 2,
                'Hands-on workshop with @palesa: lighting, angles and editing for product photos using only your phone. 📱',
                ['nomsa' => 'going', 'lwazi' => 'going', 'amahle' => 'going', 'refilwe' => 'going', 'dineo' => 'interested']],
            ['ev_breakfast', 'braai_bros', 'Year-End Business Breakfast', 17, 7, 2, 'Braai Bros HQ, Maboneng', 'grill', 1,
                'Networking breakfast for Joburg business owners. Coffee, boerewors rolls and good conversation. R120 per person. 🔥',
                ['lerato' => 'going', 'karabo' => 'going', 'jabu' => 'going', 'precious' => 'going', 'mandla' => 'interested', 'palesa' => 'going']],
            ['ev_sewing', 'thread_and_needle', 'Learn to Sew: Beginners Saturday', 13, 9, 3, 'Thread & Needle, Overport, Durban', 'sewing', 6,
                'Small class (8 seats) covering machine basics and a simple tote bag. All materials included. 🧵',
                ['aisha' => 'going', 'amahle' => 'interested']],
        ];

        foreach ($events as [$key, $host, $title, $inDays, $hour, $hours, $venue, $pool, $postedAgo, $body, $rsvps]) {
            $cover = $this->photoMedia($host, $pool);
            $starts = now()->addDays($inDays)->setTime($hour, 0);

            $post = $this->make($key, $host, $postedAgo, array_filter([
                'type' => 'event',
                'body' => $body,
                'payload' => [
                    'title' => $title,
                    'starts_at' => $starts->toDateTimeString(),
                    'ends_at' => $starts->copy()->addHours($hours)->toDateTimeString(),
                    'venue' => $venue,
                ],
                'media_ids' => $cover ? [$cover->ulid] : null,
                'topic_ids' => ['networking'],
            ]));

            if ($post === null) {
                continue;
            }

            foreach ($rsvps as $handle => $status) {
                if (isset($this->p[$handle])) {
                    $this->safely(fn () => $this->rsvpSvc->rsvp($this->p[$handle], $post, $status));
                }
            }
        }

        // Two past events: created upcoming (the publish guard requires it),
        // then moved into the past.
        $past = [
            ['ev_past_pitch', 'joburg_creatives', 'Pitch Night: 5 Minutes to Win', 'Wits Tshimologong Precinct, Braamfontein', 'conference', 10,
                'Thank you to all 12 founders who pitched! Congrats to @green_roots_farm for taking the audience prize. 🏆'],
            ['ev_past_cleanup', 'bay_surf_school', 'Beach Clean-Up & Braai', 'Pollok Beach, Gqeberha', 'surf', 18,
                '64 volunteers, 38 bags of rubbish and one excellent braai. Thank you Gqeberha! 🌊♻️'],
        ];

        foreach ($past as [$key, $host, $title, $venue, $pool, $ago, $body]) {
            $cover = $this->photoMedia($host, $pool);
            $post = $this->make($key, $host, $ago + 2, array_filter([
                'type' => 'event',
                'body' => $body,
                'payload' => [
                    'title' => $title,
                    'starts_at' => now()->addDay()->toDateTimeString(),
                    'ends_at' => now()->addDay()->addHours(3)->toDateTimeString(),
                    'venue' => $venue,
                ],
                'media_ids' => $cover ? [$cover->ulid] : null,
            ]));

            if ($post === null) {
                continue;
            }

            foreach ($this->pick(array_keys($this->u), 4, 8) as $handle) {
                $this->safely(fn () => $this->rsvpSvc->rsvp($this->p[$handle], $post, 'going'));
            }

            $post->event?->update([
                'starts_at' => now()->subDays($ago)->setTime(17, 0),
                'ends_at' => now()->subDays($ago)->setTime(21, 0),
            ]);
        }
    }

    private function conversationalPosts(): void
    {
        $texts = [
            ['tx_q1', 'kagiso', 1, ['small-business'], 'Question for the group: how do you handle customers who want to pay "next week"? 😅 Thinking of moving to 50% deposits on all parts.'],
            ['tx_q2', 'fatima', 2, ['social-media'], 'Is Instagram or TikTok better for a tailoring business? My niece says TikTok, my gut says Instagram. 🤔'],
            ['tx_win', 'tshepo', 3, ['entrepreneurship'], 'Just signed our first supermarket supply contract! 🎉🌱 Two years of 4am starts. Ke a leboga to everyone who believed in Green Roots.'],
            ['tx_tip', 'ruan', 4, ['taxes'], 'Bookkeeping tip: open a separate bank account for your business TODAY. Mixing personal and business money is the #1 mess I clean up.'],
            ['tx_hiring', 'nkosi_builders', 5, [], 'We have more work than hands! Looking for an experienced tiler for 3 months in Joburg North. DM us. 🏗️'],
            ['tx_loadshed', 'lwazi', 6, ['small-business'], 'Finally bought an inverter for the shop. Costly, but losing a morning of coffee sales twice a week was costing more. ⚡'],
            ['tx_review', 'refilwe', 7, ['branding'], 'Got a 1-star review because the flowers were "too beautiful to give away". I\'m framing it. 😂💐'],
            ['tx_collab', 'nomsa', 8, ['networking'], 'Looking to collab with a coffee spot for a "coffee & vetkoek" Sunday. @kasi_kofi are you in? ☕🍞'],
            ['tx_lesson', 'luke', 10, ['entrepreneurship'], 'Year 3 lesson: stop competing on price. We raised our rates 20% and lost 2 clients, gained 9. Value > cheap.'],
            ['tx_mentor', 'amahle', 12, ['networking'], 'Looking for a mentor in marketing, especially someone who has worked with township brands. Happy to buy the coffee! ☕'],
            ['tx_stock', 'aisha', 14, ['retail'], 'Supplier prices up 18% this quarter. How are you all handling increases without scaring off regulars?'],
            ['tx_thanks', 'jabu', 16, [], 'Shout out to @ruan for sorting out two years of messy books in one month. If you need a bookkeeper, he is your guy. 🙌'],
        ];

        foreach ($texts as [$key, $author, $days, $topics, $body]) {
            $this->make($key, $author, $days, ['type' => 'text', 'body' => $body, 'topic_ids' => $topics]);
        }

        if (isset($this->made['tx_collab'])) {
            $this->make('qt_collab', 'lwazi', 7, [
                'type' => 'quote',
                'body' => 'We are SO in. Sunday the 14th? I will bring the beans, you bring the vetkoek. 🤝',
                'parent_post_id' => $this->made['tx_collab']->ulid,
            ]);
        }

        if (isset($this->made['tx_win'])) {
            $this->make('rp_win', 'lerato', 2, ['type' => 'repost', 'parent_post_id' => $this->made['tx_win']->ulid]);
        }

        $this->make('ci_market', 'palesa', 1, [
            'type' => 'checkin',
            'body' => 'Shooting the vendors at the market today. Find me by the coffee stand. 📸',
            'payload' => ['place_name' => 'Neighbourgoods Market, Braamfontein'],
            'lat' => -26.1929, 'lng' => 28.0336, 'city' => 'Johannesburg', 'country_code' => 'ZA',
        ]);

        $this->make('ci_beach', 'luke', 5, [
            'type' => 'checkin',
            'body' => 'Morning lessons done. Time for a toastie. 🌊',
            'payload' => ['place_name' => 'Pollok Beach, Gqeberha'],
            'lat' => -34.0019, 'lng' => 25.6802, 'city' => 'Gqeberha', 'country_code' => 'ZA',
        ]);

        $this->make('bl_pricing', 'ruan', 9, [
            'type' => 'blog',
            'payload' => [
                'title' => 'How to price your services without guessing',
                'excerpt' => 'A simple three-step method I use with every new client: know your costs, know your hours, then add the profit you deserve.',
                'doc' => ['type' => 'doc', 'content' => [
                    ['type' => 'heading', 'attrs' => ['level' => 2], 'content' => [['type' => 'text', 'text' => '1. Know your real costs']]],
                    ['type' => 'paragraph', 'content' => [['type' => 'text', 'text' => 'List everything: rent, data, transport, materials, your own salary. Most owners forget the last one.']]],
                    ['type' => 'heading', 'attrs' => ['level' => 2], 'content' => [['type' => 'text', 'text' => '2. Know your billable hours']]],
                    ['type' => 'paragraph', 'content' => [['type' => 'text', 'text' => 'You do not work 160 billable hours a month. Admin, quoting and travel eat at least a third.']]],
                    ['type' => 'heading', 'attrs' => ['level' => 2], 'content' => [['type' => 'text', 'text' => '3. Add profit on purpose']]],
                    ['type' => 'bulletList', 'content' => [
                        ['type' => 'listItem', 'content' => [['type' => 'paragraph', 'content' => [['type' => 'text', 'text' => 'Profit pays for growth, emergencies and slow months.']]]]],
                        ['type' => 'listItem', 'content' => [['type' => 'paragraph', 'content' => [['type' => 'text', 'text' => 'Start at 20% and review every quarter.']]]]],
                    ]],
                    ['type' => 'blockquote', 'content' => [['type' => 'paragraph', 'content' => [['type' => 'text', 'text' => 'Cheap is not a strategy. It is a countdown.']]]]],
                ]],
            ],
            'topic_ids' => ['taxes', 'small-business'],
        ]);
    }

    private function jobsAndPolls(): void
    {
        $this->make('jb_barista', 'kasi_kofi', 2, [
            'type' => 'job',
            'body' => 'Join the Kasi Kofi family! Training provided, passion required. ☕',
            'payload' => [
                'title' => 'Barista (weekends)', 'company' => 'Kasi Kofi', 'location' => 'Soweto',
                'employment_type' => 'part_time', 'salary_min' => 6000, 'salary_max' => 8000, 'currency' => 'ZAR',
                'expires_at' => now()->addDays(20)->toDateTimeString(),
            ],
        ]);

        $this->make('jb_tiler', 'nkosi_builders', 4, [
            'type' => 'job',
            'body' => 'Experienced tiler needed for residential projects in Joburg North.',
            'payload' => [
                'title' => 'Tiler (3-month contract)', 'company' => 'Nkosi Builders', 'location' => 'Johannesburg',
                'employment_type' => 'contract', 'salary_min' => 15000, 'salary_max' => 20000, 'currency' => 'ZAR',
                'expires_at' => now()->addDays(14)->toDateTimeString(),
            ],
        ]);

        $this->make('jb_intern', 'joburg_creatives', 6, [
            'type' => 'job',
            'body' => 'Paid internship for a design graduate who wants to learn brand strategy with real clients.',
            'payload' => [
                'title' => 'Junior Designer (Internship)', 'company' => 'Joburg Creatives', 'location' => 'Johannesburg (hybrid)',
                'employment_type' => 'internship', 'salary_min' => 7000, 'salary_max' => 9000, 'currency' => 'ZAR',
                'expires_at' => now()->addDays(25)->toDateTimeString(),
            ],
        ]);

        $polls = [
            ['pl_pay', 'kagiso', 'How do most of your customers pay?', ['Cash', 'Card / tap', 'EFT', 'SnapScan / Zapper'], 3],
            ['pl_social', 'fatima', 'Best platform for getting new customers in 2026?', ['WhatsApp', 'Instagram', 'TikTok', 'Facebook'], 2],
            ['pl_hours', 'nomsa', 'What time do you start work most days?', ['Before 5am', '5-7am', '7-9am', 'After 9am'], 5],
        ];

        foreach ($polls as [$key, $author, $question, $options, $days]) {
            $post = $this->make($key, $author, $days, [
                'type' => 'poll',
                'body' => $question,
                'payload' => ['options' => $options, 'duration_hours' => 168],
            ]);

            $optionIds = $post?->poll?->options()->pluck('id')->all() ?? [];
            if ($optionIds === []) {
                continue;
            }

            foreach ($this->pick($this->personalHandles(), 8, 18) as $handle) {
                $choice = $optionIds[mt_rand(0, count($optionIds) - 1)];
                $this->safely(fn () => $this->pollSvc->vote($this->p[$handle], $post, $choice));
            }
        }
    }

    // ------------------------------------------------------------------
    // Engagement
    // ------------------------------------------------------------------

    private function engage(): void
    {
        $threads = [
            'ph_bread' => [['thabo', 'Saving me two raisin loaves please! 🙏'], ['lwazi', 'Coffee and vetkoek Sunday is going to be legendary.'], ['palesa', 'These photos came out beautifully 😍']],
            'tx_q1' => [['ruan', '50% deposit on parts is standard. Put it in writing on the quote.'], ['jabu', 'We do 40% upfront, 40% mid-way, 20% on completion. Never had a problem since.'], ['precious', 'And send the invoice the same day. Late invoices get paid late.']],
            'tx_q2' => [['nadia', 'Instagram for the portfolio, TikTok for the reach. Do both, but post the same video. 😉'], ['amahle', 'TikTok! Show the before and after of a dress. People love a transformation.'], ['zanele', 'Instagram works best for bookings in my experience.']],
            'tx_win' => [['marike', 'Huge congrats Tshepo! 🎉'], ['lerato', 'This is massive. Well deserved!'], ['kagiso', 'From one small town hustler to another, proud of you! 🙌'], ['nomsa', 'Ke a leboga to YOU for the best spinach in Limpopo.']],
            'yt_sinek' => [['karabo', 'Start with why. I make every client watch this before a rebrand.'], ['amahle', 'Watched it on the taxi home. Goosebumps.']],
            'yt_cuddy' => [['refilwe', 'Doing this before my next wedding consult 😂'], ['nadia', 'Love that it worked for you Zanele! 💪']],
            'ln_sars' => [['kagiso', 'Did not know turnover tax existed. Booking a chat with you Ruan.'], ['precious', 'Great share. So many people miss this.']],
            'ev_market' => [['lwazi', 'Kasi Kofi will be there with the espresso cart! ☕'], ['refilwe', 'Can I still get a stall?'], ['nomsa', '@refilwe yes! DM me and I will send the form.']],
            'ev_funding' => [['tshepo', 'Registered! Do we need to bring financial statements?'], ['lerato', '@tshepo not needed. Just bring your questions. 🙂']],
            'ph_surf' => [['sipho', 'Booking my kids in for the December camp!'], ['luke', '@sipho we will look after them, promise. 🌊']],
            'ph_florals' => [['fatima', 'Stunning! We made the bridesmaids dresses for this wedding too. 💛'], ['palesa', 'The proteas 😍']],
            'tx_review' => [['zanele', '😂 Best review ever.'], ['thabo', 'Frame it next to the till!']],
            'tx_lesson' => [['ruan', 'Every business owner needs to hear this.'], ['nadia', 'Value > cheap. Writing this on my wall.']],
            'ph_coffee' => [['palesa', 'I am there at 6am. 🏃🏾‍♀️'], ['amahle', 'Rwanda beans are my favourite!']],
            'bl_pricing' => [['kagiso', 'Point 1 hit hard. I never pay myself first.'], ['nomsa', 'Sharing this with my baking group.']],
        ];

        foreach ($threads as $key => $comments) {
            $post = $this->made[$key] ?? null;
            if ($post === null) {
                continue;
            }

            $previous = null;
            foreach ($comments as [$author, $body]) {
                if (! isset($this->p[$author])) {
                    continue;
                }

                $parent = (str_starts_with($body, '@') && $previous) ? $previous->ulid : null;
                $previous = $this->safely(fn () => $this->commentsSvc->create($this->p[$author], $post, [
                    'body' => $body,
                    'parent_comment_id' => $parent,
                ])) ?? $previous;
            }
        }

        $generic = ['Love this! 🔥', 'So proud of local businesses like yours 🙌', 'Sharing this with my network.',
            'This is exactly what I needed today.', 'Keep going! 💪', 'Beautiful work 😍', 'Bookmarking this.',
            'Where can I find you?', 'Supporting local always. 🇿🇦', 'Great tip, thank you!'];

        $personal = $this->personalHandles();

        foreach ($this->made as $key => $post) {
            foreach ($this->pick($personal, 2, 16) as $handle) {
                if ($this->p[$handle]->id !== $post->profile_id) {
                    $this->safely(fn () => $this->reactionsSvc->like($this->p[$handle], $post));
                }
            }

            if (! isset($threads[$key]) && mt_rand(1, 100) <= 45) {
                foreach ($this->pick($personal, 1, 2) as $handle) {
                    $this->safely(fn () => $this->commentsSvc->create($this->p[$handle], $post, [
                        'body' => $generic[mt_rand(0, count($generic) - 1)],
                    ]));
                }
            }
        }
    }

    private function messages(): void
    {
        $dms = [
            // a, b, lines, read by b
            ['nomsa', 'lwazi', [
                ['nomsa', 'Hey Lwazi! Saw your post about the Rwanda beans. Still keen on the coffee & vetkoek Sunday?'],
                ['lwazi', 'Absolutely! Sunday the 14th works. I can do 80 cups from the cart.'],
                ['nomsa', 'Perfect, I\'ll bake 150 vetkoek. Let\'s split the profit 50/50?'],
                ['lwazi', 'Deal 🤝 I\'ll make a poster with Palesa.'],
            ], true],
            ['kagiso', 'ruan', [
                ['kagiso', 'Hi Ruan, saw your tax post. Can you help with my provisional tax? I\'m a bit behind 😬'],
                ['ruan', 'Sure Kagiso. Send me your last 6 months of bank statements and we\'ll sort it.'],
                ['kagiso', 'Sending now. Thank you!'],
            ], false],
            ['fatima', 'refilwe', [
                ['refilwe', 'Fatima! The bride loved the dresses. Want to do the bridal showcase together?'],
                ['fatima', 'Yes please! Can we share a table? Flowers + fabric = gorgeous display.'],
                ['refilwe', 'Love it. I\'ll book a double table. 💐🧵'],
            ], true],
            ['palesa', 'lwazi', [
                ['palesa', 'The Kasi Kofi product shots are ready! Sending the gallery link now.'],
                ['lwazi', 'Wow, these are incredible. Can we use 3 of them for the menu board?'],
                ['palesa', 'Of course, they\'re yours. Tag me when you post! 📸'],
            ], true],
            ['tshepo', 'thabo', [
                ['tshepo', 'Hi Thabo, would Braai Bros be interested in a weekly supply of fresh peppers and spinach?'],
                ['thabo', 'Definitely! What\'s your price per crate delivered to Joburg?'],
                ['tshepo', 'R180 per 10kg crate, delivery every Thursday.'],
            ], false],
            ['amahle', 'nadia', [
                ['amahle', 'Hi Nadia! I\'m a marketing student and I love your work. Any chance you\'d mentor me?'],
                ['nadia', 'Hi Amahle! Happy to. Let\'s do a coffee chat once a month to start. ☕'],
            ], false],
            ['jabu', 'lerato', [
                ['jabu', 'Lerato, I need a simple website for Nkosi Builders. Just a portfolio and a quote form.'],
                ['lerato', 'Easy! I\'ll send a proposal tonight. Do you have photos of past projects?'],
                ['jabu', 'Lots! I\'ll WhatsApp them.'],
                ['lerato', 'Proposal sent 📩'],
            ], false],
        ];

        foreach ($dms as [$a, $b, $lines, $readByB]) {
            $this->safely(function () use ($a, $b, $lines, $readByB) {
                $conversation = $this->messagingSvc->findOrCreateDm($this->p[$a], $this->p[$b]);
                $last = null;
                foreach ($lines as [$sender, $body]) {
                    $last = $this->messagingSvc->sendMessage($conversation, $this->p[$sender], ['body' => $body]);
                }

                if ($last !== null) {
                    $this->messagingSvc->markRead($conversation, $conversation->participantFor($this->p[$a]), $last);
                    if ($readByB) {
                        $this->messagingSvc->markRead($conversation, $conversation->participantFor($this->p[$b]), $last);
                    }
                }
            });
        }

        $this->safely(function () {
            $group = $this->messagingSvc->createGroup(
                $this->p['nomsa'],
                'Soweto Makers Market 🎪',
                array_map(fn ($h) => $this->p[$h]->ulid, ['lwazi', 'palesa', 'amahle', 'refilwe', 'thabo']),
                "1. Market updates only.\n2. Be kind.\n3. Support each other's posts!",
            );

            $group->update(['approval_status' => Conversation::APPROVAL_APPROVED, 'approved_at' => now()]);

            foreach ([
                ['nomsa', 'Welcome everyone! 40 stalls confirmed for the market. 🎉'],
                ['lwazi', 'Kasi Kofi cart will be by the main entrance.'],
                ['palesa', 'I\'ll take photos of every stall for your socials, free of charge. 📸'],
                ['refilwe', 'Bringing flower crowns for the kids corner! 🌸'],
                ['thabo', 'Braai Bros will do boerewors rolls. Need power for the warmers. Who do I speak to?'],
                ['nomsa', '@thabo I\'ll sort an extension from the stadium office.'],
                ['amahle', 'I made the Instagram countdown posts. Sharing in 5 min!'],
            ] as [$sender, $body]) {
                $this->messagingSvc->sendMessage($group, $this->p[$sender], ['body' => $body]);
            }
        });
    }

    /** Spread the new posts over the last three weeks. */
    private function backdate(): void
    {
        foreach ($this->made as $key => $post) {
            $days = $this->ages[$key] ?? 0;

            $when = now()->subDays($days)->setTime(6 + mt_rand(0, 14), mt_rand(0, 59));
            if ($when->isFuture()) {
                $when = now()->subMinutes(mt_rand(5, 300));
            }

            Post::query()->whereKey($post->getKey())->update([
                'created_at' => $when,
                'published_at' => $when,
            ]);
        }
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    /** Create a post through PostService (so all hooks fire). */
    private function make(string $key, string $author, int $daysAgo, array $data): ?Post
    {
        if (! isset($this->p[$author])) {
            return null;
        }

        $profile = $this->p[$author];
        $owner = User::query()->find($profile->user_id);

        $post = $this->safely(fn () => $this->postsSvc->create($owner, $profile, $data));

        if (! $post instanceof Post) {
            return null;
        }

        $this->ages[$key] = $daysAgo;

        return $this->made[$key] = $post;
    }

    /** @return list<string> public personal profile handles */
    private function personalHandles(): array
    {
        return array_keys(array_filter(
            $this->p,
            fn (Profile $profile) => $profile->kind === Profile::KIND_PERSONAL && ! $profile->is_private,
        ));
    }

    /**
     * Run a step, logging and skipping it on failure so one bad asset or rule
     * never aborts the whole showcase.
     */
    private function safely(callable $fn): mixed
    {
        try {
            return $fn();
        } catch (Throwable $e) {
            $this->command?->warn('  skipped: '.mb_strimwidth($e->getMessage(), 0, 160, '…'));

            return null;
        }
    }

    /** @return list<string> a random subset (min..max) of the given items */
    private function pick(array $items, int $min, int $max): array
    {
        $items = array_values($items);
        shuffle($items);

        return array_slice($items, 0, min(count($items), mt_rand($min, $max)));
    }

    private function httpsOnly(?string $url): ?string
    {
        return ($url !== null && str_starts_with($url, 'https://')) ? $url : null;
    }

    /** Next photo URL from a pool (round-robin so repeats are spread out). */
    private function nextPhotoUrl(string $pool): ?string
    {
        $list = $this->photoPool[$pool] ?? [];
        if ($list === []) {
            return null;
        }

        $i = $this->photoCursor[$pool] ?? 0;
        $this->photoCursor[$pool] = $i + 1;

        return $list[$i % count($list)]['url'] ?? null;
    }

    private function download(string $url): ?string
    {
        if (isset($this->downloaded[$url]) && is_file($this->downloaded[$url])) {
            return $this->downloaded[$url];
        }

        try {
            $response = Http::timeout(30)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; SBH-demo-seeder/1.0)'])
                ->get($url);
        } catch (Throwable) {
            return null;
        }

        $type = (string) $response->header('Content-Type');
        if (! $response->successful() || ! str_starts_with($type, 'image/')) {
            return null;
        }

        $ext = str_contains($type, 'webp') ? 'webp' : (str_contains($type, 'png') ? 'png' : 'jpg');

        $dir = storage_path('app/demo-assets');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $path = $dir.'/'.md5($url).'.'.$ext;
        file_put_contents($path, $response->body());

        return $this->downloaded[$url] = $path;
    }

    /** Store the next photo from a pool as a Media item owned by the profile. */
    private function photoMedia(string $handle, string $pool): ?Media
    {
        $url = $this->nextPhotoUrl($pool);
        $path = $url ? $this->download($url) : null;

        if ($path === null || ! isset($this->p[$handle])) {
            return null;
        }

        // Hand MediaService a copy so the download cache survives.
        $copy = sys_get_temp_dir().'/demo-'.bin2hex(random_bytes(6)).'.'.pathinfo($path, PATHINFO_EXTENSION);
        copy($path, $copy);

        try {
            return $this->safely(fn () => $this->mediaSvc->storeImage(
                $this->p[$handle],
                new UploadedFile($copy, basename($copy), mime_content_type($copy) ?: null, null, true),
            ));
        } finally {
            @unlink($copy);
        }
    }

    /** Centre-crop the next photo from a pool onto the public disk. */
    private function cropPhoto(string $pool, int $width, int $height, string $dest): ?string
    {
        $url = $this->nextPhotoUrl($pool);
        $path = $url ? $this->download($url) : null;

        if ($path === null) {
            return null;
        }

        return $this->safely(function () use ($path, $width, $height, $dest) {
            $encoded = Image::decodePath($path)->cover($width, $height)->encode(new WebpEncoder(quality: 82));
            Storage::disk('public')->put($dest, (string) $encoded);

            return $dest;
        });
    }

    /** @return array<string, mixed> YouTube / Vimeo oEmbed data (title, thumbnail_url) */
    private function oembed(string $url): array
    {
        $endpoint = str_contains($url, 'vimeo.com')
            ? 'https://vimeo.com/api/oembed.json?url='.urlencode($url)
            : 'https://www.youtube.com/oembed?format=json&url='.urlencode($url);

        try {
            $response = Http::timeout(15)->get($endpoint);

            return $response->successful() ? (array) $response->json() : [];
        } catch (Throwable) {
            return [];
        }
    }

    /** Best-effort og:image for a page (https only), or null. */
    private function openGraphImage(string $url): ?string
    {
        try {
            $html = (string) Http::timeout(12)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; SBH-demo-seeder/1.0)'])
                ->get($url)
                ->body();
        } catch (Throwable) {
            return null;
        }

        if (preg_match('/<meta[^>]+property=["\']og:image["\'][^>]*content=["\']([^"\']+)/i', $html, $m)
            || preg_match('/<meta[^>]+content=["\']([^"\']+)["\'][^>]*property=["\']og:image["\']/i', $html, $m)) {
            return $this->httpsOnly(html_entity_decode($m[1]));
        }

        return null;
    }
}
