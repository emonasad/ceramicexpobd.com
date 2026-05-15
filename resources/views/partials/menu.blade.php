<div id="sidebar" class="c-sidebar c-sidebar-fixed c-sidebar-lg-show">

    <div class="c-sidebar-brand d-md-down-none">
        <a class="c-sidebar-brand-full h4" href="#">
            Ceramicexpobd
        </a>
    </div>

    <ul class="c-sidebar-nav">
        <li class="c-sidebar-nav-item">
            <a href="{{ route('admin.home') }}" class="c-sidebar-nav-link">
                <i class="c-sidebar-nav-icon fas fa-fw fa-tachometer-alt">

                </i>
                {{ trans('global.dashboard') }}
            </a>
        </li>
        @can('user_management_access')
            <li
                class="c-sidebar-nav-dropdown {{ request()->is('admin/permissions*') ? 'c-show' : '' }} {{ request()->is('admin/roles*') ? 'c-show' : '' }} {{ request()->is('admin/users*') ? 'c-show' : '' }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-users c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.userManagement.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('permission_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route('admin.permissions.index') }}"
                                class="c-sidebar-nav-link {{ request()->is('admin/permissions') || request()->is('admin/permissions/*') ? 'c-active' : '' }}">
                                <i class="fa-fw fas fa-unlock-alt c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.permission.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('role_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route('admin.roles.index') }}"
                                class="c-sidebar-nav-link {{ request()->is('admin/roles') || request()->is('admin/roles/*') ? 'c-active' : '' }}">
                                <i class="fa-fw fas fa-briefcase c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.role.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('user_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route('admin.users.index') }}"
                                class="c-sidebar-nav-link {{ request()->is('admin/users') || request()->is('admin/users/*') ? 'c-active' : '' }}">
                                <i class="fa-fw fas fa-user c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.user.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan

        @can('slider_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route('admin.sliders.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/sliders') || request()->is('admin/sliders/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-sliders-h c-sidebar-nav-icon"></i>
                    Slider
                </a>
            </li>
        @endcan

        @can('user_management_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route('pages.home') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/home') || request()->is('admin/pages/home') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-home c-sidebar-nav-icon"></i>
                    Home Manage
                </a>
            </li>
            <li class="c-sidebar-nav-item">
                <a href="{{ route('pages.subscribe') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/subscribe') || request()->is('admin/pages/subscribe') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-envelope c-sidebar-nav-icon"></i>
                    Subscribe Manage
                </a>
            </li>

            <li class="c-sidebar-nav-item">
                <a href="{{ route('sponsors.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/sponsors/*') || request()->is('admin/pages/sponsors/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-handshake c-sidebar-nav-icon"></i>
                    Sponsors Manage
                </a>
            </li>

            <li
                class="c-sidebar-nav-dropdown {{ request()->is('admin/pages/exhibitors/*') || request()->is('admin/pages/floorplan/*') || request()->is('admin/pages/brochure/*') ? 'c-show' : '' }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-user c-sidebar-nav-icon">

                    </i>
                    Exhibitor Manage
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route('exhibitors.index') }}"
                            class="c-sidebar-nav-link {{ request()->is('admin/pages/exhibitors/*') ? 'c-active' : '' }}">
                            <i class="fa-fw fas fa-list c-sidebar-nav-icon"></i>
                            Exhibitors List
                        </a>
                    </li>
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route('floorplan.index') }}"
                            class="c-sidebar-nav-link {{ request()->is('admin/pages/floorplan/*') ? 'c-active' : '' }}">
                            <i class="fa-fw fas fa-list c-sidebar-nav-icon"></i>
                            Floor Plan
                        </a>
                    </li>
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route('brochure.index') }}"
                            class="c-sidebar-nav-link {{ request()->is('admin/pages/brochure') ? 'c-active' : '' }}">
                            <i class="fa-fw fas fa-list c-sidebar-nav-icon"></i>
                            Brochure
                        </a>
                    </li>
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route('exhibitorManual.index') }}"
                            class="c-sidebar-nav-link {{ request()->is('admin/pages/brochure') ? 'c-active' : '' }}">
                            <i class="fa-fw fas fa-list c-sidebar-nav-icon"></i>
                            Exhibitor Manual
                        </a>
                    </li>
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route('eventDirectory.index') }}"
                            class="c-sidebar-nav-link {{ request()->is('admin/pages/eventDirectory') ? 'c-active' : '' }}">
                            <i class="fa-fw fas fa-list c-sidebar-nav-icon"></i>
                            Event Directory
                        </a>
                    </li>
                </ul>
            </li>

            <li
                class="c-sidebar-nav-dropdown {{ request()->is('admin/pages/event/*') || request()->is('admin/pages/partners-and-associates/*') || request()->is('admin/pages/post-event/*') ? 'c-show' : '' }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-user c-sidebar-nav-icon">

                    </i>
                    Event Manage
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route('event.index') }}"
                            class="c-sidebar-nav-link {{ request()->is('admin/pages/event/*') ? 'c-active' : '' }}">
                            <i class="fa-fw fas fa-list c-sidebar-nav-icon"></i>
                            Event Pages
                        </a>
                    </li>
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route('partners-and-associates.index') }}"
                            class="c-sidebar-nav-link {{ request()->is('admin/pages/partners-and-associates/*') ? 'c-active' : '' }}">
                            <i class="fa-fw fas fa-list c-sidebar-nav-icon"></i>
                            Partners & Associates Pages
                        </a>
                    </li>
                    <li class="c-sidebar-nav-item">
                        <a href="{{ route('postEvent') }}"
                            class="c-sidebar-nav-link {{ request()->is('admin/pages/post-event/*') ? 'c-active' : '' }}">
                            <i class="fa-fw fas fa-list c-sidebar-nav-icon"></i>
                            Post Event
                        </a>
                    </li>
                </ul>
            </li>

            <li class="c-sidebar-nav-item">
                <a href="{{ route('speakers.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/speakers/*') || request()->is('admin/pages/speakers/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-users c-sidebar-nav-icon"></i>
                    Speakers
                </a>
            </li>
             <li class="c-sidebar-nav-item">
                <a href="{{ route('messages.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/message/*') || request()->is('admin/pages/message/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-users c-sidebar-nav-icon"></i>
                    Messages
                </a>
            </li>
            <li class="c-sidebar-nav-item">
                <a href="{{ route('seminar-topic.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/seminar-topic/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-tasks c-sidebar-nav-icon"></i>
                    Seminar Topic
                </a>
            </li>
            <li class="c-sidebar-nav-item">
                <a href="{{ route('video-gallery.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/video-gallery/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-tasks c-sidebar-nav-icon"></i>
                    Video Gallery
                </a>
            </li>
            <li class="c-sidebar-nav-item">
                <a href="{{ route('accommodation.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/accommodation/*') || request()->is('admin/pages/accommodation/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-users c-sidebar-nav-icon"></i>
                    Accommodation
                </a>
            </li>

            <li class="c-sidebar-nav-item">
                <a href="{{ route('venue-details.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/venu/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-tag c-sidebar-nav-icon"></i>
                    Venue Details Manage
                </a>
            </li>

            <li class="c-sidebar-nav-item">
                <a href="{{ route('news.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/news/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-newspaper c-sidebar-nav-icon"></i>
                    News Manage
                </a>
            </li>

            <li class="c-sidebar-nav-item">
                <a href="{{ route('gallery.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/gallery/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-images c-sidebar-nav-icon"></i>
                    Gallery Manage
                </a>
            </li>

            <li class="c-sidebar-nav-item">
                <a href="{{ route('registration.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/registration/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-users c-sidebar-nav-icon"></i>
                    Registration
                </a>
            </li>
            
            <li class="c-sidebar-nav-item">
                <a href="{{ route('seminar-registration.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/seminar-registration/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-users c-sidebar-nav-icon"></i>
                    Seminar Registration
                </a>
            </li>
            
            <li class="c-sidebar-nav-item">
                <a href="{{ route('foreign-registration.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/pages/foreign-registration/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-users c-sidebar-nav-icon"></i>
                    Foreign Registration
                </a>
            </li>
        @endcan

        @can('newslatter_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route('admin.newslatters.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/newslatters') || request()->is('admin/newslatters/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-envelope c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.newslatter.title') }}
                </a>
            </li>
        @endcan
        @can('blog_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route('admin.blogs.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/blogs') || request()->is('admin/blogs/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-th c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.blog.title') }}
                </a>
            </li>
        @endcan
        @can('platform_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route('admin.platforms.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/platforms') || request()->is('admin/platforms/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-sitemap c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.platform.title') }}
                </a>
            </li>
        @endcan

        @can('office_address_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route('admin.office-addresses.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/office-addresses') || request()->is('admin/office-addresses/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-map-marker c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.officeAddress.title') }}
                </a>
            </li>
        @endcan
        @can('contact_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route('admin.contacts.index') }}"
                    class="c-sidebar-nav-link {{ request()->is('admin/contacts') || request()->is('admin/contacts/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-file-signature c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.contact.title') }}
                </a>
            </li>
        @endcan
        @if (file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php')))
            @can('profile_password_edit')
                <li class="c-sidebar-nav-item">
                    <a class="c-sidebar-nav-link {{ request()->is('profile/password') || request()->is('profile/password/*') ? 'c-active' : '' }}"
                        href="{{ route('profile.password.edit') }}">
                        <i class="fa-fw fas fa-key c-sidebar-nav-icon">
                        </i>
                        {{ trans('global.change_password') }}
                    </a>
                </li>
            @endcan
        @endif
        <li class="c-sidebar-nav-item">
            <a href="#" class="c-sidebar-nav-link"
                onclick="event.preventDefault(); document.getElementById('logoutform').submit();">
                <i class="c-sidebar-nav-icon fas fa-fw fa-sign-out-alt">

                </i>
                {{ trans('global.logout') }}
            </a>
        </li>
    </ul>

</div>
