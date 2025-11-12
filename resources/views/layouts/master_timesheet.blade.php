<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Senseforce</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- DataTables -->
  <link rel="stylesheet" href="/css/datatables/dataTables.css">
  <!-- main Theme style -->
  
  <link rel="stylesheet" href="/css/app.css">
  
  <link rel="stylesheet" href="https://unpkg.com/bs-stepper/dist/css/bs-stepper.min.css">
  <!-- Bootstrap time Picker -->
  <link rel="stylesheet" href="/css/timepicker/bootstrap-timepicker.min.css">
  <!-- Font Awesome -->
  {{-- <link rel="stylesheet" href="/css/font-awesome/css/font-awesome.min.css"> --}}
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  
  <!-- Date Picker -->
  <link rel="stylesheet" href="/css/datepicker/datepicker3.css">
  <!-- Daterange picker -->
  {{-- <link rel="stylesheet" href="/css/daterangepicker/daterangepicker-bs3.css"> --}}
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
  <!-- fullCalendar 2.2.5-->
  <link rel="stylesheet" href="/css/fullcalendar/fullcalendar.min.css">
  <link rel="stylesheet" href="/css/fullcalendar/fullcalendar.print.css" media="print">
  {{-- calendar organizer --}}
  <link rel="stylesheet" href="/css/calendarorganizer/calendarorganizer.css">
<link rel="stylesheet" href="/css/custom.css">
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">

  <!-- jQuery -->
  <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.5.2/jquery.min.js"></script>
  <script src="http://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.2/modernizr.js"></script>
<style>
.no-js #loader { display: none;  }
.js #loader { display: block; position: absolute; left: 100px; top: 0; }
.se-pre-con {
	position: fixed;
	left: 0px;
	top: 0px;
	width: 100%;
	height: 100%;
	z-index: 9999;
	background: url(/img/loader-64x/Preloader_1.gif) center no-repeat #fff;
}
</style>

<script>
$(window).load(function() {
		// Animate loader off screen
		$(".se-pre-con").fadeOut("fast");;
	});
