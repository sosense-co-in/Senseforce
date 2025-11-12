<nav class="pcoded-navbar">
    <div class="pcoded-inner-navbar main-menu">
        {{-- <div class="pcoded-navigatio-lavel">Navigation</div> --}}
        <ul class="pcoded-item pcoded-left-item">
            <li class="">
                <a href="{{url('/admin/dashboard')}}">
                    <span class="pcoded-micon"><i class="feather icon-home"></i></span>
                    <span class="pcoded-mtext">Dashboard</span>
                </a>
            </li>
            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="feather icon-layers"></i></span>
                    <span class="pcoded-mtext">Products</span>
                </a>
                <ul class="pcoded-submenu">
                    <li class=" ">
                    <a href="{{route('admin.product-list')}}">
                        <span class="pcoded-mtext">Products</span>
                        </a>
                    </li>
                    <li class=" ">
                        <a href="{{route('admin.add-product')}}">
                            <span class="pcoded-mtext">Add Product</span>
                        </a>
                    </li>
                    <li class=" ">
                        <a href="{{route('admin.product-inventory')}}">
                            <span class="pcoded-mtext">Product Inventory</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="feather icon-layers"></i></span>
                    <span class="pcoded-mtext">Category</span>
                </a>
                <ul class="pcoded-submenu">
                    <li class=" ">
                        <a href="{{route('admin.category')}}">
                            <span class="pcoded-mtext">Add Category</span>
                        </a>
                    </li>
                    <li class=" ">
                        <a href="{{route('admin.sub-category')}}">
                            <span class="pcoded-mtext">Add Sub-Category</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li class="">
                <a href="{{route('admin.customers')}}">
                    <span class="pcoded-micon"><i class="feather icon-menu"></i></span>
                    <span class="pcoded-mtext">Customers</span>
                </a>
            </li>
            <li class="">
                <a href="{{route('admin.open-order')}}">
                    <span class="pcoded-micon"><i class="feather icon-menu"></i></span>
                    <span class="pcoded-mtext">Order Management</span>
                </a>
            </li>
            <li class="">
                <a href="{{route('admin.offers')}}">
                    <span class="pcoded-micon"><i class="feather icon-menu"></i></span>
                    <span class="pcoded-mtext">Offer Management</span>
                </a>
            </li> 
            <li class="">
                <a href="{{route('admin.feedback')}}">
                    <span class="pcoded-micon"><i class="feather icon-menu"></i></span>
                    <span class="pcoded-mtext">Feedback Management</span>
                </a>
            </li>
            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon"><i class="feather icon-settings"></i></span>
                    <span class="pcoded-mtext">Settings</span>
                </a>
                <ul class="pcoded-submenu">
                    <li class=" ">
                        <a href="{{route('admin.product-color')}}">
                            <span class="pcoded-micon"><i class="feather icon-mobile"></i></span>
                            <span class="pcoded-mtext">Product Color</span>
                        </a>
                    </li>
                    <li class=" ">
                        <a href="{{route('admin.location')}}">
                            <span class="pcoded-micon"><i class="feather icon-mobile"></i></span>
                            <span class="pcoded-mtext">Add Location</span>
                        </a>
                    </li>
                    <li class=" ">
                        <a href="{{route('admin.terms-condition')}}">
                            <span class="pcoded-micon"><i class="feather icon-mobile"></i></span>
                            <span class="pcoded-mtext">Terms & Condition</span>
                        </a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="{{route('admin.contact-us-messages')}}">
                    <span class="pcoded-micon"><i class="feather icon-menu"></i></span>
                    <span class="pcoded-mtext">Contact Us</span>
                </a>
            </li>
            <li class="">
                <a href="{{route('admin.faq')}}">
                    <span class="pcoded-micon"><i class="feather icon-menu"></i></span>
                    <span class="pcoded-mtext">FAQ</span>
                </a>
            </li>
        </ul>
    </div>
</nav>
