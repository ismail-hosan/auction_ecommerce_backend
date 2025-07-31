<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item mr-auto">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <span class="brand-logo">
                        <img src="{{ asset($setting?->logo ?? 'backend/app-assets/images/logo/logo.png') }}"
                            alt="{{ $setting?->title ?? 'Admin Panel' }}">
                    </span>
                    <h2 class="brand-text">{{ $setting?->title ?? 'Admin Panel' }}</h2>
                </a>
            </li>
            <li class="nav-item nav-toggle">
                <a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse">
                    <i class="d-block d-xl-none text-primary toggle-icon font-medium-4" data-feather="x"></i>
                    <i class="d-none d-xl-block collapse-toggle-icon font-medium-4 text-primary" data-feather="disc"
                        data-ticon="disc"></i>
                </a>
            </li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <!-- Dashboard -->
            <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('dashboard') }}">
                    <i data-feather="home"></i>
                    <span class="menu-title text-truncate">Dashboard</span>
                </a>
            </li>

            <!-- CMS -->
            <li class="nav-item has-sub {{
    request()->routeIs('admin.cms.*') ||
    request()->routeIs('cms.about-page.*')
            }}">
                <a class="d-flex align-items-center" href="#">
                    <i data-feather="settings"></i>
                    <span class="menu-title text-truncate">CMS</span>
                </a>
                <ul class="menu-content">
                    <!-- About Us Section -->
                    <li class="has-sub {{ 
                        request()->routeIs('admin.cms.about-page.*') ? 'open sidebar-group-active' : '' 
                    }}">
                        <a class="d-flex align-items-center" href="#">
                            <i data-feather="info"></i>
                            <span class="menu-item text-truncate">About Us</span>
                        </a>
                        <ul class="menu-content">
                            <li class="{{ request()->routeIs('admin.cms.about-page.about-one') ? 'active' : '' }}">
                                <a class="d-flex align-items-center"
                                    href="{{ route('admin.cms.about-page.about-one') }}">
                                    <i data-feather="server"></i>
                                    <span class="menu-item text-truncate">About Section 1</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('admin.cms.about-page.about-two') ? 'active' : '' }}">
                                <a class="d-flex align-items-center"
                                    href="{{ route('admin.cms.about-page.about-two') }}">
                                    <i data-feather="server"></i>
                                    <span class="menu-item text-truncate">About Section 2</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('admin.cms.about-page.about-three') ? 'active' : '' }}">
                                <a class="d-flex align-items-center"
                                    href="{{ route('admin.cms.about-page.about-three') }}">
                                    <i data-feather="server"></i>
                                    <span class="menu-item text-truncate">About Section 3</span>
                                </a>
                            </li>
                            <li class="{{ request()->routeIs('admin.cms.about-page.about-four') ? 'active' : '' }}">
                                <a class="d-flex align-items-center"
                                    href="{{ route('admin.cms.about-page.about-four') }}">
                                    <i data-feather="server"></i>
                                    <span class="menu-item text-truncate">About Section 4</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>

            <!-- Categories -->
            <li class="nav-item {{ request()->routeIs('admin.category.*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('admin.category.index') }}">
                    <i data-feather="layers"></i>
                    <span class="menu-title text-truncate">Categories</span>
                </a>
            </li>

            <!-- Products -->
            <li class="nav-item {{ request()->routeIs('admin.product.*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('admin.product.index') }}">
                    <i data-feather="package"></i>
                    <span class="menu-title text-truncate">Products</span>
                </a>
            </li>


            <!-- Banners -->
            <li class="nav-item {{ request()->routeIs('admin.banner.*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('admin.banner.index') }}">
                    <i data-feather="package"></i>
                    <span class="menu-title text-truncate">Banners</span>
                </a>
            </li>

            <!-- Users -->
            <li class="nav-item {{ request()->routeIs('user.list') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('user.list') }}">
                    <i data-feather="users"></i>
                    <span class="menu-title text-truncate">Users</span>
                </a>
            </li>

            <!-- Orders -->
            <li class="nav-item {{ request()->routeIs('order.list') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('order.list') }}">
                    <i data-feather="orders"></i>
                    <span class="menu-title text-truncate">Orders</span>
                </a>
            </li>

            <!-- FAQ -->
            <li class="nav-item {{ request()->routeIs('faq.*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('faq.index') }}">
                    <i data-feather="help-circle"></i>
                    <span class="menu-title text-truncate">FAQ</span>
                </a>
            </li>

            <!-- Suspicious Words -->
            <li class="nav-item {{ request()->routeIs('suspicious.*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('admin.suspicious.list') }}">
                    <i data-feather="help-circle"></i>
                    <span class="menu-title text-truncate">Suspicious Words</span>
                </a>
            </li>

            <!-- Suspicious Activity Monitor Words -->
            <li class="nav-item {{ request()->routeIs('suspicious_activity_monitor.*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('admin.suspicious_activity_monitor.list') }}">
                    <i data-feather="help-circle"></i>
                    <span class="menu-title text-truncate">Suspicious Activity Monitor</span>
                </a>
            </li>

            <!-- Settings Header -->
            <li class="navigation-header">
                <span>Settings</span>
                <i data-feather="more-horizontal"></i>
            </li>

            <!-- System Settings -->
            <li class="nav-item has-sub {{
    request()->routeIs('admin.setting.*') ||
    request()->routeIs('profile.*') ||
    request()->routeIs('dynamicpages.*') ? 'open active' : ''
            }}">
                <a class="d-flex align-items-center" href="#">
                    <i data-feather="settings"></i>
                    <span class="menu-title text-truncate">System Settings</span>
                    <span class="badge badge-light-success badge-pill ml-auto mr-2">3</span>
                </a>
                <ul class="menu-content">
                    <li class="{{ request()->routeIs('admin.setting') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('admin.setting') }}">
                            <i data-feather="server"></i>
                            <span class="menu-item text-truncate">System Configuration</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('profile') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('profile') }}">
                            <i data-feather="user"></i>
                            <span class="menu-item text-truncate">Profile Settings</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('dynamicpages.*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('dynamicpages.index') }}">
                            <i data-feather="file-text"></i>
                            <span class="menu-item text-truncate">Dynamic Pages</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Role Permissions -->
            <li class="nav-item has-sub {{
    request()->routeIs('admin.role.*') ||
    request()->routeIs('admin.permissions.*') ? 'open active' : ''
            }}">
                <a class="d-flex align-items-center" href="#">
                    <i data-feather="lock"></i>
                    <span class="menu-title text-truncate">Role & Permissions</span>
                </a>
                <ul class="menu-content">
                    <li class="{{ request()->routeIs('admin.role.*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('admin.role.list') }}">
                            <i data-feather="shield"></i>
                            <span class="menu-item text-truncate">Roles</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('admin.permissions.list') }}">
                            <i data-feather="key"></i>
                            <span class="menu-item text-truncate">Permissions</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('admin.role-assign.*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="#">
                            <i data-feather="users"></i>
                            <span class="menu-item text-truncate">Role Assignment</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</div>