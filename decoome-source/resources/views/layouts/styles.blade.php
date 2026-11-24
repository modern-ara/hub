<style>
    /* ============================================
       Background Colors - Blue Shades
       ============================================ */
    .bg-blue-50 {
        background-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .bg-blue-100 {
        background-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .bg-blue-200 {
        background-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .bg-blue-400 {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .bg-blue-500 {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .bg-blue-600 {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .bg-blue-700 {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .bg-blue-50\/40 {
        --tw-bg-opacity: 0.4;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color') }} 40%, transparent);
    }

    .bg-blue-50\/50 {
        --tw-bg-opacity: 0.5;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color') }} 50%, transparent);
    }

    .bg-blue-50\/60 {
        --tw-bg-opacity: 0.6;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color') }} 60%, transparent);
    }

    .bg-blue-50\/70 {
        --tw-bg-opacity: 0.7;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color') }} 70%, transparent);
    }

    .bg-blue-50\/80 {
        --tw-bg-opacity: 0.8;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color') }} 80%, transparent);
    }

    .bg-blue-100\/30 {
        --tw-bg-opacity: 0.3;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color') }} 30%, transparent);
    }

    .bg-blue-200\/20 {
        --tw-bg-opacity: 0.2;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color') }} 20%, transparent);
    }

    .bg-blue-200\/30 {
        --tw-bg-opacity: 0.3;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color') }} 30%, transparent);
    }

    .bg-blue-400\/10 {
        --tw-bg-opacity: 0.1;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 10%, transparent);
    }

    .bg-blue-500\/10 {
        --tw-bg-opacity: 0.1;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 10%, transparent);
    }

    .bg-blue-500\/20 {
        --tw-bg-opacity: 0.2;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 20%, transparent);
    }

    .bg-blue-900\/10 {
        --tw-bg-opacity: 0.1;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 10%, transparent);
    }

    /* ============================================
       Text Colors - Blue Shades
       ============================================ */
    .text-blue-50 {
        color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .text-blue-100 {
        color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .text-blue-300 {
        color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .text-blue-400 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .text-blue-500 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .text-blue-600 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .text-blue-600 *,
    .text-blue-600:hover {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .text-blue-700 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .text-blue-700 * {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .text-blue-800 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .text-blue-900 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .border-blue-100 {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .border-blue-200 {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .border-blue-300 {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .border-blue-400 {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .border-blue-500 {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .border-blue-600 {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .border-blue-700 {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .border-blue-500\/20 {
        border-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 20%, transparent);
    }

    .border-blue-500\/30 {
        border-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 30%, transparent);
    }

    /* ============================================
       Hover States - Background
       ============================================ */
    .hover\:bg-blue-50:hover {
        background-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .hover\:bg-blue-100:hover {
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color') }} 15%, transparent) !important;
    }

    .hover\:bg-blue-200:hover {
        background-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .hover\:bg-blue-400:hover {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .hover\:bg-blue-500:hover {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .hover\:bg-blue-600:hover {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .hover\:bg-blue-700:hover {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .hover\:bg-blue-800:hover {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .hover\:text-blue-500:hover {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .hover\:text-blue-600:hover {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .hover\:text-blue-700:hover {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .hover\:text-blue-800:hover {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .hover\:text-white:hover {
        color: white;
    }

    .hover\:border-blue-100:hover {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .hover\:border-blue-200:hover {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .hover\:border-blue-300:hover {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .hover\:border-blue-400:hover {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .hover\:border-blue-500:hover {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .hover\:border-blue-700:hover {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .focus\:border-blue-300:focus {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .focus\:border-blue-400:focus {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .focus\:border-blue-500:focus {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .focus\:border-blue-600:focus {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .focus\:ring-blue-50:focus {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .focus\:ring-blue-100:focus {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .focus\:ring-blue-200:focus {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .focus\:ring-blue-300:focus {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .focus\:ring-blue-400:focus {
        --tw-ring-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .focus\:ring-blue-500:focus {
        --tw-ring-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    /* Focus Ring with Opacity */
    .focus\:ring-blue-200:focus {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .focus\:ring-blue-500\/40:focus {
        --tw-ring-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 40%, transparent);
    }

    /* ============================================
       Peer Focus States
       ============================================ */
    .peer:focus ~ .peer-focus\:ring-blue-50 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:focus ~ .peer-focus\:ring-blue-100 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:focus ~ .peer-focus\:ring-blue-200 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:focus ~ .peer-focus\:ring-blue-300 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:focus ~ .peer-focus\:ring-blue-400 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:focus ~ .peer-focus\:ring-blue-500 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:focus ~ .peer-focus\:ring-blue-600 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:focus ~ .peer-focus\:ring-blue-700 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:focus ~ .peer-focus\:ring-blue-800 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color_dark') }} ;
    }

    .peer:focus ~ .peer-focus\:ring-blue-900 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    /* Peer Focus Ring with Opacity */
    .peer:focus ~ .peer-focus\:ring-blue-500\/40 {
        --tw-ring-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 40%, transparent);
    }

    /* Dark Mode Focus Ring */
    .dark\:focus\:ring-blue-500\/40:focus:is(.dark *) {
        --tw-ring-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 40%, transparent);
    }

    .dark\:focus\:ring-blue-600:focus:is(.dark *) {
        --tw-ring-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:focus\:ring-blue-800:focus:is(.dark *) {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color_dark') }} ;
    }

    /* Dark Mode Peer Focus */
    .peer:focus ~ .dark\:peer-focus\:ring-blue-500\/40:is(.dark *) {
        --tw-ring-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 40%, transparent);
    }

    .peer:focus ~ .dark\:peer-focus\:ring-blue-700:is(.dark *) {
        --tw-ring-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:focus ~ .dark\:peer-focus\:ring-blue-800:is(.dark *) {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color_dark') }} ;
    }

    /* ============================================
       Peer Checked States
       ============================================ */
    .peer:checked ~ .peer-checked\:bg-blue-50 {
        background-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:bg-blue-100 {
        background-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:bg-blue-200 {
        background-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:bg-blue-300 {
        background-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:bg-blue-400 {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:bg-blue-500 {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:bg-blue-600 {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:bg-blue-700 {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:bg-blue-800 {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:bg-blue-900 {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:text-blue-50 {
        color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:text-blue-100 {
        color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:text-blue-200 {
        color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:text-blue-300 {
        color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:text-blue-400 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:text-blue-500 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:text-blue-600 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:text-blue-700 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:text-blue-800 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:text-blue-900 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:border-blue-50 {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:border-blue-100 {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:border-blue-200 {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:border-blue-300 {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:border-blue-400 {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:border-blue-500 {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:border-blue-600 {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:border-blue-700 {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:border-blue-800 {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .peer-checked\:border-blue-900 {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    /* Dark Mode Peer Checked */
    .peer:checked ~ .dark\:peer-checked\:bg-blue-500:is(.dark *) {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .dark\:peer-checked\:bg-blue-600:is(.dark *) {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .dark\:peer-checked\:border-blue-500:is(.dark *) {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .peer:checked ~ .dark\:peer-checked\:border-blue-600:is(.dark *) {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    /* ============================================
       Dark Mode - Background
       ============================================ */
    .dark\:bg-blue-300:is(.dark *) {
        background-color: {{ \App\Helpers\Configs::get('second_theme_color_dark') }} ;
    }

    .dark\:bg-blue-500:is(.dark *) {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:bg-blue-600:is(.dark *) {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:bg-blue-700:is(.dark *) {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:bg-blue-800:is(.dark *) {
        background-color: {{ \App\Helpers\Configs::get('second_theme_color_dark') }} ;
    }

    .dark\:bg-blue-900:is(.dark *) {
        background-color: {{ \App\Helpers\Configs::get('second_theme_color_dark') }} ;
    }

    .dark\:bg-blue-900\/20:is(.dark *) {
        --tw-bg-opacity: 0.2;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color_dark') }} 20%, transparent);
    }

    .dark\:bg-blue-900\/30:is(.dark *) {
        --tw-bg-opacity: 0.3;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color_dark') }} 30%, transparent);
    }

    .dark\:bg-blue-900\/40:is(.dark *) {
        --tw-bg-opacity: 0.4;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color_dark') }} 40%, transparent);
    }

    .dark\:bg-blue-500\/10:is(.dark *) {
        --tw-bg-opacity: 0.1;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 10%, transparent);
    }

    .dark\:bg-blue-500\/20:is(.dark *) {
        --tw-bg-opacity: 0.2;
        background-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 20%, transparent);
    }

    /* ============================================
       Dark Mode - Text
       ============================================ */
    .dark\:text-blue-100:is(.dark *) {
        color: white;
    }

    .dark\:text-blue-200:is(.dark *) {
        color: white;
    }

    .dark\:text-blue-300:is(.dark *) {
        color: white;
    }

    .dark\:text-blue-400:is(.dark *) {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:text-blue-500:is(.dark *) {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:text-blue-600:is(.dark *) {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:text-blue-700:is(.dark *) {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:text-blue-800:is(.dark *) {
        color: white;
    }

    .text-blue-800:is(.dark *) {
        color: white;
    }

    /* ============================================
       Dark Mode - Border
       ============================================ */
    .dark\:border-blue-300:is(.dark *) {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color_dark') }} ;
    }

    .dark\:border-blue-400:is(.dark *) {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:border-blue-500:is(.dark *) {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:border-blue-600:is(.dark *) {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:border-blue-700:is(.dark *) {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color_dark') }} ;
    }

    .dark\:border-blue-800:is(.dark *) {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color_dark') }} ;
    }

    .dark\:border-blue-900:is(.dark *) {
        border-color: {{ \App\Helpers\Configs::get('second_theme_color_dark') }} ;
    }

    .dark\:border-blue-800\/50:is(.dark *) {
        border-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color_dark') }} 50%, transparent);
    }

    .dark\:border-blue-500\/20:is(.dark *) {
        border-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 20%, transparent);
    }

    /* ============================================
       Dark Mode - Hover
       ============================================ */
    .dark\:hover\:bg-blue-500:hover:is(.dark *) {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:hover\:bg-blue-600:hover:is(.dark *) {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:hover\:text-blue-400:hover:is(.dark *) {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:hover\:border-blue-500:hover:is(.dark *) {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .dark\:hover\:border-blue-400:hover:is(.dark *) {
        border-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    /* ============================================
       Group Hover States
       ============================================ */
    .group:hover .group-hover\:bg-blue-500 {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .group:hover .group-hover\:bg-blue-600 {
        background-color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .group:hover .group-hover\:text-blue-400 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .group:hover .group-hover\:text-blue-500 {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .group:hover .group-hover\:text-white * {
        color: white;
    }

    .group:hover .dark\:group-hover\:text-blue-400:is(.dark *) {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    .group:hover .dark\:group-hover\:text-blue-500:is(.dark *) {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    /* ============================================
       Gradient Colors
       ============================================ */
    .from-blue-50 {
        --tw-gradient-from: {{ \App\Helpers\Configs::get('second_theme_color') }} var(--tw-gradient-from-position);
    }

    .from-blue-400 {
        --tw-gradient-from: {{ \App\Helpers\Configs::get('second_theme_color') }} var(--tw-gradient-from-position);
    }

    .from-blue-500 {
        --tw-gradient-from: {{ \App\Helpers\Configs::get('theme_color') }} var(--tw-gradient-from-position);
    }

    .from-blue-600 {
        --tw-gradient-from: {{ \App\Helpers\Configs::get('theme_color') }} var(--tw-gradient-from-position);
    }

    .from-blue-700 {
        --tw-gradient-from: {{ \App\Helpers\Configs::get('theme_color') }} var(--tw-gradient-from-position);
    }

    .via-blue-400 {
        --tw-gradient-via: {{ \App\Helpers\Configs::get('second_theme_color') }} var(--tw-gradient-via-position);
    }

    .to-blue-400 {
        --tw-gradient-to: {{ \App\Helpers\Configs::get('second_theme_color') }} var(--tw-gradient-to-position);
    }

    .to-blue-600 {
        --tw-gradient-to: {{ \App\Helpers\Configs::get('theme_color') }} var(--tw-gradient-to-position);
    }

    .to-blue-700 {
        --tw-gradient-to: {{ \App\Helpers\Configs::get('theme_color') }} var(--tw-gradient-to-position);
    }

    /* Indigo gradient (often used as blue alternative) */
    .from-indigo-50 {
        --tw-gradient-from: {{ \App\Helpers\Configs::get('second_theme_color') }} var(--tw-gradient-from-position);
    }

    .from-indigo-400 {
        --tw-gradient-from: {{ \App\Helpers\Configs::get('second_theme_color') }} var(--tw-gradient-from-position);
    }

    .from-indigo-500 {
        --tw-gradient-from: {{ \App\Helpers\Configs::get('theme_color') }} var(--tw-gradient-from-position);
    }

    .to-indigo-50 {
        --tw-gradient-to: {{ \App\Helpers\Configs::get('second_theme_color') }} var(--tw-gradient-to-position);
    }

    .to-indigo-600 {
        --tw-gradient-to: {{ \App\Helpers\Configs::get('theme_color') }} var(--tw-gradient-to-position);
    }

    .ring-blue-100 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color') }};
    }

    .ring-blue-200 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color') }};
    }

    .ring-blue-300 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('second_theme_color') }};
    }

    .ring-blue-400 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('theme_color') }};
    }

    .ring-blue-500 {
        --tw-ring-color: {{ \App\Helpers\Configs::get('theme_color') }};
    }

    .ring-blue-500\/20 {
        --tw-ring-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 20%, transparent);
    }

    .ring-blue-500\/30 {
        --tw-ring-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 30%, transparent);
    }

    .ring-blue-600\/30 {
        --tw-ring-color: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color') }} 30%, transparent);
    }

    .outline-blue-500 {
        outline-color: {{ \App\Helpers\Configs::get('theme_color') }};
    }

    /* ============================================
       Special Cases & Custom Selectors
       ============================================ */
    #userName {
        color: {{ \App\Helpers\Configs::get('theme_color') }} ;
    }

    #notifications_index a {
        color: black;
    }

    #call_link span:hover {
        color: white;
    }

    #call_link .bg-blue-100,
    #call_link .bg-blue-100:is(.dark *) {
        background-color: {{ \App\Helpers\Configs::get('second_theme_color') }} ;
    }

    #call_link *:hover {
        color: white;
    }

    .dark #call_link * {
        color: white;
    }

    .dark #ad_ControlBox * {
        color: white;
    }

    #mobile-navbar .bg-blue-100:is(.dark *) * {
        color: white;
    }

    .dark .text-white {
        color: white;
    }

    #nav-bar .svg {
        color: {{ \App\Helpers\Configs::get('theme_color') }};
    }

    #nav-bar .submit_button:hover {
        color: #ffffff;
    }

    .dark\:bg-gray-800:is(.dark *) {
        background-color: #1E293B;
    }

    /* Keep the Tailwind blue scale and opacity utilities intact when blue is customized. */
    :root {
        --asanyab-blue-50: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color', '#dbeafe') }} 5%, white);
        --asanyab-blue-100: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color', '#bfdbfe') }} 10%, white);
        --asanyab-blue-200: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color', '#93c5fd') }} 20%, white);
        --asanyab-blue-300: color-mix(in srgb, {{ \App\Helpers\Configs::get('second_theme_color', '#60a5fa') }} 30%, white);
        --asanyab-blue-400: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color', '#3b82f6') }} 80%, white);
        --asanyab-blue-500: {{ \App\Helpers\Configs::get('theme_color', '#3b82f6') }};
        --asanyab-blue-600: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color', '#2563eb') }} 90%, black);
        --asanyab-blue-700: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color', '#1d4ed8') }} 80%, black);
        --asanyab-blue-800: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color', '#1e40af') }} 70%, black);
        --asanyab-blue-900: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color', '#1e3a8a') }} 60%, black);
        --asanyab-blue-950: color-mix(in srgb, {{ \App\Helpers\Configs::get('theme_color', '#172554') }} 45%, black);
    }

    .bg-blue-50 {
        background-color: var(--asanyab-blue-50);
    }

    .bg-blue-100 {
        background-color: var(--asanyab-blue-100);
    }

    .bg-blue-200 {
        background-color: var(--asanyab-blue-200);
    }

    .bg-blue-400 {
        background-color: var(--asanyab-blue-400);
    }

    .bg-blue-500 {
        background-color: var(--asanyab-blue-500);
    }

    .bg-blue-600 {
        background-color: var(--asanyab-blue-600);
    }

    .bg-blue-700 {
        background-color: var(--asanyab-blue-700);
    }

    .dark\:bg-blue-950\/30:is(.dark *) {
        background-color: color-mix(in srgb, var(--asanyab-blue-950) 30%, transparent);
    }

    .dark\:bg-blue-950\/20:is(.dark *) {
        background-color: color-mix(in srgb, var(--asanyab-blue-950) 20%, transparent);
    }

    .dark\:bg-blue-950\/40:is(.dark *) {
        background-color: color-mix(in srgb, var(--asanyab-blue-950) 40%, transparent);
    }

    .dark\:bg-blue-950\/50:is(.dark *) {
        background-color: color-mix(in srgb, var(--asanyab-blue-950) 50%, transparent);
    }

    .dark\:bg-blue-950\/60:is(.dark *) {
        background-color: color-mix(in srgb, var(--asanyab-blue-950) 60%, transparent);
    }

</style>
