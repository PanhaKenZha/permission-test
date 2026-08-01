<style>
    .kt-item_active{
        background-color: #F0F8FF;
    }
</style>
<!-- begin:: Header -->
<div id="kt_header" class="kt-header kt-grid__item  kt-header--fixed " data-ktheader-minimize="on">
    <div class="kt-header__top">
        <div class="kt-container  kt-container--fluid ">

            <!-- begin:: Brand -->
            <div class="kt-header__brand   kt-grid__item" id="kt_header_brand">
                <div class="kt-header__brand-logo">
                    <a class="logo" href="javascript:;">
                        {{-- <img alt="Logo" src="{{asset('demo8/assets/media/demos/demo8/click-logo.webp')}}" class="kt-header__brand-logo-default" width="230px" /> --}}
                        {{-- <img alt="Logo" src="{{asset('demo8/assets/media/demos/demo8/click-logo.webp')}}" class="kt-header__brand-logo-sticky" width="230px" /> --}}
                        <img alt="Logo" src="https://placehold.co/1772x469" class="kt-header__brand-logo-default" width="230px" />
                        <img alt="Logo" src="https://placehold.co/1772x469" class="kt-header__brand-logo-sticky" width="230px" />
                    </a>
                </div>
            </div>

            <!-- end:: Brand -->

            <!-- begin:: Header Topbar -->
            <div class="kt-header__topbar">
                <div class="kt-header__topbar-item dropdown">
                    <div class="kt-header__topbar-wrapper" data-toggle="dropdown" data-offset="0px,10px" aria-expanded="false">
                        <span class="kt-header__topbar-icon">
                            <i class="flaticon2-bell-alarm-symbol"></i><span id="count-notif" class="kt-badge kt-badge--username kt-badge--unified-danger kt-badge--lg kt-badge--rounded kt-badge--bold" style="color:white; background-color:red; padding: 10px;">0</span>
                            <span class="kt-badge kt-badge--success kt-hidden"></span>
                        </span>
                    </div>
                    <div class="dropdown-menu dropdown-menu-fit dropdown-menu-right dropdown-menu-anim dropdown-menu-xl" style="">
                        <form>
                            <!--begin: Head -->
                            <div class="kt-head kt-head--skin-light kt-head--fit-x kt-head--fit-b">
                                <h3 class="kt-head__title">
                                    Notifikasi 
                                    &nbsp;
                                    <span class="btn btn-label-primary btn-sm btn-bold btn-font-md" id="count-notif2">0</span>
                                </h3>
                                <ul class="nav nav-tabs nav-tabs-line nav-tabs-bold nav-tabs-line-3x nav-tabs-line-brand  kt-notification-item-padding-x" role="tablist">
                                    &nbsp;
                                </ul>
                            </div>
                            <!--end: Head -->
                            <div class="tab-content">
                                <div class="tab-pane active show" id="topbar_notifications_notifications" role="tabpanel">
                                    <div class="kt-notification kt-margin-t-10 kt-margin-b-10 kt-scroll ps" data-scroll="true" data-height="300" data-mobile-height="200" style="height: 300px; overflow: hidden;">
                                        <div id="content-notif">
                                        </div>
                                        <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                                            <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;">
                                            </div>
                                        </div>
                                        <div class="ps__rail-y" style="top: 0px; right: 0px;">
                                            <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
           
                <!--begin: Quick actions -->
                <div class="kt-header__topbar-item dropdown">
                    <div class="kt-header__topbar-wrapper" data-toggle="dropdown" data-offset="0px,10px">
                        <span class="kt-header__topbar-icon"><i class="flaticon2-gear"></i></span>
                    </div>
                    <div class="dropdown-menu dropdown-menu-fit dropdown-menu-right dropdown-menu-anim dropdown-menu-xl">
                        <form>

                            <!--begin: Head -->
                            <div class="kt-head kt-head--skin-light">
                                <h3 class="kt-head__title">
                                     Pengaturan
                                    <span class="kt-space-15"></span>
                                </h3>
                            </div>

                            <!--end: Head -->

                            <!--begin: Grid Nav -->
                            <div class="kt-grid-nav kt-grid-nav--skin-light">
                                @if(Auth::user()->role != 'head')
                                <div class="kt-grid-nav__row">
                             
                                    <a href="{{route('permission-type')}}" class="kt-grid-nav__item @if($pages == 'permission-type') {{'kt-item_active'}}@endif">
                                        <span class="kt-grid-nav__icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" fill="green" class="bi bi-shield" viewBox="0 0 16 16">
                                                <path d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.893.533.12.057.218.095.293.118a.55.55 0 0 0 .101.025.615.615 0 0 0 .1-.025c.076-.023.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.775 11.775 0 0 1-2.517 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.777 11.777 0 0 1-2.517-2.453C1.928 10.487.545 7.169 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 62.456 62.456 0 0 1 5.072.56z"/>
                                              </svg></span>
                                        <span class="kt-grid-nav__title">Jenis Izin</span>
                                        <span class="kt-grid-nav__desc">&nbsp;</span>
                                    </a>
                               
                                    <a href="{{route('head')}}" class="kt-grid-nav__item @if($pages == 'head') {{'kt-item_active'}}@endif">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" fill="green" class="bi bi-person-bounding-box" viewBox="0 0 16 16">
                                            <path d="M1.5 1a.5.5 0 0 0-.5.5v3a.5.5 0 0 1-1 0v-3A1.5 1.5 0 0 1 1.5 0h3a.5.5 0 0 1 0 1h-3zM11 .5a.5.5 0 0 1 .5-.5h3A1.5 1.5 0 0 1 16 1.5v3a.5.5 0 0 1-1 0v-3a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 1-.5-.5zM.5 11a.5.5 0 0 1 .5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 1 0 1h-3A1.5 1.5 0 0 1 0 14.5v-3a.5.5 0 0 1 .5-.5zm15 0a.5.5 0 0 1 .5.5v3a1.5 1.5 0 0 1-1.5 1.5h-3a.5.5 0 0 1 0-1h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 1 .5-.5z"/>
                                            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm8-9a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                          </svg>
                                        <span class="kt-grid-nav__title">Head & Admin</span>
                                        <span class="kt-grid-nav__desc">&nbsp;</span>
                                    </a>
                                   
                                </div>
                                <div class="kt-grid-nav__row">
                                    <a href="{{route('divisi')}}" class="kt-grid-nav__item @if($pages == 'divisi') {{'kt-item_active'}}@endif">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" fill="green" class="bi bi-grid-3x3-gap-fill" viewBox="0 0 16 16">
                                            <path d="M1 2a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V2zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V2zM1 7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V7zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V7zM1 12a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-2zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-2zm5 0a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-2z"/>
                                        </svg>
                                        <span class="kt-grid-nav__title">Divisi</span>
                                        <span class="kt-grid-nav__desc">&nbsp;</span>
                                    </a>
                                    <a href="{{route('employee')}}" class="kt-grid-nav__item @if($pages == 'employee') {{'kt-item_active'}}@endif">
                                        <span class="kt-grid-nav__icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" fill="green" class="bi bi-people-fill" viewBox="0 0 16 16">
                                                <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                                                <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z"/>
                                                <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/>
                                              </svg> </span>
                                        <span class="kt-grid-nav__title">Karyawan</span>
                                        <span class="kt-grid-nav__desc">&nbsp;</span>
                                    </a>
                                </div>
                                <div class="kt-grid-nav__row">
                                <a href="{{route('announcement')}}" class="kt-grid-nav__item @if($pages == 'announcement') {{'kt-item_active'}}@endif">
                                        <span class="kt-grid-nav__icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="green" class="bi bi-people-fill" class="kt-svg-icon">
                                            <path fill-rule="evenodd" d="M16.3155516,16.1481997 C15.9540268,16.3503696 15.4970619,16.2211868 15.294892,15.859662 C15.0927222,15.4981371 15.2219049,15.0411723 15.5834298,14.8390024 C16.6045379,14.2679841 17.25,13.1909329 17.25,12 C17.25,10.8178416 16.614096,9.74756859 15.6048775,9.17309861 C15.2448979,8.96819005 15.1191879,8.51025767 15.3240965,8.15027801 C15.529005,7.79029835 15.9869374,7.66458838 16.3469171,7.86949694 C17.8200934,8.70806221 18.75,10.2731632 18.75,12 C18.75,13.7396897 17.8061594,15.3146305 16.3155516,16.1481997 Z M16.788778,19.8892305 C16.4155074,20.068791 15.9673493,19.9117581 15.7877887,19.5384876 C15.6082282,19.165217 15.7652611,18.7170589 16.1385317,18.5374983 C18.6312327,17.3383928 20.25,14.815239 20.25,12 C20.25,9.21171818 18.6622363,6.70862302 16.2061077,5.49544344 C15.8347279,5.31200421 15.682372,4.86223455 15.8658113,4.49085479 C16.0492505,4.11947504 16.4990201,3.96711914 16.8703999,4.15055837 C19.8335314,5.61416684 21.75,8.63546229 21.75,12 C21.75,15.3971108 19.7961591,18.4425397 16.788778,19.8892305 Z" fill-rule="nonzero" opacity="0.3"/>
                                            <path d="M7,16 L3.60776773,15.3215535 C2.67291934,15.1345839 2,14.3137542 2,13.3603922 L2,10.6396078 C2,9.68624577 2.67291934,8.86541613 3.60776773,8.67844645 L7,8 L10.2928932,4.70710678 C10.6834175,4.31658249 11.3165825,4.31658249 11.7071068,4.70710678 C11.8946432,4.89464316 12,5.14899707 12,5.41421356 L12,18.5857864 C12,19.1380712 11.5522847,19.5857864 11,19.5857864 C10.7347835,19.5857864 10.4804296,19.4804296 10.2928932,19.2928932 L7,16 Z"/>
                                        </svg></span>
                                        <span class="kt-grid-nav__title">Pengumuman</span>
                                        <span class="kt-grid-nav__desc">&nbsp;</span>
                                    </a>
                                </div>

                               
                                @endif
                                @if(Auth::user()->role != 'admin')
                                <div class="kt-grid-nav__row">
                                    <a href="{{route('employee')}}" class="kt-grid-nav__item @if($pages == 'employee') {{'kt-item_active'}}@endif">
                                        <span class="kt-grid-nav__icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" fill="green" class="bi bi-people-fill" viewBox="0 0 16 16">
                                                <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                                                <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z"/>
                                                <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/>
                                              </svg> </span>
                                        <span class="kt-grid-nav__title">Karyawan</span>
                                        <span class="kt-grid-nav__desc">&nbsp;</span>
                                    </a>
                                </div>
                                @endif
                            </div>
                            <!--end: Grid Nav -->
                        </form>
                    </div>
                </div>
                <!--end: Quick actions -->
                <!--begin: User bar -->
                <div class="kt-header__topbar-item kt-header__topbar-item--user">
                    <div class="kt-header__topbar-wrapper" data-toggle="dropdown" data-offset="0px,10px">
                        <span class="kt-header__topbar-welcome kt-visible-desktop">Hi,</span>
                        <span class="kt-header__topbar-username kt-visible-desktop">{{Auth::user()->name}}</span>
                        <img alt="Pic" src="{{asset('demo8/assets/media/users/300_21.jpg')}}" />
                        <span class="kt-header__topbar-icon kt-bg-brand kt-font-lg kt-font-bold kt-font-light kt-hidden">S</span>
                        <span class="kt-header__topbar-icon kt-hidden"><i class="flaticon2-user-outline-symbol"></i></span>
                    </div>
                    <div class="dropdown-menu dropdown-menu-fit dropdown-menu-right dropdown-menu-anim dropdown-menu-xl">

                        <!--begin: Head -->
                        <div class="kt-user-card kt-user-card--skin-light kt-notification-item-padding-x">
                            <div class="kt-user-card__avatar">
                                <img class="kt-hidden-" alt="Pic" src="{{asset('demo8/assets/media/users/300_25.jpg')}}" />

                                <!--use below badge element instead the user avatar to display username's first letter(remove kt-hidden class to display it) -->
                                <span class="kt-badge kt-badge--username kt-badge--unified-success kt-badge--lg kt-badge--rounded kt-badge--bold kt-hidden">S</span>
                            </div>
                            <div class="kt-user-card__name">
                                {{Auth::user()->name}}
                            </div>
                            <div class="kt-user-card__badge">
                                <span class="btn btn-label-primary btn-sm btn-bold btn-font-md">{{Auth::user()->role}}</span>
                            </div>
                        </div>

                        <!--end: Head -->

                        <!--begin: Navigation -->
                        <div class="kt-notification">
                            <a href="{{url("admin/profil/".Auth::user()->id)}}" class="kt-notification__item">
                                <div class="kt-notification__item-icon">
                                    <i class="flaticon2-calendar-3 kt-font-success"></i>
                                </div>
                                <div class="kt-notification__item-details">
                                    <div class="kt-notification__item-title kt-font-bold">
                                        Profil Saya
                                    </div>
                                   
                                </div>
                            </a>
                        
                            <div class="kt-notification__custom kt-space-between">
                                <a  href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-label btn-label-brand btn-sm btn-bold">
                                    Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                               
                            </div>
                        </div>

                        <!--end: Navigation -->
                    </div>
                </div>
            </div>
            <!-- end:: Header Topbar -->
        </div>
    </div>
    <div class="kt-header__bottom">
        <div class="kt-container  kt-container--fluid ">
            <!-- begin: Header Menu -->
            <button class="kt-header-menu-wrapper-close" id="kt_header_menu_mobile_close_btn"><i class="la la-close"></i></button>
            <div class="kt-header-menu-wrapper" id="kt_header_menu_wrapper">
                <div id="kt_header_menu" class="kt-header-menu kt-header-menu-mobile ">
                    <ul class="kt-menu__nav ">
                  
                        <li class="kt-menu__item  kt-menu__item--open @if($pages == 'dashboard') {{"kt-menu__item--here"}} @endif"><a href="{{route('dashboard')}}" class="kt-menu__link "><span class="kt-menu__link-text">Dashboard</span><i class="kt-menu__hor-arrow flaticon-home"></i><i class="kt-menu__ver-arrow la la-angle-right"></i></a></li>
                        @if(Auth::user()->role !='head')
                        <li class="kt-menu__item  kt-menu__item--open @if($pages == 'request-permission') {{"kt-menu__item--here"}}   @endif"><a href="{{route('request-permission')}}" class="kt-menu__link "><span class="kt-menu__link-text">Log Histori</span><i class="kt-menu__hor-arrow flaticon-earth-globe"></i><i class="kt-menu__ver-arrow la la-angle-right"></i></a></li>  
                        @endif
                    </ul>
                </div>
            </div>
            <!-- end: Header Menu -->
        </div>
    </div>
