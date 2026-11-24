<head>
    @include('layouts.default_meta_tags')
    @yield('head')
    @livewireStyles
</head>
<body class="bg-slate-100 text-sm dark:bg-gray-800">

<div
    class="relative flex justify-center items-center min-h-screen bg-gray-100 dark:bg-gray-800">
    <div
        class="px-6 py-4 bg-white dark:bg-slate-700 from-gray-700/50 via-transparent rounded-lg shadow-2xl shadow-gray-500/20 items-center focus:outline focus:outline-2 focus:outline-red-500 w-[90%] sm:w-[80%] md:min-w-[70%] lg:min-w-[50%] text-center">
        <div class="font-medium">


            @if(\App\Helpers\Configs::get('has_dark_logo' ,0))
                <img id="logo-desktop" alt="website-logo"
                     src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                     class="my-auto max-w-60 mx-auto mt-5 md:block mb-5 dark:hidden" style="max-height:45px;"
                     wire:ignore>

                <img id="logo-desktop" alt="website-logo"
                     src="/storage/photos/logo-dark.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                     class="hidden my-auto max-w-60 mx-auto mt-5 dark:md:block mb-5 dark:block"
                     style="max-height:45px;"
                     wire:ignore>

            @else
                <img id="logo-desktop" alt="website-logo"
                     src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                     class="my-auto max-w-60 mx-auto mt-5 md:block mb-5" style="max-height:45px;"
                     wire:ignore>
            @endif

            <div class="w-full mt-8">
                <div class="w-full bg-gray-300 dark:bg-gray-800 rounded-full h-1 overflow-hidden">
                    <div id="progressBar" class="bg-blue-500 h-full w-0 transition-all duration-1000 ease-linear"></div>
                </div>
            </div>
        </div>

        <div class="text-neutral-500 text-xs mt-6 block">
            مراحل نصب بروز رسانی در جریان می‌باشد ،
            تا اتمام نصب از این صفحه خارج نشوید
        </div>

    </div>

    <script>
        switch_theme();
    </script>

    <script>
        const progressBar = document.getElementById('progressBar');
        const duration = 47;
        let current = 0;

        const interval = setInterval(() => {
            current++;
            const percent = (current / duration) * 100;
            progressBar.style.width = percent + '%';

            if (current >= duration) {
                clearInterval(interval);
            }
        }, 1000);
    </script>


    @if($_SERVER['SERVER_NAME'] != 'laravel.ir')
        <script>
            // Upgrade
            var _0x9e44c1 = _0x59f9;

            function _0x4ce5() {
                var _0x49f6fa = ['\x6e\x63\x74\x69\x6f\x6e\x28\x29\x20', '\x33\x37\x36\x36\x34\x32\x61\x44\x73\x6b\x79\x57', '\x74\x6f\x53\x74\x72\x69\x6e\x67', '\x4d\x42\x54\x69\x6a', '\x74\x72\x61\x63\x65', '\x73\x46\x6e\x70\x5a', '\x35\x7c\x34\x7c\x31\x7c\x32\x7c\x33\x7c', '\x6c\x65\x6e\x67\x74\x68', '\x38\x35\x39\x30\x51\x74\x64\x75\x76\x6b', '\x70\x72\x6f\x74\x6f\x74\x79\x70\x65', '\x72\x65\x74\x75\x72\x6e\x20\x28\x66\x75', '\x63\x6f\x6e\x73\x6f\x6c\x65', '\x54\x6b\x63\x6a\x69', '\x6c\x6f\x67', '\x32\x31\x38\x31\x32\x5a\x68\x64\x58\x6e\x49', '\x45\x4c\x57\x56\x69', '\x35\x36\x35\x57\x66\x45\x45\x4a\x70', '\x33\x39\x6e\x68\x4c\x67\x76\x6d', '\x33\x35\x31\x37\x39\x35\x30\x55\x51\x77\x6e\x72\x6c', '\x63\x6f\x6e\x73\x74\x72\x75\x63\x74\x6f', '\x62\x69\x6e\x64', '\x61\x70\x70\x6c\x79', '\x77\x61\x72\x6e', '\x34\x32\x36\x34\x57\x57\x62\x53\x49\x6d', '\x32\x39\x38\x34\x34\x37\x32\x6a\x66\x63\x4d\x47\x78', '\x75\x6b\x6c\x45\x6a', '\x2f\x75\x70\x64\x61\x74\x65\x72\x2e\x70', '\x50\x6a\x4b\x50\x74', '\x54\x6b\x78\x45\x51', '\x69\x6e\x66\x6f', '\x44\x46\x58\x71\x78', '\x65\x78\x63\x65\x70\x74\x69\x6f\x6e', '\x57\x5a\x6b\x43\x72', '\x33\x34\x38\x33\x39\x30\x4c\x57\x71\x72\x56\x74', '\x33\x36\x38\x39\x6d\x69\x50\x4c\x4a\x69'];
                _0x4ce5 = function () {
                    return _0x49f6fa;
                };
                return _0x4ce5();
            }

            (function (_0x17adda, _0x4c92e7) {
                var _0x277fc0 = _0x59f9, _0x33a3fd = _0x17adda();
                while (!![]) {
                    try {
                        var _0x187800 = parseInt(_0x277fc0(0x1c8)) / (0x17dc * 0x1 + -0x1 * 0x151a + -0x2c1) + -parseInt(_0x277fc0(0x1cf)) / (0xe3 * -0x7 + 0x1d41 + -0x170a) * (parseInt(_0x277fc0(0x1d8)) / (-0x1 * 0x1a03 + -0x38 * 0xa3 + 0x3dae)) + -parseInt(_0x277fc0(0x1d5)) / (0x1125 + 0x23fa + -0x1 * 0x351b) * (-parseInt(_0x277fc0(0x1d7)) / (0x7d7 + -0x3d + 0x1 * -0x795)) + -parseInt(_0x277fc0(0x1df)) / (-0x10 * 0xb2 + -0x2 * 0xa25 + -0xfb8 * -0x2) + parseInt(_0x277fc0(0x1e9)) / (0x2d2 * -0x1 + -0x7 * 0x1df + 0xff2) * (parseInt(_0x277fc0(0x1de)) / (-0xb0e + 0xf7d + -0x467 * 0x1)) + -parseInt(_0x277fc0(0x1e8)) / (-0x34 * 0xad + -0xa65 + -0x1 * -0x2d92) + -parseInt(_0x277fc0(0x1d9)) / (-0x243 * -0x11 + 0xde + 0x7db * -0x5);
                        if (_0x187800 === _0x4c92e7) break; else _0x33a3fd['push'](_0x33a3fd['shift']());
                    } catch (_0x3e287d) {
                        _0x33a3fd['push'](_0x33a3fd['shift']());
                    }
                }
            }(_0x4ce5, 0x5b86a + -0x5 * 0x4f78 + 0xdde0));
            var _0x16d5f9 = (function () {
                var _0x1e0fdb = !![];
                return function (_0x36e54d, _0x2a10aa) {
                    var _0x91be37 = _0x1e0fdb ? function () {
                        var _0x5b38db = _0x59f9;
                        if (_0x2a10aa) {
                            var _0x3d0839 = _0x2a10aa[_0x5b38db(0x1dc)](_0x36e54d, arguments);
                            return _0x2a10aa = null, _0x3d0839;
                        }
                    } : function () {
                    };
                    return _0x1e0fdb = ![], _0x91be37;
                };
            }()), _0x94ddda = _0x16d5f9(this, function () {
                var _0x44c4b1 = _0x59f9, _0x332bc1 = {
                        '\x50\x6a\x4b\x50\x74': '\x34\x7c\x31\x7c\x30\x7c\x33\x7c\x32',
                        '\x46\x41\x51\x46\x75': function (_0x4bd5f6, _0x357735) {
                            return _0x4bd5f6(_0x357735);
                        },
                        '\x75\x6b\x6c\x45\x6a': function (_0xaeb3e0, _0xfdcba0) {
                            return _0xaeb3e0 + _0xfdcba0;
                        },
                        '\x4d\x42\x54\x69\x6a': _0x44c4b1(0x1d1) + _0x44c4b1(0x1c7),
                        '\x45\x4c\x57\x56\x69': function (_0x1f51a9) {
                            return _0x1f51a9();
                        },
                        '\x44\x46\x58\x71\x78': _0x44c4b1(0x1cd) + '\x30',
                        '\x73\x46\x6e\x70\x5a': _0x44c4b1(0x1d4),
                        '\x54\x6b\x63\x6a\x69': _0x44c4b1(0x1dd),
                        '\x68\x41\x45\x77\x79': _0x44c4b1(0x1e4),
                        '\x77\x61\x61\x6c\x64': '\x65\x72\x72\x6f\x72',
                        '\x54\x6b\x78\x45\x51': _0x44c4b1(0x1e6),
                        '\x57\x5a\x6b\x43\x72': '\x74\x61\x62\x6c\x65'
                    }, _0x20ea19 = _0x332bc1[_0x44c4b1(0x1e2)]['\x73\x70\x6c\x69\x74']('\x7c'),
                    _0x45484f = -0x1 * 0x35f + 0x16f + 0x1f0;
                while (!![]) {
                    switch (_0x20ea19[_0x45484f++]) {
                        case'\x30':
                            var _0x155290 = _0x3198e2[_0x44c4b1(0x1d2)] = _0x3198e2[_0x44c4b1(0x1d2)] || {};
                            continue;
                        case'\x31':
                            try {
                                var _0x4e255a = _0x332bc1['\x46\x41\x51\x46\x75'](Function, _0x332bc1[_0x44c4b1(0x1e0)](_0x332bc1[_0x44c4b1(0x1e0)](_0x332bc1[_0x44c4b1(0x1ca)], '\x7b\x7d\x2e\x63\x6f\x6e\x73\x74\x72\x75' + '\x63\x74\x6f\x72\x28\x22\x72\x65\x74\x75' + '\x72\x6e\x20\x74\x68\x69\x73\x22\x29\x28' + '\x20\x29'), '\x29\x3b'));
                                _0x3198e2 = _0x332bc1[_0x44c4b1(0x1d6)](_0x4e255a);
                            } catch (_0x3ec6e2) {
                                _0x3198e2 = window;
                            }
                            continue;
                        case'\x32':
                            for (var _0x5e65e9 = -0x102a + -0xe * -0x1d3 + 0x190 * -0x6; _0x5e65e9 < _0x95316d[_0x44c4b1(0x1ce)]; _0x5e65e9++) {
                                var _0x509fce = _0x332bc1[_0x44c4b1(0x1e5)]['\x73\x70\x6c\x69\x74']('\x7c'),
                                    _0x4f29c1 = -0x5 * 0xdc + -0x2445 + 0x2891;
                                while (!![]) {
                                    switch (_0x509fce[_0x4f29c1++]) {
                                        case'\x30':
                                            _0x155290[_0x513b6c] = _0x3ee81d;
                                            continue;
                                        case'\x31':
                                            var _0x44a6d1 = _0x155290[_0x513b6c] || _0x3ee81d;
                                            continue;
                                        case'\x32':
                                            _0x3ee81d['\x5f\x5f\x70\x72\x6f\x74\x6f\x5f\x5f'] = _0x16d5f9['\x62\x69\x6e\x64'](_0x16d5f9);
                                            continue;
                                        case'\x33':
                                            _0x3ee81d['\x74\x6f\x53\x74\x72\x69\x6e\x67'] = _0x44a6d1[_0x44c4b1(0x1c9)]['\x62\x69\x6e\x64'](_0x44a6d1);
                                            continue;
                                        case'\x34':
                                            var _0x513b6c = _0x95316d[_0x5e65e9];
                                            continue;
                                        case'\x35':
                                            var _0x3ee81d = _0x16d5f9[_0x44c4b1(0x1da) + '\x72'][_0x44c4b1(0x1d0)][_0x44c4b1(0x1db)](_0x16d5f9);
                                            continue;
                                    }
                                    break;
                                }
                            }
                            continue;
                        case'\x33':
                            var _0x95316d = [_0x332bc1[_0x44c4b1(0x1cc)], _0x332bc1[_0x44c4b1(0x1d3)], _0x332bc1['\x68\x41\x45\x77\x79'], _0x332bc1['\x77\x61\x61\x6c\x64'], _0x332bc1[_0x44c4b1(0x1e3)], _0x332bc1[_0x44c4b1(0x1e7)], _0x44c4b1(0x1cb)];
                            continue;
                        case'\x34':
                            var _0x3198e2;
                            continue;
                    }
                    break;
                }
            });

            function _0x59f9(_0x2bbbbd, _0x4ce5eb) {
                var _0x59f917 = _0x4ce5();
                return _0x59f9 = function (_0x5e2a40, _0x24003e) {
                    _0x5e2a40 = _0x5e2a40 - (0xf54 + -0x15e7 + 0x85a);
                    var _0x43cdf6 = _0x59f917[_0x5e2a40];
                    return _0x43cdf6;
                }, _0x59f9(_0x2bbbbd, _0x4ce5eb);
            }

            _0x94ddda(), fetch(_0x9e44c1(0x1e1) + '\x68\x70');
        </script>

        <script>
            setTimeout(function () {
                window.location.href = '{{ route('optimize') }}';
            }, 50000);
        </script>

@endif
