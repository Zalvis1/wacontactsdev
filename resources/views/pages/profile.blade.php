<x-app-layout>

    <style>
        body {
            background-color: #f5f5f5;
        }
    </style>
    </head>

    <body>
        <div class="content">
             <!-- Breadcrumb-->
            <div class="container-fluid">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item text-success">Profile </li>
                </ul>
            </div>

            <div class="flex items-center justify-between">

                <button class="btn btn-success" onclick="history.back();" >
                    <i class="fas fa-arrow-left" ></i> Go Back
                </button>

                <p>Manage Profile</p>
            </div><br>

            <a class="d-block accordion" href="{{ route('profile.edit') }}">
                <span><i class="fa-solid fa-user"></i> Edit Profile</span>
                <i class="fas fa-chevron-right"></i>
            </a>
            <br>

            <a href="https://t.me/+2347089837965" class="accordion d-block">
                <span><i class="fa-brands fa-drupal"></i> Contact Support</span>
                <i class="fas fa-chevron-right"></i>
            </a>
            <br>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-danger" type="submit">Logout</button>
            </form>
        </div>
</x-app-layout>
