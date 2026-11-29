{{ Vite::useBuildDirectory('assets/themes/' . config('theme.active')) }}
@vite(['laracms/themes/' . config('theme.active') . '/_assets/js/app.js'])

<x-consent::banner
    :script-src="asset('vendor/consent/banner.js') . '?v=' . \Composer\InstalledVersions::getPrettyVersion('jakub-lipinski/consent-for-laravel')"
    :style-src="asset('vendor/consent/consent.css') . '?v=' . \Composer\InstalledVersions::getPrettyVersion('jakub-lipinski/consent-for-laravel')" />
