<div class="w-full form-control mb-4 rounded-xl border border-slate-200 p-3 dark:border-slate-700">
    <label class="label"><span class="dark:text-white label-text">@lang('forms.conditional_logic')</span></label>
    <select wire:model.live="conditional_enabled"
            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
        <option value="0">@lang('forms.conditional_logic_disabled')</option>
        <option value="1">@lang('forms.conditional_logic_enabled')</option>
    </select>

    @if($conditional_enabled == '1')
        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
            <div>
                <label class="label"><span class="dark:text-white label-text">@lang('forms.conditional_action')</span></label>
                <select wire:model="conditional_action"
                        class="w-full bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option value="show">@lang('forms.conditional_show')</option>
                    <option value="hide">@lang('forms.conditional_hide')</option>
                </select>
            </div>
            <div>
                <label class="label"><span class="dark:text-white label-text">@lang('forms.conditional_match')</span></label>
                <select wire:model="conditional_match"
                        class="w-full bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option value="all">@lang('forms.conditional_match_all')</option>
                    <option value="any">@lang('forms.conditional_match_any')</option>
                </select>
            </div>
        </div>

        <div class="mt-3 space-y-3">
            @foreach($conditional_rules as $index => $rule)
                @php
                    $selectedConditionField = $rule['field'] ?? '';
                    $selectedOperator = $rule['operator'] ?? 'equals';
                    $conditionFieldMeta = $conditionFieldOptions[$selectedConditionField] ?? ['type' => null, 'options' => []];
                    $conditionFieldType = $conditionFieldMeta['type'] ?? null;
                    $conditionValueOptions = $conditionFieldMeta['options'] ?? [];
                    $usesSelectValue = in_array($conditionFieldType, ['select', 'multipleSelect', 'checkBox', 'feature', 'twoSteps'], true) && !empty($conditionValueOptions);
                    $usesNumberValue = in_array($conditionFieldType, ['number', 'price'], true);
                    $hidesValueInput = in_array($selectedOperator, ['empty', 'not_empty'], true);
                @endphp
                <div wire:key="conditional-rule-{{ $index }}"
                     class="grid grid-cols-1 gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-gray-800/60 md:grid-cols-[1fr_0.8fr_1fr_auto]">
                    <select wire:model.live="conditional_rules.{{ $index }}.field"
                            class="bg-white border-slate-300 select select-bordered dark:bg-gray-900 dark:text-white dark:border-0">
                        <option value="">@lang('forms.conditional_select_field')</option>
                        @foreach($conditionFields ?? [] as $conditionField)
                            <option value="{{ $conditionField->unique_id }}">{{ $conditionField->name }}</option>
                        @endforeach
                    </select>
                    @if(!$selectedConditionField)
                        <div
                            class="flex h-12 items-center rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-500 dark:border-0 dark:bg-gray-900 dark:text-slate-400 md:col-span-2">
                            @lang('forms.conditional_select_field_first')
                        </div>
                    @else
                        <select wire:model.live="conditional_rules.{{ $index }}.operator"
                                class="bg-white border-slate-300 select select-bordered dark:bg-gray-900 dark:text-white dark:border-0">
                            <option value="equals">@lang('forms.conditional_equals')</option>
                            <option value="not_equals">@lang('forms.conditional_not_equals')</option>
                            <option value="contains">@lang('forms.conditional_contains')</option>
                            <option value="empty">@lang('forms.conditional_empty')</option>
                            <option value="not_empty">@lang('forms.conditional_not_empty')</option>
                            <option value="greater">@lang('forms.conditional_greater')</option>
                            <option value="less">@lang('forms.conditional_less')</option>
                        </select>
                        @if($hidesValueInput)
                            <input wire:model="conditional_rules.{{ $index }}.value" type="hidden">
                            <div
                                class="flex h-12 items-center rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-500 dark:border-0 dark:bg-gray-900 dark:text-slate-400">
                                @lang('forms.conditional_value_not_needed')
                            </div>
                        @elseif($usesSelectValue)
                            <select wire:model="conditional_rules.{{ $index }}.value"
                                    class="bg-white border-slate-300 select select-bordered dark:bg-gray-900 dark:text-white dark:border-0">
                                <option value="">@lang('forms.conditional_select_value')</option>
                                @foreach($conditionValueOptions as $option)
                                    <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        @elseif($usesNumberValue)
                            <input wire:model="conditional_rules.{{ $index }}.value"
                                   type="number"
                                   inputmode="decimal"
                                   placeholder="@lang('forms.conditional_value')"
                                   class="w-full bg-white dark:border-0 dark:bg-gray-900 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                        @else
                            <input wire:model="conditional_rules.{{ $index }}.value"
                                   type="text"
                                   placeholder="@lang('forms.conditional_value')"
                                   class="w-full bg-white dark:border-0 dark:bg-gray-900 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                        @endif
                    @endif
                    <button type="button"
                            wire:click="removeConditionRule({{ $index }})"
                            class="h-12 rounded-lg border border-rose-200 bg-rose-50 px-3 text-rose-600 dark:border-rose-800 dark:bg-rose-900/30 dark:text-rose-300">
                        @lang('ui.delete')
                    </button>
                </div>
            @endforeach
        </div>

        <button type="button"
                wire:click="addConditionRule"
                class="mt-3 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-700 dark:border-slate-700 dark:bg-gray-800 dark:text-slate-200">
            @lang('forms.conditional_add_rule')
        </button>
    @endif
</div>
