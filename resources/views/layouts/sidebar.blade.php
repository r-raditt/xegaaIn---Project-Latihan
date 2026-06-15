<div class="fixed w-(--sidebar-width) lg:top-(--header-height) top-0 bottom-0 z-20 hidden lg:flex flex-col items-stretch shrink-0 group py-3 lg:py-0 [--kt-drawer-enable:true] lg:[--kt-drawer-enable:false]"
    data-kt-drawer="true" data-kt-drawer-class="kt-drawer kt-drawer-start top-0 bottom-0" id="sidebar">
    <div class="flex grow shrink-0" id="sidebar_content">
        <div class="kt-scrollable-y-auto grow gap-2.5 shrink-0 flex items-center flex-col max-h-[calc(100dvh-10px))] lg:max-h-[calc(100dvh-70px))]">

            @php
                $navItems = [
                    ['route' => 'dashboard',    'icon' => 'ki-chart-line-star', 'label' => 'Dashboard'],
                    ['route' => 'profile',       'icon' => 'ki-profile-circle',  'label' => 'Profile'],
                    ['route' => 'account',       'icon' => 'ki-setting-2',       'label' => 'Account'],
                    ['route' => 'users.index',   'icon' => 'ki-users',           'label' => 'User'],
                    ['route' => 'plans',         'icon' => 'ki-security-user',   'label' => 'Plans'],
                    ['route' => 'security-logs', 'icon' => 'ki-messages',        'label' => 'Security Logs'],
                    ['route' => 'notifications', 'icon' => 'ki-shop',            'label' => 'Notifications'],
                    ['route' => 'acl',           'icon' => 'ki-cheque',          'label' => 'ACL'],
                    ['route' => 'api-keys',      'icon' => 'ki-code',            'label' => 'API Keys'],
                    ['route' => 'docs',          'icon' => 'ki-question',        'label' => 'Docs'],
                ];
            @endphp

            @foreach ($navItems as $item)
                @php
                    $isActive = request()->routeIs($item['route']) ? 'active' : '';
                    $href = Route::has($item['route']) ? route($item['route']) : '#';
                @endphp
                <a class="kt-btn kt-btn-ghost kt-btn-icon rounded-full size-10 border border-transparent text-secondary-foreground hover:bg-background hover:[&_i]:text-primary hover:border-input [.active&]:bg-background [.active&]:[&_i]:text-primary [.active&]:border-input {{ $isActive }}"
                    data-kt-tooltip="" data-kt-tooltip-placement="right"
                    href="{{ $href }}">
                    <span class="kt-menu-icon">
                        <i class="ki-filled {{ $item['icon'] }} text-lg"></i>
                    </span>
                    <span class="kt-tooltip" data-kt-tooltip-content="true">
                        {{ $item['label'] }}
                    </span>
                </a>
            @endforeach

        </div>
    </div>
</div>