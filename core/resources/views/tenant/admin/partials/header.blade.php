<!doctype html>
<html lang="{{ \App\Facades\GlobalLanguage::default_slug() }}" dir="{{ \App\Facades\GlobalLanguage::custom_default_dir() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- header for PWA -->
    @yield('pwa-header')

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @if(!request()->routeIs('tenant.home'))
            @yield('title')  -
        @endif
        {{get_static_option('site_title',__('Xgenious'))}}
        @if(!empty(get_static_option('site_tag_line')))
            - {{get_static_option('site_tag_line')}}
        @endif
    </title>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Urbanist:wght@400;500;600;700&display=swap" rel="stylesheet">
    {!! render_favicon_by_id(get_static_option('site_favicon')) !!}

    <!-- Keep: required vendor CSS (Bootstrap base needed for modals/components in inner pages) -->
    <link href="{{ global_asset('assets/landlord/admin/css/landlord.bundle.base.css') }}" rel="stylesheet">
    <link href="{{ global_asset('assets/landlord/admin/css/materialdesignicons.min.css') }}" rel="stylesheet">
    <link href="{{ global_asset('assets/common/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ global_asset('assets/common/css/flatpickr.min.css') }}" rel="stylesheet">
    <link href="{{ global_asset('assets/landlord/frontend/css/line-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ global_asset('assets/common/css/toastr.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{global_asset('assets/tenant/frontend/css/flaticon.css')}}">
    <link rel="stylesheet" href="{{global_asset('assets/new-landlord/css/tablar-icon.css')}}">
    <link rel="stylesheet" href="{{global_asset('assets/common/css/custom-style.css')}}">

    <link rel="stylesheet" href="{{global_asset('assets/tenant/backend/css/module-fix-style.css')}}">

    <!-- dark mode css  -->
    @if(!empty(get_static_option('dark_mode_for_admin_panel')))
        <link href="{{ global_asset('assets/landlord/admin/css/dark-mode.css') }}" rel="stylesheet">
    @endif

    <!-- rtl mode -->
    @if(\App\Enums\LanguageEnums::getdirection(get_user_lang_direction()) === 'rtl')
        <link href="{{ global_asset('assets/landlord/admin/css/rtl.css') }}" rel="stylesheet">
    @endif

    <!-- Tailwind CSS via browser CDN -->
    <script src="{{global_asset('assets/new-landlord/js/tailwind_browser.js')}}"></script>
    <script src="{{global_asset('assets/new-landlord/js/tailwind-config.js')}}"></script>

    <!-- Admin Panel New Asset System -->
    <link rel="stylesheet" href="{{global_asset('assets/new-landlord/admin/css/app.css')}}">
    <link rel="stylesheet" href="{{global_asset('assets/new-landlord/admin/css/components/actions.css')}}">
    <link rel="stylesheet" href="{{global_asset('assets/new-landlord/admin/css/components/widgets.css')}}">

    @yield('style')
</head>

<body class="font-inter antialiased">
<!-- Mobile sidebar overlay -->
<div class="sidebar-overlay" onclick="closeSidebar()"></div>

<div class="flex h-screen overflow-hidden">
    @include('tenant.admin.partials.sidebar')

    <div class="admin-content flex-1 flex flex-col overflow-hidden lg:ml-60 transition-all duration-300">
        @include('tenant.admin.partials.topbar')
