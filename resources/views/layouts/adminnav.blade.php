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

        <li class="{{ request()->routeIs('charts') ? 'active' : '' }}">
            <a href="{{ route('charts') }}">
                <i class="fa fa-chart-bar"></i> Charts
            </a>
        </li>

        <li class="{{ request()->routeIs('forms') ? 'active' : '' }}">
            <a href="{{ route('forms') }}">
                <i class="fa fa-edit"></i> Forms
            </a>
        </li>
        <li><a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse"> <i
                    class="fa fa-window-maximize"></i>Example dropdown </a>
            <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                <li><a href="#">Page</a></li>
                <li><a href="#">Page</a></li>
                <li><a href="#">Page</a></li>
            </ul>
        </li>
    </ul>
</nav>