</div>
<!-- end:: Header -->

@push('script-js')

<script>
    Pusher.logToConsole = true;
    var pusher = new Pusher('10960b014aff81235f62', {
      cluster: 'ap1'
    });

    var channel = pusher.subscribe('notif-channel');
    channel.bind('notif-event', function(data) {
      data.name;
      data.description;
      playSound();
      shownotif();
    });
    function playSound() {
        const audio = new Audio('../../../ring/eventually.mp3');
        audio.play();
    }
    shownotif();
    function shownotif(){
        var temp = '<div id="content-notif"></div>'
        $.get("{{ url('/admin/notif/get') }}",function(data){
            $.each(data.notif, function(index, value){
                var d = new Date(value.created_at);
                if(value.name == '2'){
                    name = '<p><i class="fa fa-mug-hot kt-font-dark"></i>Makan Siang</p>';
                    route = "#";
                }else if(value.name=='16'){
                    name = '<p><i class="fa fa-mug-hot kt-font-dark"></i>Rokok</p>';
                    route = "#";
                }else if(value.name=='18'){
                    name = '<p><i class="fa fa-mug-hot kt-font-dark"></i>Sholat</p>';
                    route = "#";
                }
                if(value.read_at == 1){
                    temp +=`<a href="#" data-id="`+value.id+`" onclick="readAt(this)" class="kt-notification__item ">
                            <div class="kt-notification__item-icon">
                                `+name+`
                            </div>
                            <div class="kt-notification__item-details">
                                <div class="kt-notification__item-title">
                                   `+value.description+`
                                </div>
                                <div class="kt-notification__item-time">
                                   `+moment(d, "yyyy-mm-dd").fromNow()+`
                                </div>
                            </div>
                        </a>`;
                }
                $("#content-notif").html(temp);
            });
            $("#count-notif").html(data.count);
            $("#count-notif2").html(data.count);
            $("#count-notif3").html(data.count);
        });
    }
    function readAt(id){
        var id = $(id).data("id");
        $.get("{{ url('/admin/notif/readat')}}"+"/"+id, function(data){
           console.log(data);
           location.reload();
        });
    }
</script>
@endpush