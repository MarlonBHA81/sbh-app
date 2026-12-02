<?php

use App\Http\Controllers\Api\V1\AccessTokenController;
use App\Http\Controllers\Api\V1\AccountController;
use App\Http\Controllers\Api\V1\AdSlotController;
use App\Http\Controllers\Api\V1\AnnouncementController;
use App\Http\Controllers\Api\V1\AdTrackController;
use App\Http\Controllers\Api\V1\AlertWebhookController;
use App\Http\Controllers\Api\V1\AnalyticsController;
use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\PasswordResetController;
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use App\Http\Controllers\Api\V1\Auth\SocialAuthController;
use App\Http\Controllers\Api\V1\Auth\TokenController;
use App\Http\Controllers\Api\V1\Auth\TwoFactorController;
use App\Http\Controllers\Api\V1\BlockController;
use App\Http\Controllers\Api\V1\BriefController;
use App\Http\Controllers\Api\V1\BugReportController;
use App\Http\Controllers\Api\V1\BusinessCategoryController;
use App\Http\Controllers\Api\V1\BusinessDirectoryController;
use App\Http\Controllers\Api\V1\BusinessEventController;
use App\Http\Controllers\Api\V1\BusinessMatchController;
use App\Http\Controllers\Api\V1\BusinessNeedController;
use App\Http\Controllers\Api\V1\CampaignController;
use App\Http\Controllers\Api\V1\ChallengeController;
use App\Http\Controllers\Api\V1\CheckoutController;
use App\Http\Controllers\Api\V1\CoachController;
use App\Http\Controllers\Api\V1\CommentController;
use App\Http\Controllers\Api\V1\CommentReactionController;
use App\Http\Controllers\Api\V1\ConnectionController;
use App\Http\Controllers\Api\V1\ConsentController;
use App\Http\Controllers\Api\V1\ConversationController;
use App\Http\Controllers\Api\V1\ConversationParticipantController;
use App\Http\Controllers\Api\V1\Corporate\CohortController as CorporateCohortController;
use App\Http\Controllers\Api\V1\Corporate\EnrolmentController as CorporateEnrolmentController;
use App\Http\Controllers\Api\V1\Corporate\ProgrammeController as CorporateProgrammeController;
use App\Http\Controllers\Api\V1\Corporate\SupplierController as CorporateSupplierController;
use App\Http\Controllers\Api\V1\Corporate\TrackingController as CorporateTrackingController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\DailyController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\EnrolmentController;
use App\Http\Controllers\Api\V1\FeedController;
use App\Http\Controllers\Api\V1\FollowController;
use App\Http\Controllers\Api\V1\FollowRequestController;
use App\Http\Controllers\Api\V1\GamificationController;
use App\Http\Controllers\Api\V1\GeoController;
use App\Http\Controllers\Api\V1\GoalController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\LessonController;
use App\Http\Controllers\Api\V1\LiveSessionController;
use App\Http\Controllers\Api\V1\MasterclassController;
use App\Http\Controllers\Api\V1\MeController;
use App\Http\Controllers\Api\V1\MediaController;
use App\Http\Controllers\Api\V1\MediaFileController;
use App\Http\Controllers\Api\V1\MentorController;
use App\Http\Controllers\Api\V1\MessageController;
use App\Http\Controllers\Api\V1\MessageReactionController;
use App\Http\Controllers\Api\V1\MuteController;
use App\Http\Controllers\Api\V1\MyMasterclassController;
use App\Http\Controllers\Api\V1\MyPostController;
use App\Http\Controllers\Api\V1\MyProfileController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\OpportunityController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\PayFastWebhookController;
use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\PostInteractionController;
use App\Http\Controllers\Api\V1\PostReactionController;
use App\Http\Controllers\Api\V1\PostSeenController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Controllers\Api\V1\ProfileImageController;
use App\Http\Controllers\Api\V1\ProfileLocationController;
use App\Http\Controllers\Api\V1\ProfileMemberController;
use App\Http\Controllers\Api\V1\ProfileSearchController;
use App\Http\Controllers\Api\V1\Public\PublicPostController;
use App\Http\Controllers\Api\V1\Public\PublicProfileController;
use App\Http\Controllers\Api\V1\Public\PublicSitemapController;
use App\Http\Controllers\Api\V1\PurchaseController;
use App\Http\Controllers\Api\V1\PushSubscriptionController;
use App\Http\Controllers\Api\V1\ReportController;
use App\Http\Controllers\Api\V1\ResourceController;
use App\Http\Controllers\Api\V1\SearchController;
use App\Http\Controllers\Api\V1\ShopController;
use App\Http\Controllers\Api\V1\ShopSeenController;
use App\Http\Controllers\Api\V1\StatusController;
use App\Http\Controllers\Api\V1\StoreAnalyticsController;
use App\Http\Controllers\Api\V1\StoreController;
use App\Http\Controllers\Api\V1\StoreCourseController;
use App\Http\Controllers\Api\V1\StoreProductController;
use App\Http\Controllers\Api\V1\StreamingWebhookController;
use App\Http\Controllers\Api\V1\SupplierEnrolmentController;
use App\Http\Controllers\Api\V1\TopicController;
use App\Http\Controllers\Api\V1\UploadController;
use App\Http\Controllers\Api\V1\VerificationAdminController;
use App\Http\Controllers\Api\V1\VerificationController;
use App\Http\Controllers\Api\V1\WellnessController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API v1 Routes (prefix: /api/v1)
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->group(function () {
    Route::post('register', RegisterController::class)->middleware('throttle:auth');
    Route::post('login', [LoginController::class, 'login'])->middleware('throttle:auth');
    // Second step for accounts with TOTP 2FA: verify a code (or recovery code)
    // against the pending session established by /auth/login.
    Route::post('login/challenge', [LoginController::class, 'challenge'])->middleware(['web', 'throttle:auth']);
    Route::post('logout', [LoginController::class, 'logout'])->middleware('auth:sanctum');
    Route::post('token', TokenController::class)->middleware('throttle:auth');

    Route::post('forgot-password', [PasswordResetController::class, 'forgot'])->middleware('throttle:auth');
    Route::post('reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:auth');

    // Socialite web flow needs sessions, hence the web middleware group.
    Route::middleware('web')->group(function () {
        Route::get('{provider}/redirect', [SocialAuthController::class, 'redirect'])
            ->whereIn('provider', ['google', 'facebook', 'twitter']);
        Route::get('{provider}/callback', [SocialAuthController::class, 'callback'])
            ->whereIn('provider', ['google', 'facebook', 'twitter']);
    });
});

