<?php
/**
 * Plugin Name: Decoome WooCommerce Bridge
 * Description: انتشار کنترل‌شده محصولات ووکامرس در دکومی با فرایند انتخاب، بازبینی و ارسال.
 * Version: 1.6.4
 * Author: Modern Ara
 * Requires Plugins: woocommerce
 * Text Domain: decoome-woo-bridge
 */
if (!defined('ABSPATH')) exit;

final class Decoome_Woo_Bridge {
    const VERSION = '1.6.4';
    const OPT = 'dwb_settings';
    const MAP = 'dwb_category_map';
    const LOG = 'dwb_logs';
    const META = '_dwb_decoome_state';
    const CUSTOM_CATS = 'dwb_category_requests';
    const API = 'https://decoome.ir/api/v1/importer';
    private static $instance;

    public static function instance() { return self::$instance ?: (self::$instance = new self()); }
    private function __construct() {
        add_action('admin_menu', [$this, 'menu']);
        add_action('admin_enqueue_scripts', [$this, 'assets']);
        add_action('admin_post_dwb_save_settings', [$this, 'save_settings']);
        add_action('admin_post_dwb_save_mapping', [$this, 'save_mapping']);
        add_action('admin_post_dwb_add_category_request', [$this, 'add_category_request']);
        add_action('admin_post_dwb_save_custom_category', [$this, 'save_custom_category']);
        add_action('admin_post_dwb_update_custom_category_id', [$this, 'update_custom_category_id']);
        add_action('admin_post_dwb_preview', [$this, 'preview']);
        add_action('admin_post_dwb_publish', [$this, 'publish']);
        add_action('admin_post_dwb_reset_state', [$this, 'reset_state']);
        add_action('wp_ajax_dwb_get_category_fields', [$this, 'ajax_get_category_fields']);
    }
    public function menu() {
        add_menu_page('اتصال دکومی', 'اتصال دکومی', 'manage_woocommerce', 'dwb-dashboard', [$this, 'dashboard'], 'dashicons-share-alt2', 56);
        add_submenu_page('dwb-dashboard', 'انتشار آگهی', 'انتشار آگهی', 'manage_woocommerce', 'dwb-dashboard', [$this, 'dashboard']);
        add_submenu_page('dwb-dashboard', 'نگاشت دسته‌ها', 'نگاشت دسته‌ها', 'manage_woocommerce', 'dwb-mapping', [$this, 'mapping_page']);
        add_submenu_page('dwb-dashboard', 'تنظیمات اتصال', 'تنظیمات اتصال', 'manage_woocommerce', 'dwb-settings', [$this, 'settings_page']);
        add_submenu_page('dwb-dashboard', 'گزارش انتشار', 'گزارش انتشار', 'manage_woocommerce', 'dwb-logs', [$this, 'logs_page']);
    }
    public function assets($hook) {
        if (strpos($hook, 'dwb-') === false) return;
        wp_enqueue_style('dwb-admin', plugins_url('assets/admin.css', __FILE__), [], self::VERSION);
        wp_enqueue_script('dwb-admin', plugins_url('assets/admin.js', __FILE__), ['jquery'], self::VERSION, true);
        wp_localize_script('dwb-admin', 'DWBFields', ['ajaxUrl'=>admin_url('admin-ajax.php'), 'nonce'=>wp_create_nonce('dwb_fields')]);
    }
    private function settings() {
        return wp_parse_args(get_option(self::OPT, []), [
            'token'=>'', 'github_token'=>'', 'phone'=>'', 'city_id'=>'', 'city_label'=>'', 'province'=>'', 'province_id'=>'', 'status'=>'published',
            'append_attributes'=>'1', 'allow_resend'=>'0', 'social_network'=>'', 'social_id'=>'', 'show_phone'=>'1', 'chat_enabled'=>'0', 'ad_type'=>'normal', 'work_hours'=>''
        ]);
    }
    private function guard() {
        if (!current_user_can('manage_woocommerce')) wp_die('دسترسی غیرمجاز');
        check_admin_referer('dwb_action');
    }
    private function redirect($page, $args = []) {
        wp_safe_redirect(add_query_arg(array_merge(['page'=>$page], $args), admin_url('admin.php')));
        exit;
    }
    public function save_settings() {
        $this->guard(); $s = $this->settings();
        foreach (['token','phone'] as $key) {
            $s[$key] = isset($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : '';
        }
        if (isset($_POST['github_token']) && trim((string)wp_unslash($_POST['github_token'])) !== '') {
            $s['github_token'] = sanitize_text_field(wp_unslash($_POST['github_token']));
        }
        $schema = $this->decoome_schema($s['github_token'] ?? '');
        if (is_wp_error($schema)) {
            $s['phone'] = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : $s['phone'];
            update_option(self::OPT, $s, false);
            $this->redirect('dwb-settings', ['location_error'=>'توکن و شماره تماس ذخیره شد، اما دریافت فهرست رسمی دکومی ممکن نشد. خطا: '.$schema->get_error_message()]);
        }
        $city_id = absint($_POST['city_id'] ?? 0);
        $province_id = absint($_POST['province_id'] ?? 0);
        if (!$city_id || !$province_id) {
            $s['phone'] = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : $s['phone'];
            update_option(self::OPT, $s, false);
            $this->redirect('dwb-settings', ['location_error'=>'توکن ذخیره شد. صفحه را تازه‌سازی کنید تا فهرست استان‌ها و شهرهای دکومی نمایش داده شود؛ سپس شهر را انتخاب و دوباره ذخیره کنید.']);
        }
        $city = null;
        foreach ($schema['cities'] as $row) {
            if ((int)($row[2] ?? 0) === $city_id) { $city = $row; break; }
        }
        if (!$city || !$province_id || (int)($city[5] ?? 0) !== $province_id) {
            $this->redirect('dwb-settings', ['location_error'=>'استان و شهر انتخاب‌شده معتبر نیستند. ابتدا استان را انتخاب کنید و سپس شهر متناظر را برگزینید.']);
        }
        $province = null;
        foreach ($schema['provinces'] as $row) {
            if ((int)($row[0] ?? 0) === $province_id) { $province = $row; break; }
        }
        if (!$province) $this->redirect('dwb-settings', ['location_error'=>'استان انتخاب‌شده در فهرست دکومی وجود ندارد.']);
        $s['city_id'] = (string)$city_id;
        $s['province_id'] = (string)$province_id;
        $s['city_label'] = (string)($city[0] ?? '');
        $s['province'] = (string)(($province[3] ?? '') ?: ($province[2] ?? ''));
        $s['status'] = (isset($_POST['status']) && $_POST['status'] === 'awaiting') ? 'awaiting' : 'published';
        $s['append_attributes'] = isset($_POST['append_attributes']) ? '1' : '0';
        $s['allow_resend'] = isset($_POST['allow_resend']) ? '1' : '0';
        foreach (['social_network','social_id','ad_type','work_hours'] as $key) $s[$key] = isset($_POST[$key]) ? sanitize_text_field(wp_unslash($_POST[$key])) : '';
        $s['show_phone'] = isset($_POST['show_phone']) ? '1' : '0';
        $s['chat_enabled'] = isset($_POST['chat_enabled']) ? '1' : '0';
        update_option(self::OPT, $s, false);
        $this->redirect('dwb-settings', ['saved'=>'1']);
    }
    public function save_mapping() {
        $this->guard(); $raw = isset($_POST['mapping']) ? (array) wp_unslash($_POST['mapping']) : []; $map = [];
        foreach ($raw as $term_id => $target) {
            $term_id = absint($term_id); $parts = explode(':', sanitize_text_field($target));
            $level = isset($parts[0]) ? absint($parts[0]) : 0; $id = isset($parts[1]) ? absint($parts[1]) : 0;
            if ($term_id && in_array($level, [2,3,4], true) && $id) $map[$term_id] = ['level'=>$level, 'id'=>$id];
        }
        update_option(self::MAP, $map, false);
        $this->redirect('dwb-mapping', ['saved'=>'1']);
    }
    public function add_category_request() {
        $this->guard();
        $name = sanitize_text_field(wp_unslash($_POST['category_name'] ?? ''));
        $parent = sanitize_text_field(wp_unslash($_POST['category_parent'] ?? ''));
        if ($name === '') $this->redirect('dwb-mapping', ['category_error'=>'نام دسته الزامی است.']);
        $items = (array) get_option(self::CUSTOM_CATS, []);
        $items[] = ['name'=>$name, 'parent'=>$parent, 'status'=>'pending', 'time'=>current_time('mysql'), 'user'=>get_current_user_id()];
        update_option(self::CUSTOM_CATS, array_slice($items, -100), false);
        $this->redirect('dwb-mapping', ['category_added'=>'1']);
    }
    public function save_custom_category() {
        $this->guard();
        $name = sanitize_text_field(wp_unslash($_POST['custom_category_name'] ?? ''));
        $parent = absint($_POST['custom_category_parent'] ?? 0);
        $level = absint($_POST['custom_category_level'] ?? 0);
        $target_id = absint($_POST['custom_category_target_id'] ?? 0);
        if ($name === '' || !in_array($level, [2,3,4], true)) {
            $this->redirect('dwb-mapping', ['custom_category_error'=>'نام دسته و سطح مقصد معتبر الزامی است.']);
        }
        $nodes = (array)get_option('dwb_custom_category_tree', []);
        if ($parent && !isset($nodes[$parent])) {
            $this->redirect('dwb-mapping', ['custom_category_error'=>'دسته والد انتخاب‌شده معتبر نیست.']);
        }
        $id = wp_generate_uuid4();
        $nodes[$id] = ['id'=>$id, 'name'=>$name, 'parent'=>$parent ? (string)$parent : '', 'level'=>$level, 'target_id'=>$target_id, 'created'=>current_time('mysql')];
        update_option('dwb_custom_category_tree', $nodes, false);
        $this->redirect('dwb-mapping', ['custom_category_added'=>'1']);
    }
    public function update_custom_category_id() {
        $this->guard();
        $id = sanitize_text_field(wp_unslash($_POST['custom_category_node'] ?? ''));
        $target_id = absint($_POST['custom_category_target_id'] ?? 0);
        $nodes = (array)get_option('dwb_custom_category_tree', []);
        if (!isset($nodes[$id])) $this->redirect('dwb-mapping', ['custom_category_error'=>'دسته انتخاب‌شده پیدا نشد.']);
        $nodes[$id]['target_id'] = $target_id;
        update_option('dwb_custom_category_tree', $nodes, false);
        $this->redirect('dwb-mapping', ['custom_category_updated'=>'1']);
    }
    private function custom_category_path($id, $nodes) {
        $parts=[]; $seen=[]; $node=$nodes[$id]??null;
        while ($node && !isset($seen[$node['id']])) {
            $seen[$node['id']]=true; array_unshift($parts, $node['name']);
            $node = !empty($node['parent']) ? ($nodes[$node['parent']]??null) : null;
        }
        return implode(' ← ', $parts);
    }
    private function custom_category_options($selected = '') {
        $nodes=(array)get_option('dwb_custom_category_tree', []); $html='';
        foreach ($nodes as $id=>$node) {
            if (empty($node['target_id']) || !in_array((int)($node['level']??0), [2,3,4], true)) continue;
            $value=(int)$node['level'].':'.(int)$node['target_id'];
            $label=$this->custom_category_path($id,$nodes);
            $html.='<option value="'.esc_attr($value).'" '.selected($selected,$value,false).'>'.esc_html($label.' (شناسه دکومی '.$node['target_id'].'، سطح '.$node['level'].')').'</option>';
        }
        return $html;
    }
    /** This is the currently verified category subset supplied for the integration. */
    private function category_options() {
        return [
            11=>['name'=>'دکوراسیون خانگی','children'=>[74=>'میز تلویزیون',75=>'میز جلو مبلی و عسلی',76=>'مبل و نشیمن',77=>'دکوریجات منزل',78=>'کتابخانه و قفسه',79=>'کنسول و آینه',80=>'میز ناهارخوری',81=>'صندلی',82=>'فرش، موکت و کفپوش',83=>'پرده و پوشش پنجره',84=>'روشنایی و چراغ‌ها',87=>'شلف و باکس دیواری',88=>'تابلو و آثار هنری',89=>'آینه دکوراتیو',90=>'دکوراسیون آشپزخانه',91=>'دکوراسیون اتاق خواب',92=>'دکوراسیون ورودی منزل',93=>'دکوراسیون اتاق کودک',94=>'درب و پنجره',95=>'میز صبحانه خوری'],'sub'=>[180=>['name'=>'میز آرایش','parent'=>91]]],
            12=>['name'=>'دکوراسیون اداری','children'=>[96=>'مبلمان اداری',97=>'دکوراسیون دفتر کار',98=>'پارتیشن و جداکننده فضا',99=>'روشنایی و نورپردازی اداری',100=>'کمد، فایل و بایگانی',101=>'پوشش کف و دیوار اداری',102=>'دکوراسیون پذیرش و لابی',103=>'تجهیزات تکمیلی اداری'],'sub'=>[143=>['name'=>'میز اداری','parent'=>96],144=>['name'=>'صندلی اداری','parent'=>96],156=>['name'=>'کمد اداری','parent'=>100],164=>['name'=>'کانتر پذیرش','parent'=>102]]],
            13=>['name'=>'دکوراسیون فروشگاهی و تجاری','children'=>[104=>'قفسه و ویترین فروشگاهی',105=>'میز و کانتر فروشگاهی',106=>'استند و شوروم محصول',107=>'تابلو تبلیغاتی'],'sub'=>[]],
            19=>['name'=>'خدمات دکوراسیون','children'=>[],'sub'=>[]]
        ];
    }
    private function category_select_options($selected = '') {
        $html = '<option value="">انتخاب دسته مقصد…</option>';
        foreach ($this->category_options() as $main_id=>$main) {
            $html .= '<optgroup label="'.esc_attr($main['name']).'">';
            $value = '2:'.$main_id;
            $html .= '<option value="'.$value.'" '.selected($selected,$value,false).'>'.$main['name'].' (سطح ۲)</option>';
            foreach ($main['children'] as $cid=>$name) {
                $value = '3:'.$cid;
                $html .= '<option value="'.$value.'" '.selected($selected,$value,false).'>— '.esc_html($name).' (سطح ۳)</option>';
                foreach ($main['sub'] as $sid=>$sub) if ((int)$sub['parent'] === (int)$cid) {
                    $target_level = ((int)$sid === 180) ? 3 : 4;
                    $value = $target_level.':'.$sid;
                    $html .= '<option value="'.$value.'" '.selected($selected,$value,false).'>—— '.esc_html($sub['name']).' (سطح '.$target_level.')</option>';
                }
            }
            $html .= '</optgroup>';
        }
        $html .= $this->custom_category_options($selected);
        return $html;
    }
    public function mapping_page() {
        if (!class_exists('WooCommerce')) { echo '<div class="wrap"><div class="notice notice-error"><p>ووکامرس فعال نیست.</p></div></div>'; return; }
        $map = (array)get_option(self::MAP, []); $woo = get_terms(['taxonomy'=>'product_cat','hide_empty'=>false]);
        echo '<div class="wrap dwb-wrap"><div class="dwb-hero"><div><span class="dwb-eyebrow">CATEGORY RULES</span><h1>قواعد دسته‌بندی</h1><p>برای هر دسته ووکامرس، مقصد متناظر دکومی را انتخاب کنید. مقصد انتخابی در زمان بازبینی آگهی قابل مشاهده خواهد بود.</p></div><div class="dwb-hero-mark">↔</div></div>';
        if (isset($_GET['saved'])) echo '<div class="notice notice-success"><p>نگاشت‌ها ذخیره شد.</p></div>';
        if (isset($_GET['custom_category_added'])) echo '<div class="notice notice-success"><p>دسته سفارشی در ساختار محلی افزونه ذخیره شد.</p></div>';
        if (isset($_GET['custom_category_updated'])) echo '<div class="notice notice-success"><p>شناسه مقصد دسته ذخیره شد.</p></div>';
        if (isset($_GET['custom_category_error'])) echo '<div class="notice notice-error"><p>'.esc_html(sanitize_text_field(wp_unslash($_GET['custom_category_error']))).'</p></div>';
        $custom_nodes=(array)get_option('dwb_custom_category_tree', []);
        echo '<section class="dwb-glass-card dwb-category-create"><h2>مدیریت درخت دسته‌بندی سفارشی</h2><p>می‌توانید دسته اصلی یا زیرمجموعه‌ای در هر عمقی تعریف کنید. برای قابل‌استفاده شدن در انتشار، باید شناسه واقعی دسته در دکومی را وارد کنید. این افزونه در حال حاضر API ساخت دسته در دکومی در اختیار ندارد؛ بنابراین این فرم دسته را در ساختار محلی نگه می‌دارد و خودش در دکومی ایجاد نمی‌کند.</p>';
        echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'">'; wp_nonce_field('dwb_action'); echo '<input type="hidden" name="action" value="dwb_save_custom_category"><div class="dwb-form-grid"><label class="dwb-field"><span>نام دسته</span><input name="custom_category_name" required placeholder="مثلاً میز آرایش"></label><label class="dwb-field"><span>والد (خالی = دسته ریشه)</span><select name="custom_category_parent"><option value="0">بدون والد / دسته ریشه</option>';
        foreach ($custom_nodes as $nid=>$node) echo '<option value="'.esc_attr($nid).'">'.esc_html($this->custom_category_path($nid,$custom_nodes)).'</option>';
        echo '</select></label><label class="dwb-field"><span>سطح نهایی مورد انتظار در API دکومی</span><select name="custom_category_level"><option value="2">سطح ۲</option><option value="3">سطح ۳</option><option value="4" selected>سطح ۴</option></select><small>طبق قرارداد API فعلی فقط سطوح ۲، ۳ و ۴ پذیرفته می‌شوند.</small></label><label class="dwb-field"><span>شناسه واقعی دسته در دکومی (اختیاری تا زمان ایجاد)</span><input type="number" min="1" name="custom_category_target_id" placeholder="پس از ایجاد واقعی در دکومی وارد کنید"></label></div><div class="dwb-form-footer"><button class="button button-primary dwb-primary">افزودن به درخت دسته‌بندی</button></div></form>';
        if ($custom_nodes) { echo '<div class="dwb-tree-list"><h3>ساختار تعریف‌شده</h3><ul>'; foreach ($custom_nodes as $nid=>$node) { $path=$this->custom_category_path($nid,$custom_nodes); echo '<li><span>'.esc_html($path).'</span><small>سطح API: '.(int)$node['level'].'</small><form method="post" action="'.esc_url(admin_url('admin-post.php')).'">'; wp_nonce_field('dwb_action'); echo '<input type="hidden" name="action" value="dwb_update_custom_category_id"><input type="hidden" name="custom_category_node" value="'.esc_attr($nid).'"><input type="number" min="1" name="custom_category_target_id" value="'.(int)($node['target_id']??0).'" placeholder="شناسه واقعی دسته در دکومی"><button class="button button-small" type="submit">ذخیره شناسه</button></form></li>'; } echo '</ul></div>'; }
        echo '<p class="dwb-api-warning">محدودیت اتصال: ساخت دسته در سمت دکومی تا زمان ارائه endpoint رسمی ممکن نیست. دسته‌هایی که شناسه واقعی ندارند در فهرست مقصد انتشار قرار نمی‌گیرند. تعریف عمق نامحدود در درخت محلی به معنی پشتیبانی API دکومی از عمق نامحدود نیست.</p></section>';
        echo '<div class="dwb-note">در این نسخه، انتخاب مقصد از فهرست دسته‌های تأییدشده موجود انجام می‌شود. فهرست کامل زیر‌دسته‌های دکومی هنوز از API قابل دریافت نیست؛ بنابراین دسته‌ای که در فهرست نیست را حدس نمی‌زنیم. سطح و شناسه مقصد از روی انتخاب ذخیره می‌شود و مدیر نیازی به ورود دستی شناسه ندارد.</div>';
        echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" class="dwb-panel">'; wp_nonce_field('dwb_action'); echo '<input type="hidden" name="action" value="dwb_save_mapping"><div class="dwb-map-list">';
        foreach ($woo as $term) {
            $cur = ''; if (isset($map[$term->term_id])) { $ml=(int)$map[$term->term_id]['level']; $mi=(int)$map[$term->term_id]['id']; if ($mi===180) $ml=3; $cur=$ml.':'.$mi; }
            echo '<div class="dwb-map-row"><div class="dwb-map-source"><strong>'.esc_html($term->name).'</strong><small>'.(int)$term->count.' محصول</small></div><div class="dwb-map-arrow">⟶</div><div class="dwb-map-target"><select name="mapping['.(int)$term->term_id.']">'.$this->category_select_options($cur).'</select></div></div>';
        }
        echo '</div><div class="dwb-form-footer"><button class="button button-primary dwb-primary">ذخیره قواعد دسته‌بندی</button></div></form>';
        echo '</div>';
    }
    public function dashboard() {
        if (!class_exists('WooCommerce')) { echo '<div class="wrap"><div class="notice notice-error"><p>برای استفاده از افزونه، ووکامرس باید فعال باشد.</p></div></div>'; return; }
        if (isset($_GET['batch'])) { $this->preview_page(sanitize_text_field(wp_unslash($_GET['batch']))); return; }
        $terms = get_terms(['taxonomy'=>'product_cat','hide_empty'=>false]);
        $selected_cat = absint($_GET['product_cat'] ?? 0); $search = sanitize_text_field(wp_unslash($_GET['s'] ?? ''));
        $state_filter = sanitize_key($_GET['state'] ?? '');
        $args = ['post_type'=>'product','post_status'=>['publish','draft','private'],'posts_per_page'=>30,'paged'=>max(1,absint($_GET['paged']??1)),'orderby'=>'date','order'=>'DESC'];
        if ($selected_cat) $args['tax_query'] = [['taxonomy'=>'product_cat','field'=>'term_id','terms'=>$selected_cat,'include_children'=>true]];
        if ($search) $args['s'] = $search;
        if ($state_filter === 'not_sent') $args['meta_query'] = [['relation'=>'OR',['key'=>self::META,'compare'=>'NOT EXISTS'],['key'=>self::META,'value'=>'published','compare'=>'NOT LIKE']]];
        $q = new WP_Query($args); $counts = wp_count_posts('product');
        $published = $waiting = $errors = 0;
        foreach (get_posts(['post_type'=>'product','numberposts'=>-1,'fields'=>'ids']) as $pid) { $st=get_post_meta($pid,self::META,true); if (($st['status']??'')==='published') $published++; elseif (($st['status']??'')==='awaiting') $waiting++; elseif (($st['status']??'')==='error') $errors++; }
        echo '<div class="wrap dwb-wrap"><div class="dwb-hero"><div><span class="dwb-eyebrow">MODERN ARA · DECOOME</span><h1>مرکز انتشار آگهی</h1><p>فرایند جدید: انتخاب محصولات، بازبینی مقصد و اطلاعات، سپس ارسال نهایی.</p></div><div class="dwb-hero-mark">D</div></div>';
        if (isset($_GET['result'])) echo '<div class="notice notice-info is-dismissible"><p>'.esc_html(sanitize_text_field(wp_unslash($_GET['result']))).'</p></div>';
        echo '<div class="dwb-stats"><div class="dwb-stat"><span>محصولات فروشگاه</span><strong>'.number_format_i18n((int)$counts->publish+(int)$counts->draft).'</strong></div><div class="dwb-stat"><span>ارسال موفق</span><strong>'.number_format_i18n($published).'</strong></div><div class="dwb-stat"><span>در انتظار</span><strong>'.number_format_i18n($waiting).'</strong></div><div class="dwb-stat"><span>دارای خطا</span><strong>'.number_format_i18n($errors).'</strong></div></div>';
        echo '<div class="dwb-panel"><div class="dwb-panel-head"><div><h2>مرحله ۱ ـ انتخاب محصولات</h2><p>محصولات را با جست‌وجو و فیلتر پیدا کنید. انتخاب دسته فقط برای محدودکردن فهرست است؛ مقصد دکومی در مرحله بازبینی مشخص می‌شود.</p></div></div>';
        echo '<form method="get" class="dwb-filters"><input type="hidden" name="page" value="dwb-dashboard"><input type="search" name="s" value="'.esc_attr($search).'" placeholder="نام یا بخشی از عنوان محصول…"><select name="product_cat"><option value="0">همه دسته‌های ووکامرس</option>'; foreach ($terms as $t) echo '<option value="'.(int)$t->term_id.'" '.selected($selected_cat,$t->term_id,false).'>'.esc_html($t->name).'</option>'; echo '</select><select name="state"><option value="">همه وضعیت‌ها</option><option value="not_sent" '.selected($state_filter,'not_sent',false).'>ارسال‌نشده / غیرموفق</option></select><button class="button">اعمال فیلتر</button></form>';
        echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" id="dwb-publish-form">'; wp_nonce_field('dwb_action'); echo '<input type="hidden" name="action" value="dwb_preview"><div class="dwb-toolbar"><label><input type="checkbox" id="dwb-select-all"> انتخاب همه محصولات همین صفحه</label><div class="dwb-bulk"><span>حداکثر ۵۰ محصول در هر نوبت</span><button class="button button-primary dwb-primary" type="submit">ادامه به بازبینی آگهی‌ها ←</button></div></div>';
        if ($q->have_posts()) {
            echo '<div class="dwb-product-list">';
            while ($q->have_posts()) { $q->the_post(); $id=get_the_ID(); $p=wc_get_product($id); $st=get_post_meta($id,self::META,true); $state=$st['status']??'not_sent'; $labels=['published'=>'ارسال موفق','awaiting'=>'در انتظار','error'=>'خطا','unknown'=>'نتیجه نامشخص','duplicate'=>'عنوان تکراری','not_sent'=>'ارسال‌نشده']; $img=get_the_post_thumbnail_url($id,'thumbnail')?:wc_placeholder_img_src();
                echo '<label class="dwb-product"><input type="checkbox" name="product_ids[]" value="'.$id.'"><img src="'.esc_url($img).'" alt=""><span class="dwb-product-info"><strong>'.esc_html(get_the_title()).'</strong><small>'.esc_html(wp_strip_all_tags(wc_get_product_category_list($id,'، '))).'</small></span><span class="dwb-price">'.wp_kses_post($p?$p->get_price_html():'').'</span><span class="dwb-state">'.esc_html($labels[$state]??'ارسال‌نشده').'</span></label>';
            }
            echo '</div><div class="dwb-pagination">'.paginate_links(['total'=>$q->max_num_pages,'current'=>max(1,absint($_GET['paged']??1))]).'</div>';
        } else echo '<div class="dwb-empty">محصولی با این مشخصات پیدا نشد.</div>';
        wp_reset_postdata(); echo '</form></div></div>';
    }
    private function product_terms($product_id) {
        $terms = wp_get_post_terms($product_id, 'product_cat');
        if (is_wp_error($terms)) return [];
        $all = [];
        foreach ($terms as $term) {
            $current = $term; $guard = 0;
            while ($current && !is_wp_error($current) && $guard++ < 12) {
                $all[$current->term_id] = $current;
                if (!$current->parent) break;
                $current = get_term($current->parent, 'product_cat');
            }
        }
        return array_values($all);
    }
    private function resolve_category($product_id) {
        $map = (array)get_option(self::MAP, []); $terms = $this->product_terms($product_id); $matches=[];
        foreach ($terms as $term) if (isset($map[$term->term_id])) {
            $depth=0; $node=$term; $guard=0;
            while ($node && !is_wp_error($node) && $node->parent && $guard++<12) { $depth++; $node=get_term($node->parent,'product_cat'); }
            $mapped=$map[$term->term_id]; if ((int)($mapped['id']??0)===180) $mapped['level']=3;
            $matches[]=['mapping'=>$mapped,'term'=>$term,'depth'=>$depth];
        }
        if (!$matches) return new WP_Error('dwb_no_mapping','برای هیچ‌یک از دسته‌های محصول و والدهای آن نگاشت مقصد تعریف نشده است.');
        usort($matches, function($a,$b){ return $b['depth'] <=> $a['depth']; });
        if (isset($matches[1]) && $matches[0]['depth']===$matches[1]['depth'] && ($matches[0]['mapping']['level']!==$matches[1]['mapping']['level'] || $matches[0]['mapping']['id']!==$matches[1]['mapping']['id']))
            return new WP_Error('dwb_ambiguous_mapping','محصول در چند دسته هم‌سطح با مقصدهای متفاوت قرار دارد؛ دسته مقصد را در قواعد دسته‌بندی یکسان کنید.');
        $m=$matches[0]['mapping'];
        if (!in_array((int)$m['level'],[2,3,4],true) || (int)$m['id']<1) return new WP_Error('dwb_invalid_mapping','سطح یا شناسه دسته مقصد معتبر نیست.');
        return ['level'=>(int)$m['level'],'id'=>(int)$m['id'],'woo_term'=>$matches[0]['term']->name];
    }
    private function is_known_category_target($level, $id) {
        foreach ((array)get_option('dwb_custom_category_tree', []) as $node) { if ((int)($node['level']??0)===(int)$level && (int)($node['target_id']??0)===(int)$id && (int)$id>0) return true; }
        foreach ($this->category_options() as $main_id=>$main) {
            if ((int)$level===2 && (int)$id===(int)$main_id) return true;
            if ((int)$level===3 && isset($main['children'][$id])) return true;
            if (((int)$level===4 || ((int)$level===3 && (int)$id===180)) && isset($main['sub'][$id])) return true;
        }
        return false;
    }
    private function product_payload($product, $s, $category_override = '', $submitted_fields = []) {
        $id=$product->get_id(); $title=trim(wp_strip_all_tags(get_the_title($id)));
        if ($category_override) {
            $parts=explode(':',$category_override);
            $cat=['level'=>absint($parts[0]??0),'id'=>absint($parts[1]??0)];
            if (!$this->is_known_category_target($cat['level'],$cat['id'])) return new WP_Error('dwb_invalid_mapping','دسته مقصد انتخاب‌شده در فهرست دسته‌های معتبر افزونه وجود ندارد.');
        } else $cat=$this->resolve_category($id);
        if (is_wp_error($cat)) return $cat;
        if (!in_array((int)$cat['level'],[2,3,4],true) || empty($cat['id'])) return new WP_Error('dwb_invalid_mapping','مقصد دسته‌بندی انتخاب‌شده معتبر نیست.');
        if (!$s['token'] || !$s['phone'] || !$s['city_id']) return new WP_Error('dwb_settings','توکن API، شماره تماس و نام یا شناسه شهر باید در تنظیمات تکمیل شوند.');
        $desc=$product->get_short_description();
        if (!empty($s['append_attributes'])) {
            $attrs=[];
            foreach ($product->get_attributes() as $attr) {
                if ($attr->is_taxonomy()) { $values=wc_get_product_terms($id,$attr->get_name(),['fields'=>'names']); $value=implode('، ',$values); $label=wc_attribute_label($attr->get_name()); }
                else { $value=implode('، ',$attr->get_options()); $label=$attr->get_name(); }
                if ($value!=='') $attrs[]=$label.' : '.$value;
            }
            if ($attrs) $desc=trim($desc)."\n\nمشخصات محصول:\n• ".implode("\n• ",$attrs);
        }
        $images=[]; $image_ids=array_merge([$product->get_image_id()],$product->get_gallery_image_ids());
        foreach (array_unique(array_filter($image_ids)) as $image_id) {
            $url=wp_get_attachment_url($image_id);
            if ($url && wp_http_validate_url($url)) $images[]=$url;
        }
        $field_data = $this->submitted_decoome_field_data((int)$cat['level'], (int)$cat['id'], (array)$submitted_fields);
        if (is_wp_error($field_data)) return $field_data;
        $payload=[
            'api_token'=>$s['token'], 'title'=>$title, 'phone'=>$s['phone'],
            'details'=>$field_data['details'], 'fields_cache'=>$field_data['fields_cache'],
            'final_category_level'=>(int)$cat['level'], 'final_category_id'=>(int)$cat['id'],
            // نام یا شناسه شهر عیناً به‌صورت رشته ارسال می‌شود.
            'city_id'=>trim((string)$s['city_id']), 'description'=>wp_strip_all_tags($desc),
            'price'=>(string)$product->get_price(), 'status'=>$s['status'],
            // سازگاری با اسکریپت موفق: تصویر شاخص در thumb.
            'thumb'=>(string)($images[0] ?? ''),
            // طبق قرارداد API، images باید آرایه URLها باشد؛ در multipart به images[0], images[1], ... تبدیل می‌شود.
            'images'=>$images,
            'link'=>(string)get_permalink($id)
        ];
        return $payload;
    }
    /** Download the official SQL snapshot from the private Modern Ara GitHub repository. */
    private function decoome_schema($github_token_override = '') {
        $cached = get_transient('dwb_decoome_schema_v164');
        if (is_array($cached) && !empty($cached['fields']) && !empty($cached['cities']) && !empty($cached['provinces'])) return $cached;

        $settings = $this->settings();
        $github_token = trim($github_token_override !== '' ? (string)$github_token_override : (string)($settings['github_token'] ?? ''));
        if ($github_token === '') {
            return new WP_Error('dwb_schema_github_auth', 'مخزن GitHub مدرن آرا خصوصی است. برای دریافت ساختار فیلدهای دکومی، یک توکن دسترسی فقط‌خواندنی GitHub را در بخش «تنظیمات اتصال» و فیلد «توکن دسترسی GitHub» ثبت کنید.');
        }

        // The SQL file is present on the current main branch. The old pinned source
        // commit does not contain it, and anonymous raw URLs return 404 for private repos.
        $url = 'https://api.github.com/repos/modern-ara/hub/contents/decoomeDB.sql?ref=main';
        $response = wp_remote_get($url, [
            'timeout' => 60,
            'redirection' => 2,
            'sslverify' => true,
            'headers' => [
                'Accept' => 'application/vnd.github+json',
                'Authorization' => 'Bearer ' . $github_token,
                'X-GitHub-Api-Version' => '2022-11-28',
                'User-Agent' => 'ModernAra-Decoome-WooCommerce-Bridge/1.6.3'
            ]
        ]);
        if (is_wp_error($response)) {
            return new WP_Error('dwb_schema_download', 'ارتباط با GitHub برقرار نشد: ' . $response->get_error_message());
        }
        $code = (int)wp_remote_retrieve_response_code($response);
        $body = (string)wp_remote_retrieve_body($response);
        if ($code !== 200 || $body === '') {
            $message = $code === 404
                ? 'GitHub فایل یا دسترسی توکن را پیدا نکرد (HTTP 404). مطمئن شوید توکن به مخزن private با مجوز Contents: Read-only دسترسی دارد.'
                : 'GitHub پاسخ HTTP ' . $code . ' برگرداند. توکن و دسترسی Contents: Read-only را بررسی کنید.';
            return new WP_Error('dwb_schema_download', $message);
        }
        $json = json_decode($body, true);
        if (!is_array($json) || empty($json['content']) || ($json['encoding'] ?? '') !== 'base64') {
            return new WP_Error('dwb_schema_download', 'پاسخ GitHub دریافت شد، اما محتوای فایل SQL قابل رمزگشایی نبود.');
        }
        $sql = base64_decode(preg_replace('/\s+/', '', $json['content']), true);
        if ($sql === false || strlen($sql) < 1000 || strlen($sql) > 12000000 || strpos($sql, 'CREATE TABLE `fields`') === false) {
            return new WP_Error('dwb_schema_download', 'فایل دریافتی از GitHub معتبر نیست یا ساختار جدول fields در آن وجود ندارد.');
        }

        $schema = [];
        foreach (['fields','main_categories','categories','sub_categories','cities','provinces'] as $table) {
            $rows = $this->parse_sql_insert_table($sql, $table);
            if (!$rows) return new WP_Error('dwb_schema_parse', 'فایل دیتابیس دریافت شد، اما خواندن جدول ' . $table . ' ناموفق بود.');
            $schema[$table] = $rows;
        }
        set_transient('dwb_decoome_schema_v164', $schema, 12 * HOUR_IN_SECONDS);
        return $schema;
    }
    /** Parse a single INSERT statement without executing SQL. */
    private function parse_sql_insert_table($sql, $table) {
        $needle = 'INSERT INTO `'.$table.'`';
        $start = strpos($sql, $needle);
        if ($start === false) return [];
        $values = strpos($sql, 'VALUES', $start);
        if ($values === false) return [];
        $rows = []; $tuple = ''; $quoted = false; $escaped = false; $depth = 0; $active = false;
        $length = strlen($sql);
        for ($i = $values + 6; $i < $length; $i++) {
            $ch = $sql[$i];
            if ($quoted) {
                $tuple .= $ch;
                if ($escaped) { $escaped = false; continue; }
                if ($ch === "\\") { $escaped = true; continue; }
                if ($ch === "'") {
                    if (isset($sql[$i+1]) && $sql[$i+1] === "'") { $tuple .= $sql[++$i]; continue; }
                    $quoted = false;
                }
                continue;
            }
            if ($ch === "'") { $quoted = true; $active = true; $tuple .= $ch; continue; }
            if ($ch === '(') { $depth++; $active = true; $tuple .= $ch; continue; }
            if ($ch === ')') {
                $depth--; $tuple .= $ch;
                if ($depth === 0 && $active) { $rows[] = $this->parse_sql_tuple($tuple); $tuple = ''; $active = false; }
                continue;
            }
            if ($ch === ';' && !$active) break;
            if ($active) $tuple .= $ch;
        }
        return array_values(array_filter($rows, 'is_array'));
    }
    private function parse_sql_tuple($tuple) {
        $values = []; $value = ''; $quoted = false; $escaped = false; $depth = 0; $length = strlen($tuple);
        for ($i = 1; $i < $length - 1; $i++) {
            $ch = $tuple[$i];
            if ($quoted) {
                $value .= $ch;
                if ($escaped) { $escaped = false; continue; }
                if ($ch === "\\") { $escaped = true; continue; }
                if ($ch === "'") {
                    if (isset($tuple[$i+1]) && $tuple[$i+1] === "'") { $value .= $tuple[++$i]; continue; }
                    $quoted = false;
                }
                continue;
            }
            if ($ch === "'") { $quoted = true; $value .= $ch; continue; }
            if ($ch === '(' || $ch === '[' || $ch === '{') $depth++;
            if ($ch === ')' || $ch === ']' || $ch === '}') $depth--;
            if ($ch === ',' && $depth === 0) { $values[] = $this->sql_value($value); $value = ''; }
            else $value .= $ch;
        }
        $values[] = $this->sql_value($value);
        return $values;
    }
    private function sql_value($value) {
        $value = trim($value);
        if ($value === 'NULL') return null;
        if (strlen($value) >= 2 && $value[0] === "'" && substr($value, -1) === "'") {
            $value = substr($value, 1, -1);
            // Decode MySQL string escapes but preserve unknown escapes (notably JSON \uXXXX).
            return preg_replace_callback('/\\\\(.)/s', function($m) {
                $map = ["0"=>"\0", "b"=>"\x08", "n"=>"\n", "r"=>"\r", "t"=>"\t", "Z"=>"\x1a", "\\"=>"\\", "'"=>"'", '"'=>'"'];
                return array_key_exists($m[1], $map) ? $map[$m[1]] : "\\" . $m[1];
            }, $value);
        }
        return $value;
    }
    private function decoome_fields_for_category($level, $id) {
        $schema = $this->decoome_schema();
        if (is_wp_error($schema)) return $schema;
        $main_id = 0; $category_id = 0; $sub_id = 0;
        if ((int)$level === 2) {
            $main_id = (int)$id;
        } elseif ((int)$level === 3 && (int)$id !== 180) {
            foreach ($schema['categories'] as $row) if ((int)($row[7] ?? 0) === (int)$id) { $category_id=(int)$id; $main_id=(int)($row[6] ?? 0); break; }
        } else {
            foreach ($schema['sub_categories'] as $row) if ((int)($row[8] ?? 0) === (int)$id) { $sub_id=(int)$id; $category_id=(int)($row[7] ?? 0); break; }
            if ($category_id) foreach ($schema['categories'] as $row) if ((int)($row[7] ?? 0) === $category_id) { $main_id=(int)($row[6] ?? 0); break; }
        }
        if (!$main_id && !$category_id && !$sub_id) return new WP_Error('dwb_category_not_found', 'دسته انتخاب‌شده در نسخه دیتابیس دکومی پیدا نشد.');
        $types = [
            'Modules\\Listing\\App\\Models\\MainCategory'=>['id'=>$main_id,'rank'=>1],
            'Modules\\Listing\\App\\Models\\Category'=>['id'=>$category_id,'rank'=>2],
            'Modules\\Listing\\App\\Models\\SubCategory'=>['id'=>$sub_id,'rank'=>3]
        ];
        $result = [];
        foreach ($schema['fields'] as $row) {
            $type = (string)($row[5] ?? '');
            if (!isset($types[$type]) || !$types[$type]['id'] || (int)($row[6] ?? 0) !== $types[$type]['id']) continue;
            if ((int)($row[9] ?? 0) === 1) continue;
            $answers = json_decode((string)($row[4] ?? 'null'), true);
            if (!is_array($answers)) $answers = [];
            $validations = json_decode((string)($row[3] ?? 'null'), true);
            if (!is_string($validations)) $validations = (string)($row[3] ?? '');
            $result[] = [
                'id'=>(int)$row[0], 'name'=>(string)$row[1], 'help_text'=>(string)($row[2] ?? ''),
                'validations'=>$validations, 'answers'=>$answers, 'type'=>(string)$row[7],
                'unique_id'=>(string)$row[11], 'suffix'=>(string)($row[12] ?? ''),
                'icon'=>(string)($row[13] ?? ''), 'order'=>(int)($row[14] ?? 0),
                'placeholder'=>(string)($row[15] ?? ''), 'conditional_logic'=>json_decode((string)($row[10] ?? 'null'), true), 'labeled'=>(int)($row[16] ?? 0), 'list_id'=>(string)($row[17] ?? ''), 'searchable'=>(int)($row[8] ?? 0), 'rank'=>$types[$type]['rank']
            ];
        }
        usort($result, function($a,$b){ if ($a['rank'] !== $b['rank']) return $a['rank'] <=> $b['rank']; return $a['order'] <=> $b['order']; });
        return $result;
    }
    private function field_rule_map($rules) {
        $rules = is_string($rules) ? $rules : '';
        $map = [];
        foreach (explode('|', $rules) as $rule) {
            $rule = trim($rule);
            if ($rule === '') continue;
            $parts = explode(':', $rule, 2);
            $map[trim($parts[0])] = isset($parts[1]) ? trim($parts[1]) : true;
        }
        return $map;
    }
    private function field_answer_options($answers) {
        if (!is_array($answers)) return [];
        $options = [];
        foreach ($answers as $key => $answer) {
            if (is_scalar($answer)) {
                $label = (string)$answer;
                $value = is_string($key) && !is_numeric($key) ? (string)$key : $label;
                if ($value !== '' && $label !== '') $options[] = ['value'=>$value, 'label'=>$label];
            } elseif (is_array($answer)) {
                $label = (string)($answer['label'] ?? $answer['name'] ?? $answer['title'] ?? $answer['value'] ?? '');
                $value = (string)($answer['value'] ?? $answer['id'] ?? $answer['slug'] ?? $key ?? $label);
                if ($label !== '' && $value !== '') $options[] = ['value'=>$value, 'label'=>$label];
            }
        }
        return $options;
    }
    private function render_decoome_fields($product_id, $level, $category_id) {
        $fields = $this->decoome_fields_for_category($level, $category_id);
        if (is_wp_error($fields)) return '<div class="dwb-field-error">'.esc_html($fields->get_error_message()).'</div>';
        if (!$fields) return '<div class="dwb-fields-empty">برای این دسته‌بندی فیلد عمومی فعالی در دیتابیس دکومی تعریف نشده است.</div>';
        $html = '<div class="dwb-fields-heading"><strong>تمام مشخصات اختصاصی قابل‌ثبت در دکومی</strong><span>'.count($fields).' فیلد</span></div><div class="dwb-dynamic-fields" data-product-id="'.(int)$product_id.'">';
        foreach ($fields as $field) {
            $uid = (string)$field['unique_id'];
            if ($uid === '') continue;
            $name = 'decoome_fields['.(int)$product_id.']['.esc_attr($uid).']';
            $rules = $this->field_rule_map($field['validations'] ?? '');
            $required = isset($rules['required']);
            $options = $this->field_answer_options($field['answers'] ?? []);
            $placeholder = $field['placeholder'] !== '' ? $field['placeholder'] : 'انتخاب یا وارد کردن '.$field['name'];
            $condition = !empty($field['conditional_logic']) ? wp_json_encode($field['conditional_logic'], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) : '';
            $type = (string)$field['type'];
            $html .= '<div class="dwb-dynamic-field" data-field-uid="'.esc_attr($uid).'" data-field-type="'.esc_attr($type).'" data-field-id="'.(int)$field['id'].'" data-validations="'.esc_attr(wp_json_encode($field['validations'], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)).'" data-answers="'.esc_attr(wp_json_encode($field['answers'], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)).'" data-list-id="'.esc_attr($field['list_id']).'"'.($condition !== '' ? ' data-conditional="'.esc_attr($condition).'"' : '').'>';
            $html .= '<label class="dwb-dynamic-label">'.esc_html($field['name']).($required ? ' <em>*</em>' : '').'</label>';
            $max = isset($rules['max']) && is_numeric($rules['max']) ? (float)$rules['max'] : null;
            $min = isset($rules['min']) && is_numeric($rules['min']) ? (float)$rules['min'] : null;
            $required_attr = $required ? ' required' : '';
            if (($type === 'multipleSelect' || $type === 'checkBox') && $options) {
                $html .= '<div class="dwb-multi-options" role="group" aria-label="'.esc_attr($field['name']).'">';
                foreach ($options as $option) $html .= '<label><input type="checkbox" name="'.$name.'[]" value="'.esc_attr($option['value']).'"> <span>'.esc_html($option['label']).'</span></label>';
                $html .= '</div>';
            } elseif ($type === 'multipleSelect' && !$options) {
                $html .= '<input type="text" name="'.$name.'" placeholder="'.esc_attr($placeholder).'"'.($max !== null ? ' maxlength="'.(int)$max.'"' : '').'>';
                $html .= '<small class="dwb-field-help">فهرست گزینه‌ای برای این فیلد در snapshot دیتابیس موجود نیست؛ مقدار متنی ثبت می‌شود.</small>';
            } elseif ($type === 'select' && $options) {
                $html .= '<select name="'.$name.'"'.$required_attr.'><option value="">'.esc_html($placeholder).'</option>';
                foreach ($options as $option) $html .= '<option value="'.esc_attr($option['value']).'">'.esc_html($option['label']).'</option>';
                $html .= '</select>';
            } elseif ($type === 'select') {
                $html .= '<input type="text" name="'.$name.'" placeholder="'.esc_attr($placeholder).'"'.$required_attr.'>';
                $html .= '<small class="dwb-field-help">گزینه‌ای برای این فیلد در دیتابیس ثبت نشده است؛ مقدار متنی دریافت می‌شود.</small>';
            } elseif ($type === 'feature' || ($type === 'checkBox' && !$options)) {
                $html .= '<select name="'.$name.'"'.$required_attr.'><option value="">انتخاب کنید</option><option value="true">بله</option><option value="false">خیر</option></select>';
            } elseif ($type === 'textarea') {
                $html .= '<textarea name="'.$name.'" rows="3"'.($max !== null ? ' maxlength="'.(int)$max.'"' : '').' placeholder="'.esc_attr($placeholder).'"'.$required_attr.'></textarea>';
            } elseif ($type === 'twoSteps' && $options) {
                $html .= '<select name="'.$name.'"'.$required_attr.'><option value="">'.esc_html($placeholder).'</option>';
                foreach ($options as $option) $html .= '<option value="'.esc_attr($option['value']).'">'.esc_html($option['label']).'</option>';
                $html .= '</select>';
            } else {
                $input_type = $type === 'number' ? 'number' : 'text';
                $html .= '<input type="'.$input_type.'" name="'.$name.'" placeholder="'.esc_attr($placeholder).'"'.($input_type === 'number' ? ' step="any"'.($min !== null ? ' min="'.esc_attr((string)$min).'"' : '').($max !== null ? ' max="'.esc_attr((string)$max).'"' : '') : ($max !== null ? ' maxlength="'.(int)$max.'"' : '')).$required_attr.'>';
                if ($type === 'twoSteps' && !empty($field['list_id'])) $html .= '<small class="dwb-field-help">شناسه فهرست مرحله‌ای: '.esc_html($field['list_id']).'؛ منبع گزینه‌های این فهرست در snapshot دیتابیس وجود ندارد.</small>';
            }
            if ($field['suffix'] !== '') $html .= '<small class="dwb-field-suffix">'.esc_html($field['suffix']).'</small>';
            if ($field['help_text'] !== '') $html .= '<small class="dwb-field-help">'.esc_html($field['help_text']).'</small>';
            $html .= '</div>';
        }
        return $html.'</div>';
    }
    public function ajax_get_category_fields() {
        if (!current_user_can('manage_woocommerce')) wp_send_json_error(['message'=>'دسترسی غیرمجاز'], 403);
        check_ajax_referer('dwb_fields', 'nonce');
        $level = absint($_POST['level'] ?? 0); $id = absint($_POST['category_id'] ?? 0); $product_id = absint($_POST['product_id'] ?? 0);
        if (!$product_id || !$id || !in_array($level, [2,3,4], true)) wp_send_json_error(['message'=>'اطلاعات دسته‌بندی معتبر نیست.'], 400);
        $html = $this->render_decoome_fields($product_id, $level, $id);
        if (strpos($html, 'dwb-field-error') !== false) wp_send_json_error(['html'=>$html], 502);
        wp_send_json_success(['html'=>$html]);
    }
    private function submitted_decoome_field_data($level, $category_id, $submitted) {
        $fields = $this->decoome_fields_for_category($level, $category_id);
        if (is_wp_error($fields)) return $fields;
        $details = []; $cache = [];
        foreach ($fields as $field) {
            $uid = (string)$field['unique_id'];
            if ($uid === '') continue;
            $rules = $this->field_rule_map($field['validations'] ?? '');
            $raw = $submitted[$uid] ?? '';
            $options = $this->field_answer_options($field['answers'] ?? []);
            if (is_array($raw)) {
                if (!in_array($field['type'], ['multipleSelect','checkBox'], true)) return new WP_Error('dwb_invalid_field', 'قالب مقدار فیلد «'.$field['name'].'» معتبر نیست.');
                $allowed = array_column($options, 'value');
                $values = array_values(array_unique(array_filter(array_map('sanitize_text_field', $raw), function($v) use ($allowed) { return $v !== '' && (!$allowed || in_array($v, $allowed, true)); })));
                $value = implode('|', $values);
            } else {
                $value = sanitize_text_field((string)$raw);
                if ($value !== '' && $options && in_array($field['type'], ['select','twoSteps'], true)) {
                    $allowed = array_column($options, 'value');
                    if (!in_array($value, $allowed, true)) return new WP_Error('dwb_invalid_option', 'گزینه انتخاب‌شده برای فیلد «'.$field['name'].'» در فهرست دکومی وجود ندارد.');
                }
                if ($value !== '' && $options && in_array($field['type'], ['multipleSelect','checkBox'], true)) {
                    return new WP_Error('dwb_invalid_field', 'مقدار فیلد چندانتخابی «'.$field['name'].'» باید از گزینه‌های تعریف‌شده انتخاب شود.');
                }
            }
            if (isset($rules['required']) && $value === '') return new WP_Error('dwb_required_field', 'تکمیل فیلد «'.$field['name'].'» برای این دسته‌بندی الزامی است.');
            if ($value !== '' && isset($rules['max']) && is_numeric($rules['max'])) {
                $limit = (float)$rules['max'];
                $actual = $field['type'] === 'number' ? (float)$value : (strpos($value, '|') !== false ? count(explode('|',$value)) : mb_strlen($value));
                if ($actual > $limit) return new WP_Error('dwb_field_max', 'مقدار فیلد «'.$field['name'].'» از حد مجاز بیشتر است.');
            }
            if ($value !== '' && isset($rules['min']) && is_numeric($rules['min'])) {
                $limit = (float)$rules['min'];
                $actual = $field['type'] === 'number' ? (float)$value : mb_strlen($value);
                if ($actual < $limit) return new WP_Error('dwb_field_min', 'مقدار فیلد «'.$field['name'].'» کمتر از حد مجاز است.');
            }
            if ($value !== '' && $field['type'] === 'number' && !is_numeric($value)) return new WP_Error('dwb_field_numeric', 'فیلد «'.$field['name'].'» باید عددی باشد.');
            if ($value === '') continue;
            $details[$uid] = $value;
            $cache[] = ['key'=>$field['name'], 'value'=>$value, 'type'=>$field['type'], 'suffix'=>$field['suffix'] !== '' ? $field['suffix'] : null, 'icon'=>$field['icon']];
        }
        return ['details'=>wp_json_encode((object)$details, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES), 'fields_cache'=>wp_json_encode($cache, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)];
    }
    public function preview() {
        $this->guard(); if (!class_exists('WooCommerce')) wp_die('ووکامرس فعال نیست.');
        $ids=array_values(array_unique(array_filter(array_map('absint',(array)($_POST['product_ids']??[])))));
        if (!$ids) $this->redirect('dwb-dashboard',['result'=>'ابتدا حداقل یک محصول انتخاب کنید.']);
        if (count($ids)>50) $ids=array_slice($ids,0,50);
        $valid=[]; foreach ($ids as $id) { $p=wc_get_product($id); if ($p && $p->is_type(['simple','variable','external','grouped'])) $valid[]=$id; }
        if (!$valid) $this->redirect('dwb-dashboard',['result'=>'محصول معتبری برای بازبینی انتخاب نشده است.']);
        $key=wp_generate_password(24,false,false); set_transient('dwb_batch_'.$key,['ids'=>$valid,'user'=>get_current_user_id()],30*MINUTE_IN_SECONDS);
        $this->redirect('dwb-dashboard',['batch'=>$key]);
    }
    private function preview_page($key) {
        $batch=get_transient('dwb_batch_'.$key);
        if (!$batch || (int)$batch['user']!==get_current_user_id()) { echo '<div class="wrap dwb-wrap"><div class="notice notice-error"><p>این پیش‌نمایش منقضی شده است. محصولات را دوباره انتخاب کنید.</p></div><a class="button" href="'.esc_url(admin_url('admin.php?page=dwb-dashboard')).'">بازگشت</a></div>'; return; }
        $s=$this->settings(); echo '<div class="wrap dwb-wrap"><div class="dwb-hero"><div><span class="dwb-eyebrow">FINAL REVIEW</span><h1>مرحله ۲ ـ بازبینی آگهی‌ها</h1><p>برای هر محصول دسته مقصد را انتخاب کنید، فیلدهای اختصاصی دکومی را تکمیل کنید و سپس انتشار را تأیید کنید.</p></div><div class="dwb-hero-mark">✓</div></div>';
        if (!$s['token'] || !$s['phone'] || !$s['city_id']) echo '<div class="notice notice-error"><p>تنظیمات اتصال کامل نیست. <a href="'.esc_url(admin_url('admin.php?page=dwb-settings')).'">تکمیل تنظیمات</a></p></div>';
        echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" class="dwb-panel" id="dwb-review-form">'; wp_nonce_field('dwb_action'); echo '<input type="hidden" name="action" value="dwb_publish"><input type="hidden" name="batch" value="'.esc_attr($key).'"><table class="widefat striped"><thead><tr><th>محصول</th><th>قیمت</th><th>دسته مقصد دکومی</th><th>اعتبارسنجی</th></tr></thead><tbody>';
        foreach ($batch['ids'] as $id) {
            $p=wc_get_product($id); if (!$p) continue; $cat=$this->resolve_category($id); $state=''; $ok=!is_wp_error($cat) && $s['token'] && $s['phone'] && $s['city_id'];
            $current=''; if (!is_wp_error($cat)) $current=$cat['level'].':'.$cat['id'];
            echo '<tr class="dwb-review-product-row"><td><strong>'.esc_html(get_the_title($id)).'</strong><br><small>#'.(int)$id.'</small></td><td>'.wp_kses_post($p->get_price_html()).'</td><td><select class="dwb-category-select" data-product-id="'.(int)$id.'" name="category['.(int)$id.']">'.$this->category_select_options($current).'</select></td><td>'.($ok?'<span class="dwb-state dwb-state-published">آماده ارسال</span>':'<span class="dwb-state dwb-state-error">'.esc_html(is_wp_error($cat)?$cat->get_error_message():'تنظیمات ناقص').'</span>').'</td></tr><tr class="dwb-fields-row"><td colspan="4"><div class="dwb-fields-container" id="dwb-fields-'.(int)$id.'"><span class="dwb-fields-loading">در حال دریافت فیلدهای اختصاصی دکومی…</span></div></td></tr>';
        }
        echo '</tbody></table><div class="dwb-note">فیلدها از فایل رسمی دیتابیس مخزن خصوصی مدرن آرا (GitHub) خوانده می‌شوند؛ برای دریافت آن، توکن فقط‌خواندنی GitHub لازم است. ساختار دریافت‌شده برای ۱۲ ساعت ذخیره موقت می‌شود. تغییر مقصد در این مرحله فقط برای همین نوبت انتشار اعمال می‌شود و قواعد عمومی دسته‌بندی را تغییر نمی‌دهد. حداکثر ۵۰ محصول در هر نوبت ارسال می‌شود.</div><div class="dwb-form-footer"><a class="button" href="'.esc_url(admin_url('admin.php?page=dwb-dashboard')).'">بازگشت به انتخاب محصولات</a> <button class="button button-primary dwb-primary" type="submit" '.((!$s['token']||!$s['phone']||!$s['city_id'])?'disabled':'').'>تأیید و ارسال آگهی‌ها</button></div></form></div>';
    }
    /** Build multipart/form-data exactly like cURL CURLOPT_POSTFIELDS with a PHP array. */
    private function build_multipart_body($fields) {
        $boundary = '------------------------' . wp_generate_password(24, false, false);
        $body = '';
        foreach ($fields as $name => $value) {
            if (is_array($value)) {
                foreach ($value as $index => $item) {
                    $field_name = $name . '[' . (string)$index . ']';
                    $body .= '--' . $boundary . "\r\n";
                    $body .= 'Content-Disposition: form-data; name="' . $field_name . '"' . "\r\n\r\n";
                    $body .= (string)$item . "\r\n";
                }
                continue;
            }
            $body .= '--' . $boundary . "\r\n";
            $body .= 'Content-Disposition: form-data; name="' . (string)$name . '"' . "\r\n\r\n";
            $body .= (string)$value . "\r\n";
        }
        $body .= '--' . $boundary . "--\r\n";
        return ['body' => $body, 'content_type' => 'multipart/form-data; boundary=' . $boundary];
    }
    public function publish() {
        $this->guard(); if (!class_exists('WooCommerce')) wp_die('ووکامرس فعال نیست.');
        $key=sanitize_text_field(wp_unslash($_POST['batch']??'')); $batch=get_transient('dwb_batch_'.$key);
        if (!$batch || (int)$batch['user']!==get_current_user_id()) $this->redirect('dwb-dashboard',['result'=>'پیش‌نمایش منقضی شده است؛ دوباره محصولات را انتخاب کنید.']);
        $s=$this->settings(); $overrides=isset($_POST['category'])?(array)wp_unslash($_POST['category']):[]; $success=$failed=$duplicate=$skipped=0; $logs=(array)get_option(self::LOG,[]);
        foreach ($batch['ids'] as $id) {
            $p=wc_get_product($id); if (!$p) { $skipped++; continue; }
            $old=get_post_meta($id,self::META,true);
            if (($old['status']??'')==='published' && !$s['allow_resend']) { $skipped++; $this->log_add($logs,$id,'رد شد','این محصول قبلاً با پاسخ موفق ثبت شده است؛ ارسال مجدد غیرفعال است.'); continue; }
            $override=sanitize_text_field($overrides[$id]??''); $all_field_values=json_decode(wp_unslash((string)($_POST['dwb_fields_json']??'')),true); if (!is_array($all_field_values)) $all_field_values=(array)($_POST['decoome_fields']??[]); $field_values=(array)($all_field_values[$id]??[]); $payload=$this->product_payload($p,$s,$override,$field_values);
            if (is_wp_error($payload)) { $failed++; $msg=$payload->get_error_message(); $this->save_state($id,'error',$msg); $this->log_add($logs,$id,'خطای اعتبارسنجی',$msg); continue; }
            // Match PHP cURL CURLOPT_POSTFIELDS(array): real multipart/form-data, including images[n].
            $multipart=$this->build_multipart_body($payload);
            $image_count=is_array($payload['images']??null)?count($payload['images']):0;
            $response=wp_remote_post(self::API,[
                'method'=>'POST', 'timeout'=>90, 'redirection'=>0,
                'headers'=>[
                    'Accept'=>'application/json',
                    'Content-Type'=>$multipart['content_type']
                ],
                'body'=>$multipart['body'],
                'data_format'=>'body'
            ]);
            if (is_wp_error($response)) { $failed++; $msg=$response->get_error_message(); $this->save_state($id,'error',$msg); $this->log_add($logs,$id,'خطای ارتباط',$msg); continue; }
            $http=wp_remote_retrieve_response_code($response); $body=wp_remote_retrieve_body($response);
            $content_type=(string)wp_remote_retrieve_header($response,'content-type');
            $json=json_decode($body,true); $api_msg=is_array($json)?(string)($json['msg']??''):'پاسخ JSON معتبر دریافت نشد';
            if ($http>=200 && $http<300 && $api_msg==='success') { $success++; $this->save_state($id,$s['status']==='awaiting'?'awaiting':'published',$api_msg); $this->log_add($logs,$id,'موفق','POST multipart · HTTP '.$http.' · '.$api_msg.' · تصاویر: '.$image_count.' · '.$content_type); }
            elseif ($api_msg==='title already exists, skipping') { $duplicate++; $this->save_state($id,'duplicate',$api_msg); $this->log_add($logs,$id,'عنوان تکراری','POST multipart · HTTP '.$http.' · '.$api_msg.' · تصاویر: '.$image_count); }
            else {
                $safe_body=substr(wp_strip_all_tags((string)$body),0,700); $safe_msg=$api_msg?:('HTTP '.$http.' · '.$safe_body);
                if ($http >= 500) { $failed++; $this->save_state($id,'unknown',$safe_msg.' | نتیجه نامشخص؛ قبل از ارسال مجدد وضعیت سمت دکومی بررسی شود.'); $this->log_add($logs,$id,'نتیجه نامشخص','POST multipart · HTTP '.$http.' · '.$content_type.' · تصاویر: '.$image_count.' · '.$safe_msg.' · برای جلوگیری از آگهی تکراری، ارسال مجدد خودکار انجام نشد.'); }
                else { $failed++; $this->save_state($id,'error',$safe_msg); $this->log_add($logs,$id,'خطا','POST multipart · HTTP '.$http.' · '.$content_type.' · تصاویر: '.$image_count.' · '.$safe_msg); }
            }
        }
        update_option(self::LOG,array_slice($logs,-400),false); delete_transient('dwb_batch_'.$key);
        $this->redirect('dwb-dashboard',['result'=>sprintf('پایان نوبت: %d موفق، %d خطا، %d عنوان تکراری، %d رد یا نادیده گرفته‌شده.',$success,$failed,$duplicate,$skipped)]);
    }
    private function save_state($id,$status,$message) { update_post_meta($id,self::META,['status'=>$status,'message'=>sanitize_text_field(wp_strip_all_tags((string)$message)),'time'=>current_time('mysql')]); }
    private function log_add(&$logs,$id,$status,$message) { $logs[]=['time'=>current_time('mysql'),'product'=>get_the_title($id).' (#'.$id.')','status'=>$status,'message'=>mb_substr(wp_strip_all_tags((string)$message),0,500)]; }
    private function location_fields_html($s) {
        $schema = $this->decoome_schema();
        if (is_wp_error($schema)) return '<div class="dwb-field-error">فهرست استان‌ها و شهرهای دکومی قابل دریافت نیست: '.esc_html($schema->get_error_message()).'</div>';
        $province_id = absint($s['province_id'] ?? 0);
        $city_id = absint($s['city_id'] ?? 0);
        if (!$city_id && !empty($s['city_id'])) {
            $legacy_city = trim((string)$s['city_id']);
            foreach ($schema['cities'] as $city_row) {
                if (trim((string)($city_row[0] ?? '')) === $legacy_city) {
                    $city_id = (int)($city_row[2] ?? 0);
                    if (!$province_id) $province_id = (int)($city_row[5] ?? 0);
                    break;
                }
            }
        }
        if (!$province_id && $city_id) {
            foreach ($schema['cities'] as $city_row) if ((int)($city_row[2] ?? 0) === $city_id) { $province_id = (int)($city_row[5] ?? 0); break; }
        }
        $html = '<label class="dwb-field"><span>استان آگهی</span><input type="search" id="dwb-province-search" placeholder="جستجوی استان…" autocomplete="off"><select name="province_id" id="dwb-province-select" required><option value="">انتخاب استان…</option>';
        foreach ($schema['provinces'] as $row) {
            $id = (int)($row[0] ?? 0); $name = (string)(($row[3] ?? '') ?: ($row[2] ?? ''));
            if (!$id || $name === '') continue;
            $html .= '<option value="'.$id.'" '.selected($province_id,$id,false).'>'.esc_html($name).'</option>';
        }
        $html .= '</select></label>';
        $html .= '<label class="dwb-field"><span>شهر آگهی</span><input type="search" id="dwb-city-search" placeholder="جستجوی شهر…" autocomplete="off"><select name="city_id" id="dwb-city-select" required><option value="">ابتدا استان را انتخاب کنید…</option>';
        foreach ($schema['cities'] as $row) {
            $id = (int)($row[2] ?? 0); $name = (string)($row[0] ?? ''); $pid = (int)($row[5] ?? 0);
            if (!$id || $name === '') continue;
            $html .= '<option value="'.$id.'" data-province="'.$pid.'" '.selected($city_id,$id,false).'>'.esc_html($name).'</option>';
        }
        $html .= '</select><small>فهرست کامل شهرها و استان‌ها از جدول‌های cities و provinces دیتابیس دکومی خوانده می‌شود. شناسه عددی شهر انتخاب‌شده در API ارسال خواهد شد.</small></label>';
        $html .= '<input type="hidden" name="city_label" value="'.esc_attr($s['city_label'] ?? '').'"><input type="hidden" name="province" value="'.esc_attr($s['province'] ?? '').">';
        return $html;
    }
    public function settings_page() {
        $s=$this->settings(); echo '<div class="wrap dwb-wrap"><div class="dwb-hero"><div><span class="dwb-eyebrow">CONNECTION SETTINGS</span><h1>تنظیمات اتصال</h1><p>اطلاعات احراز هویت و اطلاعات عمومی موردنیاز API ورودی دکومی.</p></div><div class="dwb-hero-mark">⚙</div></div>';
        if (isset($_GET['saved'])) echo '<div class="notice notice-success"><p>تنظیمات ذخیره شد.</p></div>';
        if (isset($_GET['location_error'])) echo '<div class="notice notice-error"><p>'.esc_html(sanitize_text_field(wp_unslash($_GET['location_error']))).'</p></div>';
        echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'" class="dwb-panel">'; wp_nonce_field('dwb_action'); echo '<input type="hidden" name="action" value="dwb_save_settings"><div class="dwb-form-grid">';
        $this->field('توکن API دکومی','token',$s['token'],'password','توکن محرمانه؛ فقط در درخواست API استفاده می‌شود.');
        echo '<label class="dwb-field"><span>توکن دسترسی GitHub</span><input type="password" name="github_token" value="" autocomplete="new-password" placeholder="'.(!empty($s['github_token'])?'توکن ذخیره شده؛ برای حفظ آن خالی بگذارید':'توکن Fine-grained با دسترسی Contents: Read-only').'"><small>برای دریافت فهرست شهرها، استان‌ها و فیلدهای دکومی، توکن فقط‌خواندنی Contents مخزن modern-ara/hub لازم است.</small></label>';
        $this->field('شماره تماس آگهی','phone',$s['phone'],'text','شماره‌ای که برای آگهی ارسال می‌شود.');
        echo $this->location_fields_html($s);
        echo '</div><div class="dwb-section-title">اطلاعات تکمیلی آگهی</div><div class="dwb-form-grid">';
        echo '<label class="dwb-field"><span>شبکه اجتماعی</span><select name="social_network"><option value="">انتخاب نشده</option>'; foreach (['instagram'=>'اینستاگرام','whatsapp'=>'واتساپ','bale'=>'بله','eitaa'=>'ایتا','rubika'=>'روبیکا','soroush'=>'سروش پلاس','rubino'=>'روبینو','website'=>'سایر (لینک سایت)'] as $k=>$v) echo '<option value="'.esc_attr($k).'" '.selected($s['social_network'],$k,false).'>'.esc_html($v).'</option>'; echo '</select></label>';
        $this->field('شناسه شبکه اجتماعی یا لینک سایت','social_id',$s['social_id'],'text','برای سایت، لینک کامل یا دامنه؛ برای شبکه‌ها فقط شناسه کاربری.');
        $this->field('ساعات کاری','work_hours',$s['work_hours'],'text','مثلاً شنبه تا چهارشنبه ۹ تا ۱۷.');
        echo '</div><div class="dwb-form-grid"><label class="dwb-check"><input type="checkbox" name="show_phone" value="1" '.checked($s['show_phone'],'1',false).'> نمایش شماره تماس</label><label class="dwb-check"><input type="checkbox" name="chat_enabled" value="1" '.checked($s['chat_enabled'],'1',false).'> فعال‌سازی چت آنلاین</label><label class="dwb-field"><span>نوع آگهی</span><select name="ad_type"><option value="normal" '.selected($s['ad_type'],'normal',false).'>آگهی عادی</option><option value="permanent" '.selected($s['ad_type'],'permanent',false).'>آگهی دائمی</option></select></label></div><div class="dwb-section-title">رفتار انتشار</div><div class="dwb-form-grid"><label class="dwb-field"><span>وضعیت آگهی</span><select name="status"><option value="published" '.selected($s['status'],'published',false).'>منتشرشده</option><option value="awaiting" '.selected($s['status'],'awaiting',false).'>در انتظار تأیید</option></select></label><label class="dwb-check"><input type="checkbox" name="append_attributes" value="1" '.checked($s['append_attributes'],'1',false).'> افزودن ویژگی‌های ووکامرس به توضیحات مختصر</label><label class="dwb-check"><input type="checkbox" name="allow_resend" value="1" '.checked($s['allow_resend'],'1',false).'> اجازه ارسال مجدد محصولاتی که قبلاً پاسخ موفق گرفته‌اند</label></div><div class="dwb-form-footer"><button class="button button-primary dwb-primary">ذخیره تنظیمات</button></div></form>';
        echo '<div class="dwb-note"><strong>اتصال:</strong> درخواست API با multipart/form-data ارسال می‌شود. توضیحات فقط از فیلد «توضیحات مختصر» ووکامرس خوانده می‌شود و توضیحات کامل محصول هرگز جایگزین آن نخواهد شد. شهر با شناسه واقعی شهر از فهرست دیتابیس دکومی ارسال می‌شود.</div></div>';
    }
    private function field($label,$name,$value,$type='text',$hint='') { echo '<label class="dwb-field"><span>'.esc_html($label).'</span><input type="'.esc_attr($type).'" name="'.esc_attr($name).'" value="'.esc_attr($value).'" autocomplete="off">'.($hint?'<small>'.esc_html($hint).'</small>':'').'</label>'; }
    public function logs_page() {
        $logs=(array)get_option(self::LOG,[]); echo '<div class="wrap dwb-wrap"><div class="dwb-hero"><div><span class="dwb-eyebrow">PUBLISH HISTORY</span><h1>گزارش انتشار</h1><p>نتایج API و خطاهای اعتبارسنجی؛ توکن محرمانه در گزارش ثبت نمی‌شود.</p></div><div class="dwb-hero-mark">≡</div></div><div class="dwb-panel"><table class="widefat striped"><thead><tr><th>زمان</th><th>محصول</th><th>وضعیت</th><th>نتیجه</th></tr></thead><tbody>';
        if ($logs) foreach (array_reverse($logs) as $l) echo '<tr><td>'.esc_html($l['time']??'').'</td><td>'.esc_html($l['product']??'').'</td><td>'.esc_html($l['status']??'').'</td><td><code>'.esc_html($l['message']??'').'</code></td></tr>';
        else echo '<tr><td colspan="4">هنوز گزارشی ثبت نشده است.</td></tr>';
        echo '</tbody></table></div></div>';
    }
    public function reset_state() { $this->guard(); $id=absint($_GET['product_id']??0); if ($id) delete_post_meta($id,self::META); $this->redirect('dwb-dashboard'); }
}
add_action('plugins_loaded', ['Decoome_Woo_Bridge','instance']);
