<?php

namespace Modules\Listing\Http\Livewire\Pages;

use App\Helpers\Configs;
use App\Http\Controllers\Core\QuotaController;
use App\Http\Controllers\Settings\WalletController;
use Artesaos\SEOTools\Facades\SEOMeta;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Modules\Listing\App\Models\Ad;

class MyAds extends Component
{
    private const STATUS_AWAITING = 'awaiting';
    private const STATUS_PAYMENT_LEGACY = 'payment';
    private const STATUS_PAYMENT_PENDING = 'payment_pending';
    private const STATUS_PAYMENT_REVIEW = 'payment_review';
    private const PAYMENT_STATUS_AWAITING_PAYMENT = 'awaiting_payment';
    private const PAYMENT_STATUS_AWAITING_LEGACY = 'awaiting';

    #[Locked]
    public $ads;

    #[Locked]
    public $show_load_more_button = false;

    #[url]
    public $default_tab = 'published';

    #[Locked]
    public $ads_count = 0;

    #[Locked]
    public $per_page = 21;

    #[Locked]
    public $no_result;

    public $draft;

    public function Mount()
    {
        //$this->draft = auth()->user()->drafts()->last();
        $this->ads = [];

        if (!in_array($this->default_tab, ['published', 'awaiting', 'rejected'])) {
            $this->default_tab = 'published';
            if (auth()->user()->ads()->where('status', '=', 'published')->count()) {
                $this->default_tab = 'published';
                $this->show_confirmed();
            }

            SEOMeta::setTitle(__('ads.my_ads'));
            if (auth()->user()->ads()->whereIn('status', $this->awaitingStatuses())->count()) {
                $this->default_tab = 'awaiting';
                $this->show_awaiting();
            }

            if (auth()->user()->ads()->where('status', '=', 'rejected')->count()) {
                $this->default_tab = 'rejected';
                $this->show_rejected();
            }
        } else {
            if ($this->default_tab == 'awaiting') {
                $this->default_tab = 'awaiting';
                $this->show_awaiting();
            } elseif ($this->default_tab == 'published') {
                $this->default_tab = 'published';
                $this->show_confirmed();
            } elseif ($this->default_tab == 'rejected') {
                $this->default_tab = 'rejected';
                $this->show_rejected();
            }
        }


    }

    public function show_confirmed()
    {
        $this->ads_count = auth()->user()->ads()->where('status', '=', 'published')->count();
        $this->ads = auth()->user()->ads()->where('status', '=', 'published')->orderBy('updated_at', 'desc')->take($this->per_page)->get();
        $this->default_tab = 'published';
    }

    private function awaitingStatuses(): array
    {
        return [
            self::STATUS_AWAITING,
            self::STATUS_PAYMENT_PENDING,
            self::STATUS_PAYMENT_REVIEW,
            self::STATUS_PAYMENT_LEGACY,
        ];
    }

    public function show_awaiting()
    {
        $this->ads_count = auth()->user()->ads()->whereIn('status', $this->awaitingStatuses())->count();
        $this->ads = auth()->user()->ads()->whereIn('status', $this->awaitingStatuses())->orderBy('updated_at', 'desc')->take($this->per_page)->get();
        $this->default_tab = 'awaiting';
    }

    public function show_rejected()
    {
        $this->ads_count = auth()->user()->ads()->where('status', '=', 'rejected')->count();
        $this->ads = auth()->user()->ads()->where('status', '=', 'rejected')->orderBy('updated_at', 'desc')->take($this->per_page)->get();
        $this->default_tab = 'rejected';
    }

    public function render()
    {
        if ($this->ads == null || ($this->ads->count() == 0)) {
            $this->no_result = true;
        } else {
            $this->no_result = false;
        }

        if ($this->ads_count > 21) {
            $this->show_load_more_button = true;
        }

        if ($this->per_page >= $this->ads_count) {
            $this->show_load_more_button = false;
        }

        return view('listing::livewire.pages.my-ads');
    }

    public function load_more()
    {
        if ($this->show_load_more_button) {
            $this->per_page += 21;

            if ($this->default_tab == 'rejected') {
                $this->show_rejected();
            }

            if ($this->default_tab == 'awaiting') {
                $this->show_awaiting();
            }

            if ($this->default_tab == 'published') {
                $this->show_confirmed();
            }
        }
    }

    public function canShowReceiptAction(Ad $ad): bool
    {
        $hasNoOnlineGateway = Configs::get('PAYMENT_GATEWAY') == 'local'
            || Configs::get('PAYMENT_GATEWAY') == ''
            || !Configs::get('PAYMENT_GATEWAY');

        $pendingReceipt = $ad->topUpRequests()->where('status', 'pending')->exists();
        $isAwaitingPayment = in_array($ad->payment_status, [self::PAYMENT_STATUS_AWAITING_PAYMENT, self::PAYMENT_STATUS_AWAITING_LEGACY], true)
            || empty($ad->payment_status);

        return $hasNoOnlineGateway
            && Configs::get('allow_to_charge_using_receipt', 0)
            && in_array($ad->status, [self::STATUS_PAYMENT_PENDING, self::STATUS_PAYMENT_LEGACY, self::STATUS_AWAITING], true)
            && $isAwaitingPayment
            && !$pendingReceipt
            && $ad->submit_price > 0
            && !QuotaController::hasAdQuota(auth()->id(), $ad->main_category_id)
            && !WalletController::CanPay($ad->submit_price);
    }

    public function shouldShowRenewAction(Ad $ad): bool
    {
        if (!Configs::get('remove_expired_ads', 0)) {
            return false;
        }

        return $ad->status === 'published'
            && $ad->expired_at
            && $ad->expired_at->lte(now()->addDays(10));
    }

    public function getExpiryLabel(Ad $ad): ?string
    {
        if (!Configs::get('remove_expired_ads', 0)) {
            return null;
        }

        if (!$ad->expired_at) {
            return null;
        }

        if ($ad->expired_at->isPast()) {
            return __('ads.ad_expired');
        }

        return __('ads.expires_at_label', [
            'date' => verta($ad->expired_at)->format('Y/m/d H:i'),
        ]);
    }

}
