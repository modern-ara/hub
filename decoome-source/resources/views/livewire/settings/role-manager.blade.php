<div class="bg-white rounded-2xl p-6 dark:bg-slate-900 container mx-auto shadow-md">
    <h2 class=" text-gray-800 dark:text-white mb-6">@lang('settings.role_management')</h2>

    <div class="mb-6">
        <label class="block text-base  text-gray-700 dark:text-gray-300 mb-2">@lang('settings.new_role_name'):</label>
        <div class="flex gap-2">
            <input type="text" wire:model="name" placeholder="@lang('settings.role_name_example')"
                   class="flex-1 px-4 py-2 border rounded-lg dark:bg-gray-800 dark:text-white dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button wire:click="createRole"
                    class="px-4 py-2 bg-blue-500 text-white rounded-lg">
                @lang('ui.add')
            </button>
        </div>
        @error('name') <span class="text-rose-500 text-sm mt-1 block">{{ $message }}</span> @enderror
    </div>

    <div class="bg-rose-500/10 text-rose-500 p-2 rounded-lg text-sm my-2">
        @lang('settings.reserved_system_roles') :
        superuser -
        admin -
        marketer -
        verified -
        user -
        blocked
    </div>

    <div class="mb-6">
        <h3 class=" text-gray-800 dark:text-white mb-4">@lang('settings.roles_list'):</h3>
        <ul class="space-y-3">
            @foreach($roles as $role)
                <li class="flex items-center justify-between bg-gray-100 dark:bg-gray-800 p-4 rounded-lg">
                    <span class=" text-gray-700 dark:text-white">{{ $role->name }}</span>
                    <div class="flex gap-2">
                        <button wire:click="editRole({{ $role->id }})"
                                class="px-3 py-1 bg-blue-500 text-white rounded">
                            @lang('ui.edit')
                        </button>
                        <button wire:click="deleteRole({{ $role->id }})"
                                class="px-3 py-1 bg-rose-500 text-white rounded">
                            @lang('ui.delete')
                        </button>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- @lang('settings.edit_role_permissions') --}}
    @if($selectedRole)
        <div class="mb-6">
            <h4 class=" text-gray-800 dark:text-white mb-4">
                @lang('settings.role_permissions'): <span class="text-blue-600 dark:text-blue-400">{{ $selectedRole->name }}</span>
            </h4>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($permissions as $permission)
                    <label class="flex items-center gap-2 bg-gray-50 dark:bg-gray-800 p-3 rounded-lg">
                        <input type="checkbox" wire:model="selectedPermissions" value="{{ $permission->name }}"
                               class="accent-blue-600">
                        <span
                            class="text-base  text-gray-700 dark:text-white">{{ $permission->name }}</span>
                    </label>
                @endforeach
            </div>

            <div class="mt-4 flex gap-2">
                <button wire:click="updatePermissions"
                        class="px-4 py-2 bg-blue-500 text-white rounded transition">
                    @lang('settings.save_permissions')
                </button>
                <button wire:click="cancelEdit"
                        class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500 transition">@lang('ui.close')
                </button>
            </div>
        </div>
    @endif
</div>