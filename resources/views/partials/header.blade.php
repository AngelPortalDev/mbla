    <!-- header start -->
    <header id="xb-header-area" class="header-area is-sticky">
        {{-- <div class="header-top_wrap">
            <div class="container">
              <div class="header-top ul_li_between">
                  <div class="xb-help_desk">
                      <!-- <img src="assets/img/icon/hero_top-icon.png" alt="">
                      <p>Help Desk : <span>+1 (415) 555‑0132</span></p> -->
                  </div>
                  <div class="xb-info">
                      <ul class="ul_li align-items-end">
                          <li></li>
                          <li><a href="#!"></a></li>
                          <li><a href="#!"></a></li>
                          <li><a href="#!"></a></li>
                          <li><a href="#!"></a></li>
                          <li><a href="#!"></a></li>
                      </ul>
                  </div>
              </div>
            </div>
        </div> --}}
        <div class="xb-header">
            <div class="container">
                <div class="header__wrap ul_li_between">
                    <div class="header-logo">
                        <a href="{{ url('/') }}"><img src="{{ asset('assets/img/logo/AscenciaInternational-logo.png') }}" alt="Ascencia International Logo"
                                style="width: 155px;"></a>
                    </div>
                    <div class="main-menu__wrap ul_li navbar navbar-expand-lg">
                        <nav class="main-menu collapse navbar-collapse nav-menu">
                            <ul>

                                <li
                                    class="menu-item-has-children {{ Request::is('dba-degrees*', 'masters-of-business-administration*', 'masters-degrees*', 'postgraduate-diploma-programmes*', 'bachelor-degrees*', 'diploma-programmes*', 'award-certificates*') ? 'active' : '' }}">
                                    <a href="/programmes" class="nav-txt">Higher Education</a>
                                    <ul class="submenu nav-submenu">

                                        <li class="{{ Request::is('masters-degrees*') ? 'active' : '' }}"><a
                                                href="{{ url('masters-degrees') }}" target="_blank">Masters Degrees</a>
                                        </li>
                                    
                                        <li class="{{ Request::is('bachelor-degrees*') ? 'active' : '' }}"><a
                                                href="{{ url('bachelor-degrees') }}" target="_blank">Bachelor
                                                degrees</a></li>
                                        <li class="{{ Request::is('diploma-programmes*') ? 'active' : '' }}"><a
                                                href="{{ url('diploma-programmes') }}" target="_blank">Diploma
                                                programmes</a></li>

                                    </ul>
                                </li>
                                   <li class="{{ Request::is('study-in-france*') ? 'active' : '' }}"><a
                                                href="{{ url('study-in-france') }}" target="_blank">Student Life</a>
                                        </li>

                                   <li class="{{ Request::is('visa-requirements*') ? 'active' : '' }}"><a
                                                href="{{ url('visa-requirements') }}" target="_blank">Visa
                                                Requirements</a></li>

                                    <li class="{{ Request::is('living-in-paris*') ? 'active' : '' }}"><a
                                                href="{{ url('living-in-paris') }}" target="_blank">Living in Paris</a></li>
                            
                                                 <li class="{{ Request::is('ascencia-international*') ? 'active' : '' }}"><a
                                                href="{{ url('ascencia-international') }}" target="_blank">Ascencia International</a>
                                        </li>
                              

                                    </ul>
                                </li>
                                <!-- <li class="{{ Request::is('iqa-policy*') ? 'active' : '' }}">
                                    <a href="{{ url('contact') }}">Contact Us</a>
                                </li> -->
                                <div class="hs-header-btn study-with-us-btn">
                                    <a class="thm-btn thm-btn--stroke-black hover-2 study-with-us-btn-txt"
                                        href="{{ url('contact') }}" target="_blank"><span></span>Study with Us</a>
                                </div>

                            </ul>
                        </nav>
                        <div class="xb-header-wrap">
                            <div class="xb-header-menu">
                                <div class="xb-header-menu-scroll">
                                    <div class="xb-menu-close xb-hide-xl xb-close"></div>
                                    <div class="xb-logo-mobile xb-hide-xl">
                                        <a href="{{ url('/') }}" rel="home"><img
                                                src="{{ asset('assets/img/logo/AscenciaInternational-logo.png') }}" alt="Ascencia International Logo"></a>
                                    </div>
                                    <!-- <div class="xb-header-mobile-search xb-hide-xl">
                                        <form role="search" action="#">
                                            <input type="text" placeholder="Search..." name="s" class="search-field">
                                            <button class="search-submit" type="submit"><i class="far fa-search"></i></button>
                                        </form>
                                    </div> -->
                                    <nav class="xb-header-nav">
                                        <ul class="xb-menu-primary clearfix">
                                            <li
                                                class="menu-item menu-item-has-children {{ Request::is('dba-degrees*', 'masters-of-business-administration*', 'masters-degrees*', 'postgraduate-diploma-programmes*', 'bachelor-degrees*', 'diploma-programmes*', 'award-certificates*') ? 'current-menu-item' : '' }}">
                                                <a href="#!">Higher Education</a>
                                                <ul class="sub-menu">
                                                 
                                                    <li
                                                        class="{{ Request::is('masters-degrees*') ? 'current-menu-item' : '' }}">
                                                        <a href="{{ url('masters-degrees') }}"
                                                            target="_blank">Masters Degrees</a>
                                                    </li>
                                             
                                                    <li
                                                        class="{{ Request::is('bachelor-degrees*') ? 'current-menu-item' : '' }}">
                                                        <a href="{{ url('bachelor-degrees') }}"
                                                            target="_blank">Bachelor degrees</a>
                                                    </li>
                                                    <li
                                                        class="{{ Request::is('diploma-programmes*') ? 'current-menu-item' : '' }}">
                                                        <a href="{{ url('diploma-programmes') }}"
                                                            target="_blank">Diploma programmes</a>
                                                    </li>
                                            
                                                    <!-- <li><a href="#">Academic Calendar</a></li> -->
                                                </ul>
                                            </li>
                                         
                                            <li
                                                class="menu-item {{ Request::is('study-in-france*') ? 'current-menu-item' : '' }}">
                                                <a href="{{ url('study-in-france') }}">Student Life</a>
                                            </li>
                                             <li
                                                class="menu-item {{ Request::is('visa-requirements*') ? 'current-menu-item' : '' }}">
                                                <a href="{{ url('visa-requirements') }}">Visa Requirements</a>
                                            </li>
                                            <li
                                                class="menu-item {{ Request::is('living-in-paris*') ? 'current-menu-item' : '' }}">
                                                <a href="{{ url('living-in-paris') }}">Living in Paris</a>
                                            </li>

                                              <li
                                                class="menu-item {{ Request::is('ascencia-international*') ? 'current-menu-item' : '' }}">
                                                <a href="{{ url('ascencia-international') }}">Ascencia International</a>
                                            </li>
                                         
                                         
                                                 <li class="{{ Request::is('english-school*') ? 'active' : '' }}">
                                                <a class="nav-txt" href="{{ url('enrol-form') }}" target="_blank"
                                                    style="color: #ffcf02">Study with Us</a>
                                            </li>
                                           
                                            <!-- <li class="menu-item {{ Request::is('contact*') ? 'current-menu-item' : '' }}">
                                                <a href="{{ url('contact') }}" target="_blank">Contact</a>
                                            </li> -->
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                            <div class="xb-header-menu-backdrop"></div>
                        </div>
                    </div>
                    <!-- <div class="header-right ul_li">
                        <a class="header-search header-search-btn" href="javascript:void(0);">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10.5 3.75H15" stroke="#170006" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M10.5 6H12.75" stroke="#170006" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M15.75 8.625C15.75 12.5625 12.5625 15.75 8.625 15.75C4.6875 15.75 1.5 12.5625 1.5 8.625C1.5 4.6875 4.6875 1.5 8.625 1.5" stroke="#170006" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M16.5 16.5L15 15" stroke="#170006" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Search
                        </a>
                        <div class="language_dropdown dropdown">
                            <button class="dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              <span class="flag">
                                <img src="assets/img/icon/flag.png" alt="USA">
                              </span>
                              <span class="name">English</span>
                            </button>
                            <div class="dropdown-menu">
                              <ul class="unordered_list_block">
                                <li class="dropdown-item">
                                  <span class="flag">
                                    <img src="assets/img/icon/flag_saudi_arabia.webp" alt="Saudi Arabia">
                                  </span>
                                  <span class="name">Arabic</span>
                                </li>
                                <li class="dropdown-item">
                                  <span class="flag">
                                    <img src="assets/img/icon/flag_bangladesh.webp" alt="Bangladesh">
                                  </span>
                                  <span class="name">Bangali</span>
                                </li>
                                <li class="dropdown-item">
                                  <span class="flag">
                                    <img src="assets/img/icon/flag_usa.webp" alt="USA">
                                  </span>
                                  <span class="name">English</span>
                                </li>
                                <li class="dropdown-item">
                                  <span class="flag">
                                    <img src="assets/img/icon/flag_portugal.webp" alt="Portugal">
                                  </span>
                                  <span class="name">Portuguese</span>
                                </li>
                              </ul>
                            </div>
                          </div>
                    </div> -->
                    <div class="header-bar-mobile side-menu d-lg-none">
                        <a class="xb-nav-mobile" href="javascript:void(0);"><i class="fal fa-bars"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header end -->