// Public status flags (maintenance banner, registration toggle).
Route::get('status', StatusController::class);

// Deep readiness probe (db/cache/storage/queue) — 200 healthy, 503 otherwise.
Route::get('health', HealthController::class);

// Unauthenticated read endpoints for Next.js SSR metadata / SEO. No auth or
// active-profile resolution; privacy walls are enforced inside the controllers.
Route::prefix('public')->middleware('throttle:60,1')->group(function () {
    Route::get('profiles/{handle}', [PublicProfileController::class, 'show']);
    Route::get('profiles/{handle}/posts', [PublicProfileController::class, 'posts']);
    Route::get('posts/{ulid}', [PublicPostController::class, 'show']);
    Route::get('sitemap', PublicSitemapController::class);
});

// Public business category taxonomy (cached).
Route::get('business/categories', [BusinessCategoryController::class, 'index']);

// Post/message attachments (CB-7): only reachable via the short-lived signed
// URL that Media::url() issues; there is no permanent public address.
Route::get('media-files/{media}/{variant}', MediaFileController::class)
    ->middleware(['signed', 'throttle:600,1'])
    ->name('media.file');

// PayFast ITN (Shop P2) — server-to-server payment confirmation; unauthenticated.
// Closed (404) while the shop flag is off: the app takes no payments.
Route::post('shop/payfast/itn', PayFastWebhookController::class)->middleware(['feature:shop', 'throttle:60,1']);

// Streaming provider webhook (ask #4) — live-status updates; unauthenticated.
Route::post('streaming/webhook', StreamingWebhookController::class)->middleware('throttle:120,1');

// Observability alert receiver — error monitors POST signed alerts here; the
// HMAC signature is verified in the controller (unauthenticated, server-to-server).
Route::post('observability/alert', AlertWebhookController::class)->middleware('throttle:60,1');

// Signed, short-lived download of an owned product file. The URL is minted by
// GET me/purchases/{product}/download-url after an ownership check; the `signed`
// middleware enforces the signature + expiry, so no session is needed here.
Route::get('shop/download/{product}', [PurchaseController::class, 'signedDownload'])
    ->middleware('signed')
    ->name('shop.download.signed');

