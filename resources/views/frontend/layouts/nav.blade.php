<nav class="main-header navbar navbar-expand bg-white border-bottom container-fluid">
    <div class="container">

        <div class="navbar-nav">
            <div class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#">
                    <i id="sidebarToggle" class="fa fa-bars fa-2x"></i>
                    <i id="sidebarClose" class="fa fa-times fa-2x"></i>
                </a>
            </div>
        </div>
        <div class="dashboard-nav">
            <div class="dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    {{ strtoupper(app()->getLocale()) }}
                </a>
                <div class="dropdown-menu dashboard-nav-list">
                    @foreach(config('panel.available_languages') as $langLocale => $langName)
                    <a class="dropdown-item" href="{{ url()->current() }}?change_language={{ $langLocale }}">{{ strtoupper($langLocale) }} ({{ $langName }})</a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</nav>
<style>
    .dashboard-nav {
        margin-left: auto;
    }

    .dashboard-nav-list {
        right: 0;
    }
</style>