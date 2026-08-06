{{-- ===== OLD BOOTSTRAP SIDEBAR — commented out =====
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav sticky-top bg-sidebar-color">
        <li class="nav-item nav-profile">
            <a href="#" class="nav-link">
                <div class="nav-profile-image">
                    ... profile image ...
                    <span class="login-status online"></span>
                </div>
                <div class="nav-profile-text d-flex flex-column">
                    <span class="font-weight-bold mb-2">{{auth('admin')->user()->name}}</span>
                    <span class="text-secondary text-small">{{auth('admin')->user()->username}}</span>
                </div>
            </a>
        </li>
        <li class="nav-item my-2 search-container">
            <div class="search-wrapper">
                <input class="global-search-input form-control border-1 mb-2" id="menuSearch" type="text"
                    placeholder="Search..">
            </div>
        </li>
    </ul>
    <ul class="nav">
        {!! \App\Facades\LandlordAdminMenu::render_sidebar_menus() !!}
        <div id="noResults" class="no-results d-none text-center text-muted p-3">
            <i class="mdi mdi-magnify"></i>
            <p>{{__('No menu items found')}}</p>
        </div>
    </ul>
</nav>
===== END OLD BOOTSTRAP SIDEBAR ===== --}}

<!-- Collapsed Sidebar Flyout Styles -->
<style>
.admin-sidebar .nav > .nav-item > .nav-flyout { display: none; }
.sidebar-collapsed .admin-sidebar .nav > .nav-item > .nav-flyout {
    display: block; position: fixed; left: 4.5rem; top: var(--nf-top, 0px);
    z-index: 9999; min-width: 195px;
    background: var(--color-bg-surface, #ffffff);
    border: 1px solid var(--color-border-main, #e0f0f0);
    border-radius: 0 8px 8px 0;
    box-shadow: 4px 6px 24px rgba(0,0,0,.12); padding: 4px 0;
    opacity: 0; pointer-events: none; transition: opacity .14s ease;
}
.sidebar-collapsed .admin-sidebar .nav > .nav-item.nf-open > .nav-flyout {
    opacity: 1; pointer-events: auto;
}
.nav-flyout .nf-header {
    padding: 8px 16px; font-size: 12px; font-weight: 700;
    color: var(--color-text-dark, #111827);
    border-bottom: 1px solid var(--color-border-subtle, #edf9f9);
    white-space: nowrap;
}
.nav-flyout .nf-link {
    display: flex; align-items: center; gap: 8px; padding: 7px 16px;
    font-size: 13px; color: var(--color-text-muted, #6b7280);
    text-decoration: none; white-space: nowrap;
    transition: background .12s, color .12s;
}
.nav-flyout .nf-link:hover {
    background: var(--color-bg-muted, #edf9f9);
    color: var(--color-primary, #2d6a4f);
}
.nav-flyout .nf-link.nf-active {
    color: var(--color-primary, #2d6a4f); font-weight: 700;
}
.nav-flyout .nf-link.nf-solo {
    font-weight: 600; color: var(--color-text-dark, #111827);
}
.nav-flyout .nf-dot {
    width: 5px; height: 5px; border-radius: 50%;
    background: currentColor; flex-shrink: 0; opacity: .6;
}
</style>

<!-- Editorial Sidebar -->
<aside
    class="admin-sidebar fixed left-0 top-0 h-full w-60 bg-sidebar  z-40 flex flex-col transition-transform duration-300"
    id="adminSidebar">

    <!-- Sidebar Header: Logo & Brand -->
    <div class="flex items-center gap-3 mx-auto px-1 flex-shrink-0 h-16 border-b border-main">
        <a href="{{route('landlord.admin.home')}}" class="flex items-center gap-3">
            @php
                $logo_type = !empty(get_static_option('dark_mode_for_admin_panel')) ? 'site_white_logo' : 'site_logo';
            @endphp
            <span class="sidebar-menu-text flex items-center gap-2.5">
                {!! render_image_markup_by_attachment_id(get_static_option('site_favicon'), 'w-9 h-9 rounded-xl') !!}
                <span>
                    <span
                        class="block text-sm font-bold text-dark leading-tight">{{get_static_option('site_title', __('Admin'))}}</span>
{{--                    <span--}}
{{--                        class="block text-[10px] font-semibold text-subtle uppercase tracking-[0.12em]">{{get_static_option('site_tag_line', __('Admin Panel'))}}</span>--}}
                </span>
            </span>
            <span class="sidebar-collapsed-logo hidden">
                {!! render_image_markup_by_attachment_id(get_static_option('site_favicon'), 'h-8 w-8 rounded-lg') !!}
            </span>
        </a>
        <button onclick="closeSidebar()"
            class="lg:hidden p-1.5 rounded-lg text-subtle hover:bg-muted transition-colors ml-auto">
            <i class="mdi mdi-close text-lg"></i>
        </button>
    </div>

    <!-- Scrollable Menu Area -->
    <div class="flex-1 overflow-y-auto sidebar-scroll">
        <ul class="nav">
            {!! \App\Facades\LandlordAdminMenu::render_sidebar_menus() !!}
        </ul>

        <div id="noResults" class="hidden text-center text-subtle py-8">
            <i class="mdi mdi-magnify-close text-3xl mb-2 block"></i>
            <p class="text-sm">{{__('No menu items found')}}</p>
        </div>
    </div>

    <!-- Bottom Section -->
    <div class="flex-shrink-0  pb-5 py-2 sidebar-menu-text border-t">
        <!-- Create New Entry Button -->


        <!-- Support -->
        <a href="{{route('landlord.homepage')}}" target="_blank"
            class="flex items-center gap-3 px-5 py-2 text-sm text-muted hover:text-dark hover:bg-muted transition-colors">
            <i class="mdi mdi-open-in-new text-lg"></i>
            <span>{{__('Visit Website')}}</span>
        </a>

        <!-- Sign Out -->
        <a href="#"
            onclick="event.preventDefault(); document.getElementById('sidebar_logout_btn').dispatchEvent(new MouseEvent('click'));"
            class="flex items-center gap-3 px-5 py-2 text-sm text-muted hover:text-danger hover:bg-danger-soft transition-colors">
            <i class="mdi mdi-logout text-lg"></i>
            <span>{{__('Sign Out')}}</span>
            <form id="sidebar-logout-form" action="{{ route('landlord.admin.logout') }}" method="POST" class="hidden">
                @csrf
                <button class="hidden" type="submit" id="sidebar_logout_btn"></button>
            </form>
        </a>
    </div>
</aside>

<!-- Collapsed Sidebar Flyout Script -->
<script>
(function () {
    function escHtml(s) {
        return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function buildFlyout(navItem) {
        var trigger = navItem.querySelector(':scope > button, :scope > a');
        if (!trigger) return null;
        var labelEl = trigger.querySelector('.menu-title');
        var label = labelEl ? labelEl.textContent.trim() : '';
        if (!label) return null;

        var subItems = [];
        var collapse = navItem.querySelector(':scope > .submenu-collapse');
        if (collapse) {
            collapse.querySelectorAll('li.nav-item > a').forEach(function (a) {
                var t = a.querySelector('.menu-title');
                if (t && t.textContent.trim()) {
                    subItems.push({
                        href: a.getAttribute('href') || '#',
                        label: t.textContent.trim(),
                        active: a.classList.contains('font-bold')
                    });
                }
            });
        }

        var html = '';
        if (subItems.length) {
            html += '<div class="nf-header">' + escHtml(label) + '</div>';
            subItems.forEach(function (s) {
                html += '<a href="' + escHtml(s.href) + '" class="nf-link' + (s.active ? ' nf-active' : '') + '">'
                     + '<span class="nf-dot"></span>' + escHtml(s.label) + '</a>';
            });
        } else {
            var href = trigger.getAttribute('href');
            if (!href || href === '#') return null;
            html += '<a href="' + escHtml(href) + '" class="nf-link nf-solo">' + escHtml(label) + '</a>';
        }

        var div = document.createElement('div');
        div.className = 'nav-flyout';
        div.innerHTML = html;
        return div;
    }

    function initFlyouts() {
        var sidebar = document.getElementById('adminSidebar');
        if (!sidebar) return;

        sidebar.querySelectorAll('.nav > .nav-item').forEach(function (item) {
            var flyout = buildFlyout(item);
            if (!flyout) return;
            item.appendChild(flyout);

            function updateTop() {
                var top = Math.round(item.getBoundingClientRect().top);
                var flyoutH = flyout.scrollHeight || 200;
                var maxTop = window.innerHeight - flyoutH - 8;
                if (top > maxTop) top = maxTop;
                if (top < 4) top = 4;
                item.style.setProperty('--nf-top', top + 'px');
            }

            // Show on mouseenter
            item.addEventListener('mouseenter', function () {
                updateTop();
                item.classList.add('nf-open');
            });

            // Hide on mouseleave — but NOT if moving into the flyout
            item.addEventListener('mouseleave', function (e) {
                var to = e.relatedTarget;
                if (to && (to === flyout || flyout.contains(to))) return;
                item.classList.remove('nf-open');
            });

            // Hide when mouse leaves the flyout
            flyout.addEventListener('mouseleave', function () {
                item.classList.remove('nf-open');
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initFlyouts);
    } else {
        initFlyouts();
    }
})();
</script>