// Public profile routes (viewer resolved when authenticated).
Route::middleware('profile.active')->group(function () {
    Route::get('profiles/{handle}', [ProfileController::class, 'show']);
    Route::get('profiles/{handle}/followers', [ProfileController::class, 'followers']);
    Route::get('profiles/{handle}/following', [ProfileController::class, 'following']);

    Route::get('topics/tree', [TopicController::class, 'tree']);
    Route::get('topics/{slug}', [TopicController::class, 'show']);
});

Route::middleware(['auth:sanctum', 'not_banned', 'profile.active'])->group(function () {
    Route::get('me', [MeController::class, 'show']);
    Route::patch('me', [MeController::class, 'update']);
    // Data-subject rights (GDPR/POPIA): export + account deletion.
    Route::get('me/export', [AccountController::class, 'export']);
    Route::delete('me/account', [AccountController::class, 'destroy'])->middleware('throttle:auth');

    // Server-side cookie/privacy consent record (POPIA).
    Route::get('me/consent', [ConsentController::class, 'show']);
    Route::post('me/consent', [ConsentController::class, 'store']);

    // Member TOTP two-factor auth: enrol → confirm → manage. Sensitive
    // mutations are throttled with the auth limiter (identity re-proof).
    Route::get('me/2fa', [TwoFactorController::class, 'status']);
    Route::post('me/2fa/enroll', [TwoFactorController::class, 'enroll'])->middleware('throttle:auth');
    Route::post('me/2fa/confirm', [TwoFactorController::class, 'confirm'])->middleware('throttle:auth');
    Route::post('me/2fa/recovery-codes', [TwoFactorController::class, 'recoveryCodes'])->middleware('throttle:auth');
    Route::delete('me/2fa', [TwoFactorController::class, 'disable'])->middleware('throttle:auth');

    // Business verification: submit ID/CIPC/B-BBEE docs + read review status.
    Route::get('me/verification', [VerificationController::class, 'show']);
    Route::post('me/verification', [VerificationController::class, 'store'])->middleware('throttle:uploads');

    // ESD (Enterprise & Supplier Development) — gated by the super-admin
    // 'esd' feature flag; the whole surface 404s when it is switched off.
    Route::middleware('feature:esd')->group(function () {
        // Supplier enrolment: a verified business acts on invites and applies
        // to open programme cohorts.
        Route::get('me/enrolments', [SupplierEnrolmentController::class, 'index']);
        Route::post('cohorts/{cohort}/apply', [SupplierEnrolmentController::class, 'apply']);
        Route::post('me/enrolments/{enrolment}/accept', [SupplierEnrolmentController::class, 'accept']);
        Route::post('me/enrolments/{enrolment}/withdraw', [SupplierEnrolmentController::class, 'withdraw']);

        // Corporate self-serve portal. Every endpoint requires the active
        // profile to be a corporate the user can manage; isolation is enforced
        // per request in InteractsWithActiveCorporate.
        Route::prefix('corporate')->group(function () {
            Route::get('suppliers', [CorporateSupplierController::class, 'index']);
            Route::get('programmes', [CorporateProgrammeController::class, 'index']);
            Route::post('programmes', [CorporateProgrammeController::class, 'store']);
            Route::get('programmes/{programme}', [CorporateProgrammeController::class, 'show']);
            Route::get('programmes/{programme}/report', [CorporateProgrammeController::class, 'report']);
            Route::post('programmes/{programme}/cohorts', [CorporateCohortController::class, 'store']);
            Route::get('cohorts/{cohort}', [CorporateCohortController::class, 'show']);
            Route::post('cohorts/{cohort}/enrolments', [CorporateEnrolmentController::class, 'store']);
            Route::post('enrolments/{enrolment}/transition', [CorporateEnrolmentController::class, 'transition']);
            Route::post('enrolments/{enrolment}/milestones', [CorporateTrackingController::class, 'storeMilestone']);
            Route::post('milestones/{milestone}/update', [CorporateTrackingController::class, 'updateMilestone']);
            Route::post('enrolments/{enrolment}/disbursements', [CorporateTrackingController::class, 'storeDisbursement']);
            Route::post('disbursements/{disbursement}/paid', [CorporateTrackingController::class, 'markDisbursementPaid']);
        });
    });

    // Bearer-token (device) management for clients that authenticate via
    // POST /auth/token. Throttled with the auth limiter: revocation is a
    // security action and enumeration of token ids shouldn't be cheap.
    Route::get('me/tokens', [AccessTokenController::class, 'index']);
    Route::delete('me/tokens', [AccessTokenController::class, 'destroyAll'])->middleware('throttle:auth');
    Route::delete('me/tokens/{id}', [AccessTokenController::class, 'destroy'])->middleware('throttle:auth');

    Route::get('me/profiles', [MyProfileController::class, 'index']);
    Route::post('me/profiles', [MyProfileController::class, 'store']);
    Route::patch('me/profiles/{profile}', [MyProfileController::class, 'update']);
    Route::delete('me/profiles/{profile}', [MyProfileController::class, 'destroy']);

    // Team management for multi-user business profiles (Roles P4).
    Route::get('me/profiles/{profile}/members', [ProfileMemberController::class, 'index']);
    Route::post('me/profiles/{profile}/members', [ProfileMemberController::class, 'store']);
    Route::patch('me/profiles/{profile}/members/{handle}', [ProfileMemberController::class, 'updateRole']);
    Route::delete('me/profiles/{profile}/members/{handle}', [ProfileMemberController::class, 'destroy']);

    Route::post('me/profiles/{profile}/avatar', [ProfileImageController::class, 'storeAvatar']);
    Route::delete('me/profiles/{profile}/avatar', [ProfileImageController::class, 'destroyAvatar']);
    Route::post('me/profiles/{profile}/cover', [ProfileImageController::class, 'storeCover']);
    Route::delete('me/profiles/{profile}/cover', [ProfileImageController::class, 'destroyCover']);
    Route::post('me/profiles/{profile}/location', [ProfileLocationController::class, 'store']);
    Route::delete('me/profiles/{profile}/location', [ProfileLocationController::class, 'destroy']);

    Route::get('me/follow-requests', [FollowRequestController::class, 'index']);
    Route::post('me/follow-requests/{follow}/accept', [FollowRequestController::class, 'accept']);
    Route::post('me/follow-requests/{follow}/decline', [FollowRequestController::class, 'decline']);

    Route::post('profiles/{handle}/follow', [FollowController::class, 'store']);
    Route::delete('profiles/{handle}/follow', [FollowController::class, 'destroy']);

    // Safety: blocks, mutes, reports.
    Route::get('me/blocks', [BlockController::class, 'index']);
    Route::post('profiles/{handle}/block', [BlockController::class, 'store']);
    Route::delete('profiles/{handle}/block', [BlockController::class, 'destroy']);

    Route::get('me/mutes', [MuteController::class, 'index']);
    Route::post('profiles/{handle}/mute', [MuteController::class, 'store']);
    Route::delete('profiles/{handle}/mute', [MuteController::class, 'destroy']);

    Route::post('reports', [ReportController::class, 'store'])->middleware('throttle:reports');

    // Bug reports — members flag problems they hit; triaged in the admin panel.
    Route::post('bug-reports', [BugReportController::class, 'store'])->middleware('throttle:reports');

    Route::post('media', [MediaController::class, 'store']);
    Route::get('media/{media}', [MediaController::class, 'show']);
    // Browser-captured video poster (no ffmpeg on shared hosting).
    Route::post('media/{media}/poster', [MediaController::class, 'poster'])->middleware('throttle:uploads');

    // Chunked video/audio uploads.
    Route::post('uploads', [UploadController::class, 'store'])->middleware('throttle:uploads');
    Route::put('uploads/{upload}/chunks/{index}', [UploadController::class, 'chunk'])->whereNumber('index')->middleware('throttle:uploads');
    Route::post('uploads/{upload}/complete', [UploadController::class, 'complete']);
    Route::delete('uploads/{upload}', [UploadController::class, 'destroy']);

    Route::get('me/posts', [MyPostController::class, 'index']);

    Route::post('posts/suggest-topics', [PostController::class, 'suggestTopics'])
        ->middleware('throttle:suggest-topics');

    Route::post('posts', [PostController::class, 'store']);
    Route::get('posts/{post}', [PostController::class, 'show']);
    Route::patch('posts/{post}', [PostController::class, 'update']);
    Route::delete('posts/{post}', [PostController::class, 'destroy']);
    Route::post('posts/{post}/reveal', [PostController::class, 'reveal']);

    // Batch view tracking (one view per post per profile per day).
    Route::post('posts/seen', [PostSeenController::class, 'store'])->middleware('throttle:60,1');

    Route::get('profiles/{handle}/posts', [ProfileController::class, 'posts']);

    // Ad Center: promoted-post campaign management is admin-only.
    Route::middleware('admin')->group(function () {
        Route::get('ads/campaigns', [CampaignController::class, 'index']);
        Route::post('ads/campaigns', [CampaignController::class, 'store']);
        Route::get('ads/campaigns/{campaign}', [CampaignController::class, 'show']);
        Route::patch('ads/campaigns/{campaign}', [CampaignController::class, 'update']);
        Route::delete('ads/campaigns/{campaign}', [CampaignController::class, 'destroy']);

        // Stream a submitted verification document to a reviewer (private disk).
        Route::get('admin/verifications/documents/{document}/download', [VerificationAdminController::class, 'downloadDocument']);
    });

    // Tracking stays open to every authenticated user — impressions and clicks
    // come from the whole audience, not just admins, and must always work.
    Route::post('ads/track', [AdTrackController::class, 'store'])->middleware('throttle:120,1');

    // Member-facing sponsor slot display — gated by the 'ads' (promoted posts) flag.
    Route::get('ads/slots/{placement}', [AdSlotController::class, 'show'])->middleware('feature:ads');

    // Creator analytics dashboard (the "Business Tools" / insights tile) —
    // gated by the 'business_tools' feature flag.
    Route::middleware('feature:business_tools')->group(function () {
        Route::get('analytics/overview', [AnalyticsController::class, 'overview']);
        Route::get('analytics/posts', [AnalyticsController::class, 'posts']);
    });

    // Gamification: XP, ranks and leaderboards.
    Route::middleware('feature:gamification')->group(function () {
        Route::get('me/xp', [GamificationController::class, 'xp']);
        Route::get('gamification/leaderboard', [GamificationController::class, 'leaderboard']);
        Route::get('challenges', [ChallengeController::class, 'index']);
        // Facilitator-created challenges (Roles P2) — gated by ChallengePolicy.
        Route::post('challenges', [ChallengeController::class, 'store']);
        Route::get('challenges/{challenge}', [ChallengeController::class, 'show']);
        Route::patch('challenges/{challenge}', [ChallengeController::class, 'update']);
        Route::post('challenges/{challenge}/join', [ChallengeController::class, 'join']);
        Route::delete('challenges/{challenge}/join', [ChallengeController::class, 'leave']);
        Route::get('gamification/ranks', [GamificationController::class, 'ranks']);
    });

    // Today's connections (V1 · CONNECT) — people to meet, with a reason.
    Route::get('me/connections', [ConnectionController::class, 'today']);

    // Mentor matching (V2 · CONNECT) — opted-in mentors ranked by relevance.
    // Gated by the 'community' flag (mentors, Q&A, forums).
    Route::get('mentors', [MentorController::class, 'index'])->middleware('feature:community');

    // Daily challenge + streak (V1 · PROGRESS).
    Route::get('me/daily', [DailyController::class, 'today']);
    Route::post('me/daily/complete', [DailyController::class, 'complete']);
    Route::get('me/streak', [DailyController::class, 'streak']);

    // Business dashboard & goals (V3 · PROGRESS) — a member's growth view.
    Route::get('me/dashboard', [DashboardController::class, 'show']);
    Route::get('me/goals', [GoalController::class, 'index']);
    Route::post('me/goals', [GoalController::class, 'store']);
    Route::patch('goals/{goal}', [GoalController::class, 'update']);
    Route::delete('goals/{goal}', [GoalController::class, 'destroy']);

    // Wellness & resilience space (V3 · BELONG) — supportive, never gamified.
    Route::middleware('feature:wellness')->group(function () {
        Route::get('wellness/resources', [WellnessController::class, 'resources']);
        Route::get('me/wellness/checkins', [WellnessController::class, 'checkins']);
        Route::post('me/wellness/checkins', [WellnessController::class, 'storeCheckin']);
    });

    // Opportunities (V1 · GROW) — admin-curated tenders, funding, grants.
    Route::middleware('feature:opportunities')->group(function () {
        Route::get('opportunities', [OpportunityController::class, 'index']);
        // Fit-ranked opportunities for the member (V3 · personalised Home).
        Route::get('me/opportunities/suggested', [OpportunityController::class, 'suggested']);
        Route::get('me/opportunities/saved', [OpportunityController::class, 'saved']);
        Route::get('opportunities/{opportunity}', [OpportunityController::class, 'show']);
        Route::post('opportunities/{opportunity}/save', [OpportunityController::class, 'save']);
        Route::delete('opportunities/{opportunity}/save', [OpportunityController::class, 'unsave']);
    });

    // Resource Library (V2 · LEARN) — admin-curated templates, checklists,
    // toolkits and AI prompts, bookmarkable like opportunities.
    Route::get('resources', [ResourceController::class, 'index']);
    Route::get('me/resources/saved', [ResourceController::class, 'saved']);
    Route::get('resources/{resource}', [ResourceController::class, 'show']);
    Route::post('resources/{resource}/save', [ResourceController::class, 'save']);
    Route::delete('resources/{resource}/save', [ResourceController::class, 'unsave']);

    // Masterclasses & cohorts (V3 · LEARN) — longer programmes members enrol in.
    Route::middleware('feature:masterclasses')->group(function () {
        Route::get('masterclasses', [MasterclassController::class, 'index']);
        // Facilitator self-serve authoring (mirrors the store-owner tier).
        Route::get('me/masterclasses', [MyMasterclassController::class, 'index']);
        Route::post('me/masterclasses', [MyMasterclassController::class, 'store']);
        Route::patch('me/masterclasses/{masterclass}', [MyMasterclassController::class, 'update']);
        Route::delete('me/masterclasses/{masterclass}', [MyMasterclassController::class, 'destroy']);
        Route::get('masterclasses/{masterclass}', [MasterclassController::class, 'show']);
        Route::post('masterclasses/{masterclass}/enrol', [MasterclassController::class, 'enrol'])->middleware('throttle:checkout');
        Route::delete('masterclasses/{masterclass}/enrol', [MasterclassController::class, 'withdraw']);
        // Live streaming (ask #4): members watch; hosting is the creator or an
        // admin (authorised in the controller via MasterclassPolicy::host).
        Route::get('masterclasses/{masterclass}/live', [LiveSessionController::class, 'show']);
        Route::post('masterclasses/{masterclass}/live/react', [LiveSessionController::class, 'react'])
            ->middleware('throttle:60,1');
        Route::post('masterclasses/{masterclass}/live', [LiveSessionController::class, 'store']);
        Route::delete('masterclasses/{masterclass}/live', [LiveSessionController::class, 'end']);
    });

    // Bite-size learning modules (V2 · LEARN) — short lessons that award XP.
    Route::get('learn/lessons', [LessonController::class, 'index']);
    Route::get('me/learn/progress', [LessonController::class, 'progress']);
    Route::get('learn/lessons/{lesson}', [LessonController::class, 'show']);
    Route::post('learn/lessons/{lesson}/complete', [LessonController::class, 'complete']);

    // AI Business Coach v1 (V2 · LEARN) — persisted chat; works with no API key.
    Route::middleware('feature:coach')->group(function () {
        Route::get('coach', [CoachController::class, 'show']);
        // Deep Coach (V3) — fit-ranked opportunities + recommended lessons.
        Route::get('coach/suggestions', [CoachController::class, 'suggestions']);
        Route::post('coach/messages', [CoachController::class, 'store'])->middleware('throttle:coach');
        Route::delete('coach', [CoachController::class, 'destroy']);
    });

    // Marketplace (Shop P1) — browse stores/products; vendor management under /me/store.
    Route::middleware('feature:shop')->group(function () {
        Route::get('shop/stores', [ShopController::class, 'stores']);
        Route::get('shop/stores/{store}', [ShopController::class, 'store']);
        Route::get('shop/stores/{store}/products', [ShopController::class, 'storeProducts']);
        Route::get('shop/products/{product}', [ShopController::class, 'product']);
        Route::get('me/store', [StoreController::class, 'show']);
        Route::post('me/store', [StoreController::class, 'upsert']);
        Route::get('me/store/products', [StoreProductController::class, 'index']);
        Route::post('me/store/products', [StoreProductController::class, 'store']);
        Route::patch('me/store/products/{product}', [StoreProductController::class, 'update']);
        Route::delete('me/store/products/{product}', [StoreProductController::class, 'destroy']);
        Route::post('me/store/products/{product}/file', [StoreProductController::class, 'uploadFile'])->middleware('throttle:uploads');

        // Checkout + orders + entitlements (Shop P2). Payment is confirmed by the ITN.
        Route::post('shop/checkout/quote', [CheckoutController::class, 'quote'])->middleware('throttle:60,1');
        Route::post('shop/checkout', [CheckoutController::class, 'store'])->middleware('throttle:checkout');
        Route::get('shop/orders/{order}', [CheckoutController::class, 'show']);
        Route::get('me/orders', [OrderController::class, 'index']);
        Route::get('me/store/orders', [OrderController::class, 'storeOrders']);
        Route::get('me/store/analytics', [StoreAnalyticsController::class, 'show']);
        Route::post('shop/seen', [ShopSeenController::class, 'store'])->middleware('throttle:60,1');
        Route::get('me/purchases', [PurchaseController::class, 'index']);
        Route::get('me/purchases/{product}/download', [PurchaseController::class, 'download']);
        Route::get('me/purchases/{product}/download-url', [PurchaseController::class, 'downloadUrl']);
    });

    // Courses + free enrolment + in-app tools (Shop P3). Content is gated by the Purchase entitlement.
    Route::middleware('feature:courses')->group(function () {
        Route::get('shop/products/{product}/curriculum', [CourseController::class, 'outline']);
        Route::post('shop/products/{product}/enrol', [EnrolmentController::class, 'store'])->middleware('throttle:checkout');
        Route::get('me/courses/lessons/{lesson}', [CourseController::class, 'lesson']);
        Route::post('me/courses/lessons/{lesson}/complete', [CourseController::class, 'complete']);
        Route::get('me/courses/lessons/{lesson}/attachment', [CourseController::class, 'attachment']);
        // Vendor course authoring.
        Route::get('me/store/products/{product}/curriculum', [StoreCourseController::class, 'index']);
        Route::post('me/store/products/{product}/modules', [StoreCourseController::class, 'storeModule']);
        Route::patch('me/store/modules/{module}', [StoreCourseController::class, 'updateModule']);
        Route::delete('me/store/modules/{module}', [StoreCourseController::class, 'destroyModule']);
        Route::post('me/store/modules/{module}/lessons', [StoreCourseController::class, 'storeLesson']);
        Route::patch('me/store/lessons/{lesson}', [StoreCourseController::class, 'updateLesson']);
        Route::delete('me/store/lessons/{lesson}', [StoreCourseController::class, 'destroyLesson']);
        Route::post('me/store/lessons/{lesson}/attachment', [StoreCourseController::class, 'uploadAttachment'])->middleware('throttle:uploads');
        Route::post('me/store/products/{product}/curriculum/reorder', [StoreCourseController::class, 'reorder']);
    });

    // Daily Business Brief (V2 · Feature 7) — a personalised daily card; works with no API key.
    Route::get('me/brief', [BriefController::class, 'show']);

    Route::get('me/topics', [TopicController::class, 'mine']);
    Route::post('topics/{slug}/follow', [TopicController::class, 'follow']);
    Route::delete('topics/{slug}/follow', [TopicController::class, 'unfollow']);

    // Q&A feed — gated by the 'community' flag (mentors, Q&A, forums).
    Route::get('feeds/questions', [FeedController::class, 'questions'])->middleware('feature:community');
    Route::get('feeds/wins', [FeedController::class, 'wins']);
    Route::get('announcements', [AnnouncementController::class, 'index']);
    Route::get('feeds/following', [FeedController::class, 'following']);
    Route::get('feeds/for-you', [FeedController::class, 'forYou']);
    Route::get('feeds/nearby', [FeedController::class, 'nearby']);
    Route::get('feeds/local', [FeedController::class, 'local']);
    Route::get('feeds/topics/{slug}', [FeedController::class, 'topic']);

    // Reactions & votes (write endpoints throttled by the 'engagement' limiter).
    Route::middleware('throttle:engagement')->group(function () {
        Route::post('posts/{post}/like', [PostReactionController::class, 'like']);
        Route::delete('posts/{post}/like', [PostReactionController::class, 'unlike']);
        Route::post('posts/{post}/vote', [PostReactionController::class, 'vote']);

        // Satellite interactions (poll vote, quiz attempt, event RSVP).
        Route::post('posts/{post}/poll-vote', [PostInteractionController::class, 'pollVote']);
        Route::post('posts/{post}/quiz-attempt', [PostInteractionController::class, 'quizAttempt']);
        Route::post('posts/{post}/rsvp', [PostInteractionController::class, 'rsvp']);

        Route::post('comments/{comment}/like', [CommentReactionController::class, 'like']);
        Route::delete('comments/{comment}/like', [CommentReactionController::class, 'unlike']);
        Route::post('comments/{comment}/vote', [CommentReactionController::class, 'vote']);

        Route::patch('comments/{comment}', [CommentController::class, 'update']);
        Route::delete('comments/{comment}', [CommentController::class, 'destroy']);

        // Post author marks a reply helpful (V1 · contribution recognition).
        Route::post('comments/{comment}/helpful', [CommentController::class, 'markHelpful']);
        Route::delete('comments/{comment}/helpful', [CommentController::class, 'unmarkHelpful']);
    });

    // Comments.
    Route::get('posts/{post}/comments', [CommentController::class, 'index']);
    Route::post('posts/{post}/comments', [CommentController::class, 'store'])->middleware('throttle:comments');
    Route::get('comments/{comment}/replies', [CommentController::class, 'replies']);

    // @mention typeahead.
    Route::get('search/profiles', [ProfileSearchController::class, 'index']);

    // Combined typeahead + full-text-ish post/geo search.
    Route::get('search', [SearchController::class, 'index']);
    Route::get('search/posts', [SearchController::class, 'posts']);

    Route::get('geo/reverse', [GeoController::class, 'reverse'])->middleware('throttle:20,1');
    Route::get('geo/nearby-users', [GeoController::class, 'nearbyUsers']);

    // Notifications (scoped to the active profile).
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::get('notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('notifications/read-all', [NotificationController::class, 'readAll']);
    Route::post('notifications/{id}/read', [NotificationController::class, 'read']);

    // Web push subscriptions.
    Route::get('me/push-subscriptions/public-key', [PushSubscriptionController::class, 'publicKey']);
    Route::post('me/push-subscriptions', [PushSubscriptionController::class, 'store']);
    Route::delete('me/push-subscriptions', [PushSubscriptionController::class, 'destroy']);

    // Messaging: conversations, messages, reactions, read receipts.
    Route::get('conversations', [ConversationController::class, 'index']);
    Route::post('conversations', [ConversationController::class, 'store']);
    Route::get('conversations/{conversation}', [ConversationController::class, 'show']);
    Route::patch('conversations/{conversation}', [ConversationController::class, 'update']);

    Route::get('conversations/{conversation}/messages', [MessageController::class, 'index']);
    Route::post('conversations/{conversation}/messages', [MessageController::class, 'store'])
        ->middleware('throttle:messages');

    Route::post('conversations/{conversation}/read', [ConversationController::class, 'read']);

    Route::post('conversations/{conversation}/participants', [ConversationParticipantController::class, 'store']);
    Route::delete('conversations/{conversation}/participants/{profile}', [ConversationParticipantController::class, 'destroy']);
    Route::post('conversations/{conversation}/participants/{profile}/role', [ConversationParticipantController::class, 'updateRole']);

    Route::delete('messages/{message}', [MessageController::class, 'destroy']);
    Route::post('messages/{message}/reactions', [MessageReactionController::class, 'store']);
    Route::delete('messages/{message}/reactions', [MessageReactionController::class, 'destroy']);

    Route::get('me/unread-messages-count', [ConversationController::class, 'unreadCount']);

    // Business directory, needs, matchmaking and events.
    // The directory listing/search is gated by the 'directory' flag.
    Route::get('business/directory', [BusinessDirectoryController::class, 'index'])->middleware('feature:directory');
    Route::get('business/matches', [BusinessMatchController::class, 'index']);
    Route::get('business/events', [BusinessEventController::class, 'index']);

    Route::get('me/business-needs', [BusinessNeedController::class, 'index']);
    Route::post('me/business-needs', [BusinessNeedController::class, 'store']);
    Route::patch('me/business-needs/{businessNeed}', [BusinessNeedController::class, 'update']);
    Route::delete('me/business-needs/{businessNeed}', [BusinessNeedController::class, 'destroy']);
});
