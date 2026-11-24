<div>
    <div>
        <div x-data="{
    open: false,
    searchOpen: false,
    selectedProvince: null,
    selectedCity: null,
    selectedNeighborhood: null,
    mapInitialized: false,
    listenerSetup: false,
    gpsLoading: false,
    getCurrentLocation() {
        if (!('geolocation' in navigator)) {
            alert('مرورگر شما از GPS پشتیبانی نمی‌کند');
            return;
        }

        this.gpsLoading = true;

        // Use watchPosition for highest accuracy, then stop after getting accurate position
        let watchId = null;
        let bestPosition = null;
        let accuracyThreshold = 10; // meters - accept position if accuracy is better than 10m
        let watchTimeout = null;

        // Start watching position for most accurate reading
        watchId = navigator.geolocation.watchPosition(
            (position) => {
                const accuracy = position.coords.accuracy; // accuracy in meters

                // If this is the first position or more accurate than previous, save it
                if (!bestPosition || accuracy < bestPosition.coords.accuracy) {
                    bestPosition = position;
                }

                // If accuracy is good enough, use it immediately
                if (accuracy <= accuracyThreshold) {
                    // Stop watching
                    if (watchId !== null) {
                        navigator.geolocation.clearWatch(watchId);
                        watchId = null;
                    }
                    if (watchTimeout) {
                        clearTimeout(watchTimeout);
                        watchTimeout = null;
                    }

                    // Use the accurate position
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;
                    const coords = [latitude, longitude];

                    // Update input field
                    const latitudeInput = document.getElementById('latitude');
                    if (latitudeInput) {
                        latitudeInput.value = latitude + ',' + longitude;
                        latitudeInput.dispatchEvent(new Event('input'));
                    }

                    // Update map after the input so the marker is rendered too.
                    if (typeof window.select_map === 'function') {
                        window.select_map(coords);
                    }

                    // Trigger Livewire update
                    if (typeof Livewire !== 'undefined' && typeof $wire !== 'undefined') {
                        $wire.set('latitude', latitude + ',' + longitude);
                    }

                    this.gpsLoading = false;
                }
            },
            (error) => {
                // Stop watching on error
                if (watchId !== null) {
                    navigator.geolocation.clearWatch(watchId);
                    watchId = null;
                }
                if (watchTimeout) {
                    clearTimeout(watchTimeout);
                    watchTimeout = null;
                }

                // If we have a best position, use it even if there was an error
                if (bestPosition) {
                    const latitude = bestPosition.coords.latitude;
                    const longitude = bestPosition.coords.longitude;
                    const coords = [latitude, longitude];

                    // Update input field
                    const latitudeInput = document.getElementById('latitude');
                    if (latitudeInput) {
                        latitudeInput.value = latitude + ',' + longitude;
                        latitudeInput.dispatchEvent(new Event('input'));
                    }

                    // Update map after the input so the marker is rendered too.
                    if (typeof window.select_map === 'function') {
                        window.select_map(coords);
                    }

                    // Trigger Livewire update
                    if (typeof Livewire !== 'undefined' && typeof $wire !== 'undefined') {
                        $wire.set('latitude', latitude + ',' + longitude);
                    }

                    this.gpsLoading = false;
                    return;
                }

                // No position available, show error
                let errorMessage = 'خطا در دریافت موقعیت GPS';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage = 'دسترسی به GPS رد شد. لطفاً مجوز دسترسی را در تنظیمات مرورگر فعال کنید.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage = 'اطلاعات موقعیت در دسترس نیست.';
                        break;
                    case error.TIMEOUT:
                        errorMessage = 'زمان دریافت موقعیت به پایان رسید.';
                        break;
                }
                alert(errorMessage);
                this.gpsLoading = false;
            },
            {
                enableHighAccuracy: true, // Use GPS if available for highest accuracy
                maximumAge: 0, // Don't use cached position, always get fresh
                timeout: 20000 // 20 seconds timeout for maximum accuracy
            }
        );

        // Fallback: After 15 seconds, use the best position we got (even if not perfect)
        watchTimeout = setTimeout(() => {
            if (watchId !== null) {
                navigator.geolocation.clearWatch(watchId);
                watchId = null;
            }

            if (bestPosition) {
                const latitude = bestPosition.coords.latitude;
                const longitude = bestPosition.coords.longitude;
                const coords = [latitude, longitude];

                // Update input field
                const latitudeInput = document.getElementById('latitude');
                if (latitudeInput) {
                    latitudeInput.value = latitude + ',' + longitude;
                    latitudeInput.dispatchEvent(new Event('input'));
                }

                // Update map after the input so the marker is rendered too.
                if (typeof window.select_map === 'function') {
                    window.select_map(coords);
                }

                // Trigger Livewire update
                if (typeof Livewire !== 'undefined' && typeof $wire !== 'undefined') {
                    $wire.set('latitude', latitude + ',' + longitude);
                }

                this.gpsLoading = false;
            } else {
                // No position received at all
                alert('نتوانستیم موقعیت دقیق شما را دریافت کنیم. لطفاً دوباره تلاش کنید.');
                this.gpsLoading = false;
            }
        }, 15000); // 15 seconds fallback timeout
    },
    initMap() {
        // Wait for Leaflet to be available
        if (typeof L === 'undefined') {
            setTimeout(() => this.initMap(), 100);
            return;
        }

        // Wait for map container to be available
        const mapContainer = document.getElementById('map');
        if (!mapContainer) {
            setTimeout(() => this.initMap(), 100);
            return;
        }

        // Remove existing map if it exists
        if (map) {
            try {
                map.remove();
            } catch (e) {
                console.log('Map removal error:', e);
            }
            map = null;
        }

        // Clear map container
        mapContainer.innerHTML = '';

        // Initialize map
        getUserLocation().then(() => {
            this.mapInitialized = true;
        });
    },
    setupMapLocationListener() {
        // Remove any existing listeners first to prevent duplicates
        if (typeof Livewire !== 'undefined') {
            Livewire.off('update_map_location');
        }

        // Setup listener for map location updates
        if (typeof Livewire !== 'undefined' && typeof window.select_map === 'function') {
            // Use both global Livewire listener and component-specific listener
            const handleMapUpdate = function(data) {
                const location = data[0]?.location || data.location;
                const zoom = data[0]?.zoom || data.zoom || 13;
                if (location) {
                    const coords = location.split(',').map(coord => parseFloat(coord.trim()));
                    if (coords.length === 2 && !isNaN(coords[0]) && !isNaN(coords[1])) {
                        window.select_map(coords, zoom);
                    }
                }
            };

            // Global listener
            Livewire.on('update_map_location', handleMapUpdate);

            this.listenerSetup = true;
            return true;
        } else {
            // Retry if Livewire or select_map is not ready
            setTimeout(() => this.setupMapLocationListener(), 100);
            return false;
        }
    }
}"
             x-init="
    const mapFeatureEnabled = {{ \App\Helpers\Configs::get('map_feature', 1) ? 'true' : 'false' }};

    if (mapFeatureEnabled) {
        $nextTick(() => {
            initMap();
            setupMapLocationListener();
        });
    }

    // Handle wire:navigate
    const handleNavigate = () => {
        if (mapFeatureEnabled) {
            mapInitialized = false;
            listenerSetup = false;
            // Remove existing listener before re-initializing
            if (typeof Livewire !== 'undefined') {
                Livewire.off('update_map_location');
            }
            // Wait a bit longer to ensure DOM is ready
            setTimeout(() => {
                initMap();
                // Setup listener after map is initialized
                setTimeout(() => {
                    setupMapLocationListener();
                }, 300);
            }, 200);
        }
    };

    // Listen for wire:navigate
    document.addEventListener('livewire:navigated', handleNavigate);

    // Setup listener on Livewire init
    if (mapFeatureEnabled) {
        document.addEventListener('livewire:init', () => {
            setupMapLocationListener();
        });
    }

    // Also setup listener when component is updated (for wire:navigate)
    if (mapFeatureEnabled) {
        $watch('$wire.City', (newValue, oldValue) => {
            if (newValue && newValue !== oldValue) {
                // City changed, ensure listener is set up
                setTimeout(() => {
                    setupMapLocationListener();
                }, 100);
            }
        });
    }

    // Setup listener on component load (for wire:navigate)
    if (mapFeatureEnabled) {
        $nextTick(() => {
            // Additional check after component loads
            setTimeout(() => {
                if (!listenerSetup) {
                    setupMapLocationListener();
                }
            }, 500);
        });
    }

    // Cleanup on component destroy
    $el.addEventListener('livewire:destroy', () => {
        document.removeEventListener('livewire:navigated', handleNavigate);
    });
