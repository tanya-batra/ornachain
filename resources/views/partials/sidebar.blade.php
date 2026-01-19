<div class="sidebar-area" id="sidebar-area">
    <div class="logo position-relative">
        <a href="index" class="d-block text-decoration-none position-relative">
            <img src="{{ asset('assets/images/logo-icon.png') }}" alt="logo-icon">
            <span class="logo-text fw-bold text-dark">Trezo</span>
        </a>
        <button
            class="sidebar-burger-menu bg-transparent p-0 border-0 opacity-0 z-n1 position-absolute top-50 end-0 translate-middle-y"
            id="sidebar-burger-menu">
            <i data-feather="x"></i>
        </button>
    </div>

    <aside id="layout-menu" class="layout-menu menu-vertical menu active" data-simplebar>
        <ul class="menu-inner">
            <li class="menu-title small text-uppercase">
                <span class="menu-title-text">Dashboard</span>
            </li>

            @if(isset($permissions['dashboard']) && $permissions['dashboard']->view)
                <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'open' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"
                        class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="material-symbols-outlined menu-icon">dashboard</span>
                        <span class="title">Dashboard</span>
                    </a>
                </li>
            @endif

            @php
                $showRolePermissionMenu = ($permissions['rolepermission']->view ?? 0)
                    || ($permissions['admin_user']->view ?? 0);
            @endphp
            @if($showRolePermissionMenu)
                <li class="menu-title small text-uppercase">
                    <span class="menu-title-text">Role Permission</span>
                </li>
                <li
                    class="menu-item {{ request()->routeIs('admin.role.*') || request()->routeIs('admin.admin_user.*') ? 'open' : '' }}">
                    <a href="javascript:void(0);"
                        class="menu-link menu-toggle {{ request()->routeIs('admin.role.*') || request()->routeIs('admin.admin_user.*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined menu-icon">folder_open</span>
                        <span class="title">Role Permission</span>
                    </a>

                    <ul class="menu-sub">
                        @if(isset($permissions['roles']) && $permissions['roles']->view)
                            <li class="menu-item">
                                <a href="{{ route('admin.role.index') }}"
                                    class="menu-link {{ request()->routeIs('admin.role.*') ? 'active' : '' }}">
                                    Role
                                </a>
                            </li>
                        @endif

                        @if(isset($permissions['adminusers']) && $permissions['adminusers']->view)
                            <li class="menu-item">
                                <a href="{{ route('admin.admin_user.index') }}"
                                    class="menu-link {{ request()->routeIs('admin.admin_user.*') ? 'active' : '' }}">
                                    Admin User
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            @php
                $showDynamicPagePermissionMenu = ($permissions['dynamicpages']->view ?? 0);
            @endphp
            @if($showDynamicPagePermissionMenu)
                <li class="menu-title small text-uppercase">
                    <span class="menu-title-text">Dynamic Module Generator</span>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.generator.index') ? 'open' : '' }}">
                    <a href="{{ route('admin.generator.index') }}"
                        class="menu-link {{ request()->routeIs('admin.generator.index') ? 'active' : '' }}">
                        <span class="material-symbols-outlined menu-icon">auto_fix_high</span>
                        <span class="title">Generator</span>
                    </a>
                </li>
            @endif
            @php
                $showMasterPermissionMenu = ($permissions['master']->view ?? 0)
                    || ($permissions['genre']->view ?? 0) || ($permissions['artists']->view ?? 0);
            @endphp
            @if($showMasterPermissionMenu)
                <li class="menu-title small text-uppercase">
                    <span class="menu-title-text">Master</span>
                </li>
                <li
                    class="menu-item {{ request()->routeIs('admin.master.*') || request()->routeIs('admin.admin_user.*') ? 'open' : '' }}">
                    <a href="javascript:void(0);"
                        class="menu-link menu-toggle {{ request()->routeIs('admin.master.*') || request()->routeIs('admin.admin_user.*') ? 'active' : '' }}">
                        <span class="material-symbols-outlined menu-icon">folder_open</span>
                        <span class="title">Master</span>
                    </a>

                    <ul class="menu-sub">

                        @if(isset($permissions['category']) && $permissions['category']->view)
                            <li class="menu-item {{ request()->routeIs('admin.master.category.*') ? 'open' : '' }}">
                                <a href="{{ route('admin.master.category.index') }}"
                                    class="menu-link {{ request()->routeIs('admin.master.category.*') ? 'active' : '' }}">
                                    <span class="title">Category</span>
                                </a>
                            </li>
                        @endif

                        @if(isset($permissions['subcategory']) && $permissions['subcategory']->view)
                            <li class="menu-item {{ request()->routeIs('admin.master.subcategory.*') ? 'open' : '' }}">
                                <a href="{{ route('admin.master.subcategory.index') }}"
                                    class="menu-link {{ request()->routeIs('admin.master.subcategory.*') ? 'active' : '' }}">
                                    <span class="title">Sub Category</span>
                                </a>
                            </li>
                        @endif
                        @if(isset($permissions['subsubcategory']) && $permissions['subsubcategory']->view)
                            <li class="menu-item {{ request()->routeIs('admin.master.subsubcategory.*') ? 'open' : '' }}">
                                <a href="{{ route('admin.master.subsubcategory.index') }}"
                                    class="menu-link {{ request()->routeIs('admin.master.subsubcategory.*') ? 'active' : '' }}">
                                    <span class="title">Sub SubCategory</span>
                                </a>
                            </li>
                        @endif
                        @if(isset($permissions['size']) && $permissions['size']->view)
                            <li class="menu-item {{ request()->routeIs('admin.master.size.*') ? 'open' : '' }}">
                                <a href="{{ route('admin.master.size.index') }}"
                                    class="menu-link {{ request()->routeIs('admin.master.size.*') ? 'active' : '' }}">
                                    <span class="title">Size</span>
                                </a>
                            </li>
                        @endif
                        @if(isset($permissions['color']) && $permissions['color']->view)
                            <li class="menu-item {{ request()->routeIs('admin.master.color.*') ? 'open' : '' }}">
                                <a href="{{ route('admin.master.color.index') }}"
                                    class="menu-link {{ request()->routeIs('admin.master.color.*') ? 'active' : '' }}">
                                    <span class="title">Color</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

        </ul>

        @if(isset($permissions['product']) && $permissions['product']->view)
            <li class="menu-item {{ request()->routeIs('admin.product.*') ? 'open' : '' }}">
                <a href="{{ route('admin.product.index') }}"
                    class="menu-link {{ request()->routeIs('admin.product.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined menu-icon">inventory_2</span>
                    <span class="title">Product</span>
                </a>
            </li>
        @endif
        @if(isset($permissions['order']) && $permissions['order']->view)
            <li class="menu-item {{ request()->routeIs('admin.order.*') ? 'open' : '' }}">
                <a href="{{ route('admin.order.index') }}"
                    class="menu-link {{ request()->routeIs('admin.order.*') ? 'active' : '' }}">
                       <span class="material-symbols-outlined menu-icon">shopping_cart</span>
                    <span class="title">Order</span>
                </a>
            </li>
        @endif
        {{-- @if(isset($permissions['websiteuser']) && $permissions['websiteuser']->view)
            <li class="menu-item {{ request()->routeIs('admin.websiteuser.*') ? 'open' : '' }}">
                <a href="{{ route('admin.websiteuser.index') }}"
                    class="menu-link {{ request()->routeIs('admin.websiteuser.*') ? 'active' : '' }}">
                       <span class="material-symbols-outlined menu-icon">shopping_cart</span>
                    <span class="title">Web Site User</span>
                </a>
            </li>
        @endif --}}

        @if(isset($permissions['banner']) && $permissions['banner']->view)
            <li class="menu-item {{ request()->routeIs('admin.banner.*') ? 'open' : '' }}">
                <a href="{{ route('admin.banner.index') }}"
                    class="menu-link {{ request()->routeIs('admin.banner.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined menu-icon">auto_fix_high</span>
                    <span class="title">Banner</span>
                </a>
            </li>
        @endif


    </aside>
</div>
