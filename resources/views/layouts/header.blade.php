<header class="header">
    <div class="greeting">
        <img style="width: 40px !important" alt="User avatar" height="40"
            src="{{ asset('assets/images/male-avatar.png') }}" width="40" />
        <h1>
            Hi, {{ Auth::user()->username }}
        </h1>
    </div>
    <div class="points">
        <i class="fa-brands fa-drupal"></i>
        {{ number_format($wallet->balance, 0) }}P
    </div>


</header>