"
             wire:init="init" class="container mx-auto">
            <!-- Map Location Listener Monitor -->
            <div x-data="{
        listenerActive: false,
        checkInterval: null,
        checkListener() {
            // Check if listener is working by testing if Livewire is available
            if (typeof Livewire === 'undefined' || typeof window.select_map !== 'function') {
                this.listenerActive = false;
                return false;
            }

            // Try to setup listener if not active
            if (!this.listenerActive) {
                this.setupListener();
            }

            return this.listenerActive;
        },
        setupListener() {
            // Check prerequisites
            if (typeof Livewire === 'undefined' || typeof window.select_map !== 'function') {
                this.listenerActive = false;
                return false;
            }

            // Remove any existing listeners first to prevent duplicates
            try {
                Livewire.off('update_map_location');
            } catch (e) {
                // Silent fail
            }

            // Setup new listener
            try {
                const handleMapUpdate = (data) => {
                    try {
                        const location = data[0]?.location || data.location;
                        const zoom = data[0]?.zoom || data.zoom || 13;
                        if (location) {
                            const coords = location.split(',').map(coord => parseFloat(coord.trim()));
                            if (coords.length === 2 && !isNaN(coords[0]) && !isNaN(coords[1])) {
                                window.select_map(coords, zoom);
                            }
                        }
                    } catch (e) {
                        // Silent fail
                    }
                };

                Livewire.on('update_map_location', handleMapUpdate);
                this.listenerActive = true;
                return true;
            } catch (e) {
                this.listenerActive = false;
                return false;
            }
        },
        startMonitoring() {
            // Check immediately
            this.checkListener();

            // Check every 500ms
            this.checkInterval = setInterval(() => {
                this.checkListener();
            }, 500);
        },
        stopMonitoring() {
            if (this.checkInterval) {
                clearInterval(this.checkInterval);
                this.checkInterval = null;
            }
        }
    }"
                 x-init="
        const mapFeatureEnabled = {{ \App\Helpers\Configs::get('map_feature', 1) ? 'true' : 'false' }};

        if (mapFeatureEnabled) {
            // Setup listener immediately
            $nextTick(() => {
                setTimeout(() => {
                    setupListener();
                    startMonitoring();
                }, 100);
            });

            // Watch for City changes
            $watch('$wire.City', (newValue, oldValue) => {
                if (newValue && newValue !== oldValue) {
                    // City changed, reset and setup listener
                    listenerActive = false;
                    setTimeout(() => {
                        setupListener();
                    }, 100);
                }
            });

            // Handle wire:navigate
            const handleNavigate = () => {
                listenerActive = false;
                // Wait for component to be ready
                setTimeout(() => {
                    setupListener();
                    startMonitoring();
                }, 500);
            };

            document.addEventListener('livewire:navigated', handleNavigate);

            // Also listen for Livewire init
            document.addEventListener('livewire:init', () => {
                setTimeout(() => {
                    setupListener();
                }, 100);
            });
        }

        // Cleanup
        $el.addEventListener('livewire:destroy', () => {
            stopMonitoring();
            document.removeEventListener('livewire:navigated', handleNavigate);
        });
    "
                 style="display: none;"></div>

            @if(\App\Helpers\Configs::get('map_feature', 1))
                @if(\App\Helpers\Configs::get('map_provider' , 'OpenStreetMap') == 'OpenStreetMap')
                    <script src="/assets/js/leaflet.js"></script>
                    <script src="/assets/js/z.leaflet-gesture-handling.min.js"></script>
                @elseif(\App\Helpers\Configs::get('map_provider' , 'OpenStreetMap') == 'Neshan')
                    <link rel="stylesheet"
                          href="https://static.neshan.org/sdk/leaflet/v1.9.4/neshan-sdk/v1.0.8/index.css"/>
                    <script src="https://static.neshan.org/sdk/leaflet/v1.9.4/neshan-sdk/v1.0.8/index.js"></script>
                @endif
            @endif
            <style>
                html, body {
                    height: 100%;
                    margin: 0;
                }

                .leaflet-container {
                    height: 300px;
                    width: 100%;
                    max-width: 100%;
                    max-height: 100%;
                    z-index: 1 !important;
                    position: relative !important;
                }

                .leaflet-container:after {
                    z-index: 461 !important;
                    pointer-events: none !important;
                    font-family: iransans, iranyekan, IRANYekanX, IRANSansX, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji", serif !important;
                    transition: opacity 0.5s ease-out, visibility 0.5s ease-out !important;
                    opacity: 0 !important;
                    visibility: hidden !important;
                }

                .leaflet-gesture-handling-scroll-warning:after,
                .leaflet-gesture-handling-touch-warning:after {
                    z-index: 461 !important;
                    display: flex !important;
                    opacity: 1 !important;
                    visibility: visible !important;
                    pointer-events: none !important;
                    animation: leaflet-gestures-fadein .8s forwards !important;
                    -webkit-animation: leaflet-gestures-fadein .8s forwards !important;
                    font-family: iransans, iranyekan, IRANYekanX, IRANSansX, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji", serif !important;
                    transition: opacity 0.5s ease-out, visibility 0.5s ease-out !important;
                }

                @keyframes leaflet-gestures-fadein {
                    0% {
                        opacity: 0;
                    }
                    100% {
                        opacity: 1;
                    }
                }

                @-webkit-keyframes leaflet-gestures-fadein {
                    0% {
                        opacity: 0;
                    }
                    100% {
                        opacity: 1;
                    }
                }

                @media (min-width: 640px) {
                    .leaflet-container {
                        height: 400px;
                    }
                }

                .leaflet-popup-content {
                    font-family: iranyekan, serif;
                }

                .leaflet-control-attribution {
                    display: none
                }

                .leaflet-control-zoom {
                    border: none !important;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15) !important;
                    border-radius: 8px !important;
                    overflow: hidden;
                    z-index: 10 !important;
                }

                .leaflet-control-zoom a {
                    background-color: white !important;
                    color: #334155 !important;
                    border: none !important;
                    width: 32px !important;
                    height: 32px !important;
                    line-height: 32px !important;
                    font-size: 18px !important;
                    font-weight: 600 !important;
                    transition: all 0.2s ease !important;
                }

                .leaflet-control-zoom a:hover {
                    background-color: #f1f5f9 !important;
                    color: #0ea5e9 !important;
                }

                .leaflet-control-zoom-in {
                    border-bottom: 1px solid #e2e8f0 !important;
                }

                .dark .leaflet-control-zoom a {
                    background-color: #1e293b !important;
                    color: #cbd5e1 !important;
                }

                .dark .leaflet-control-zoom a:hover {
                    background-color: #334155 !important;
                    color: #60a5fa !important;
                }

                .dark .leaflet-control-zoom-in {
                    border-bottom-color: #334155 !important;
                }

                html[dir="rtl"] .next-step-arrow,
                [dir="rtl"] .next-step-arrow {
                    transform: scaleX(-1);
                    order: 2;
                }

                html[dir="rtl"] .next-step-button span,
                [dir="rtl"] .next-step-button span {
                    order: 1;
                }

                .leaflet-popup,
                .leaflet-popup-content-wrapper,
                .leaflet-popup-tip {
                    z-index: 40 !important;
                }

                .leaflet-map-pane {
                    z-index: 1 !important;
                }

                .leaflet-tile-pane {
                    z-index: 2 !important;
                }

                .leaflet-overlay-pane {
                    z-index: 3 !important;
                }

                .leaflet-shadow-pane {
                    z-index: 4 !important;
                }

                .leaflet-marker-pane {
                    z-index: 5 !important;
                }

                .leaflet-tooltip-pane {
                    z-index: 6 !important;
                }

                .leaflet-popup-pane {
                    z-index: 40 !important;
                }

                /* Custom Marker Styles */
                .custom-marker-icon {
                    background: transparent !important;
                    border: none !important;
                }

                .custom-marker-wrapper {
                    position: relative;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }

                .custom-marker-pin {
                    position: relative;
                    width: 40px;
                    height: 40px;
                    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
                    border-radius: 50% 50% 50% 0;
                    transform: rotate(-45deg);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4), 0 2px 4px rgba(0, 0, 0, 0.2);
                    border: 3px solid white;
                    z-index: 2;
                    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                    animation: markerBounce 0.6s ease-out;
                }

                .custom-marker-pin svg {
                    transform: rotate(45deg);
                    color: white;
                    filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.3));
                }

                .custom-marker-shadow {
                    position: absolute;
                    bottom: -8px;
                    left: 50%;
                    transform: translateX(-50%);
                    width: 20px;
                    height: 8px;
                    background: rgba(0, 0, 0, 0.3);
                    border-radius: 50%;
                    filter: blur(4px);
                    z-index: 1;
                }

                @keyframes markerBounce {
                    0% {
                        transform: rotate(-45deg) scale(0);
                        opacity: 0;
                    }
                    50% {
                        transform: rotate(-45deg) scale(1.2);
                    }
                    100% {
                        transform: rotate(-45deg) scale(1);
                        opacity: 1;
                    }
                }

                /* Dark mode marker */
                .dark .custom-marker-pin,
                html.dark .custom-marker-pin {
                    background: linear-gradient(135deg, #475569 0%, #334155 100%);
                    border-color: #1e293b;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5), 0 2px 4px rgba(0, 0, 0, 0.3);
                }

                /* Hover effect on marker */
                .leaflet-marker-icon:hover .custom-marker-pin {
                    transform: rotate(-45deg) scale(1.1);
                    box-shadow: 0 6px 16px rgba(37, 99, 235, 0.5), 0 4px 8px rgba(0, 0, 0, 0.25);
                }

                .dark .leaflet-marker-icon:hover .custom-marker-pin,
                html.dark .leaflet-marker-icon:hover .custom-marker-pin {
                    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.6), 0 4px 8px rgba(0, 0, 0, 0.4);
                }
            </style>

            @if(\App\Helpers\Configs::get('City_feature', 1))
                <!-- Location Selection Card -->
                <div
                    class="p-4 mb-4 bg-white border shadow-lg dark:bg-slate-900 rounded-xl sm:rounded-2xl border-slate-200 dark:border-slate-700 sm:p-6 sm:mb-6">
                    <div
                        class="flex items-center gap-2 pb-3 mb-4 border-b sm:gap-3 sm:mb-6 sm:pb-4 border-slate-200 dark:border-slate-700">
                        <div class="p-1.5 sm:p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                            <svg class="text-blue-600 size-5 sm:size-6 dark:text-blue-400" fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold sm:text-lg text-slate-800 dark:text-slate-200">انتخاب
                            موقعیت</h3>
                    </div>

                    <!-- Search Box -->
                    <div class="relative mb-4 sm:mb-6">
                        <div class="relative">
                            <input
                                type="text"
                                wire:model.live.debounce.300ms="searchQuery"
                                wire:keydown.escape="$set('showSearchResults', false)"
                                @click.away="$wire.set('showSearchResults', false)"
                                @focus="$wire.set('showSearchResults', true)"
                                placeholder="جستجوی استان، شهر یا محله..."
                                class="w-full px-3 sm:px-4 pe-10 sm:pe-12 py-2.5 sm:py-3 bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-600 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-600 focus:border-transparent transition-all duration-200 text-sm text-slate-700 dark:text-slate-200 placeholder-slate-400 dark:placeholder-slate-500"
                                style="padding-right: 2.5rem;"
                            >
                            <svg
                                class="absolute right-2.5 sm:right-3 top-1/2 -translate-y-1/2 size-4 sm:size-5 text-slate-400 pointer-events-none"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>

                        <!-- Search Results Dropdown -->
                        @if($showSearchResults && count($searchResults) > 0)
                            <div
                                class="absolute top-full mt-2 w-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg sm:rounded-xl shadow-xl z-[9999] max-h-64 sm:max-h-96 overflow-y-auto"
                                wire:loading.class="opacity-75"
                            >
                                @foreach($searchResults as $result)
                                    <button
                                        wire:click="selectFromSearch('{{ $result['type'] }}', {{ $result['id'] }}, {{ $result['province_id'] ?? 'null' }}, {{ $result['city_id'] ?? 'null' }}, '{{ $result['coordinates'] ?? '' }}')"
                                        wire:loading.attr="disabled"
                                        wire:loading.class="opacity-75 cursor-wait"
                                        wire:target="selectFromSearch"
                                        class="w-full px-3 sm:px-4 py-2.5 sm:py-3 text-right hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors duration-150 border-b border-slate-100 dark:border-slate-700 last:border-b-0 text-xs sm:text-sm relative cursor-pointer"
                                    >
                                        <div class="flex items-center gap-2 sm:gap-3">
                                            <div class="flex-shrink-0">
                                                @if($result['type'] === 'province')
                                                    <div class="p-1.5 bg-rose-100 dark:bg-rose-900/30 rounded-lg">
                                                        <svg class="size-4 text-rose-600 dark:text-rose-400" fill="none"
                                                             stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                                                        </svg>
                                                    </div>
                                                @elseif($result['type'] === 'city')
                                                    <div class="p-1.5 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                                                        <svg class="text-blue-600 size-4 dark:text-blue-400" fill="none"
                                                             stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                        </svg>
                                                    </div>
                                                @else
                                                    <div
                                                        class="p-1.5 bg-purple-100 dark:bg-purple-900/30 rounded-lg relative">
                                                        @if($result['type'] === 'neighborhood')
                                                            <div wire:loading wire:target="selectFromSearch"
                                                                 class="absolute inset-0 flex items-center justify-center">
                                                                <svg viewBox="0 0 16 16"
                                                                     xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                     class="hds-flight-icon--animation-loading size-4 animate-spin text-purple-600 dark:text-purple-400">
                                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                                       stroke-linejoin="round"></g>
                                                                    <g id="SVGRepo_iconCarrier">
                                                                        <g fill="CurrentColor" fill-rule="evenodd"
                                                                           clip-rule="evenodd">
                                                                            <path
                                                                                d="M8 1.5a6.5 6.5 0 100 13 6.5 6.5 0 000-13zM0 8a8 8 0 1116 0A8 8 0 010 8z"
                                                                                opacity=".2"></path>
                                                                            <path
                                                                                d="M7.25.75A.75.75 0 018 0a8 8 0 018 8 .75.75 0 01-1.5 0A6.5 6.5 0 008 1.5a.75.75 0 01-.75-.75z"></path>
                                                                        </g>
                                                                    </g>
                                                                </svg>
                                                            </div>
                                                        @endif
                                                        <svg class="text-purple-600 size-4 dark:text-purple-400"
                                                             fill="none"
                                                             stroke="currentColor" viewBox="0 0 24 24"
                                                             wire:loading.remove
                                                             wire:target="selectFromSearch">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-1 min-w-0 text-right">
                                                <div
                                                    class="text-xs font-medium truncate sm:text-sm text-slate-700 dark:text-slate-200">{{ $result['display'] }}</div>
                                                <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                                    @if($result['type'] === 'province')
                                                        استان
                                                    @elseif($result['type'] === 'city')
                                                        شهر
                                                    @else
                                                        محله
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        @elseif($showSearchResults && strlen($searchQuery) >= 2)
                            <div
                                class="absolute top-full mt-2 w-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg sm:rounded-xl shadow-xl z-[9999] p-3 sm:p-4 text-center text-slate-500 dark:text-slate-400 text-xs sm:text-sm">
                                نتیجه‌ای یافت نشد
                            </div>
                        @endif
                    </div>

                    <!-- Selected Location Display -->
                    <div
                        class="grid grid-cols-1 {{ count($Countries) > 0 ? (count($Provinces) > 0 ? ($City && count($neighborhoods) > 0 || $neighborhood ? 'md:grid-cols-4' : 'md:grid-cols-3') : ($City && count($neighborhoods) > 0 || $neighborhood ? 'md:grid-cols-3' : 'md:grid-cols-2')) : (count($Provinces) > 0 ? ($City && count($neighborhoods) > 0 || $neighborhood ? 'md:grid-cols-3' : 'md:grid-cols-2') : ($City && count($neighborhoods) > 0 || $neighborhood ? 'md:grid-cols-2' : 'md:grid-cols-1')) }} gap-3 sm:gap-4 mb-4 sm:mb-6"
                        wire:loading.class="opacity-50"
                        wire:target="getCities,getNeighborhoods,getProvinces,selectCountry,selectProvince,selectCity">
                        <!-- Country Card -->
                        @if(count($Countries) > 0)
                            <div class="relative">
                                <label
                                    class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1.5 sm:mb-2">
                                    @lang('ui.country')
                                </label>
                                @if($Country && count($Countries) > 0)
                                    @php
                                        $selectedCountryData = collect($Countries)->firstWhere('id', $Country);
                                    @endphp
                                    <div
                                        class="bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg sm:rounded-xl px-3 sm:px-4 py-2.5 sm:py-3 flex items-center justify-between min-h-[56px] sm:h-[64px]">
                                        <div class="flex items-center flex-1 min-w-0 gap-2 sm:gap-3">
                                            <div
                                                class="p-1.5 sm:p-2 bg-green-100 dark:bg-green-900/30 rounded-lg flex-shrink-0">
                                                <svg class="size-3.5 sm:size-4 text-green-600 dark:text-green-400"
                                                     fill="none"
                                                     stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                            <span
                                                class="text-xs font-medium truncate sm:text-sm text-slate-700 dark:text-slate-200">{{ $selectedCountryData->display_name ?? '' }}</span>
                                        </div>
                                        <button wire:click="selectCountry(null)"
                                                class="flex-shrink-0 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 ms-2">
                                            <svg class="size-3.5 sm:size-4" fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                @else
                                    <select wire:model="Country" wire:change="getProvinces()"
                                            class="w-full px-3 sm:px-4 py-3 sm:py-4 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-green-500 dark:focus:ring-green-600 focus:border-transparent transition-all duration-200 text-xs sm:text-sm cursor-pointer hover:border-green-400 dark:hover:border-green-500 min-h-[56px] sm:h-[64px]">
                                        <option value="">@lang('ui.select_country')</option>
                                        @foreach ($Countries as $country)
                                            <option value="{{ $country->id }}">{{ $country->display_name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                                @error('Country')
                                <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <!-- Province Card -->
                        @if(count($Provinces) > 0)
                            <div class="relative">
                                <label
                                    class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1.5 sm:mb-2">
                                    استان
                                </label>
                                @if($Province && count($Provinces) > 0)
                                    @php
                                        $selectedProvinceData = collect($Provinces)->firstWhere('id', $Province);
                                    @endphp
                                    <div
                                        class="bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg sm:rounded-xl px-3 sm:px-4 py-2.5 sm:py-3 flex items-center justify-between min-h-[56px] sm:h-[64px]">
                                        <div class="flex items-center flex-1 min-w-0 gap-2 sm:gap-3">
                                            <div
                                                class="p-1.5 sm:p-2 bg-rose-100 dark:bg-rose-900/30 rounded-lg flex-shrink-0">
                                                <svg class="size-3.5 sm:size-4 text-rose-600 dark:text-rose-400"
                                                     fill="none"
                                                     stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                                                </svg>
                                            </div>
                                            <span
                                                class="text-xs font-medium truncate sm:text-sm text-slate-700 dark:text-slate-200">{{ $selectedProvinceData->localName ?? $selectedProvinceData->name ?? '' }}</span>
                                        </div>
                                        <button wire:click="selectProvince(null)"
                                                class="flex-shrink-0 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 ms-2">
                                            <svg class="size-3.5 sm:size-4" fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                @else
                                    <select wire:model="Province" wire:change="getCities()"
                                            class="w-full px-3 sm:px-4 py-3 sm:py-4 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-rose-500 dark:focus:ring-rose-600 focus:border-transparent transition-all duration-200 text-xs sm:text-sm cursor-pointer hover:border-rose-400 dark:hover:border-rose-500 min-h-[56px] sm:h-[64px]">
                                        <option value="">انتخاب استان</option>
                                        @foreach ($Provinces as $province)
                                            <option
                                                value="{{ $province->id }}">{{ $province->localName ?? $province->name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                                @error('Province')
                                <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <!-- City Card -->
                        <div class="relative">
                            <label class="block mb-2 text-xs font-medium text-slate-600 dark:text-slate-400">
                                شهر
                            </label>
                            @if($City && count($Cities) > 0)
                                @php
                                    $selectedCityData = collect($Cities)->firstWhere('id', $City);
                                @endphp
                                <div
                                    class="bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg sm:rounded-xl px-3 sm:px-4 py-2.5 sm:py-3 flex items-center justify-between min-h-[56px] sm:h-[64px]">
                                    <div class="flex items-center flex-1 min-w-0 gap-2 sm:gap-3">
                                        <div
                                            class="p-1.5 sm:p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex-shrink-0">
                                            <svg class="size-3.5 sm:size-4 text-blue-600 dark:text-blue-400" fill="none"
                                                 stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-medium truncate sm:text-sm text-slate-700 dark:text-slate-200">{{ $selectedCityData->name ?? '' }}</span>
                                    </div>
                                    <button wire:click="selectCity(null)"
                                            class="flex-shrink-0 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 ms-2">
                                        <svg class="size-3.5 sm:size-4" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            @elseif(count($Cities) > 0)
                                <select wire:model="City" wire:change="getNeighborhoods()"
                                        class="w-full px-3 sm:px-4 py-3 sm:py-4 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-600 focus:border-transparent transition-all duration-200 text-xs sm:text-sm cursor-pointer hover:border-blue-400 dark:hover:border-blue-500 min-h-[56px] sm:h-[64px]">
                                    <option value="">انتخاب شهر</option>
                                    @foreach ($Cities as $city)
                                        <option value="{{ $city->id }}">{{ $city->name }}</option>
                                    @endforeach
                                </select>
                            @elseif(count($Provinces) > 0)
                                <div
                                    class="w-full px-3 sm:px-4 py-3 sm:py-4 bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 border border-slate-200 dark:border-slate-700 rounded-lg sm:rounded-xl text-xs sm:text-sm min-h-[56px] sm:h-[64px] flex items-center">
                                    ابتدا استان را انتخاب کنید
                                </div>
                            @endif
                            @error('City')
                            <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Neighborhood Card -->
                        @if($City && count($neighborhoods) > 0 || $neighborhood)
                            <div class="relative">
                                <label
                                    class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1.5 sm:mb-2">
                                    محله
                                </label>
                                @if($neighborhood && count($neighborhoods) > 0)
                                    <div
                                        class="bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg sm:rounded-xl px-3 sm:px-4 py-2.5 sm:py-3 flex items-center justify-between min-h-[56px] sm:h-[64px] relative">
                                        <div class="flex items-center flex-1 min-w-0 gap-2 sm:gap-3">
                                            <div
                                                class="p-1.5 sm:p-2 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex-shrink-0">
                                                <svg class="size-3.5 sm:size-4 text-purple-600 dark:text-purple-400"
                                                     fill="none"
                                                     stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                </svg>
                                            </div>
                                            <span
                                                class="text-xs font-medium truncate sm:text-sm text-slate-700 dark:text-slate-200">{{ $current_neighborhood_name }}</span>
                                            @if($loadingNeighborhoodCoordinates)
                                                <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                     class="hds-flight-icon--animation-loading size-4 sm:size-5 animate-spin text-purple-600 dark:text-purple-400 flex-shrink-0">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                       stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <g fill="CurrentColor" fill-rule="evenodd" clip-rule="evenodd">
                                                            <path
                                                                d="M8 1.5a6.5 6.5 0 100 13 6.5 6.5 0 000-13zM0 8a8 8 0 1116 0A8 8 0 010 8z"
                                                                opacity=".2"></path>
                                                            <path
                                                                d="M7.25.75A.75.75 0 018 0a8 8 0 018 8 .75.75 0 01-1.5 0A6.5 6.5 0 008 1.5a.75.75 0 01-.75-.75z"></path>
                                                        </g>
                                                    </g>
                                                </svg>
                                            @endif
                                        </div>
                                        <button wire:click="select_neighborhood(null)"
                                                class="flex-shrink-0 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 ms-2"
                                                @if($loadingNeighborhoodCoordinates) disabled @endif>
                                            <svg class="size-3.5 sm:size-4" fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                @elseif(count($neighborhoods) > 0)
                                    <div x-data="{ open: false }" class="relative z-[10000]">
                                        <button
                                            @click="open = !open"
                                            class="w-full px-3 sm:px-4 py-3 sm:py-4 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 rounded-lg sm:rounded-xl hover:border-purple-400 dark:hover:border-purple-500 transition-all duration-200 text-xs sm:text-sm flex items-center justify-between min-h-[56px] sm:h-[64px]"
                                        >
                                            <span>انتخاب محله</span>
                                            <svg
                                                class="size-3.5 sm:size-4 transition-transform duration-200 flex-shrink-0"
                                                :class="{'rotate-180': open}" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>
                                        <div
                                            x-show="open"
                                            @click.away="open = false"
                                            x-transition
                                            class="absolute top-full mt-2 w-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg sm:rounded-xl shadow-xl z-[9999] max-h-48 sm:max-h-64 overflow-y-auto"
                                            style="display: none;"
                                        >
                                            @foreach($neighborhoods as $neighborhood_item)
                                                <button
                                                    @click="open = false"
                                                    wire:click="select_neighborhood('{{ $neighborhood_item->id }}')"
                                                    wire:loading.attr="disabled"
                                                    wire:target="select_neighborhood"
                                                    class="w-full px-4 py-3 text-sm text-right transition-colors duration-150 border-b hover:bg-slate-50 dark:hover:bg-slate-700 border-slate-100 dark:border-slate-700 last:border-b-0 text-slate-700 dark:text-slate-200 relative"
                                                >
                                                    <span wire:loading.remove
                                                          wire:target="select_neighborhood">{{ $neighborhood_item->name }}</span>
                                                    <span wire:loading wire:target="select_neighborhood"
                                                          class="flex items-center gap-2">
                                                <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                     class="hds-flight-icon--animation-loading size-4 animate-spin text-purple-600 dark:text-purple-400">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                       stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <g fill="CurrentColor" fill-rule="evenodd" clip-rule="evenodd">
                                                            <path
                                                                d="M8 1.5a6.5 6.5 0 100 13 6.5 6.5 0 000-13zM0 8a8 8 0 1116 0A8 8 0 010 8z"
                                                                opacity=".2"></path>
                                                            <path
                                                                d="M7.25.75A.75.75 0 018 0a8 8 0 018 8 .75.75 0 01-1.5 0A6.5 6.5 0 008 1.5a.75.75 0 01-.75-.75z"></path>
                                                        </g>
                                                    </g>
                                                </svg>
                            {{ $neighborhood_item->name }}
                                            </span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                @error('neighborhood')
                                <p class="mt-1.5 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Map Section -->
            @if(\App\Helpers\Configs::get('map_feature', 1))
                <div
                    class="relative z-10 p-4 mb-4 bg-white border shadow-lg dark:bg-slate-900 rounded-xl sm:rounded-2xl border-slate-200 dark:border-slate-700 sm:p-6 sm:mb-6">
                    <div class="flex items-center justify-between gap-2 mb-3 sm:gap-3 sm:mb-4">
                        <div class="flex items-center gap-2 sm:gap-3">
                        <div class="p-1.5 sm:p-2 bg-green-100 dark:bg-green-900/30 rounded-lg">
                            <svg class="text-green-600 size-4 sm:size-5 dark:text-green-400" fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold sm:text-base text-slate-800 dark:text-slate-200">انتخاب موقعیت
                            روی
                            نقشه</h3>
                        </div>
                        <button
                            type="button"
                            @click="getCurrentLocation()"
                            :disabled="gpsLoading"
                            :aria-busy="gpsLoading"
                            aria-label="دریافت موقعیت فعلی"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-2.5 py-2 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-50 disabled:cursor-wait disabled:opacity-60 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                        >
                            <svg x-show="!gpsLoading" class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v3m0 14v3m10-10h-3M5 12H2m17.07-7.07-2.12 2.12M7.05 16.95l-2.12 2.12m14.14 0-2.12-2.12M7.05 7.05 4.93 4.93M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg x-show="gpsLoading" x-cloak class="size-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span x-text="gpsLoading ? 'در حال دریافت...' : 'موقعیت فعلی'"></span>
                        </button>
                    </div>
                    <div
                        class="relative z-10 w-full overflow-hidden border rounded-lg sm:rounded-xl border-slate-200 dark:border-slate-700"
                        id="map" wire:ignore></div>
                    <input name="latitude" id="latitude" type="hidden" wire:model="latitude">
                </div>
            @else
                <input name="latitude" id="latitude" type="hidden" wire:model="latitude">
            @endif

            <!-- Action Buttons -->
            <div class="flex flex-col gap-2 sm:flex-row sm:gap-3">
                <button
                    type="submit"
                    wire:click="store_location()"
                    wire:loading.attr="disabled"
                    wire:loading.class="opacity-50 cursor-wait"
                    :disabled="(count($Provinces) > 0 && !$wire.Province) || !$wire.City || ($wire.City && $wire.neighborhoods && $wire.neighborhoods.length > 0 && !$wire.neighborhood)"
                    class="relative inline-flex items-center justify-center w-full h-12 px-6 overflow-hidden font-medium duration-500 bg-blue-500 rounded-md dark:bg-blue-800 group text-neutral-200 hover:bg-blue-400 hover:dark:bg-blue-500 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-blue-600 dark:disabled:hover:bg-blue-800"
                >
                    <div wire:loading.remove wire:target="store_location" class="translate-x-0 opacity-100 transition group-hover:-translate-x-[150%] group-hover:opacity-0">
                        @lang('ui.next_step')
                    </div>
                    <div wire:loading.remove wire:target="store_location" class="absolute translate-x-[150%] opacity-0 transition group-hover:translate-x-0 group-hover:opacity-100">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                             stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M6 12H18M6 12L11 7M6 12L11 17" stroke="CurrentColor" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                    </div>
                    <div wire:loading.flex wire:target="store_location" class="absolute inset-0 items-center justify-center gap-2">
                        <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-90" d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path>
                        </svg>
                        <span>در حال بارگذاری...</span>
                    </div>
                </button>

            </div>

            @if(\App\Helpers\Configs::get('map_feature', 1))
                <script>
                    var map;
                    var popup;
                    var marker = null;
                    var customMarkerIcon = null;
                    var livewireComponentInstance = null;
                    var mapProvider = @json(\App\Helpers\Configs::get('map_provider', 'OpenStreetMap'));
                    var neshanApiKey = @json(
                        \App\Helpers\Configs::get('neshan_api_key')
                    );

                    // Function to get Livewire component instance
                    window.getLivewireComponent = function () {
                        if (livewireComponentInstance) {
                            return livewireComponentInstance;
                        }

                        // Try to get from Alpine.js
                        var alpineComponent = Alpine.$data(document.querySelector('[x-data]'));
                        if (alpineComponent && alpineComponent.$wire) {
                            livewireComponentInstance = alpineComponent.$wire;
                            return livewireComponentInstance;
                        }

                        // Try to find Livewire component
                        if (typeof Livewire !== 'undefined') {
                            var componentEl = document.querySelector('[wire\\:id]');
                            if (componentEl) {
                                livewireComponentInstance = Livewire.find(componentEl.getAttribute('wire:id'));
                                return livewireComponentInstance;
                            }
                        }

                        return null;
                    };

                    window.select_map = function select_map(latitude, zoom = 13) {
                        // Remove existing map if it exists
                        if (map) {
                            // Remove marker before removing map
                            if (marker) {
                                map.removeLayer(marker);
                                marker = null;
                            }
                            // Remove all event listeners
                            map.off('click');
                            map.remove();
                        }

                        if (mapProvider === 'Neshan') {
                            map = new L.Map("map", {
                                key: neshanApiKey,
                                maptype: "neshan",
                                poi: false,
                                traffic: false,
                                center: latitude,
                                zoom: zoom,
                                zoomControl: false
                            });
                        } else {
                            map = L.map("map", {
                                gestureHandling: true,
                                zoomControl: false,
                                gestureHandlingOptions: {
                                    text: {
                                        touch: '@lang("ui.use_two_fingers_for_zoom")',
                                        scroll: '@lang("ui.use_ctrl_key_for_zoom")',
                                        scrollMac: '@lang("ui.use_ctrl_key_for_zoom")'
                                    },
                                    duration: 1000,
                                    fadeTimeout: 3000
                                }
                            }).setView(latitude, zoom);
                        }

                        // Add zoom control
                        L.control.zoom({
                            position: 'topright'
                        }).addTo(map);

                        // Add remove location button control
                        var RemoveLocationControl = L.Control.extend({
                            onAdd: function (map) {
                                var container = L.DomUtil.create('div', 'leaflet-bar leaflet-control leaflet-control-custom');
                                container.style.background = 'transparent';
                                container.style.border = 'none';
                                container.style.boxShadow = 'none';
                                container.style.pointerEvents = 'auto';
                                container.style.display = marker ? 'block' : 'none';

                                var button = L.DomUtil.create('button', 'remove-location-btn');
                                button.id = 'remove-location-btn';
                                button.type = 'button';
                                button.title = 'حذف موقعیت';
                                button.style.cssText = 'width: 44px; height: 44px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4), 0 2px 4px rgba(0,0,0,0.1); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); position: relative; overflow: hidden; margin-bottom: 8px;';

                                var svg = '<svg width="20" height="20" fill="none" stroke="white" viewBox="0 0 24 24" style="filter: drop-shadow(0 1px 2px rgba(0,0,0,0.2));"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>';
                                button.innerHTML = svg;

                                // Hover effect
                                L.DomEvent.on(button, 'mouseenter', function () {
                                    button.style.transform = 'scale(1.1)';
                                    button.style.boxShadow = '0 6px 16px rgba(239, 68, 68, 0.5), 0 4px 8px rgba(0,0,0,0.15)';
                                    button.style.background = 'linear-gradient(135deg, #dc2626 0%, #b91c1c 100%)';
                                });

                                L.DomEvent.on(button, 'mouseleave', function () {
                                    button.style.transform = 'scale(1)';
                                    button.style.boxShadow = '0 4px 12px rgba(239, 68, 68, 0.4), 0 2px 4px rgba(0,0,0,0.1)';
                                    button.style.background = 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)';
                                });

                                // Active/press effect
                                L.DomEvent.on(button, 'mousedown', function () {
                                    button.style.transform = 'scale(0.95)';
                                });

                                L.DomEvent.on(button, 'mouseup', function () {
                                    button.style.transform = 'scale(1)';
                                    button.style.background = 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)';
                                });

                                container.appendChild(button);
                                L.DomEvent.disableClickPropagation(container);
                                L.DomEvent.disableScrollPropagation(container);

                                // Prevent all map interactions on button
                                L.DomEvent.on(button, 'click dblclick mousedown mouseup', function (e) {
                                    L.DomEvent.stopPropagation(e);
                                    L.DomEvent.stop(e);
                                });

                                L.DomEvent.on(button, 'click', function (e) {
                                    L.DomEvent.stopPropagation(e);
                                    L.DomEvent.stop(e);

                                    // Hide button immediately
                                    container.style.display = 'none';

                                    // Remove marker immediately
                                    if (marker) {
                                        map.removeLayer(marker);
                                        marker = null;
                                    }

                                    // Try to click the original remove button if it exists
                                    var originalRemoveButton = document.querySelector('button[wire\\:click="remove_location"]');
                                    if (originalRemoveButton) {
                                        originalRemoveButton.click();
                                        return;
                                    }

                                    // Get Livewire component instance
                                    var livewireComponent = window.getLivewireComponent();

                                    // Call Livewire remove_location method
                                    if (livewireComponent) {
                                        livewireComponent.call('remove_location').catch(function (error) {
                                            console.error('Error calling remove_location:', error);
                                        });
                                    } else {
                                        // Fallback: Clear latitude input if Livewire is not available
                                        var latitudeInput = document.getElementById('latitude');
                                        if (latitudeInput) {
                                            latitudeInput.value = '';
                                            latitudeInput.dispatchEvent(new Event('input'));
                                        }
                                    }
                                });

                                // Store container reference for later use
                                window.removeLocationControlContainer = container;

                                return container;
                            }
                        });

                        var removeLocationControl = new RemoveLocationControl({position: 'bottomright'}).addTo(map);

                        if (mapProvider !== 'Neshan') {
                            L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
                                maxZoom: 19,
                            }).addTo(map);
                        }

                        // Create custom marker icon
                        customMarkerIcon = L.divIcon({
                            className: 'custom-marker-icon',
                            html: '<div class="custom-marker-wrapper"><div class="custom-marker-pin"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" fill="currentColor"/></svg></div><div class="custom-marker-shadow"></div></div>',
                            iconSize: [40, 48],
                            iconAnchor: [20, 48],
                            popupAnchor: [0, -48]
                        });

                        // Reset marker to null when map is recreated
                        marker = null;

                        // Add marker only if location is already selected
                        var latitudeInput = document.getElementById('latitude');
                        if (latitudeInput && latitudeInput.value) {
                            marker = L.marker(latitude, {icon: customMarkerIcon}).addTo(map);
                            // Show remove button
                            if (typeof window.removeLocationControlContainer !== 'undefined') {
                                window.removeLocationControlContainer.style.display = 'block';
                            }
                        } else {
                            // Hide remove button
                            if (typeof window.removeLocationControlContainer !== 'undefined') {
                                window.removeLocationControlContainer.style.display = 'none';
                            }
                        }

                        // Create popup but don't show it initially
                        popup = L.popup();

                        function onMapClick(e) {
                            // Add marker if it doesn't exist, otherwise update its position
                            if (!marker) {
                                marker = L.marker(e.latlng, {icon: customMarkerIcon}).addTo(map);
                                // Show remove button
                                if (typeof window.removeLocationControlContainer !== 'undefined') {
                                    window.removeLocationControlContainer.style.display = 'block';
                                }
                            } else {
                                marker.setLatLng(e.latlng);
                            }

                            // Close popup when location is selected
                            if (popup) {
                                map.closePopup(popup);
                            }

                            // Update latitude input
                            var latValue = e.latlng.lat + ',' + e.latlng.lng;
                            var latitudeInput = document.getElementById('latitude');
                            if (latitudeInput) {
                                latitudeInput.value = latValue;
                                latitudeInput.dispatchEvent(new Event('input'));
                            }

                            // Trigger Livewire update
                            var livewireComponent = window.getLivewireComponent();
                            if (livewireComponent) {
                                livewireComponent.set('latitude', latValue);
                            }
                        }

                        // Remove any existing click listeners before adding new one
                        map.off('click');
                        map.on("click", onMapClick);

                        // Listen for Livewire remove_location event
                        if (typeof Livewire !== 'undefined') {
                            Livewire.on('location-removed', function () {
                                // Remove marker
                                if (marker) {
                                    map.removeLayer(marker);
                                    marker = null;
                                }

                                // Hide remove button
                                if (typeof window.removeLocationControlContainer !== 'undefined') {
                                    window.removeLocationControlContainer.style.display = 'none';
                                }
                            });
                        }
                    }

                    // Note: Map location listener is now handled in Alpine.js setupMapLocationListener()
                    // This ensures it works correctly with wire:navigate

                    function getLocation(defaultLocation) {
                        return new Promise((resolve, reject) => {
                            const isDesktop = !/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
                            if (isDesktop) {
                                resolve(defaultLocation);
                            } else {
                                if ("geolocation" in navigator) {
                                    // Use watchPosition for highest accuracy on initial load
                                    let watchId = null;
                                    let bestPosition = null;
                                    let watchTimeout = null;

                                    watchId = navigator.geolocation.watchPosition(
                                        function (position) {
                                            // Save the most accurate position
                                            if (!bestPosition || position.coords.accuracy < bestPosition.coords.accuracy) {
                                                bestPosition = position;
                                            }

                                            // If accuracy is good (better than 20m), use it immediately
                                            if (position.coords.accuracy <= 20) {
                                                if (watchId !== null) {
                                                    navigator.geolocation.clearWatch(watchId);
                                                    watchId = null;
                                                }
                                                if (watchTimeout) {
                                                    clearTimeout(watchTimeout);
                                                    watchTimeout = null;
                                                }

                                                const latitude = position.coords.latitude;
                                                const longitude = position.coords.longitude;
                                                resolve([latitude, longitude]);
                                            }
                                        },
                                        function (error) {
                                            // Stop watching on error
                                            if (watchId !== null) {
                                                navigator.geolocation.clearWatch(watchId);
                                                watchId = null;
                                            }
                                            if (watchTimeout) {
                                                clearTimeout(watchTimeout);
                                                watchTimeout = null;
                                            }

                                            // Use best position if available, otherwise use default
                                            if (bestPosition) {
                                                const latitude = bestPosition.coords.latitude;
                                                const longitude = bestPosition.coords.longitude;
                                                resolve([latitude, longitude]);
                                            } else {
                                                resolve(defaultLocation);
                                            }
                                        },
                                        {
                                            enableHighAccuracy: true, // Use GPS for highest accuracy
                                            maximumAge: 0, // Always get fresh position
                                            timeout: 15000 // 15 seconds timeout
                                        }
                                    );

                                    // Fallback: After 10 seconds, use the best position we got
                                    watchTimeout = setTimeout(() => {
                                        if (watchId !== null) {
                                            navigator.geolocation.clearWatch(watchId);
                                            watchId = null;
                                        }

                                        if (bestPosition) {
                                            const latitude = bestPosition.coords.latitude;
                                            const longitude = bestPosition.coords.longitude;
                                            resolve([latitude, longitude]);
                                        } else {
                                            resolve(defaultLocation);
                                        }
                                    }, 10000);
                                } else {
                                    resolve(defaultLocation);
                                }
                            }
                        });
                    }

                    const defaultLocation = [{{ $ad->location ?? ($ad->city && $ad->city->longitude_and_latitude ? $ad->city->longitude_and_latitude : '35.699719, 51.337427') }}];

                    async function getUserLocation() {
                        return new Promise(async (resolve) => {
                            const location = await getLocation(defaultLocation);
                            select_map(location);
                            resolve();
                        });
                    }
                </script>
            @endif
        </div>
    </div>

</div>
