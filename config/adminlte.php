<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    |
    | Here you can change the default title of your admin panel.
    |
    | For detailed instructions you can look the "Title" section up at
    | https://almsaeedstudio.com/themes/AdminLTE/documentation/index.html
    |
    */

    'title' => 'AdminLTE 3',
    'title_prefix' => '',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    |
    | Here you can activate the favicon.
    |
    | For detailed instructions you can look the "Favicon" section up at
    | https://almsaeedstudio.com/themes/AdminLTE/documentation/index.html
    |
    */

    'use_ico_only' => false,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Logo
    |--------------------------------------------------------------------------
    |
    | Here you can change the logo of your admin panel.
    |
    | For detailed instructions you can look the "Logo" section up at
    | https://almsaeedstudio.com/themes/AdminLTE/documentation/index.html
    |
    */

    'logo' => '<b>Admin</b>LTE',
    'logo_img' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
    'logo_img_class' => 'brand-image img-circle elevation-3',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'AdminLTE',

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    |
    | Here you can activate and change the user menu.
    |
    | For detailed instructions you can look the "User Menu" section up at
    | https://almsaeedstudio.com/themes/AdminLTE/documentation/index.html
    |
    */

    'usermenu_enabled' => true,
    'usermenu_header' => false,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => false,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | Here you can change the layout of your admin panel.
    |
    | For detailed instructions you can look the "Layout" section up at
    | https://almsaeedstudio.com/themes/AdminLTE/documentation/index.html
    |
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => null,
    'layout_fixed_navbar' => null,
    'layout_fixed_footer' => null,
    'layout_sidebar_collapse' => null,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views
    |--------------------------------------------------------------------------
    |
    | Here you can change the authentication views.
    |
    | For detailed instructions you can look the "Authentication Views" section up at
    | https://almsaeedstudio.com/themes/AdminLTE/documentation/index.html
    |
    */

    'auth_views' => [
        'login' => 'auth.login',
        'register' => 'auth.register',
        'password/request' => 'auth.passwords.email',
        'password/reset' => 'auth.passwords.reset',
        'password/confirm' => 'auth.passwords.confirm',
        'email/verify' => 'auth.verify',
    ],

    /*
    |--------------------------------------------------------------------------
    | Widgets
    |--------------------------------------------------------------------------
    |
    | Here you can activate and change the widgets.
    |
    | For detailed instructions you can look the "Widgets" section up at
    | https://almsaeedstudio.com/themes/AdminLTE/documentation/index.html
    |
    */

    'widgets' => [
        'navbar' => [
            'search' => false,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    |
    | Here you can change the sidebar.
    |
    | For detailed instructions you can look the "Sidebar" section up at
    | https://almsaeedstudio.com/themes/AdminLTE/documentation/index.html
    |
    */

    'sidebar_theme' => 'dark-primary',
    'sidebar_nav_theme' => 'light',
    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_fixed' => true,

    /*
    |--------------------------------------------------------------------------
    | Sidebar Navigation
    |--------------------------------------------------------------------------
    |
    | Here you can change the sidebar navigation.
    |
    | For detailed instructions you can look the "Sidebar Navigation" section up at
    | https://almsaeedstudio.com/themes/AdminLTE/documentation/index.html
    |
    */

    'sidebar_nav_item_route' => 'dashboard',
    'sidebar_nav_item_icon' => 'fas fa-tachometer-alt',
    'sidebar_nav_item_text' => 'Dashboard',
    'sidebar_nav_item_url' => 'dashboard',

    /*
    |--------------------------------------------------------------------------
    | Sidebar Navigation
    |--------------------------------------------------------------------------
    |
    | Here you can change the sidebar navigation.
    |
    | For detailed instructions you can look the "Sidebar Navigation" section up at
    | https://almsaeedstudio.com/themes/AdminLTE/documentation/index.html
    |
    */

    'menu' => [
        [
            'text' => 'blog',
            'url'  => 'admin/blog',
            'can'  => 'manage-blog',
        ],
        [
            'text' => 'Dashboard',
            'route' => 'dashboard',
            'icon' => 'fas fa-tachometer-alt',
            'active' => ['dashboard'],
        ],
        [
            'text'    => 'Módulos',
            'icon'    => 'fas fa-cogs',
            'submenu' => [
                [
                    'text' => 'Usuarios',
                    'route'  => 'users.index',
                    'icon' => 'fas fa-users',
                    'middleware' => 'role:admin',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    |
    | Here you can change the livewire configuration.
    |
    | For detailed instructions you can look the "Livewire" section up at
    | https://almsaeedstudio.com/themes/AdminLTE/documentation/index.html
    |
    */

    'livewire' => [
        'assets' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Other
    |--------------------------------------------------------------------------
    |
    | Here you can change the other configuration.
    |
    | For detailed instructions you can look the "Other" section up at
    | https://almsaeedstudio.com/themes/AdminLTE/documentation/index.html
    |
    */

    'other' => [
        'full_height_container' => false,
    ],
];
