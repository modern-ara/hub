<?php

if (!function_exists('dynamic_text')) {
    function dynamic_text($key)
    {
        if (\App\Helpers\Configs::get('Multilingual_module') || app()->getLocale() != 'fa') {
            return __($key);
        } else {
            return str_replace(
                [
                    __('ads.ad'),
                    __('ui.shop'),
                    __('wallet.toman'),
                    __('ui.province'),
                    __('ui.exchange'),
                    __('ads.agreed_price'),
                ],
                [
                    \App\Helpers\Configs::get('textReplace_ad', __('ads.ad')),
                    \App\Helpers\Configs::get('textReplace_shop', __('ui.shop')),
                    \App\Helpers\Configs::get('currency'),
                    \App\Helpers\Configs::get('textReplace_province', __('ui.province')),
                    \App\Helpers\Configs::get('textReplace_exchange', __('ui.exchange')),
                    \App\Helpers\Configs::get('textReplace_agreed_price', __('ads.agreed_price')),
                ],
                __($key)
            );
        }
    }
}
