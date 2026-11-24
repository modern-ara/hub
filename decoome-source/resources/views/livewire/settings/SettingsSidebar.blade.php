<div data-settings-sidebar style="position:relative;overflow:hidden;width:100%;height:100%"
     :class="show_search === true ? 'blur-md opacity-50' : ''">
    <div style="position:absolute;inset:0;overflow:scroll;margin-left:-17px;margin-bottom:-17px;padding-left:17px"
        
          class="settings-sidebar-icons z-0 scrollbar-hide text-black dark:text-slate-100 font-light">

        @php
            $user = auth()->user();
            $missingRouteHref = '__missing_route__';
            $routeExists = fn(string $name): bool => Route::has($name);
            $safeRoute = fn(string $name): string => $routeExists($name) ? route($name) : $missingRouteHref;
            $hasAvailableRoute = fn(array $item): bool => !isset($item['href']) || $item['href'] !== $missingRouteHref;

            $routeMatches = function (array $patterns): bool {
                foreach ($patterns as $pattern) {
                    if (request()->routeIs($pattern)) {
                        return true;
                    }
                }

                return false;
            };

            $linkClass = function (array $patterns) use ($routeMatches): string {
                return 'flex items-center gap-2 px-4 py-2 text-sm border-s-2 rtl:rounded-l-2xl ltr:rounded-r-2xl transition-colors duration-200 ' .
                    ($routeMatches($patterns)
                        ? 'border-black bg-slate-900/10 text-black font-medium dark:border-slate-100 dark:bg-white/15 dark:text-white'
                        : 'border-slate-400/25 text-black/90 hover:border-black/35 hover:bg-black/5 dark:border-slate-500/40 dark:text-slate-200 dark:hover:border-slate-300/60 dark:hover:bg-slate-800/60');
            };

            $defaultGroupIcon = '<svg class="size-4 shrink-0 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="2"></circle></svg>';
            $defaultSubItemIcon = '<svg class="size-5 shrink-0 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="2"></circle></svg>';
            $moduleEnabled = fn(string $module): bool => (bool) \App\Helpers\Configs::get($module . '_module', 0);
            $moduleRouteAvailable = fn(string $module, string $route): bool => $moduleEnabled($module) && $routeExists($route);
            $listingModuleEnabled = $moduleEnabled('Listing');

            $groupIconForItems = fn(array $visibleItems): string => $defaultGroupIcon;
            $subItemIcon = fn(array $item): string => $defaultSubItemIcon;
            $topLinks = [
                ['label' => __('settings.dashboard_menu'), 'href' => $safeRoute('tools.index'), 'patterns' => ['tools.index'], 'wire' => true],
            ];

            $groups = [
                [
                    'title' => __('blog.settings_title'),
                    'open' => ['blog', 'blog.*'],
                    'items' => [
                        ['show' => $moduleRouteAvailable('Blog', 'blog'), 'label' => __('blog.view_blog'), 'href' => $safeRoute('blog'), 'patterns' => ['blog'], 'wire' => false, 'target' => '_blank'],
                        ['show' => $moduleRouteAvailable('Blog', 'blog.new_post'), 'label' => __('blog.new_post'), 'href' => $safeRoute('blog.new_post'), 'patterns' => ['blog.new_post'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Blog', 'blog.post_manager'), 'label' => __('blog.submitted_posts'), 'href' => $safeRoute('blog.post_manager'), 'patterns' => ['blog.post_manager'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Blog', 'blog.comment_manager') && $user && $user->can('manage_comments'), 'label' => __('blog.manage_comments'), 'href' => $safeRoute('blog.comment_manager'), 'patterns' => ['blog.comment_manager'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Blog', 'blog.category-manager'), 'label' => __('blog.categories'), 'href' => $safeRoute('blog.category-manager'), 'patterns' => ['blog.category-manager'], 'wire' => true],
                    ],
                ],
                [
                    'title' => __('settings.communication_management'),
                    'open' => ['sendNotification', 'vipads.settings', 'sliderManager', 'pageManager', 'stories', 'faq_manager', 'license_manager', 'agency_numbers', 'contactMethods' , 'ShareToSocialMedia'],
                    'items' => [
                        ['show' => $user && $user->can('sendGlobalNotification'), 'label' => __('settings.send_notification_to_users'), 'href' => $safeRoute('sendNotification'), 'patterns' => ['sendNotification'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('VIPADS', 'vipads.settings'), 'label' => 'تنظیمات آگهی‌های ویژه', 'href' => $safeRoute('vipads.settings'), 'patterns' => ['vipads.settings'], 'wire' => true],
                        ['show' => $user && $user->can('slides'), 'label' => __('settings.sliders'), 'href' => $safeRoute('sliderManager'), 'patterns' => ['sliderManager'], 'wire' => true],
                        ['show' => $user && $user->can('PageManager'), 'label' => __('settings.site_pages'), 'href' => $safeRoute('pageManager'), 'patterns' => ['pageManager'], 'wire' => true],
                        ['show' => true, 'label' => __('settings.story_settings'), 'href' => $safeRoute('stories'), 'patterns' => ['stories'], 'wire' => true],
                        ['show' => $user && $user->can('faq'), 'label' => __('settings.faq'), 'href' => $safeRoute('faq_manager'), 'patterns' => ['faq_manager'], 'wire' => true],
                        ['show' => $user && $user->is_admin(), 'label' => __('settings.site_licenses'), 'href' => $safeRoute('license_manager'), 'patterns' => ['license_manager'], 'wire' => true],
                        ['show' => $user && $user->can('manage_agency_numbers'), 'label' => __('settings.agency_phone_numbers'), 'href' => $safeRoute('agency_numbers'), 'patterns' => ['agency_numbers'], 'wire' => true],
                        ['show' => $user && $user->can('contactMethods'), 'label' => __('settings.contact_methods'), 'href' => $safeRoute('contactMethods'), 'patterns' => ['contactMethods'], 'wire' => true],
                        ['show' => $user && $user->can('ShareToSocialMedia'), 'label' => __('settings.ShareToSocialMedia'), 'href' => $safeRoute('ShareToSocialMedia'), 'patterns' => ['ShareToSocialMedia'], 'wire' => true],
                    ],
                ],
                [
                    'title' => __('settings.main_settings'),
                    'open' => ['configs', 'localization_settings', 'ad_settings', 'listing_media_settings', 'wholesale_settings', 'CarAgency_settings', 'settings.rewards', 'category.manager', 'location_manager', 'sample_notes', 'archived_ads', 'map_settings', 'brandManager'],
                    'items' => [
                        ['show' => $user && $user->can('main_settings'), 'label' => __('settings.main_site_settings'), 'href' => $safeRoute('configs'), 'patterns' => ['configs'], 'wire' => true],
                        ['show' => $user && $user->can('localization'), 'label' => __('settings.localization_settings'), 'href' => $safeRoute('localization_settings'), 'patterns' => ['localization_settings'], 'wire' => true],
                        ['show' => $user && $user->can('ad_settings'), 'label' => __('settings.ad_registration_and_display_settings'), 'href' => $safeRoute('ad_settings'), 'patterns' => ['ad_settings'], 'wire' => true],
                        ['show' => $user && $user->can('watermark_settings'), 'label' => __('settings.media_settings'), 'href' => $safeRoute('listing_media_settings'), 'patterns' => ['listing_media_settings'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Wholesale', 'wholesale_settings'), 'label' => __('settings.wholesale_settings'), 'href' => $safeRoute('wholesale_settings'), 'patterns' => ['wholesale_settings'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('CarAgency', 'CarAgency_settings'), 'label' => __('settings.car_buy_sell_settings'), 'href' => $safeRoute('CarAgency_settings'), 'patterns' => ['CarAgency_settings'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Rewards', 'settings.rewards') && $user && $user->can('rewards'), 'label' => __('settings.rewards_settings'), 'href' => $safeRoute('settings.rewards'), 'patterns' => ['settings.rewards'], 'wire' => true],
                        ['show' => $listingModuleEnabled && $user && $user->can('category_manager'), 'label' => __('settings.category_management'), 'href' => $safeRoute('category.manager'), 'patterns' => ['category.manager'], 'wire' => true],
                        ['show' => $user && $user->canAny(['province_manager', 'city_manager']), 'label' => __('settings.location_management'), 'href' => $safeRoute('location_manager'), 'patterns' => ['location_manager'], 'wire' => true],
                        ['show' => $user && $user->can('sample_notes'), 'label' => __('settings.ready_texts_management'), 'href' => $safeRoute('sample_notes'), 'patterns' => ['sample_notes'], 'wire' => true],
                        ['show' => $user && $user->can('archived_ads'), 'label' => __('settings.archived_ads'), 'href' => $safeRoute('archived_ads'), 'patterns' => ['archived_ads'], 'wire' => true],
                        ['show' => $user && $user->can('map_settings'), 'label' => __('settings.map_settings'), 'href' => $safeRoute('map_settings'), 'patterns' => ['map_settings'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Brands', 'brandManager') && $user && $user->can('manage_brands'), 'label' => __('ui.manage_brands'), 'href' => $safeRoute('brandManager'), 'patterns' => ['brandManager'], 'wire' => true],
                    ],
                ],
                [
                    'title' => 'اسکرپر',
                    'open' => ['scraper.settings.*', 'scraper.products', 'scraper.product-edit', 'scraper.category-manager', 'scraper.category_editor', 'scraper.seller-manager', 'scraper.commercial-settings'],
                    'items' => [
                        ['show' => $moduleRouteAvailable('Scraper', 'scraper.settings.cache'), 'label' => 'کش اسکرپر', 'href' => $safeRoute('scraper.settings.cache'), 'patterns' => ['scraper.settings.cache'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Scraper', 'scraper.settings.display'), 'label' => 'نمایش اسکرپر', 'href' => $safeRoute('scraper.settings.display'), 'patterns' => ['scraper.settings.display'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Scraper', 'scraper.settings.forbidden-keywords'), 'label' => 'کلمات فیلتر شده', 'href' => $safeRoute('scraper.settings.forbidden-keywords'), 'patterns' => ['scraper.settings.forbidden-keywords'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Scraper', 'scraper.products'), 'label' => 'محصولات', 'href' => $safeRoute('scraper.products'), 'patterns' => ['scraper.products', 'scraper.product-edit'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Scraper', 'scraper.seller-manager'), 'label' => 'فروشندگان', 'href' => $safeRoute('scraper.seller-manager'), 'patterns' => ['scraper.seller-manager'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Scraper', 'scraper.commercial-settings'), 'label' => 'تنظیمات فروشندگان', 'href' => $safeRoute('scraper.commercial-settings'), 'patterns' => ['scraper.commercial-settings'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Scraper', 'scraper.category-manager'), 'label' => 'دسته‌بندی‌های اسکرپر', 'href' => $safeRoute('scraper.category-manager'), 'patterns' => ['scraper.category-manager', 'scraper.category_editor'], 'wire' => true],
                    ],
                ],
                [
                    'title' => __('settings.ad_submission_steps'),
                    'show' => $listingModuleEnabled,
                    'open' => ['settings.social_networks' , 'validations_settings'],
                    'items' => [
                        ['show' => $user && $user->can('validations'), 'label' => __('settings.limitations'), 'href' => $safeRoute('validations_settings'), 'patterns' => ['validations_settings'], 'wire' => true],
                        ['show' => $user && $user->can('seo_settings'), 'label' => __('settings.link_selection_assistant'), 'href' => $safeRoute('settings.social_networks'), 'patterns' => ['settings.social_networks'], 'wire' => true]
                    ],
                ],
                [
                    'title' => __('settings.seo_settings'),
                    'open' => ['seo', 'redirects', 'tag_manager', 'tag_settings', 'settings.robots'],
                    'items' => [
                        ['show' => $user && $user->can('seo_settings'), 'label' => __('settings.seo_settings'), 'href' => $safeRoute('seo'), 'patterns' => ['seo'], 'wire' => false],
                        ['show' => $user && $user->can('redirects'), 'label' => __('settings.redirects'), 'href' => $safeRoute('redirects'), 'patterns' => ['redirects'], 'wire' => false],
                        ['show' => $moduleRouteAvailable('Tags', 'tag_manager') && $user && $user->can('tagManager'), 'label' => __('settings.tags'), 'href' => $safeRoute('tag_manager'), 'patterns' => ['tag_manager'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Tags', 'tag_settings') && $user && $user->can('tag_settings'), 'label' => __('settings.tag_settings'), 'href' => $safeRoute('tag_settings'), 'patterns' => ['tag_settings'], 'wire' => true],
                        ['show' => $user && $user->can('robots_file'), 'label' => __('settings.edit_robots_file'), 'href' => $safeRoute('settings.robots'), 'patterns' => ['settings.robots'], 'wire' => true],
                    ],
                ],
                [
                    'title' => __('settings.online_chat'),
                    'show' => $listingModuleEnabled,
                    'open' => ['conversation_settings', 'manage_blocked_phrases'],
                    'items' => [
                        ['show' => $user && $user->can('conversation_settings'), 'label' => __('settings.online_chat_settings'), 'href' => $safeRoute('conversation_settings'), 'patterns' => ['conversation_settings'], 'wire' => true],
                        ['show' => $user && $user->can('chat_BlockedPhrases'), 'label' => __('settings.blocked_chat_words'), 'href' => $safeRoute('manage_blocked_phrases'), 'patterns' => ['manage_blocked_phrases'], 'wire' => true],
                    ],
                ],
                [
                    'title' => __('settings.shop'),
                    'open' => ['setup.shop', 'setup.shop_register_fields', 'business.admin.*'],
                    'items' => [
                        ['show' => $moduleRouteAvailable('Business', 'business.admin.dashboard'), 'label' => __('business::business.business_management'), 'href' => $safeRoute('business.admin.dashboard'), 'patterns' => ['business.admin.*'], 'wire' => true],
                        ['show' => app()->isLocal(), 'label' => __('settings.main_shop_settings'), 'href' => $safeRoute('setup.shop'), 'patterns' => ['setup.shop'], 'wire' => true],
                        ['show' => app()->isLocal(), 'label' => __('settings.shop_registration_form'), 'href' => $safeRoute('setup.shop_register_fields'), 'patterns' => ['setup.shop_register_fields'], 'wire' => true],
                        ['show' => app()->isLocal(), 'label' => __('settings.manage_registered_shops'), 'href' => null, 'patterns' => [], 'wire' => false],
                    ],
                ],
                [
                    'title' => __('settings.financial_settings'),
                    'open' => ['giftCardManager', 'pricing_settings', 'setup.wallet', 'SecurePayment_settings', 'CustomModuleJonobGardi_settings', 'setup_subscriptions', 'payment_gateways', 'income_settings'],
                    'items' => [
                        ['show' => \App\Helpers\Configs::get('allow_use_gift_card', 0) && $user && $user->can('manage_giftCards'), 'label' => __('wallet.charge_code'), 'href' => $safeRoute('giftCardManager'), 'patterns' => ['giftCardManager'], 'wire' => true],
                        ['show' => $listingModuleEnabled && $user && $user->can('pricing'), 'label' => __('settings.ad_upgrade_settings'), 'href' => $safeRoute('pricing_settings'), 'patterns' => ['pricing_settings'], 'wire' => true],
                        ['show' => $user && $user->can('wallet_settings'), 'label' => __('settings.wallet'), 'href' => $safeRoute('setup.wallet'), 'patterns' => ['setup.wallet'], 'wire' => false],
                        ['show' => $moduleRouteAvailable('CustomModuleJonobGardi', 'CustomModuleJonobGardi_settings'), 'label' => __('settings.credit_payment_settings'), 'href' => $safeRoute('CustomModuleJonobGardi_settings'), 'patterns' => ['CustomModuleJonobGardi_settings'], 'wire' => true],
                        ['show' => $listingModuleEnabled && $user && $user->can('subscriptions_settings'), 'label' => __('settings.vip_membership'), 'href' => $safeRoute('setup_subscriptions'), 'patterns' => ['setup_subscriptions'], 'wire' => true],
                        ['show' => $user && $user->can('payment_gateways'), 'label' => __('settings.payment_gateway_settings'), 'href' => $safeRoute('payment_gateways'), 'patterns' => ['payment_gateways'], 'wire' => false],
                        ['show' => $listingModuleEnabled && $user && $user->can('users_income_settings'), 'label' => __('settings.invite_friends'), 'href' => $safeRoute('income_settings'), 'patterns' => ['income_settings'], 'wire' => true],
                    ],
                ],
                [
                    'title' => 'پرداخت امن',
                    'show' => $listingModuleEnabled,
                    'open' => ['secure_payments_management', 'disputed_secure_payments', 'SecurePayment_settings'],
                    'items' => [
                        ['show' => true, 'label' => 'مدیریت پرداخت های امن', 'href' => $safeRoute('secure_payments_management'), 'patterns' => ['secure_payments_management'], 'wire' => true],
                        ['show' => true, 'label' => 'شکایات', 'href' => $safeRoute('disputed_secure_payments'), 'patterns' => ['disputed_secure_payments'], 'wire' => true],
                        ['show' => true, 'label' => 'تنظیمات پرداخت امن', 'href' => $safeRoute('SecurePayment_settings'), 'patterns' => ['SecurePayment_settings'], 'wire' => true],
                    ],
                ],
                [
                    'title' => __('settings.authentication_settings'),
                    'open' => ['national_code_verify', 'shahkar_settings', 'shahkar_blocked_national_codes', 'users.index', 'sms_config', 'mail', 'RoleManager'],
                    'items' => [
                        ['show' => $user && $user->can('auth_settings'), 'label' => __('settings.membership_and_authentication'), 'href' => $safeRoute('national_code_verify'), 'patterns' => ['national_code_verify'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Shahkar', 'shahkar_settings') && $user && $user->can('shahkar_settings'), 'label' => __('settings.shahkar_settings'), 'href' => $safeRoute('shahkar_settings'), 'patterns' => ['shahkar_settings'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Shahkar', 'shahkar_blocked_national_codes') && $user && $user->is_admin(), 'label' => __('settings.shahkar_blocked_national_codes'), 'href' => $safeRoute('shahkar_blocked_national_codes'), 'patterns' => ['shahkar_blocked_national_codes'], 'wire' => true],
                        ['show' => $user && $user->can('manage_users'), 'label' => __('settings.user_management'), 'href' => $safeRoute('users.index'), 'patterns' => ['users.index'], 'wire' => true],
                        ['show' => $user && $user->can('sms_settings'), 'label' => __('settings.sms_settings'), 'href' => $safeRoute('sms_config'), 'patterns' => ['sms_config'], 'wire' => true],
                        ['show' => $user && $user->can('mailConfiguration'), 'label' => __('settings.email_settings_title'), 'href' => $safeRoute('mail'), 'patterns' => ['mail'], 'wire' => true],
                        ['show' => $user && $user->role == 'superuser', 'label' => __('settings.user_roles'), 'href' => $safeRoute('RoleManager'), 'patterns' => ['RoleManager'], 'wire' => true],
                    ],
                ],
                [
                    'title' => __('settings.appearance_settings'),
                    'open' => ['personalize', 'featureBox', 'settings.homepage_layout', 'setup.sidebar', 'setup.socialMedia', 'custom_css', 'link_manager', 'translator'],
                    'items' => [
                        ['show' => $user && $user->can('personalize'), 'label' => __('settings.site_appearance_settings'), 'href' => $safeRoute('personalize'), 'patterns' => ['personalize'], 'wire' => true],
                        ['show' => $listingModuleEnabled && $user && $user->can('featureBox'), 'label' => __('settings.special_main_page_items'), 'href' => $safeRoute('featureBox'), 'patterns' => ['featureBox'], 'wire' => true],
                        ['show' => $user && $user->is_admin(), 'label' => 'چیدمان صفحه اصلی', 'href' => $safeRoute('settings.homepage_layout'), 'patterns' => ['settings.homepage_layout'], 'wire' => true],
                        ['show' => $listingModuleEnabled && $user && $user->can('sidebar'), 'label' => __('settings.sidebar_and_pages_settings'), 'href' => $safeRoute('setup.sidebar'), 'patterns' => ['setup.sidebar'], 'wire' => false],
                        ['show' => $user && $user->can('socialMedia_links'), 'label' => __('settings.social_networks'), 'href' => $safeRoute('setup.socialMedia'), 'patterns' => ['setup.socialMedia'], 'wire' => true],
                        ['show' => $user && $user->can('fonts_and_custom_styles'), 'label' => __('settings.styles_and_fonts'), 'href' => $safeRoute('custom_css'), 'patterns' => ['custom_css'], 'wire' => true],
                        ['show' => $user && $user->can('sidebar_links'), 'label' => __('settings.link_management'), 'href' => $safeRoute('link_manager'), 'patterns' => ['link_manager'], 'wire' => true],
                        ['show' => app()->getLocale() == 'fa' && $user && $user->can('translate'), 'label' => __('settings.phrase_settings_persian_only'), 'href' => $safeRoute('translator'), 'patterns' => ['translator'], 'wire' => true],
                    ],
                ],
                [
                    'title' => __('settings.reports'),
                    'show' => $listingModuleEnabled,
                    'open' => ['logs', 'call_log'],
                    'items' => [
                        ['show' => $user && $user->can('logs'), 'label' => __('settings.site_reports'), 'href' => $safeRoute('logs'), 'patterns' => ['logs'], 'wire' => true],
                        ['show' => $user && $user->can('call_logs'), 'label' => __('settings.call_reports'), 'href' => $safeRoute('call_log'), 'patterns' => ['call_log'], 'wire' => true],
                    ],
                ],
                [
                    'title' => 'فریلنسری',
                    'open' => ['freelance.settings.portfolios', 'freelance.settings.skills', 'freelance.settings.reviews'],
                    'items' => [
                        ['show' => $moduleRouteAvailable('Freelance', 'freelance.settings.portfolios'), 'label' => 'نمونه کار ها', 'href' => $safeRoute('freelance.settings.portfolios'), 'patterns' => ['freelance.settings.portfolios'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Freelance', 'freelance.settings.skills'), 'label' => 'مدیریت لیست مهارت ها', 'href' => $safeRoute('freelance.settings.skills'), 'patterns' => ['freelance.settings.skills'], 'wire' => true],
                        ['show' => $moduleRouteAvailable('Freelance', 'freelance.settings.reviews'), 'label' => 'مدیریت نظرات', 'href' => $safeRoute('freelance.settings.reviews'), 'patterns' => ['freelance.settings.reviews'], 'wire' => true],
                    ],
                ],
                [
                    'title' => __('settings.advanced_settings'),
                    'open' => ['modules', 'android_settings', 'artisan', 'api_settings', 'n8n_settings', 'pwa_settings', 'ai_settings', 'betaFeature', 'check_update', 'settings.optimization_health'],
                    'items' => [
                        ['show' => \App\Helpers\Configs::get('ShowModules', 1) && $user && $user->can('modules'), 'label' => __('settings.modules'), 'href' => $safeRoute('modules'), 'patterns' => ['modules'], 'wire' => true],
                        ['show' => \App\Helpers\Configs::get('APP_ENV', 'production') != 'demo' && $user && $user->can('android_settings'), 'label' => __('settings.android_settings'), 'href' => $safeRoute('android_settings'), 'patterns' => ['android_settings'], 'wire' => true],
                        ['show' => !\App\Helpers\Configs::get('Agency_mode', 0) && $user && $user->can('artisan'), 'label' => __('settings.artisan_commands'), 'href' => $safeRoute('artisan'), 'patterns' => ['artisan'], 'wire' => true],
                        ['show' => $user && $user->can('api_settings'), 'label' => __('settings.api_settings'), 'href' => $safeRoute('api_settings'), 'patterns' => ['api_settings'], 'wire' => true],
                        ['show' => $user && $user->can('n8n_settings'), 'label' => __('settings.n8n_title'), 'href' => $safeRoute('n8n_settings'), 'patterns' => ['n8n_settings'], 'wire' => true],
                        ['show' => $user && $user->can('pwa_settings'), 'label' => __('settings.pwa_settings'), 'href' => $safeRoute('pwa_settings'), 'patterns' => ['pwa_settings'], 'wire' => true],
                        ['show' => $user && $user->can('ai_settings'), 'label' => __('settings.ai_settings'), 'href' => $safeRoute('ai_settings'), 'patterns' => ['ai_settings'], 'wire' => true],
                        ['show' => $user && $user->can('ftp'), 'label' => 'FTP', 'href' => $safeRoute('ftp'), 'patterns' => ['betaFeature'], 'wire' => true],
                        ['show' => $user && $user->can('update'), 'label' => __('settings.install_updates'), 'href' => $safeRoute('check_update'), 'patterns' => ['check_update'], 'wire' => true],
                        ['show' => $user && $user->is_admin(), 'label' => 'بهینه سازی و سلامت', 'href' => $safeRoute('settings.optimization_health'), 'patterns' => ['settings.optimization_health'], 'wire' => false],
                    ],
                ],
            ];

            $topLinks = array_values(array_filter($topLinks, fn($item) => $hasAvailableRoute($item)));
        @endphp

        <div class="space-y-1 pb-32 md:pb-12 md:pt-0 pt-4">
            <div class="px-3 mb-3">
                <input type="search"
                       data-settings-sidebar-search
                       class="w-full py-3 text-sm rounded-2xl border border-slate-300 bg-slate-100 text-slate-900 placeholder:text-slate-500 focus:outline-none focus:border-slate-400 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-400"
                       placeholder="جستجو در تنظیمات..."/>
            </div>

            <div class="mb-2 space-y-1" data-settings-top-links>
                @foreach($topLinks as $topLink)
                    <a @if($topLink['wire']) wire:navigate @endif
                    href="{{ $topLink['href'] }}"
                       data-settings-search-item
                       class="{{ $linkClass($topLink['patterns']) }}">
                        {!! $defaultSubItemIcon !!}
                        <span>{{ $topLink['label'] }}</span>
                    </a>
                @endforeach
            </div>

            @foreach($groups as $group)
                @php
                    $showGroup = $group['show'] ?? true;
                    $visibleItems = array_values(array_filter($group['items'], fn($item) => (bool) $item['show'] && $hasAvailableRoute($item)));
                    $isGroupActive = $routeMatches($group['open']);
                @endphp
                @if($showGroup && count($visibleItems))
                    <div x-data="{ open: @js($isGroupActive) }" class="my-1" data-settings-group>
                        <a @click="open = !open"
                           data-settings-group-toggle
                           href="javascript:void(0)"
                           class="flex flex-row items-center w-full gap-2 px-3 py-2 rtl:rounded-l-2xl ltr:rounded-r-2xl transition-colors duration-200 hover:bg-slate-500/10 hover:ps-2">
                            <svg :class="{ 'rotate-180': open }"
                                 class="inline-block transition-transform size-4"
                                 viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="CurrentColor">
                                <path
                                    d="M8.12 9.29L12 13.17l3.88-3.88a1 1 0 111.41 1.42l-4.59 4.59a1 1 0 01-1.41 0l-4.59-4.59a1 1 0 111.41-1.42z"></path>
                            </svg>
                            <span class="flex-1">{{ $group['title'] }}</span>
                        </a>

                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 max-h-0"
                             x-transition:enter-end="opacity-100 max-h-screen"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 max-h-screen"
                             x-transition:leave-end="opacity-0 max-h-0"
                             data-settings-group-items
                             class="py-1 space-y-1 overflow-hidden ps-4">
                            @foreach($visibleItems as $item)
                                @if($item['href'])
                                    <a @if($item['wire']) wire:navigate @endif
                                    @if(isset($item['target'])) target="{{ $item['target'] }}" @endif
                                       href="{{ $item['href'] }}"
                                       data-settings-search-item
                                       class="{{ $linkClass($item['patterns']) }}">
                                        {!! $subItemIcon($item) !!}
                                        <span>{{ $item['label'] }}</span>
                                    </a>
                                @else
                                    <span
                                        data-settings-search-item
                                        class="flex items-center gap-2 px-4 py-2 text-sm border-s-2 rtl:rounded-l-2xl ltr:rounded-r-2xl border-slate-400/25 text-black/70 dark:border-slate-500/40 dark:text-slate-400">
                                        {!! $subItemIcon($item) !!}
                                        {{ $item['label'] }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</div>

<script>
    (() => {
        if (window.__settingsSidebarSearchInitialized) {
            return;
        }
        window.__settingsSidebarSearchInitialized = true;

        const normalize = (value) => (value || '')
            .toString()
            .trim()
            .toLocaleLowerCase('fa-IR');

        const applyFilter = (root, rawQuery) => {
            const query = normalize(rawQuery);
            const hasQuery = query.length > 0;

            const topLinksContainer = root.querySelector('[data-settings-top-links]');
            if (topLinksContainer) {
                let visibleTopLinks = 0;
                topLinksContainer.querySelectorAll('[data-settings-search-item]').forEach((item) => {
                    const label = normalize(item.textContent);
                    const isMatch = !hasQuery || label.includes(query);

                    item.classList.toggle('hidden', !isMatch);
                    if (isMatch) {
                        visibleTopLinks++;
                    }
                });

                topLinksContainer.classList.toggle('hidden', hasQuery && visibleTopLinks === 0);
            }

            root.querySelectorAll('[data-settings-group]').forEach((group) => {
                let visibleItems = 0;

                group.querySelectorAll('[data-settings-search-item]').forEach((item) => {
                    const label = normalize(item.textContent);
                    const isMatch = !hasQuery || label.includes(query);

                    item.classList.toggle('hidden', !isMatch);
                    if (isMatch) {
                        visibleItems++;
                    }
                });

                const hasVisibleItems = visibleItems > 0;
                group.classList.toggle('hidden', !hasVisibleItems);

                if (hasQuery && hasVisibleItems) {
                    const groupPanel = group.querySelector('[data-settings-group-items]');
                    const groupToggle = group.querySelector('[data-settings-group-toggle]');

                    if (groupPanel && groupToggle && groupPanel.style.display === 'none') {
                        groupToggle.click();
                    }
                }
            });
        };

        const initSearch = (root) => {
            if (!root || root.dataset.settingsSearchReady === '1') {
                return;
            }

            const input = root.querySelector('[data-settings-sidebar-search]');
            if (!input) {
                return;
            }

            root.dataset.settingsSearchReady = '1';
            input.addEventListener('input', (event) => applyFilter(root, event.target.value));
            input.addEventListener('search', (event) => applyFilter(root, event.target.value));

            applyFilter(root, input.value);
        };

        const boot = () => {
            document.querySelectorAll('[data-settings-sidebar]').forEach(initSearch);
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', boot, {once: true});
        } else {
            boot();
        }

        document.addEventListener('livewire:navigated', boot);
    })();
</script>
