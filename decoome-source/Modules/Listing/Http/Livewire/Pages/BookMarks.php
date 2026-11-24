<?php

namespace Modules\Listing\Http\Livewire\Pages;

use Artesaos\SEOTools\Facades\SEOMeta;
use Livewire\Component;
use Modules\Listing\App\Models\BookMark;
use Modules\Listing\App\Models\Note;

class BookMarks extends Component
{
    public $bookmarks;

    public $current_select;

    public $no_result = false;

    public function Mount()
    {
        SEOMeta::setTitle(__('messages.bookmarks'));
        $this->show_bookmarks();
        $this->delete_empty_bookmarks();
    }

    public function show_bookmarks()
    {
        $this->current_select = 'bookmarks';
        $this->bookmarks = auth()->user()->userBookmarks();
    }

    /*
    public function show_all()
    {
        $this->bookmarks = auth()->user()->userBookmarks();
    }
    */

    public function delete_empty_bookmarks()
    {
        foreach ($this->bookmarks as $bookmark) {
            if (!$bookmark->ad) {
                $bookmark->delete();
            }
        }
    }

    public function render()
    {
        if (!$this->bookmarks->count()) {
            $this->no_result = true;
            $this->bookmarks = [];
        } else {
            $this->no_result = false;
        }

        return view('listing::livewire.pages.book-marks');
    }

    public function show_notes()
    {
        $this->current_select = 'notes';
        Note::where('user_id', auth()->id())
            ->where('note', '=', '')
            ->delete();
        $this->bookmarks = auth()->user()->userNotes();
        $this->delete_empty_bookmarks();
    }

    public function remove_bookmark($ad)
    {
        if ($this->current_select == 'bookmarks') {
            BookMark::where('ad_id', $ad)
                ->where('user_id', auth()->id())->delete();
            $this->bookmarks = auth()->user()->userBookmarks();
        } else {
            Note::where('ad_id', $ad)
                ->where('user_id', auth()->id())->delete();
            $this->bookmarks = auth()->user()->userNotes();
        }
    }

    public function update()
    {
        if ($this->current_select == 'bookmarks') {
            $this->bookmarks = auth()->user()->userBookmarks();
        } else {
            $this->bookmarks = auth()->user()->userNotes();
        }
    }
}
