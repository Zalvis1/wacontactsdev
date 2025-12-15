<nav id="sidebar">
    <div class="sidebar-header d-flex align-items-center">
        <div class="avatar"><img src="img/avatar-6.jpg" alt="..." class="img-fluid rounded-circle"></div>
        <div class="title">
            <h1 class="h5">Mark Stephen</h1>
            <p>Web Designer</p>
        </div>
    </div>
    <span class="heading">Main</span>
    <ul class="list-unstyled">
        <li class="{{ request()->routeIs('admin') ? 'active' : '' }}">
            <a href="{{ route('admin') }}">
                <i class="fa fa-home"></i> Home
            </a>
        </li>

        <li class="{{ request()->routeIs('tables') ? 'active' : '' }}">
            <a href="{{ route('tables') }}">
                <i class="fa fa-th"></i> Tables
            </a>
        </li>

        <li class="{{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
            <a href="{{ route('admin.users.index') }}">
                <i class="fa fa-chart-bar"></i> Users
            </a>
        </li>

        <li class="{{ request()->routeIs('forms') ? 'active' : '' }}">
            <a href="{{ route('forms') }}">
                <i class="fa fa-edit"></i> Notifications
            </a>
        </li>
        <li class="{{ request()->routeIs('admin.promotions.index') ? 'active' : '' }}">
            <a href="{{ route('admin.promotions.index') }}"> <i
                    class="fa fa-window-maximize"></i>Promotions</a>
        </li>
    </ul>
</nav>
