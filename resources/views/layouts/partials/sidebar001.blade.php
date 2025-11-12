<nav class="pcoded-navbar">
    <div class="pcoded-inner-navbar main-menu">
        {{-- <div class="pcoded-navigatio-lavel">Navigation</div> --}}
        <ul class="pcoded-item pcoded-left-item">
            <li class="">
                <a href="{{url('/home')}}">
                    <span class="pcoded-micon"><i class="feather icon-home"></i></span>
                    <span class="pcoded-mtext">Dashboard</span>
                </a>
            </li>
            <li class="">
                <a href="{{route('account.index')}}">
                    <span class="pcoded-micon"><i class="fa fa-building" aria-hidden="true"></i>
                    </i></span>
                    <span class="pcoded-mtext">Accounts</span>
                </a>
            </li>
            <li class="">
                <a href="{{route('contact.index')}}">
                    <span class="pcoded-micon"><i class="fa fa-address-book" aria-hidden="true"></i></span>
                    <span class="pcoded-mtext">Contacts</span>
                </a>
            </li>
            <!-- <li class="">
                <a href="{{route('lead.index')}}">
                    <span class="pcoded-micon"><i class="feather icon-edit f-15 text-c-lite-primary"></i></span>
                    <span class="pcoded-mtext">Leads</span>
                </a>
            </li> -->
            <li class="">
                <a href="{{route('opportunities.index')}}">
                    <span class="pcoded-micon"><i class="feather icon-edit f-15 text-c-lite-primary"></i></span>
                    <span class="pcoded-mtext">Opportunities</span>
                </a>
            </li>
            <li class="">
                <a href="{{ route('quotations.index') }}">
                    <span class="pcoded-micon"><i class="feather icon-edit-1 f-15 text-c-lite-primary"></i></span>
                    <span class="pcoded-mtext">Quotations</span>
                </a>
            </li>
            <li class="">
                <a href="{{ route('contracts.index') }}">
                    <span class="pcoded-micon"><i class="feather icon-edit-1 f-15 text-c-lite-primary"></i></span>
                    <span class="pcoded-mtext">AMC Contracts</span>
                </a>
            </li>
            <li class="">
                    <a href="{{route('COPF.index')}}">
                        <span class="pcoded-micon"><i class="feather icon-edit f-15 text-c-lite-primary"></i></span>
                        <span class="pcoded-mtext">COPF</span>
                    </a>
                </li>
            <li class="">
                <a href="{{ route('email') }}">
                    <span class="pcoded-micon"><i class="feather icon-mail f-15 text-c-lite-primary"></i></span>
                    <span class="pcoded-mtext">Emails</span>
                </a>
            </li>
            <li class="">
                <a href="{{route('calls.index')}}">
                    <span class="pcoded-micon"><i class="feather icon-phone f-15 text-c-lite-primary"></i></span>
                    <span class="pcoded-mtext">Calls</span>
                </a>
            </li>
            <li class="">
                <a href="{{route('tasks.index')}}">
                    <span class="pcoded-micon"><i class="feather icon-edit f-15 text-c-lite-primary"></i></span>
                    <span class="pcoded-mtext">Task</span>
                </a>
            </li>
            <li class="">
                <a href="{{route('meetings.index')}}">
                    <span class="pcoded-micon"><i class="feather icon-calendar f-15 text-c-lite-primary"></i></span>
                    <span class="pcoded-mtext">Meetings</span>
                </a>
            </li>
            <li class="">
                <a href="{{route('todo.index')}}">
                    <span class="pcoded-micon"><i class="feather icon-calendar f-15 text-c-lite-primary"></i></span>
                    <span class="pcoded-mtext">Todo</span>
                </a>
            </li>
            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="fa fa-cubes"></i></span>
                    <span class="pcoded-mtext">Conveyance</span>
                </a>
                <ul class="pcoded-submenu">
                    {{-- <li class=" ">
                        <a href="{{url('salelist')}}">
                            <span class="pcoded-mtext">Sale List</span>
                        </a>
                    </li> --}}
                    <li class=" ">
                        <a href="{{ route('conveyance.index') }}">
                            <span class="pcoded-mtext">Sheet</span>
                        </a>
                    </li>
                    <!-- <li class=" ">
                        <a href="/report-by-sales-person">
                            <span class="pcoded-mtext">Report by Sales Person</span>
                        </a>
                    </li> -->
                    <!-- <li class=" ">
                        <a href="#">
                            <span class="pcoded-mtext">Funnel</span>
                        </a>
                    </li> -->
                </ul>
            </li>
           <!-- cases -->
            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="fa fa-cubes"></i></span>
                    <span class="pcoded-mtext">Cases</span>
                </a>
                <ul class="pcoded-submenu">
                    {{-- <li class=" ">
                        <a href="{{url('salelist')}}">
                            <span class="pcoded-mtext">Sale List</span>
                        </a>
                    </li> --}}
                    <li class=" ">
                        <a href="/cases">
                            <span class="pcoded-mtext">Cases Report</span>
                        </a>
                    </li>
                    <!-- <li class=" ">
                        <a href="/report-by-sales-person">
                            <span class="pcoded-mtext">Report by Sales Person</span>
                        </a>
                    </li> -->
                    <!-- <li class=" ">
                        <a href="#">
                            <span class="pcoded-mtext">Funnel</span>
                        </a>
                    </li> -->
                </ul>
            </li>







            {{-- @if (isset(Auth::user()->employee))
            <li class="">
                <a href="{{route('employees.show',Auth::user()->employee->id)}}">
                    <span class="pcoded-micon"><i class="feather icon-user"></i></span>
                    <span class="pcoded-mtext">My Profile</span>
                </a>
            </li>

            @endif --}}
            @hasanyrole('Admin')
            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="fa fa-cubes"></i></span>
                    <span class="pcoded-mtext">Report</span>
                </a>
                <ul class="pcoded-submenu">
                    {{-- <li class=" ">
                        <a href="{{url('salelist')}}">
                            <span class="pcoded-mtext">Sale List</span>
                        </a>
                    </li> --}}
                    <li class=" ">
                        <a href="/dailyCallReport">
                            <span class="pcoded-mtext">DCR</span>
                        </a>
                    </li>
                    <li class=" ">
                        <a href="/platform">
                            <span class="pcoded-mtext">Platform</span>
                        </a>
                    </li>
                    <!-- <li class=" ">
                        <a href="/report-by-sales-person">
                            <span class="pcoded-mtext">Report by Sales Person</span>
                        </a>
                    </li> -->
                    <!-- <li class=" ">
                        <a href="#">
                            <span class="pcoded-mtext">Funnel</span>
                        </a>
                    </li> -->
                </ul>
            </li>
            @endhasanyrole
            <!-- <li class="pcoded-hasmenu">
                    <a href="javascript:void(0)">
                        <span class="pcoded-micon"><i class="fa fa-cubes"></i></span>
                        <span class="pcoded-mtext">Sales</span>
                    </a>
                    <ul class="pcoded-submenu">
                        
                        <li class=" ">
                            <a href="{{url('mycalls')}}">
                                <span class="pcoded-mtext">My Calls</span>
                            </a>
                        </li>
                        <li class=" ">
                            <a href="{{route('mycalls.customers')}}">
                                <span class="pcoded-mtext">Accounts</span>
                            </a>
                        </li>
                        <li class=" ">
                            <a href="{{route('mycalls.followuplist')}}">
                                <span class="pcoded-mtext">FollowUp</span>
                            </a>
                        </li>
                    </ul>
                </li> -->
                
                <li class="">
                    <a href="{{route('priceLists.index')}}">
                        <span class="pcoded-micon"><i class="ti-money"></i></span>
                        <span class="pcoded-mtext">Price List</span>
                    </a>
                </li>
                

            @hasanyrole('Admin')
            {{-- <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="fa fa-arrow-circle-right"></i></span>
                    <span class="pcoded-mtext">Holiday Setup</span>
                </a>
                <ul class="pcoded-submenu">
                    <li class=" ">
                    <a href="{{url('holidays')}}">
                        <span class="pcoded-mtext">Holidays</span>
                        </a>
                    </li>
                    <li class=" ">
                        <a href="{{url('')}}">
                            <span class="pcoded-mtext">Holiday Group</span>
                        </a>
                    </li>


                </ul>
            </li> --}}

            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="feather icon-layers"></i></span>
                    <span class="pcoded-mtext">Organization</span>
                </a>
                <ul class="pcoded-submenu">
                    <li class=" ">
                        <a href="{{route('organizations.index')}}">
                        <span class="pcoded-mtext">organizations</span>
                        </a>
                    </li>
                    <li class=" ">
                        <a href="{{route('employees.index')}}">
                        <span class="pcoded-mtext">Employee Profiles</span>
                        </a>
                    </li>

                    <li class=" ">
                        <a href="{{url('departments')}}">
                            <span class="pcoded-mtext">Department</span>
                        </a>
                    </li>
                    <li class=" ">
                        <a href="{{url('designations')}}">
                            <span class="pcoded-mtext">Designation</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="feather icon-unlock"></i></span>
                    <span class="pcoded-mtext">Settings</span>
                </a>
                <ul class="pcoded-submenu">
                    <li class=" ">
                    <a href="{{url('users')}}">
                        <span class="pcoded-mtext">Users</span>
                        </a>
                    </li>
                    <li class=" ">
                        <a href="{{url('roles')}}">
                            <span class="pcoded-mtext">Roles</span>
                        </a>
                    </li>
                    <!-- <li class=" ">
                        <a href="{{url('permissions')}}">
                            <span class="pcoded-mtext">Permissions</span>
                        </a>
                    </li> -->

                </ul>
            </li>

            {{-- <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="fa fa-wrench"></i></span>
                    <span class="pcoded-mtext">Configuration</span>
                </a>
                <ul class="pcoded-submenu">
                    <li class=" ">
                        <a href="{{url('lineofbusiness')}}">
                            <span class="pcoded-mtext">Line of Business</span>
                        </a>
                    </li>
                 </ul>
                <ul class="pcoded-submenu">
                    <li class=" ">
                        <a href="{{url('empstatus')}}">
                            <span class="pcoded-mtext">Employee Status</span>
                        </a>
                    </li>
                </ul>

                 <ul class="pcoded-submenu">
                        <li class=" ">
                        <a href="{{url('educations')}}">
                            <span class="pcoded-mtext">Education</span>
                        </a>
                       </li>
                 </ul>
                 <ul class="pcoded-submenu">
                        <li class=" ">
                        <a href="{{url('holidaytype')}}">
                            <span class="pcoded-mtext">Holliday Type</span>
                        </a>
                    </li>
                 </ul>



                 <ul class="pcoded-submenu">
                        <li class=" ">
                                <a href="{{url('sourceofhires')}}">
                                    <span class="pcoded-mtext">Source of Hire</span>
                                </a>
                        </li>
                 </ul>

                 <ul class="pcoded-submenu">
                        <li class=" ">
                                <a href="{{url('callstatus')}}">
                                    <span class="pcoded-mtext">Call Status</span>
                                </a>
                        </li>
                 </ul>
                  <ul class="pcoded-submenu">
                        <li class=" ">
                                <a href="{{url('callrelatedto')}}">
                                    <span class="pcoded-mtext">Call Related To</span>
                                </a>
                        </li>
                 </ul>

                 <ul class="pcoded-submenu">
                        <li class=" ">
                                <a href="{{url('state')}}">
                                    <span class="pcoded-mtext">State</span>
                                </a>
                        </li>
                 </ul>
                 <ul class="pcoded-submenu">
                        <li class=" ">
                        <a href="{{url('city')}}">
                            <span class="pcoded-mtext">City</span>
                        </a>
                    </li>
                 </ul>
                 <ul class="pcoded-submenu">
                        <li class=" ">
                                <a href="{{url('location')}}">
                                    <span class="pcoded-mtext">Location</span>
                                </a>
                        </li>
                 </ul>
            </li> --}}
            <li class="">
                <a href="{{url('/configurations')}}">
                    <span class="pcoded-micon"><i class="fa fa-wrench"></i></span>
                    <span class="pcoded-mtext">Configurations</span>
                </a>
            </li>
            {{-- <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="fa fa-cubes"></i></span>
                    <span class="pcoded-mtext">Products</span>
                </a>
                <ul class="pcoded-submenu">
                    <li class=" ">
                    <a href="{{url('/product-list')}}">
                        <span class="pcoded-mtext"> Products</span>
                        </a>
                    </li>
                    <li class=" ">
                        <a href="{{url('add-product')}}">
                            <span class="pcoded-mtext"> Add Product</span>
                        </a>
                    </li>
                    <li class=" ">
                        <a href="{{url('product-inventory')}}">
                            <span class="pcoded-mtext">Product Inventory</span>
                        </a>
                    </li>
                </ul>
            </li>
             <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="fa fa-bars"></i></span>
                    <span class="pcoded-mtext">Category</span>
                </a>
                <ul class="pcoded-submenu">
                    <li class=" ">
                    <a href="{{url('/category')}}">
                        <span class="pcoded-mtext">Add Category</span>
                        </a>
                    </li>
                    <li class=" ">
                        <a href="{{url('subcategory')}}">
                            <span class="pcoded-mtext"> Add Sub Category</span>
                        </a>
                    </li>

                </ul>
            </li> --}}
            @endhasanyrole
        </ul>
    </div>
</nav>