</script>
</head>
<body class="hold-transition sidebar-mini">
    <div class="se-pre-con"></div>
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar fixed-top navbar-expand bg-light navbar-light border-bottom">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fa fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
          <a href="/home" class="nav-link"><i class="fas fa-user text-info pr-1" style="font-size:1rem"></i>HRMS</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            
          <a href="/timeSheet" class="nav-link"><i class="fas fa-clock text-info pr-1" style="font-size:1rem"></i>TIME-SHEET</a>
        </li>
    </ul>

    <!-- SEARCH FORM -->
    <form class="form-inline ml-3">
      <div class="input-group input-group-sm">
        <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-navbar px-2" type="submit">
            <i class="fa fa-search"></i>
          </button>
        </div>
      </div>
    </form>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      {{-- <li class="nav-item dropdown">
        <a href="#" data-toggle="dropdown" class="nav-link btn btn-outline-info btn-flat">Create</a>
        <ul class="dropdown-menu dropdown-menu-right">
          <li><a href="" class="nav-link">Create Account</a></li>
          <li><a href="createCall" class="nav-link">Create Call</a></li>
          <li><a href="/createContact" class="nav-link">Create Contact</a></li>
          <li><a href="" class="nav-link">Create Task</a></li>
        </ul>
      </li> --}}
      <!-- Messages Dropdown Menu -->
      {{-- <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="fa fa-comments"></i>
          <span class="badge badge-danger navbar-badge">3</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <img src="dist/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  Brad Diesel
                  <span class="float-right text-sm text-danger"><i class="fa fa-star"></i></span>
                </h3>
                <p class="text-sm">Call me whenever you can...</p>
                <p class="text-sm text-muted"><i class="fa fa-clock-o mr-1"></i> 4 Hours Ago</p>
              </div>
            </div>
            <!-- Message End -->
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <img src="dist/img/user8-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  John Pierce
                  <span class="float-right text-sm text-muted"><i class="fa fa-star"></i></span>
                </h3>
                <p class="text-sm">I got your message bro</p>
                <p class="text-sm text-muted"><i class="fa fa-clock-o mr-1"></i> 4 Hours Ago</p>
              </div>
            </div>
            <!-- Message End -->
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <img src="dist/img/user3-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  Nora Silvester
                  <span class="float-right text-sm text-warning"><i class="fa fa-star"></i></span>
                </h3>
                <p class="text-sm">The subject goes here</p>
                <p class="text-sm text-muted"><i class="fa fa-clock-o mr-1"></i> 4 Hours Ago</p>
              </div>
            </div>
            <!-- Message End -->
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
        </div>
      </li> --}}
      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="fa fa-bell"></i>
          <span class="badge badge-warning navbar-badge">15</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">15 Notifications</span>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fa fa-envelope mr-2"></i> 4 new messages
            <span class="float-right text-muted text-sm">3 mins</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fa fa-users mr-2"></i> 8 friend requests
            <span class="float-right text-muted text-sm">12 hours</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fa fa-file mr-2"></i> 3 new reports
            <span class="float-right text-muted text-sm">2 days</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
        </div>
      </li>
      <!-- User Account: style can be found in dropdown.less -->
      <li class="nav-item dropdown user user-menu">
        <a href="#" class="nav-link" data-toggle="dropdown">
          <img src="/img/avatar5.png" class="user-image" alt="User Image">
          <span class="hidden-xs">{{ Auth::user()->name }}</span>
        </a>
        <div >
            <ul class="dropdown-menu dropdown-menu bg-light dropdown-menu-right">
                
            <a class="dropdown-item" href="#">My Profile</a>
                {{-- <a class="dropdown-item" href="{{ route('admin.password.change') }}">Change Password</a> --}}
            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                 document.getElementById('logout-form').submit();">
                    {{ __('Logout') }}
                </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            {{-- <li class="user-header">
            <img src="/img/avatar5.png" class="img-circle" alt="User Image">

            <p>
                    {{ Auth::user()->name }} - {{ Auth::user()->user_type }}
            <small>Member since  {{ Auth::user()->created_at->format('M Y') }}</small>
            </p>
          </li>
          <!-- Menu Body -->
          <li class="user-body">
              
                <div class="row">
                  <div class="col-sm-5 text-center">
                    <a href="/createUser">Create User</a>
                  </div>
                  <div class="col-sm-3 text-center">
                    <a href="#">Sales</a>
                  </div>
                  <div class="col-sm-4 text-center">
                    <a href="#">Friends</a>
                  </div>
                </div>
                <!-- /.row -->
              </li>
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-left">
                  <a href="#" class="btn btn-default btn-flat">Profile</a>
                </div>
                <div class="pull-right">
                  <a class="dropdown-item" href="/admin/logout" onclick="event.preventDefault();
                    document.getElementById('logout-form').submit();">
                    {{ __('Logout') }}
                  </a>
                  <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                </div>
              </li> --}}
            </ul>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#"><i
            class="fa fa-th-large"></i></a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/timeSheet" class="brand-link">
      {{-- <img src="/img/21.png" alt=" Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> --}}
      <span class="brand-text font-weight-light">Sense<b>Force</b></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar" id=.sidebar">
      <!-- Sidebar user panel (optional) -->
      <!-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="/img/avatar5.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ Auth::user()->name }}</a>
        </div>
      </div> -->

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          
          <li class="nav-item ">
            <a href="/timeSheet" class="nav-link ">
                <i class="nav-icon fa fa-tachometer-alt"></i>
                
              <p>
                Dashboard
                {{-- <span class="right badge badge-danger">New</span> --}}
              </p>
            </a>
          </li>
          <li class="nav-item ">
            <a href="/timesheets" class="nav-link ">
                <i class="nav-icon fa fa-clock"></i>
                
              <p>
                Timesheets
                {{-- <span class="right badge badge-danger">New</span> --}}
              </p>
            </a>
          </li>
          <li class="nav-item ">
            <a href="/client" class="nav-link ">
                <i class="nav-icon fa fa-user"></i>
              <p>
                Clients
              </p>
            </a>
          </li>
          <li class="nav-item ">
            <a href="/project" class="nav-link ">
                <i class="nav-icon fa fa-cubes"></i>
              <p>
                Projects
              </p>
            </a>
          </li>
          <li class="nav-item ">
            <a href="/task" class="nav-link ">
                <i class="nav-icon fa fa-tasks"></i>
               
              <p>
                Tasks
                {{-- <span class="right badge badge-danger">New</span> --}}
              </p>
            </a>
          </li>
          <li class="nav-item ">
            <a href="/modules" class="nav-link ">
                <i class="nav-icon fa fa-cube"></i>
                
              <p>
                Default Modules
                {{-- <span class="right badge badge-danger">New</span> --}}
              </p>
            </a>
          </li>
          <li class="nav-item ">
            <a href="/taskStatuses" class="nav-link ">
                <i class="nav-icon fa fa-inbox"></i>
                
              <p>
                Task Statuses
                {{-- <span class="right badge badge-danger">New</span> --}}
              </p>
            </a>
          </li>
          <li class="nav-item ">
            <a href="/taskPriorities" class="nav-link ">
                <i class="nav-icon fa fa-exclamation"></i>
                
              <p>
                Task Priorities
                {{-- <span class="right badge badge-danger">New</span> --}}
              </p>
            </a>
          </li>
          
          
          {{-- <li class="nav-item has-treeview">
                <a href="#" class="nav-link">
                  <i class="nav-icon fa fa-user"></i>
                  <p>
                    Employees
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="/emp_details" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Employees</p>
                    </a>
                  </li>
                  <li class="nav-item">
                      <a href="/empCreate" class="nav-link">
                        <i class="fa fa-circle-o nav-icon"></i>
                        <p>Add Employee</p>
                      </a>
                    </li>
                  <li class="nav-item">
                    <a href="/emp_details" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>View Employees</p>
                    </a>
                  </li>
                </ul>
            </li>
            <li class="nav-item has-treeview">
                <a href="#" class="nav-link">
                  <i class="nav-icon fa fa-user"></i>
                  <p>
                    Sales
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="/employees" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Dashboard</p>
                    </a>
                  </li>
                  <li class="nav-item">
                      <a href="/myCalls" class="nav-link">
                        <i class="fa fa-circle-o nav-icon"></i>
                        <p>My Calls</p>
                      </a>
                    </li>
                  <li class="nav-item">
                    <a href="/createCall" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>Create Call</p>
                    </a>
                  </li>
                </ul>
            </li>
            <li class="nav-item has-treeview">
                <a href="#" class="nav-link">
                  <i class="nav-icon fa fa-user"></i>
                  <p>
                    Contacts
                    <i class="right fa fa-angle-left"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="/contacts" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>All Contacts</p>
                    </a>
                  </li>
                  <li class="nav-item">
                      <a href="#" class="nav-link">
                        <i class="fa fa-circle-o nav-icon"></i>
                        <p>My Contacts</p>
                      </a>
                    </li>
                  <!-- <li class="nav-item">
                    <a href="/emp_details" class="nav-link">
                      <i class="fa fa-circle-o nav-icon"></i>
                      <p>View Employees</p>
                    </a>
                  </li> -->
                </ul>
            </li> --}}
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">

    <!-- Main content -->
    <main >
      @yield('content')
    </main>
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer text-center">
    <strong>Copyright &copy; 2014-2018 <a href="http://sosense.co.in/">Sosense.co.in</a>.</strong>
    All rights reserved.
    {{-- <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 3.0.0-alpha
    </div> --}}
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

{{-- All scripts --}}

<!-- AdminLTE App -->
<script src="/js/app.js"></script>
<script src="/js/material-kit.js"></script>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>
  <!-- jQuery UI 1.11.4 -->
<script src="https://code.jquery.com/ui/1.11.4/jquery-ui.min.js"></script>
    <!-- fullCalendar 2.2.5 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.2/moment.min.js"></script>
<script src="/js/fullcalendar/fullcalendar.min.js"></script>


<!-- daterangepicker -->
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.10.2/moment.min.js"></script>
<script src="/js/daterangepicker/daterangepicker.js"></script> --}}
{{-- <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script> --}}
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<!-- datepicker -->
<script>
  $(function(){
    
    $('#reservation').daterangepicker({
      "autoApply": true,
      "locale": {
        "format": "DD/MMM/YYYY",
        "separator": " - ",
        "applyLabel": "Apply",
        "cancelLabel": "Cancel",
        "fromLabel": "From",
        "toLabel": "To",
        "customRangeLabel": "Custom",
        "weekLabel": "W",
        "daysOfWeek": [
            "Sun",
            "Mon",
            "Tus",
            "Wed",
            "Thu",
            "Fri",
            "Sat"
        ],
        "monthNames": [
            "January",
            "February",
            "March",
            "April",
            "May",
            "June",
            "July",
            "August",
            "September",
            "October",
            "November",
            "December"
        ],
        "firstDay": 1
    },
    "maxSpan": {
        "days": 6
    },
    });
  });
  $('#daterange').daterangepicker({"autoApply": true,});
  $('#daterange').on('apply.daterangepicker', function(ev, picker) {
    console.log(picker.startDate.format('DD-dd'));
    var day = picker.startDate.format('DD');
    var date = picker.startDate.format('ddd');
    $('.day').html(day);
    $('.date').html(date);
  console.log(picker.startDate.format('YYYY-MM-DD'));
  console.log(picker.endDate.format('YYYY-MM-DD'));
});
</script>
<script src="/js/datepicker/bootstrap-datepicker.js"></script>
    {{-- <script>
        $(function(){
            // The Calender
            $('#leavecalendar').datepicker({
              daysOfWeekHighlighted: "0",
              todayHighlight: true,
              todayBtn: true,

            });
        });
    </script> --}}
<!-- DataTables -->
<script src="/js/datatables/dataTables.js"></script>
<script>
    $(function () {
      // $("#emp_list").DataTable();
      $('#emp_list').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false
      });
    });
  </script>
<!-- bootstrap time picker -->
<script src="/js/timepicker/bootstrap-timepicker.js"></script>
<script type="text/javascript">
  $(function () {
       //Timepicker
      $('.timepicker').timepicker({
        // alert();
          showInputs: false
      });
  });
</script>
<script src="/js/main.js"></script>
{{-- active link script --}}
<script type="text/javascript">
 $(function () {
  var url = window.location.href.substr(window.location.href.lastIndexOf("/") + 1);
  $('.tree li').removeClass('active');
  $('[href$="'+url+'"]').addClass("active");
  $('.has-treeview').removeClass('menu-open');
  $('[href$="'+url+'"]').closest('li.has-treeview').addClass("menu-open");
  });
</script>
<script>
    $(function () {
      $('[data-toggle="tooltip"]').tooltip()
    })
    </script>
<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

</body>
</html>
