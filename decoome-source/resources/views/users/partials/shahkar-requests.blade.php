@if(isset($user))
    @livewire('shahkar::user-request-stats', ['userId' => $user->id], key('shahkar-requests-' . $user->id))
@endif

