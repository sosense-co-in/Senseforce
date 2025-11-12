<div class="theme-loader">
<div class="ball-scale">
<div class='contain'>
<div class="ring">
<div class="frame"></div>
</div>
<div class="ring">
<div class="frame"></div>
</div>
<div class="ring">
<div class="frame"></div>
</div>
<div class="ring">
<div class="frame"></div>
</div>
<div class="ring">
<div class="frame"></div>
</div>
<div class="ring">
<div class="frame"></div>
</div>
<div class="ring">
<div class="frame"></div>
</div>
<div class="ring">
<div class="frame"></div>
</div>
<div class="ring">
<div class="frame"></div>
</div>
<div class="ring">
<div class="frame"></div>
</div>
</div>
</div>
</div>
<nav class="navbar header-navbar pcoded-header" header-theme="theme6">
        <div class="navbar-wrapper">
        <div class="navbar-logo">
        <a class="mobile-menu" id="mobile-collapse" href="#!">
        <i class="fas fa-bars"></i>
        </a>
        <a href="{{route('home')}}">
        {{-- <img class="img-fluid" src="/img/logo.jpg" alt="Theme-Logo" /> --}}
        <h5>SenseFox</h5>
        </a>
        <a class="mobile-options">
        <i class="fas fa-ellipsis-h"></i>
        </a>
        </div>
        <div class="navbar-container container-fluid">
        <ul class="nav-left">
         <li class="header-search">
        <div class="main-search morphsearch-search">
        <div class="input-group">
        <span class="input-group-addon search-close"><i class="fas fa-times"></i></span>
        <input type="text" class="form-control">
        <span class="input-group-addon search-btn"><i class="fas fa-search"></i></span>
        </div>
        </div>
        </li>
        <li>
        <a href="#!" onclick="javascript:toggleFullScreen()">
        <i class="fas fa-expand"></i>
        </a>
        </li>
        </ul>
        <ul class="nav-right">
        <li class="header-notification">
        <div class="dropdown-primary dropdown">
        <div class="dropdown-toggle" data-toggle="dropdown">
        <i class="fas fa-bell"></i>
        <span class="badge bg-c-pink">{{ (isset(Auth::user()->employee->unreadNotifications ))? count(Auth::user()->employee->unreadNotifications ) : count(Auth::user()->unreadNotifications ) }}</span>
        </div>
        <ul class="show-notification notification-view dropdown-menu" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
        <li>
        <h6>Notifications</h6>
        <label><a href="/notificationRead" class="label label-danger">Mark as Read</a></label>
        </li>
        @forelse ((isset(Auth::user()->employee->unreadNotifications ))? Auth::user()->employee->unreadNotifications  : Auth::user()->unreadNotifications  as $notification)
        <li>
            <div class="media">
            <i class="fas fa-file-alt f-30 text-c-green p-3"></i>
            <div class="media-body">
            <h5 class="notification-user">{{ $notification->data['copf_no'] }} <label class="label {{ $notification->data['label'] == 'New' ? 'label-inverse' : 'label-warning' }} float-right">{{ $notification->data['label'] }}</label></h5>
            <p class="notification-msg">{{ $notification->data['message'] }} by {{ $notification->data['created_by'] }}</p>
            <span class="notification-time">{{ $notification->created_at->diffForHumans() }}</span>
            </div>
            </div>
        </li>
        @empty
        <li> Notification empty</li>
        @endforelse
        </ul>
        </div>
        </li>
        {{-- <li class="header-notification">
        <div class="dropdown-primary dropdown">
        <div class="displayChatbox dropdown-toggle" data-toggle="dropdown">
        <i class="fas fa-comment-dots"></i>
        <span class="badge bg-c-green">3</span>
        </div>
        </div>
        </li> --}}
        <li class="user-profile header-notification">
        <div class="dropdown-primary dropdown">
        <div class="dropdown-toggle" data-toggle="dropdown">
        <img src="{{(isset(Auth::user()->employee->profile_image))? Auth::user()->employee->profile_image : '/images/avatar.jpg'}}" alt="User-Profile-Image" class="img-radius">
        <span>{{Auth::user()->first_name}}</span>
        <i class="fas fa-chevron-down"></i>
        </div>
        <ul class="show-notification profile-notification dropdown-menu" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
        @if (isset(Auth::user()->employee))
        <li>
        <a href="{{url('myprofile')}}">
        <i class="fas fa-user-cog"></i> My Profile
        </a>
        </li>
        @endif
        <li>
        <a href="{{ route('logout') }}" onclick="event.preventDefault();
        document.getElementById('logout-form').submit();">
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
        <i class="fas fa-sign-out-alt"></i> Logout
        </a>
        </li>
        </ul>
        </div>
        </li>
        </ul>
        </div>
        </div>
        </nav>

<script>
    // JavaScript to update the date and time every second
    function updateDateTime() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const formattedDate = now.toLocaleDateString(undefined, options);
        const formattedTime = now.toLocaleTimeString(undefined, { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        document.getElementById('live-date-time').textContent = `${formattedDate} ${formattedTime}`;
    }
    setInterval(updateDateTime, 1000);
    updateDateTime(); // Initial call to set the date and time immediately
</script>
