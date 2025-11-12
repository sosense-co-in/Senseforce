<nav class="pcoded-navbar">
    <div class="pcoded-inner-navbar main-menu">
        <div class="navbar-toggle">
            <button class="btn btn-link d-block d-lg-none" type="button" id="sidebarCollapse">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <ul class="pcoded-item pcoded-left-item">
            <!-- Dashboard -->
            <li class="{{ request()->is('home') ? 'active' : '' }}">
                <a href="{{ url('/home') }}">
                    <span class="pcoded-micon"><i class="fas fa-tachometer-alt"></i></span>
                    <span class="pcoded-mtext">Dashboard</span>
                </a>
            </li>
            
            <!-- CRM Modules -->
            @can('view_account')
            <li class="{{ request()->routeIs('account.index') ? 'active' : '' }}">
                <a href="{{ route('account.index') }}">
                    <span class="pcoded-micon"><i class="fas fa-building"></i></span>
                    <span class="pcoded-mtext">Accounts</span>
                </a>
            </li>
            @endcan
            
            @can('view_contacts')
            <li class="{{ request()->routeIs('contact.index') ? 'active' : '' }}">
                <a href="{{ route('contact.index') }}">
                    <span class="pcoded-micon"><i class="fas fa-address-book"></i></span>
                    <span class="pcoded-mtext">Contacts</span>
                </a>
            </li>
            @endcan
            
            @can('view_opportunity')
            <li class="{{ request()->routeIs('opportunities.index') ? 'active' : '' }}">
                <a href="{{ route('opportunities.index') }}">
                    <span class="pcoded-micon"><i class="fas fa-bullseye"></i></span>
                    <span class="pcoded-mtext">Opportunities</span>
                </a>
            </li>
            @endcan
            
            <!-- Documents -->
            <li class="{{ request()->routeIs('documents.index') ? 'active' : '' }}">
                <a href="{{ route('documents.index') }}">
                    <span class="pcoded-micon"><i class="fas fa-file-alt"></i></span>
                    <span class="pcoded-mtext">Documents</span>
                </a>
            </li>
            
            <!-- Sales -->
            @can('view_quotation')
            <li class="{{ request()->routeIs('quotations.index') ? 'active' : '' }}">
                <a href="{{ route('quotations.index') }}">
                    <span class="pcoded-micon"><i class="fas fa-file-invoice-dollar"></i></span>
                    <span class="pcoded-mtext">Quotations</span>
                </a>
            </li>
            @endcan
            
            @can('view_amc')
            <li class="{{ request()->routeIs('contracts.index') ? 'active' : '' }}">
                <a href="{{ route('contracts.index') }}">
                    <span class="pcoded-micon"><i class="fas fa-file-contract"></i></span>
                    <span class="pcoded-mtext">AMC Contracts</span>
                </a>
            </li>
            @endcan
            
            @can('view_copf')
            <li class="{{ request()->routeIs('COPF.index') ? 'active' : '' }}">
                <a href="{{ route('COPF.index') }}">
                    <span class="pcoded-micon"><i class="fas fa-handshake"></i></span>
                    <span class="pcoded-mtext">COPF</span>
                </a>
            </li>
            @endcan
            
            <!-- Communication -->
            @can('view_emails')
            <li class="{{ request()->routeIs('email') ? 'active' : '' }}">
                <a href="{{ route('email') }}">
                    <span class="pcoded-micon"><i class="fas fa-envelope"></i></span>
                    <span class="pcoded-mtext">Emails</span>
                </a>
            </li>
            @endcan
            
            @can('view_call')
            <li class="{{ request()->routeIs('calls.index') ? 'active' : '' }}">
                <a href="{{ route('calls.index') }}">
                    <span class="pcoded-micon"><i class="fas fa-phone"></i></span>
                    <span class="pcoded-mtext">Calls</span>
                </a>
            </li>
            @endcan
            
            <!-- Activities -->
            @can('view_task')
            <li class="{{ request()->routeIs('tasks.index') ? 'active' : '' }}">
                <a href="{{ route('tasks.index') }}">
                    <span class="pcoded-micon"><i class="fas fa-tasks"></i></span>
                    <span class="pcoded-mtext">Tasks</span>
                </a>
            </li>
            @endcan
            
            @can('view_meeting')
            <li class="{{ request()->routeIs('meetings.index') ? 'active' : '' }}">
                <a href="{{ route('meetings.index') }}">
                    <span class="pcoded-micon"><i class="fas fa-calendar-alt"></i></span>
                    <span class="pcoded-mtext">Meetings</span>
                </a>
            </li>
            @endcan
            
            @can('view_todo')
            <li class="{{ request()->routeIs('todo.index') ? 'active' : '' }}">
                <a href="{{ route('todo.index') }}">
                    <span class="pcoded-micon"><i class="fas fa-check-circle"></i></span>
                    <span class="pcoded-mtext">Todo</span>
                </a>
            </li>
            @endcan
            
            <!-- Expenses -->
            @can('view_conveyance')
            <li class="pcoded-hasmenu {{ request()->is('conveyance*') || request()->is('tour-bill*') ? 'active pcoded-trigger' : '' }}">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="fas fa-receipt"></i></span>
                    <span class="pcoded-mtext">Expenses</span>
                    <span class="pcoded-mcaret"><i class="fas fa-angle-down"></i></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="{{ request()->routeIs('conveyance.index') ? 'active' : '' }}">
                        <a href="{{ route('conveyance.index') }}">
                            <span class="pcoded-micon"><i class="fas fa-car"></i></span>
                            <span class="pcoded-mtext">Conveyance</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('tour-bill.index') ? 'active' : '' }}">
                        <a href="{{ route('tour-bill.index') }}">
                            <span class="pcoded-micon"><i class="fas fa-plane"></i></span>
                            <span class="pcoded-mtext">Tours</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endcan
            
            <!-- Cases -->
            @can('view_cases')
            <li class="pcoded-hasmenu {{ request()->is('cases*') ? 'active pcoded-trigger' : '' }}">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="fas fa-folder-open"></i></span>
                    <span class="pcoded-mtext">Cases</span>
                    <span class="pcoded-mcaret"><i class="fas fa-angle-down"></i></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="{{ request()->is('cases') ? 'active' : '' }}">
                        <a href="/cases">
                            <span class="pcoded-micon"><i class="fas fa-file-alt"></i></span>
                            <span class="pcoded-mtext">Cases Report</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endcan
            
            <!-- Reports -->
            @can('view_report')
            <li class="pcoded-hasmenu {{ request()->is('dailyCallReport*') || request()->is('platform*') ? 'active pcoded-trigger' : '' }}">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="fas fa-chart-bar"></i></span>
                    <span class="pcoded-mtext">Reports</span>
                    <span class="pcoded-mcaret"><i class="fas fa-angle-down"></i></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="{{ request()->is('dailyCallReport') ? 'active' : '' }}">
                        <a href="/dailyCallReport">
                            <span class="pcoded-micon"><i class="fas fa-phone-volume"></i></span>
                            <span class="pcoded-mtext">DCR</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('platform') ? 'active' : '' }}">
                        <a href="/platform">
                            <span class="pcoded-micon"><i class="fas fa-desktop"></i></span>
                            <span class="pcoded-mtext">Platform</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endcan
            
            <!-- Price List -->
            <li class="{{ request()->routeIs('priceLists.index') ? 'active' : '' }}">
                <a href="{{ route('priceLists.index') }}">
                    <span class="pcoded-micon"><i class="fas fa-tags"></i></span>
                    <span class="pcoded-mtext">Price List</span>
                </a>
            </li>
            
            <!-- Organization -->
            @can('view_organization')
            <li class="pcoded-hasmenu {{ request()->is('organizations*') || request()->is('employees*') || request()->is('departments*') || request()->is('designations*') ? 'active pcoded-trigger' : '' }}">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="fas fa-sitemap"></i></span>
                    <span class="pcoded-mtext">Organization</span>
                    <span class="pcoded-mcaret"><i class="fas fa-angle-down"></i></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="{{ request()->routeIs('organizations.index') ? 'active' : '' }}">
                        <a href="{{ route('organizations.index') }}">
                            <span class="pcoded-micon"><i class="fas fa-building"></i></span>
                            <span class="pcoded-mtext">Organizations</span>
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('employees.index') ? 'active' : '' }}">
                        <a href="{{ route('employees.index') }}">
                            <span class="pcoded-micon"><i class="fas fa-users"></i></span>
                            <span class="pcoded-mtext">Employees</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('departments*') ? 'active' : '' }}">
                        <a href="{{ url('departments') }}">
                            <span class="pcoded-micon"><i class="fas fa-code-branch"></i></span>
                            <span class="pcoded-mtext">Departments</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('designations*') ? 'active' : '' }}">
                        <a href="{{ url('designations') }}">
                            <span class="pcoded-micon"><i class="fas fa-user-tag"></i></span>
                            <span class="pcoded-mtext">Designations</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endcan
            
            <!-- Settings -->
            @can('view_setting')
            <li class="pcoded-hasmenu {{ request()->is('users*') || request()->is('roles*') ? 'active pcoded-trigger' : '' }}">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="fas fa-cog"></i></span>
                    <span class="pcoded-mtext">Settings</span>
                    <span class="pcoded-mcaret"><i class="fas fa-angle-down"></i></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="{{ request()->is('users*') ? 'active' : '' }}">
                        <a href="{{ url('users') }}">
                            <span class="pcoded-micon"><i class="fas fa-user-cog"></i></span>
                            <span class="pcoded-mtext">Users</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('roles*') ? 'active' : '' }}">
                        <a href="{{ url('roles') }}">
                            <span class="pcoded-micon"><i class="fas fa-user-shield"></i></span>
                            <span class="pcoded-mtext">Roles</span>
                        </a>
                    </li>
                </ul>
            </li>
            @endcan
            
            <!-- Configurations -->
            @can('view_configuration')
            <li class="{{ request()->is('configurations*') ? 'active' : '' }}">
                <a href="{{ url('/configurations') }}">
                    <span class="pcoded-micon"><i class="fas fa-sliders-h"></i></span>
                    <span class="pcoded-mtext">Configurations</span>
                </a>
            </li>
            @endcan
        </ul>
    </div>
