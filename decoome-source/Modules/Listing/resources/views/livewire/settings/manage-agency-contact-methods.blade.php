<div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">@lang('settings.manage_agency_contact_methods')</h2>
        <button wire:click="showAddForm" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            @lang('settings.add_contact_method')
        </button>
    </div>

    <!-- Information Box -->
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">
        <div class="flex items-start">
            <svg class="w-6 h-6 text-blue-500 dark:text-blue-400 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-2">@lang('settings.important_note_for_site_administrators')</h3>
                <div class="text-blue-800 dark:text-blue-200 space-y-2">
                    <p class="font-medium">🔹 @lang('settings.how_system_works')</p>
                    <ul class="list-disc list-inside space-y-1 text-sm">
                        <li>@lang('settings.if_you_define_contact_methods_here')</li>
                        <li>@lang('settings.instead_only_your_defined_methods')</li>
                        <li>@lang('settings.this_system_designed_for_agencies')</li>
                    </ul>

                    <p class="font-medium mt-3">🔹 @lang('settings.practical_examples')</p>
                    <ul class="list-disc list-inside space-y-1 text-sm">
                        <li><strong>@lang('settings.real_estate_broker')</strong></li>
                        <li><strong>@lang('settings.car_dealership')</strong></li>
                        <li><strong>@lang('settings.travel_agency')</strong></li>
                        <li><strong>@lang('settings.service_company')</strong></li>
                    </ul>

                    <p class="font-medium mt-3">🔹 @lang('settings.benefits')</p>
                    <ul class="list-disc list-inside space-y-1 text-sm">
                        <li>@lang('settings.full_control_over_contact_methods')</li>
                        <li>@lang('settings.unified_professional_appearance')</li>
                        <li>@lang('settings.ability_to_define_multiple_contact_methods')</li>
                        <li>@lang('settings.direct_clickable_links')</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 dark:bg-green-900/20 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <!-- Add/Edit Form -->
    @if($showForm)
        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg mb-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-white">
                {{ $editingIndex !== null ? __('settings.edit_contact_method') : __('settings.add_new_contact_method') }}
            </h3>

            <form wire:submit.prevent="{{ $editingIndex !== null ? 'updateMethod' : 'addMethod' }}">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('settings.contact_method_name')</label>
                        <input type="text" wire:model="newMethod.name"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                               placeholder="@lang('settings.contact_method_name')">
                        @error('newMethod.name') <span class="text-rose-500 dark:text-rose-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('settings.contact_method_type')</label>
                        <select wire:model="newMethod.type"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                            <option value="telegram">@lang('settings.telegram')</option>
                            <option value="whatsapp">@lang('settings.whatsapp')</option>
                            <option value="phone">@lang('settings.phone_call')</option>
                            <option value="email">@lang('settings.email')</option>
                            <option value="website">@lang('settings.website')</option>
                        </select>
                        @error('newMethod.type') <span class="text-rose-500 dark:text-rose-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('settings.contact_method_value')</label>
                        <input type="text" wire:model="newMethod.value"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                               placeholder="@lang('settings.contact_method_value')">
                        @error('newMethod.value') <span class="text-rose-500 dark:text-rose-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('settings.contact_method_icon')</label>
                        <input type="text" wire:model="newMethod.icon"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                               placeholder="@lang('settings.contact_method_icon')">
                    </div>
                </div>

                <div class="flex justify-end space-x-2 mt-4">
                    <button type="button" wire:click="cancelEdit"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        @lang('settings.cancel')
                    </button>
                    <button type="submit"
                            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        {{ $editingIndex !== null ? __('settings.edit') : __('settings.add_contact_method') }}
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Contact Methods List -->
    <div class="space-y-4">
        @if(is_array($contactMethods) && count($contactMethods) > 0)
            @foreach($contactMethods as $index => $method)
                <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3">
                                @if($method['icon'])
                                    <div class="text-2xl">{!! $method['icon'] !!}</div>
                                @else
                                    <div class="w-8 h-8 bg-gray-200 dark:bg-gray-600 rounded-full flex items-center justify-center">
                                        @switch($method['type'])
                                            @case('telegram')
                                                <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/>
                                                </svg>
                                                @break
                                            @case('whatsapp')
                                                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                                </svg>
                                                @break
                                            @case('phone')
                                                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                                </svg>
                                                @break
                                            @case('email')
                                                <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                </svg>
                                                @break
                                            @case('website')
                                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9"></path>
                                                </svg>
                                                @break
                                        @endswitch
                                    </div>
                                @endif

                                <div>
                                    <h4 class="font-semibold text-gray-900 dark:text-white">{{ $method['name'] }}</h4>
                                    @if($method['type'] === 'phone' && str_starts_with($method['value'], 'tel:'))
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            <a href="{{ $method['value'] }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 underline">
                                                {{ substr($method['value'], 4) }}
                                            </a>
                                        </p>
                                    @else
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $method['value'] }}</p>
                                    @endif
                                    <span class="inline-block bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 text-xs px-2 py-1 rounded mt-1">
                                        {{ ucfirst($method['type']) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex space-x-2">
                            <button wire:click="editMethod({{ $index }})"
                                    class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                @lang('settings.edit')
                            </button>
                            <button wire:click="deleteMethod({{ $index }})"
                                    wire:confirm="@lang('settings.are_you_sure_delete_contact_method')"
                                    class="bg-rose-500 hover:bg-rose-700 text-white px-3 py-1 rounded text-sm flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                @lang('settings.delete')
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                </svg>
                <p class="text-lg">@lang('settings.no_contact_methods_defined')</p>
                <p class="text-sm">@lang('settings.start_by_adding_new_contact_method')</p>
            </div>
        @endif
    </div>
</div>
