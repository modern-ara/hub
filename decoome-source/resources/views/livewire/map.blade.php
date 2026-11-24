<div>
    @php
        $currentMapProvider = (string) \App\Helpers\Configs::get('map_provider', 'OpenStreetMap');
        $currentNeshanApiKey = \App\Helpers\Configs::get('neshan_api_key')
            ?: \App\Helpers\Configs::get('neshan_web_api_key')
            ?: \App\Helpers\Configs::get('map_api_key', '');
    @endphp
    @if(\App\Helpers\Configs::get('map_provider' , 'OpenStreetMap') == 'OpenStreetMap')
        <link rel="stylesheet" href="/assets/css/leaflet.css"/>
        <script src="/assets/js/leaflet.js"></script>
    @elseif(\App\Helpers\Configs::get('map_provider' , 'OpenStreetMap') == 'Neshan')
        <link rel="stylesheet"
              href="https://static.neshan.org/sdk/leaflet/v1.9.4/neshan-sdk/v1.0.8/index.css"/>
        <script src="https://static.neshan.org/sdk/leaflet/v1.9.4/neshan-sdk/v1.0.8/index.js"></script>
    @endif
    <div class="relative md:h-[calc(100vh-7rem)] h-[100vh] rounded-2xl overflow-hidden"
         style="width: 100%;z-index: 1!important;">
        <div wire:ignore class="absolute inset-0">
            <div id="map" class="h-full w-full"></div>
        </div>

        <div
            class="absolute top-2 right-2 p-4 bg-white/70 dark:bg-gray-900/70 backdrop-blur-md rounded-2xl shadow-sm flex flex-col gap-2 max-w-sm"
            style="z-index: 500">
            <h2 class="text-sm font-semibold text-neutral-950 dark:text-white">
                @lang('map.search_in_map')
            </h2>

            <input
                type="text"
                wire:model.debounce.500ms="title"
                placeholder="@lang('ads.ad_title')"
                class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-blue-500 rounded-lg placeholder:text-xs h-11 border-slate-200 text-sm placeholder:text-neutral-500"
            />

            <input
                type="text"
                wire:model.debounce.500ms="search"
                placeholder="@lang('map.location_name')"
                class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-blue-500 rounded-lg placeholder:text-xs h-11 border-slate-200 text-sm placeholder:text-neutral-500"
            />

            <select wire:model.live="MainCategory" id="MainCategory" name="MainCategory"
                    class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-blue-500 rounded-lg placeholder:text-xs h-11 border-slate-200 text-sm placeholder:text-neutral-500">
                <option value="">
                    @lang('map.select_main_category')
                </option>
                @foreach ($MainCategories as $Category)
                    <option {{ old('category_id')==$Category->id ? 'selected' : '' }}
                            value="{{ $Category->id }}">{{ $Category->name }}</option>
                @endforeach
            </select>

            @if(count($Categories))
                <select wire:model.live="Category" id="Category" name="Category"
                        class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-blue-500 rounded-lg placeholder:text-xs h-11 border-slate-200 text-sm placeholder:text-neutral-500">
                    <option value="">
                        @lang('map.select_category')
                    </option>
                    @foreach ($Categories as $Category)
                        <option value="{{ $Category->id }}">{{ $Category->name }}</option>
                    @endforeach
                </select>
            @endif

            @if(count($SubCategories))
                <select wire:model.live="SubCategory" id="SubCategory" name="SubCategory"
                        class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-blue-500 rounded-lg placeholder:text-xs h-11 border-slate-200 text-sm placeholder:text-neutral-500">
                    <option value="">
                        @lang('map.select_sub_category')
                    </option>
                    @foreach ($SubCategories as $SubCategory)
                        <option value="{{ $SubCategory->id }}">{{ $SubCategory->name }}</option>
                    @endforeach
                </select>
            @endif

            @if($hasChildCategoryModule && count($ChildCategories))
                <select wire:model.live="ChildCategory" id="ChildCategory" name="ChildCategory"
                        class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-blue-500 rounded-lg placeholder:text-xs h-11 border-slate-200 text-sm placeholder:text-neutral-500">
                    <option value="">
                        @lang('map.select_child_category')
                    </option>
                    @foreach ($ChildCategories as $ChildCategory)
                        <option value="{{ $ChildCategory->id }}">{{ $ChildCategory->name }}</option>
                    @endforeach
                </select>
            @endif

            <button
                type="button"
                wire:click="searchAds"
                class="w-full text-center block text-sm bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg"
            >
                <span wire:loading.remove wire:target="searchAds">
                    @lang('ui.search')
                </span>
                <span wire:loading wire:target="searchAds" class="inline-flex items-center justify-center gap-2">
                    <span
                        class="inline-block size-4 rounded-full border-2 border-white/60 border-t-white animate-spin"></span>
                    @lang('ui.loading')
                </span>
            </button>
        </div>

        <div class="absolute bottom-3 left-3" style="z-index: 450">
            <div
                class="inline-flex items-center gap-2 bg-white/80 dark:bg-gray-900/80 rounded-xl px-3 py-2 shadow-sm text-xs text-neutral-700 dark:text-neutral-200"
                wire:loading.flex
                wire:target="loadAdsInBounds,searchAds,updatedMainCategory,updatedCategory,updatedSubCategory,updatedChildCategory"
            >
                <span
                    class="inline-block size-3.5 rounded-full border-2 border-blue-500/30 border-t-blue-500 animate-spin"></span>
                @lang('ui.loading')
            </div>
        </div>
    </div>
    <div>
        <style>
            .leaflet-control-attribution {
                display: none;
            }

            .locationFilterButton {
                display: none;
            }

            #sidebar {
                z-index: 999 !important;
            }


            #map > div:nth-child(3) > span > a,
            #map > div:nth-child(3) > * {
                display: none;
            }

        </style>
        <style>
            .copyright_text {
                display: none;
            }

            .map-cluster-marker {
                align-items: center;
                background: #2563eb;
                border: 3px solid #ffffff;
                border-radius: 9999px;
                box-shadow: 0 8px 18px rgba(15, 23, 42, 0.22);
                color: #ffffff;
                display: flex;
                font-size: 13px;
                font-weight: 700;
                height: 42px;
                justify-content: center;
                min-width: 42px;
                padding: 0 8px;
            }
        </style>
        <script>
            var map;
            var markers;
            let defaultIcon;
            let boundsFetchTimer = null;
            var mapProvider = @js($currentMapProvider);
            var neshanApiKey = @js($currentNeshanApiKey);

            function rebuildMap() {
                if (map) {
                    map.remove();
                    map = null;
                }
                if (markers) {
                    markers = null;
                }
                initMap();
            }

            // Make the function available globally
            window.rebuildMap = rebuildMap;

            function initMap(location = [{{ \App\Helpers\Configs::get('map_init_geographic_coordinates' , '35.6892, 51.3890') }}], zoom = {{ \App\Helpers\Configs::get('map_init_zoom_level' , 7) }}) {
                if (!map) {
                    if (mapProvider === 'Neshan') {
                        map = new L.Map('map', {
                            key: neshanApiKey,
                            maptype: 'neshan',
                            poi: true,
                            traffic: false,
                            center: location,
                            zoom: zoom
                        });
                    } else {
                        map = L.map('map').setView(location, zoom);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap contributors'
                        }).addTo(map);
                    }

                    defaultIcon = L.icon({
                        iconUrl: '/storage/photos/location.png',
                        iconSize: [28, 28],
                        iconAnchor: [16, 32],
                        popupAnchor: [0, -32]
                    });

                    map.on('moveend zoomend', function () {
                        scheduleFetchAdsForBounds();
                    });
                }
                addItems();
            }

            function scheduleFetchAdsForBounds(force = false) {
                if (!map) {
                    return;
                }

                if (boundsFetchTimer) {
                    clearTimeout(boundsFetchTimer);
                    boundsFetchTimer = null;
                }

                boundsFetchTimer = setTimeout(function () {
                    fetchAdsForBounds(force);
                }, force ? 0 : 500);
            }

            function fetchAdsForBounds(force = false) {
                if (!map) {
                    return;
                }

                const b = map.getBounds();
                const bounds = {
                    north: b.getNorth(),
                    south: b.getSouth(),
                    east: b.getEast(),
                    west: b.getWest(),
                };

                const zoom = map.getZoom ? map.getZoom() : null;
                const component = (window.Livewire && Livewire.find) ? Livewire.find(@js($this->getId())) : null;
                if (!component) {
                    return;
                }

                const key = `${bounds.north.toFixed(4)}:${bounds.south.toFixed(4)}:${bounds.east.toFixed(4)}:${bounds.west.toFixed(4)}:${zoom ?? ''}`;
                if (!force && window.__mapLastBoundsKey === key) {
                    return;
                }
                window.__mapLastBoundsKey = key;

                component.call('loadAdsInBounds', bounds, zoom);
            }


            function removeItems() {
                if (markers) {
                    markers.clearLayers();
                }
            }

            function clusterIcon(count) {
                return L.divIcon({
                    className: '',
                    html: `<div class="map-cluster-marker">${count}</div>`,
                    iconSize: [42, 42],
                    iconAnchor: [21, 21]
                });
            }

            function adPopupContent(ad) {
                return `
            <div class="text-right" style="max-width: 300px;">
              <h3 class="font-semibold text-center">${ad.title}</h3>
              <img class="mx-auto my-4 size-24" src="${ad.thumb ? '/storage/uploads/' + ad.slug + '/thumb.webp?v=' + ad.thumb : '/storage/photos/default_image.png'}" alt="${ad.title}" style="height:auto; border-radius:10px;">
              <p class="text-sm">${(ad.description || '').substring(0, 100)}${(ad.description && ad.description.length > 100) ? '...' : ''}</p>
              <a class="block w-full text-center text-sm bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg" target="_blank" href="/v/${ad.slug}">@text('ads.view_ad')</a>
            </div>`;
            }

            function addMapItem(ad) {
                const location = ad.location.split(',');
                const lat = parseFloat(location[0]);
                const lng = parseFloat(location[1]);

                if (Number.isNaN(lat) || Number.isNaN(lng)) {
                    return;
                }

                if (ad.is_cluster) {
                    const marker = L.marker([lat, lng], {icon: clusterIcon(ad.count)}).addTo(markers);
                    marker.on('click', function () {
                        const nextZoom = Math.min((map.getZoom ? map.getZoom() : 12) + 2, 18);
                        map.setView([lat, lng], nextZoom);
                    });
                    return;
                }

                const marker = L.marker([lat, lng], {icon: defaultIcon}).addTo(markers);
                marker.bindPopup(adPopupContent(ad));
            }

            function addItems() {
                if (!markers) {
                    markers = L.layerGroup().addTo(map);
                } else {
                    markers.clearLayers();
                }

                scheduleFetchAdsForBounds(false);
            }
        </script>

        <script>
            window.addEventListener('render-markers', event => {
                if (!markers) {
                    markers = L.layerGroup().addTo(map);
                } else {
                    markers.clearLayers();
                }

                const ads = (event.detail && event.detail.ads) ? event.detail.ads : [];
                if (!ads.length) {
                    return;
                }

                ads.forEach(ad => addMapItem(ad));
            });
        </script>

        <script>
            window.addEventListener('map-refresh-ads', () => {
                scheduleFetchAdsForBounds(true);
            });

            function getLocation(defaultLocation) {
                return new Promise((resolve, reject) => {
                    const isDesktop = !/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
                    if (isDesktop) {
                        resolve(defaultLocation);
                    } else {
                        if ("geolocation" in navigator) {
                            navigator.geolocation.getCurrentPosition(function (position) {
                                const latitude = position.coords.latitude;
                                const longitude = position.coords.longitude;
                                resolve([latitude, longitude]);
                            }, function (error) {
                                resolve(defaultLocation);
                            }, {
                                enableHighAccuracy: true,
                                maximumAge: 0,
                                timeout: 5000
                            });
                        } else {
                            resolve(defaultLocation);
                        }
                    }
                });
            }

            async function getUserLocation() {
                const defaultLocation = [{{ \App\Helpers\Configs::get('map_init_geographic_coordinates' , '35.6892, 51.3890') }}];
                const location = await getLocation(defaultLocation);
                if (!/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                    initMap(location);
                } else {
                    initMap(location, 15);
                }
            }

            getUserLocation();
        </script>
    </div>
</div>