</nav>

@push('scripts')
<script>
    // Make sidebar collapsible for mobile
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarCollapse = document.getElementById('sidebarCollapse');
        const sidebar = document.querySelector('.pcoded-navbar');
        
        if (sidebarCollapse && sidebar) {
            sidebarCollapse.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
            });
        }
        
        // Automatically collapse submenus when another main menu is clicked
        const mainMenuItems = document.querySelectorAll('.pcoded-hasmenu > a');
        mainMenuItems.forEach(item => {
            item.addEventListener('click', function(e) {
                if (window.innerWidth < 992) {
                    const parent = this.parentElement;
                    const wasActive = parent.classList.contains('pcoded-trigger');
                    
                    // Close all other open menus
                    document.querySelectorAll('.pcoded-hasmenu').forEach(menu => {
                        if (menu !== parent) {
                            menu.classList.remove('pcoded-trigger');
                        }
                    });
                    
                    // Toggle current menu
                    if (!wasActive) {
                        parent.classList.add('pcoded-trigger');
                    }
                }
            });
        });
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        const sidebar = document.querySelector('.pcoded-navbar');
        if (window.innerWidth >= 992) {
            sidebar.classList.remove('collapsed');
        }
    });
</script>
@endpush

<style>
    /* Responsive sidebar styles */
    .pcoded-navbar {
        transition: all 0.3s ease;
    }
    
    .pcoded-navbar.collapsed {
        transform: translateX(-100%);
    }
    
    .navbar-toggle {
        display: none;
        padding: 15px;
        text-align: right;
    }
    
    .pcoded-micon {
        min-width: 20px;
        text-align: center;
        margin-right: 8px;
    }
    
    /* Active state styling */
    .pcoded-item > li.active > a,
    .pcoded-submenu > li.active > a {
        background: rgba(0, 0, 0, 0.1);
        color: #4680ff;
    }
    
    .pcoded-item > li.active > a .pcoded-micon,
    .pcoded-submenu > li.active > a .pcoded-micon {
        color: #4680ff;
    }
    
    /* Submenu styling */
    .pcoded-submenu .pcoded-micon {
        font-size: 0.85em;
    }
    
    .pcoded-mcaret {
        float: right;
        transition: transform 0.3s ease;
    }
    
    .pcoded-trigger .pcoded-mcaret {
        transform: rotate(180deg);
    }
    
    /* Mobile styles */
    @media (max-width: 991.98px) {
        .navbar-toggle {
            display: block;
        }
        
        .pcoded-navbar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            background: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            transform: translateX(-100%);
        }
        
        .pcoded-navbar:not(.collapsed) {
            transform: translateX(0);
        }
        
        .pcoded-inner-navbar {
            padding-top: 60px;
        }
    }
</style>