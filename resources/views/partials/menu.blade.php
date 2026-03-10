<aside class="main-sidebar sidebar-dark-primary elevation-4" style="min-height: 917px;">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
        <span class="brand-text font-weight-light">{{ trans('panel.site_title') }}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user (optional) -->

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("admin.home") ? "active" : "" }}" href="{{ route("admin.home") }}">
                        <i class="fas fa-fw fa-tachometer-alt nav-icon">
                        </i>
                        <p>
                            {{ trans('global.dashboard') }}
                        </p>
                    </a>
                </li>
                @can('user_management_access')
                    <li class="nav-item has-treeview {{ request()->is("admin/permissions*") ? "menu-open" : "" }} {{ request()->is("admin/roles*") ? "menu-open" : "" }} {{ request()->is("admin/users*") ? "menu-open" : "" }} {{ request()->is("admin/user-accounts*") ? "menu-open" : "" }} {{ request()->is("admin/user-permission-access-modules*") ? "menu-open" : "" }} {{ request()->is("admin/user-types*") ? "menu-open" : "" }} {{ request()->is("admin/institute-accounts*") ? "menu-open" : "" }} {{ request()->is("admin/native-accounts*") ? "menu-open" : "" }} {{ request()->is("admin/sikkha-officer-accounts*") ? "menu-open" : "" }} {{ request()->is("admin/sms-teacher*")  ? "menu-open" : "" }}">
                        <a class="nav-link nav-dropdown-toggle {{ request()->is("admin/permissions*") ? "active" : "" }} {{ request()->is("admin/roles*") ? "active" : "" }} {{ request()->is("admin/users*") ? "active" : "" }} {{ request()->is("admin/user-accounts*") ? "active" : "" }} {{ request()->is("admin/user-permission-access-modules*") ? "active" : "" }} {{ request()->is("admin/user-types*") ? "active" : "" }} {{ request()->is("admin/institute-accounts*") ? "active" : "" }} {{ request()->is("admin/native-accounts*") ? "active" : "" }} {{ request()->is("admin/sikkha-officer-accounts*") ? "active" : "" }} {{ request()->is("admin/sms-teacher*")  ? "active" : "" }}" href="#">
                            <i class="fa-fw nav-icon fas fa-users">

                            </i>
                            <p>
                                {{ trans('cruds.userManagement.title') }}
                                <i class="right fa fa-fw fa-angle-left nav-icon"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @can('permission_access')
                                <li class="nav-item">
                                    <a href="{{ route("admin.permissions.index") }}" class="nav-link {{ request()->is("admin/permissions") || request()->is("admin/permissions/*") ? "active" : "" }}">
                                        <i class="fa-fw nav-icon fas fa-unlock-alt">

                                        </i>
                                        <p>
                                            {{ trans('cruds.permission.title') }}
                                        </p>
                                    </a>
                                </li>
                            @endcan
                            @can('role_access')
                                <li class="nav-item">
                                    <a href="{{ route("admin.roles.index") }}" class="nav-link {{ request()->is("admin/roles") || request()->is("admin/roles/*") ? "active" : "" }}">
                                        <i class="fa-fw nav-icon fas fa-briefcase">

                                        </i>
                                        <p>
                                            {{ trans('cruds.role.title') }}
                                        </p>
                                    </a>
                                </li>
                            @endcan
                            @can('user_access')
                                <li class="nav-item">
                                    <a href="{{ route("admin.users.index") }}" class="nav-link {{ request()->is("admin/users") || request()->is("admin/users/*") ? "active" : "" }}">
                                        <i class="fa-fw nav-icon fas fa-user">

                                        </i>
                                        <p>
                                            {{ trans('cruds.user.title') }}
                                        </p>
                                    </a>
                                </li>
                            @endcan
                            @can('user_account_access')
                                <li class="nav-item">
                                    <a href="{{ route("admin.user-accounts.index") }}" class="nav-link {{ request()->is("admin/user-accounts") || request()->is("admin/user-accounts/*") ? "active" : "" }}">
                                        <i class="fa-fw nav-icon fas fa-cogs">

                                        </i>
                                        <p>
                                            {{ trans('cruds.userAccount.title') }}
                                        </p>
                                    </a>
                                </li>
                            @endcan
                            @can('institute_account_access')
                                <li class="nav-item">
                                    <a href="{{ route("admin.user_institute") }}" class="nav-link {{ request()->is("admin/institute-accounts") || request()->is("admin/institute-accounts/*") ? "active" : "" }}">
                                        <i class="fa-fw nav-icon fas fa-cogs">

                                        </i>
                                        <p>
                                            {{-- Institute Account --}}
                                            {{ trans('cruds.instituteAccount.title') }}
                                        </p>
                                    </a>
                                </li>
                            @endcan
                            @can('native_account_access')
                                <li class="nav-item">
                                    <a href="{{ route("admin.user_native") }}" class="nav-link {{ request()->is("admin/native-accounts") || request()->is("admin/native-accounts/*") ? "active" : "" }}">
                                        <i class="fa-fw nav-icon fas fa-cogs">

                                        </i>
                                        <p>
                                            {{-- Native Account --}}
                                            {{ trans('cruds.nativeAccount.title') }}
                                        </p>
                                    </a>
                                </li>
                            @endcan
                            @can('user_account_access')
                                <li class="nav-item">
                                    <a href="{{ route("admin.sikkha-officer-accounts.index") }}" class="nav-link {{ request()->is("admin/sikkha-officer-accounts") || request()->is("admin/sikkha-officer-accounts/*") ? "active" : "" }}">
                                        <i class="fa-fw nav-icon fas fa-cogs"></i>
                                        <p>
                                            Sikkha Officer Account
                                        </p>
                                    </a>
                                </li>
                            @endcan
                            @can('user_account_access')
                                <li class="nav-item">
                                    <a href="{{ route("admin.board-officer-accounts.index") }}" class="nav-link {{ request()->is("admin/sikkha-officer-accounts") || request()->is("admin/sikkha-officer-accounts/*") ? "active" : "" }}">
                                        <i class="fa-fw nav-icon fas fa-cogs"></i>
                                        <p>
                                            Board Officer Account
                                        </p>
                                    </a>
                                </li>
                            @endcan
                            @can('sms_account_access')
                                <li class="nav-item">
                                    <a href="{{ route("admin.teacher_send_sms") }}" class="nav-link {{ request()->is("admin/sms-teacher") || request()->is("admin/sms-teacher/*") || request()->is("admin/sms-teacher-list") || request()->is("admin/sms-teacher-list/*")  ? "active" : "" }}">
                                        <i class="fa-fw nav-icon fas fa-cogs">

                                        </i>
                                        <p>
                                            {{-- sms Account --}}
                                            <!-- {{ trans('cruds.nativeAccount.title') }} -->
                                            SMS Account
                                        </p>
                                    </a>
                                </li>
                            @endcan
                            @can('user_permission_access_module_access')
                                <li class="nav-item">
                                    <a href="{{ route("admin.user-permission-access-modules.index") }}" class="nav-link {{ request()->is("admin/user-permission-access-modules") || request()->is("admin/user-permission-access-modules/*") ? "active" : "" }}">
                                        <i class="fa-fw nav-icon fas fa-cogs">

                                        </i>
                                        <p>
                                            {{ trans('cruds.userPermissionAccessModule.title') }}
                                        </p>
                                    </a>
                                </li>
                            @endcan
                            @can('user_type_access')
                                <li class="nav-item">
                                    <a href="{{ route("admin.user-types.index") }}" class="nav-link {{ request()->is("admin/user-types") || request()->is("admin/user-types/*") ? "active" : "" }}">
                                        <i class="fa-fw nav-icon fas fa-cogs">

                                        </i>
                                        <p>
                                            {{ trans('cruds.userType.title') }}
                                        </p>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcan
                <li class="nav-item">
                    <a href="{{route('admin.send_notice_app')}}" class="nav-link">
                        <p>
                            <i class="fas fa-paper-plane nav-icon"></i>
                            <p>{{ trans('global.send_notice') }}</p>
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{route('admin.landing-page-slider.index')}}" class="nav-link">
                        <p>
                            <i class="fas fa-paper-plane nav-icon"></i>
                            <p>{{ trans('global.landing_page_slider') }}</p>
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{route('admin.institutes-categories.index')}}" class="nav-link">
                        <p>
                            <i class="fas fa-paper-plane nav-icon"></i>
                            <p>Add Institute Category</p>
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{route('admin.boards.index')}}" class="nav-link">
                        <p>
                            <i class="fas fa-paper-plane nav-icon"></i>
                            <p>Add Board</p>
                        </p>
                    </a>
                </li>

               
                @can('log_access')
                    <li class="nav-item">
                        <a href="{{ route("admin.logs.index") }}" class="nav-link {{ request()->is("admin/logs") || request()->is("admin/logs/*") ? "active" : "" }}">
                            <i class="fa-fw nav-icon fas fa-history">

                            </i>
                            <p>
                                {{ trans('cruds.log.title') }}
                            </p>
                        </a>
                    </li>
                @endcan
                @can('log_access')
                    <li class="nav-item">
                        <a href="{{ route("admin.sms-logs.index") }}" class="nav-link {{ request()->is("admin/sms-logs") || request()->is("admin/sms-logs/*") ? "active" : "" }}">
                            <i class="fa-fw nav-icon fas fa-history">

                            </i>
                            <p>
                                <!-- {{ trans('cruds.log.title') }} -->
                                  Sms Logs
                            </p>
                        </a>
                    </li>
                @endcan
                @if(file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php')))
                    @can('profile_password_edit')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('profile/password') || request()->is('profile/password/*') ? 'active' : '' }}" href="{{ route('profile.password.edit') }}">
                                <i class="fa-fw fas fa-key nav-icon">
                                </i>
                                <p>
                                    {{ trans('global.change_password') }}
                                </p>
                            </a>
                        </li>
                    @endcan
                @endif
                

                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logoutform').submit();">
                        <p>
                            <i class="fas fa-fw fa-sign-out-alt nav-icon">

                            </i>
                            <p>{{ trans('global.logout') }}</p>
                        </p>
                    </a>
                </li>

               
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
