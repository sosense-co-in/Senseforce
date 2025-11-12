<section class="header-navigation sticky-jump">
    <div class="navbar-header hidden-xs clearfix">
      <div class="container">
        <div class="row">
          <div class="col-sm-4 animated fadeInLeft">
            <nav id="menulinks-outer" class="menulinks hidden-sm row">
              <ul id="menulinks" class="nav navbar-nav">
                <li id="sticky-toggle">
                  <a
                    href="#caTnaV"
                    role="button"
                    data-toggle="collapse"
                    class="collapsed"
                    ><span class="icon-menu"></span
                  ></a>
                </li>
                <li class="hidden-sm">
                  <a class="menu" href="tel:"
                    ><i class="fa fa-phone"></i>
                    <span class="hidden-md"> +91 9906695500</span>
                  </a>
                </li>

                <!-- <li>
                  <a href="index.html" class="menu" target="_self">Home</a>
                </li> -->
                <!-- <li>
                  <a href="About-Us_ep_7.html" class="menu" target="_self"
                    >About Us</a
                  >
                </li> -->
                <!-- <li>
                  <a href="giftregistry_home.html" class="menu" target="_self"
                    >Gift Registry</a
                  >
                </li> -->
                <!-- <li>
                  <a href="myaccount.html" class="menu" target="_self"
                    >My Account</a
                  >
                </li> -->
                <li>
                  <a href="#" class="menu" target="_self"
                    ><i class="fa fa-envelope"></i> info@voodtek.com</a
                  >
                </li>
                <!-- <li>
                  <a href="blog.html" class="menu" target="_self">Blog</a>
                </li> -->
              </ul>
            </nav>
          </div>
          <div class="col-md-8 col-xs-12 animated fadeInRight">
            @guest
            <a href="#login-form" data-toggle="modal" class="top_links pull-right hidden-sm">
              <span class="icon-user"></span> Log In / Register
              <span class="sr-only">My Account</span>
            </a>
            @else
            
            <a class="top_links pull-right hidden-sm" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <span><i class="fa fa-sign-out-alt" ></i></span> Logout
              <span class="sr-only">Logout</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
              @csrf
              </form>
            {{-- <a href="/my_profile" class="">
              <span class="icon-user"></span> Logout
              <span class="sr-only">Logout</span>
            </a> --}}
            <a href="/my_profile" class="top_links pull-right hidden-sm">
              <span class="icon-user"></span> My Account
              <span class="sr-only">My Account</span>
            </a>
            @endguest
          </div>
        </div>
      </div>
    </div>
    <div class="wide-container container">
      <header class="site-header">
        <div class="container">
          <div class="row">
            <div class="col-xs-3 visible-xs text-center head-mobile-nav">
              <a href="#caTnaV" id="mobile-menu-trigger">
                <span class="icon-menu"></span>
                <div>Menu</div>
              </a>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-4 col-xs-6">
              <div class="row">
                <div class="logo">
                  <a href="/" title="Sample Store">
                    <img src="/img/logo.png" alt="Sample Store"/>
                      <!-- <h1>VoodTek</h1> -->
                </a>
                </div>
              </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-4 custom_mid hidden-xs">
              <div class="row">
                <div id="FRAME_SEARCH">
                  <div id="searchBox" class="searchBox">
                    <form
                      method="get"
                      name="searchForm"
                      action=""
                    >
                      <div class="search-form">
                        <input type="text" id="searchlight" name="keyword"
                        value="" placeholder="Search" class="search-text
                        form-control" / style="height: 40px;">
                        <button
                          type="submit"
                          class="search-submit btn btn-default"
                        >
                          <span class="icon-search"></span>
                        </button>
                      </div>
                    </form>
                    <div class="clear"></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-4 custom_mid hidden-xs">
              <div class="row">
                <button
                  type="button"
                  id="mobile-menu-trigger2"
                  class="pull-right btn btn-default visible-sm"
                >
                  <span class="icon-menu"></span> Menu
                  <span class="sr-only">Toggle navigation</span>
                </button>
                <ul class="nav navbar-nav navbar-right">
                  <li>
                    <a
                      href="#"
                      id="wishlist"
                      data-toggle="tooltip"
                      data-placement="bottom"
                      title="Track Order"
                      ><i
                        class="fas fa-truck fa-lg"
                        style="color: #96b26e;"
                      ></i>
                    </a>
                  </li>
                  <li>
                    <a
                      href="#"
                      id="wishlist"
                      data-toggle="tooltip"
                      data-placement="bottom"
                      title="Wishlist"
                      ><i
                        class="far fa-heart fa-lg"
                        style="color: #96b26e;"
                      ></i>
                      <span class="badge badge-primary">3</span></a
                    >
                  </li>
                  <li>
                    <a
                      href="/cart"
                      id="cart"
                      data-toggle="tooltip"
                      data-placement="bottom"
                      title="Cart"
                      ><i
                        class="fas fa-shopping-cart fa-lg"
                        style="color: #96b26e;"
                      ></i>
                      <span class="badge">7</span></a
                    >
                  </li>
                </ul>
                <!--end navbar-right -->

                <div class="clearfix"></div>
              </div>
            </div>
            <div class="col-xs-3 visible-xs text-center head-mobile-nav">
              <a
                href="#"
                class="pull-right"
                data-toggle="modal"
                data-target="#searchModal"
              >
                <span class="sr-only">Search</span>
                <span class="icon-search"></span>
                <div>Search</div>
              </a>
            </div>
          </div>
        </div>
      </header>
    </div>
    <section id="caTnaV" class="categoriesNav navbar-wrapper hidden-xs">
      <a
        href="#"
        class="sticky-ads abs-right2"
        data-toggle="modal"
        data-target="#searchModal"
      >
        <span class="icon-search"></span>
      </a>
      <a href="/cart" class="sticky-ads abs-right">
        <span class="icon-basket"></span>
      </a>
      <div class="container">
        <nav
          id="categories-outer"
          class="categories navbar-collapse collapse"
        >
          <ul id="categories" class="nav navbar-nav">
            <li class="">
              <a href="/products">
                <img
                  src="/img/icon/couch (3).png"
                  height="30px"
                  alt=""
                />
                <div class="caption" style="line-height: 25px;">
                  <p>Sofas</p>
                </div>
              </a>
            </li>
            <li class="">
              <a href="/products">
                <img src="/img/icon/bed.png" height="30px" alt="" />
                <div class="caption" style="line-height: 25px;">
                  <p>Beds</p>
                </div>
              </a>
            </li>
            <li class="">
              <a href="/products"
                ><img
                  src="/img/icon/chair.png"
                  height="40px"
                  alt=""
                />
                <div class="caption" style="line-height: 25px;">
                  <p>Dining</p>
                </div></a
              >
            </li>
            <li class="">
              <a href="/products"
                ><img
                  src="/img/icon/living-room.png"
                  height="30px"
                  alt=""
                />
                <div class="caption" style="line-height: 25px;">
                  <p>Decor</p>
                </div></a
              >
            </li>
            <li class="">
              <a href="/products"
                ><img
                  src="/img/icon/wardrobe.png"
                  height="30px"
                  alt=""
                />
                <div class="caption" style="line-height: 25px;">
                  <p>Cupboards</p>
                </div></a
              >
            </li>
            <li class="">
              <a href="/products"
                ><img
                  src="/img/icon/drawers.png"
                  height="25px"
                  alt=""
                />
                <div class="caption" style="line-height: 25px;">
                  <p>Storage</p>
                </div></a
              >
            </li>
            <li class="">
              <a href="/products"
                ><img
                  src="/img/icon/office-chair.png"
                  height="30px"
                  alt=""
                />
                <div class="caption" style="line-height: 25px;">
                  <p>Office</p>
                </div></a
              >
            </li>
            <li class="">
              <a href="/products"
                ><img
                  src="/img/icon/bedroom.png"
                  height="30px"
                  alt=""
                />
                <div class="caption" style="line-height: 25px;">
                  <p>Mattresses</p>
                </div></a
              >
            </li>
          </ul>
        </nav>
      </div>
      <div id="mobile-menu">
        asdgshkgha
      </div>
    </section>
  </section>