@props(['wireModel', 'label', 'placeholder' => '', 'required' => false, 'dateRestriction' => 'none'])

<div x-data="{
    showPicker: false,
    displayValue: '',
    currentYear: 1403,
    currentMonth: 1,
    selectedYear: null,
    selectedMonth: null,
    selectedDay: null,
    selectedHour: 0,
    selectedMinute: 0,
    calendarDays: [],
    weekDays: ['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'],
    monthNames: ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'],
    dateRestriction: '{{ $dateRestriction }}',
    todayJalali: null,

    get monthName() {
        return this.monthNames[this.currentMonth - 1];
    },

    init() {
        const now = new Date();
        const today = this.gregorianToJalali(now.getFullYear(), now.getMonth() + 1, now.getDate());
        this.currentYear = today[0];
        this.currentMonth = today[1];
        this.todayJalali = { year: today[0], month: today[1], day: today[2] };
        this.selectedHour = now.getHours();
        this.selectedMinute = now.getMinutes();
        this.generateCalendar();
    },

    togglePicker() {
        this.showPicker = !this.showPicker;
        if (this.showPicker) {
            this.generateCalendar();
        }
    },

    previousMonth() {
        if (this.currentMonth === 1) {
            this.currentMonth = 12;
            this.currentYear--;
        } else {
            this.currentMonth--;
        }
        this.generateCalendar();
    },

    nextMonth() {
        if (this.currentMonth === 12) {
            this.currentMonth = 1;
            this.currentYear++;
        } else {
            this.currentMonth++;
        }
        this.generateCalendar();
    },

    isDateDisabled(year, month, day) {
        if (this.dateRestriction === 'none' || !this.todayJalali) return false;

        const comparisonResult = this.compareJalaliDates(
            { year, month, day },
            this.todayJalali
        );

        if (this.dateRestriction === 'future') {
            return comparisonResult < 0;
        }

        if (this.dateRestriction === 'past') {
            return comparisonResult > 0;
        }

        return false;
    },

    compareJalaliDates(dateA, dateB) {
        if (dateA.year !== dateB.year) {
            return dateA.year > dateB.year ? 1 : -1;
        }

        if (dateA.month !== dateB.month) {
            return dateA.month > dateB.month ? 1 : -1;
        }

        if (dateA.day !== dateB.day) {
            return dateA.day > dateB.day ? 1 : -1;
        }

        return 0;
    },

    selectDate(day) {
        if (!day.isCurrentMonth || day.isDisabled) return;
        this.selectedYear = this.currentYear;
        this.selectedMonth = this.currentMonth;
        this.selectedDay = day.day;
        this.generateCalendar();
    },

    setToday() {
        this.selectedYear = this.todayJalali.year;
        this.selectedMonth = this.todayJalali.month;
        this.selectedDay = this.todayJalali.day;
        this.currentYear = this.todayJalali.year;
        this.currentMonth = this.todayJalali.month;
        const now = new Date();
        this.selectedHour = now.getHours();
        this.selectedMinute = now.getMinutes();
        this.generateCalendar();
    },

    clearDate() {
        this.selectedYear = null;
        this.selectedMonth = null;
        this.selectedDay = null;
        this.displayValue = '';
        @this.set('{{ $wireModel }}', '');
        this.generateCalendar();
    },

    confirmAndClose() {
        if (this.selectedYear && this.selectedMonth && this.selectedDay) {
            const year = this.selectedYear.toString();
            const month = this.selectedMonth.toString().padStart(2, '0');
            const day = this.selectedDay.toString().padStart(2, '0');
            const hour = this.selectedHour.toString().padStart(2, '0');
            const minute = this.selectedMinute.toString().padStart(2, '0');
            this.displayValue = year + '/' + month + '/' + day + ' ' + hour + ':' + minute;
            @this.set('{{ $wireModel }}', this.displayValue);
        }
        this.showPicker = false;
    },

    generateCalendar() {
        this.calendarDays = [];
        const daysInMonth = this.getDaysInJalaliMonth(this.currentYear, this.currentMonth);
        const firstDayOfMonth = this.getFirstDayOfJalaliMonth(this.currentYear, this.currentMonth);

        const prevMonthDays = this.currentMonth === 1
            ? this.getDaysInJalaliMonth(this.currentYear - 1, 12)
            : this.getDaysInJalaliMonth(this.currentYear, this.currentMonth - 1);

        for (let i = firstDayOfMonth - 1; i >= 0; i--) {
            this.calendarDays.push({
                day: prevMonthDays - i,
                isCurrentMonth: false,
                isSelected: false,
                isToday: false,
                isDisabled: false
            });
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const isToday = day === this.todayJalali.day &&
                           this.currentMonth === this.todayJalali.month &&
                           this.currentYear === this.todayJalali.year;
            const isSelected = this.selectedDay === day &&
                              this.selectedMonth === this.currentMonth &&
                              this.selectedYear === this.currentYear;
            const isDisabled = this.isDateDisabled(this.currentYear, this.currentMonth, day);

            this.calendarDays.push({
                day: day,
                isCurrentMonth: true,
                isSelected: isSelected,
                isToday: isToday,
                isDisabled: isDisabled
            });
        }

        const remainingDays = 42 - this.calendarDays.length;
        for (let day = 1; day <= remainingDays; day++) {
            this.calendarDays.push({
                day: day,
                isCurrentMonth: false,
                isSelected: false,
                isToday: false,
                isDisabled: false
            });
        }
    },

    getDaysInJalaliMonth(year, month) {
        if (month <= 6) return 31;
        if (month <= 11) return 30;
        return this.isJalaliLeapYear(year) ? 30 : 29;
    },

    isJalaliLeapYear(year) {
        const breaks = [1, 5, 9, 13, 17, 22, 26, 30];
        let jp = breaks[0];
        for (let i = 1; i < breaks.length; i++) {
            const jm = breaks[i];
            if (year < jm) break;
            jp = jm;
        }
        let n = year - jp;
        if ((33 - n) < 6) n = n - 33 + 33;
        let leap = ((n + 1) % 33);
        return leap === 1 || leap === 5 || leap === 9 || leap === 13 ||
               leap === 17 || leap === 22 || leap === 26 || leap === 30;
    },

    getFirstDayOfJalaliMonth(year, month) {
        const gregorian = this.jalaliToGregorian(year, month, 1);
        const date = new Date(gregorian[0], gregorian[1] - 1, gregorian[2]);
        let dayOfWeek = date.getDay();
        return (dayOfWeek + 1) % 7;
    },

    gregorianToJalali(gy, gm, gd) {
        const g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        let jy = (gy <= 1600) ? 0 : 979;
        gy -= (gy <= 1600) ? 621 : 1600;
        let gy2 = (gm > 2) ? (gy + 1) : gy;
        let days = (365 * gy) + Math.floor((gy2 + 3) / 4) - Math.floor((gy2 + 99) / 100) +
                  Math.floor((gy2 + 399) / 400) - 80 + gd + g_d_m[gm - 1];
        jy += 33 * Math.floor(days / 12053);
        days %= 12053;
        jy += 4 * Math.floor(days / 1461);
        days %= 1461;
        if (days > 365) {
            jy += Math.floor((days - 1) / 365);
            days = (days - 1) % 365;
        }
        let jm = (days < 186) ? 1 + Math.floor(days / 31) : 7 + Math.floor((days - 186) / 30);
        let jd = 1 + ((days < 186) ? (days % 31) : ((days - 186) % 30));
        return [jy, jm, jd];
    },

    jalaliToGregorian(jy, jm, jd) {
        let gy = (jy <= 979) ? 621 : 1600;
        jy -= (jy <= 979) ? 0 : 979;
        let days = (365 * jy) + (Math.floor(jy / 33) * 8) + Math.floor(((jy % 33) + 3) / 4) +
                  78 + jd + ((jm < 7) ? (jm - 1) * 31 : ((jm - 7) * 30) + 186);
        gy += 400 * Math.floor(days / 146097);
        days %= 146097;
        if (days > 36524) {
            days--;
            gy += 100 * Math.floor(days / 36524);
            days %= 36524;
            if (days >= 365) days++;
        }
        gy += 4 * Math.floor(days / 1461);
        days %= 1461;
        if (days > 365) {
            gy += Math.floor((days - 1) / 365);
            days = (days - 1) % 365;
        }
        const sal_a = [0, 31, ((gy % 4 === 0 && gy % 100 !== 0) || (gy % 400 === 0)) ? 29 : 28,
                      31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        let gm;
        for (gm = 0; gm < 13; gm++) {
            let v = sal_a[gm];
            if (days < v) break;
            days -= v;
        }
        let gd = days + 1;
        return [gy, gm, gd];
    }
}" x-init="init()">
    <!-- Input Field -->
    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
        @if($required)
            <span class="text-rose-500">*</span>
        @endif
        {{ $label }}
    </label>

    <div class="relative">
        <input
            type="text"
            x-model="displayValue"
            @click="togglePicker()"
            readonly
            placeholder="{{ $placeholder }}"
            class="w-full px-3 py-2 border border-gray-300 rounded-md cursor-pointer dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-slate-800 dark:text-white">

        <button
            type="button"
            @click="togglePicker()"
            class="absolute text-gray-400 -translate-y-1/2 left-3 top-1/2 hover:text-gray-600 dark:hover:text-gray-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </button>
    </div>

    <!-- Modal Overlay & Date Picker -->
    <div
        x-show="showPicker"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="showPicker = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
        style="display: none;">

        <!-- Date Picker Modal -->
        <div
            @click.stop
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="w-full max-w-md mx-4 bg-white border border-gray-200 shadow-2xl rounded-xl dark:bg-slate-800 dark:border-gray-700">

            <!-- Modal Header -->
            <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    انتخاب تاریخ و ساعت
                </h3>
                <button
                    type="button"
                    @click="showPicker = false"
                    class="text-gray-400 transition-colors hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Calendar Header -->
            <div class="flex items-center justify-between p-3 border-b border-gray-200 dark:border-gray-700">
                <!-- دکمه ماه بعد (در سمت چپ برای RTL) -->
                <button
                    type="button"
                    @click="nextMonth()"
                    class="p-1 rounded hover:bg-gray-100 dark:hover:bg-slate-700">
                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                <div class="text-sm font-semibold text-gray-800 dark:text-white">
                    <span x-text="monthName"></span>
                    <span x-text="' ' + currentYear"></span>
                </div>

                <!-- دکمه ماه قبل (در سمت راست برای RTL) -->
                <button
                    type="button"
                    @click="previousMonth()"
                    class="p-1 rounded hover:bg-gray-100 dark:hover:bg-slate-700">
                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
            </div>

            <!-- Calendar Grid -->
            <div class="p-3">
                <!-- Week Days -->
                <div class="grid grid-cols-7 gap-1 mb-2">
                    <template x-for="day in weekDays" :key="day">
                        <div class="text-xs font-medium text-center text-gray-600 dark:text-gray-400" x-text="day"></div>
                    </template>
                </div>

                <!-- Days -->
                <div class="grid grid-cols-7 gap-1">
                    <template x-for="(day, index) in calendarDays" :key="index">
                        <button
                            type="button"
                            @click="selectDate(day)"
                            :disabled="!day.isCurrentMonth || day.isDisabled"
                            :class="{
                                'bg-blue-600 text-white hover:bg-blue-700': day.isSelected && !day.isDisabled,
                                'hover:bg-gray-100 dark:hover:bg-slate-700': !day.isSelected && day.isCurrentMonth && !day.isDisabled,
                                'text-gray-300 dark:text-gray-600 cursor-not-allowed': !day.isCurrentMonth || day.isDisabled,
                                'text-gray-800 dark:text-white': day.isCurrentMonth && !day.isSelected && !day.isDisabled,
                                'ring-2 ring-blue-400': day.isToday && !day.isDisabled,
                                'opacity-40 line-through': day.isDisabled
                            }"
                            class="p-2 text-sm transition-colors rounded"
                            x-text="day.day">
                        </button>
                    </template>
                </div>
            </div>

            <!-- Time Picker -->
            <div class="flex gap-2 p-3 border-t border-gray-200 dark:border-gray-700">
                <div class="flex-1">
                    <label class="block mb-1 text-xs text-gray-600 dark:text-gray-400">ساعت</label>
                    <input
                        type="number"
                        x-model.number="selectedHour"
                        min="0"
                        max="23"
                        class="w-full px-2 py-1 text-sm border border-gray-300 rounded dark:border-gray-600 dark:bg-slate-700 dark:text-white">
                </div>
                <div class="flex-1">
                    <label class="block mb-1 text-xs text-gray-600 dark:text-gray-400">دقیقه</label>
                    <input
                        type="number"
                        x-model.number="selectedMinute"
                        @input="selectedMinute = Math.min(60, Math.max(0, Number($event.target.value) || 0))"
                        min="0"
                        max="60"
                        class="w-full px-2 py-1 text-sm border border-gray-300 rounded dark:border-gray-600 dark:bg-slate-700 dark:text-white">
                </div>
            </div>

            <!-- Footer -->
            <div class="flex gap-2 p-3 border-t border-gray-200 dark:border-gray-700">
                <button
                    type="button"
                    @click="setToday()"
                    class="flex-1 px-3 py-2 text-sm font-medium text-blue-600 transition-colors rounded bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 dark:text-blue-400 dark:hover:bg-blue-900/30">
                    امروز
                </button>
                <button
                    type="button"
                    @click="clearDate()"
                    class="flex-1 px-3 py-2 text-sm font-medium text-gray-600 transition-colors bg-gray-100 rounded hover:bg-gray-200 dark:bg-slate-700 dark:text-gray-300 dark:hover:bg-slate-600">
                    پاک کردن
                </button>
                <button
                    type="button"
                    @click="confirmAndClose()"
                    class="flex-1 px-3 py-2 text-sm font-medium text-white transition-colors bg-green-600 rounded hover:bg-green-700 dark:bg-green-500 dark:hover:bg-green-600">
                    تایید
                </button>
            </div>
        </div>
    </div>
</div>
