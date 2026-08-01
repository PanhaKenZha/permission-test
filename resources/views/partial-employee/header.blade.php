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
                    <a href="javascript:;">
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

                <div class="employee-nav-search-wrap">
                    <form id="employeeNavSearchForm" class="employee-nav-search" role="search">
                        <i class="bi bi-search"></i>
                        <input id="employeeNavSearch" type="search" value="{{ request('q') }}" placeholder="Search my permits..." aria-label="Search employee permits">
                    </form>
                </div>

                <!--begin: Notif -->
                <div class="kt-header__topbar-item dropdown">
                    <div class="kt-header__topbar-wrapper" data-toggle="dropdown" data-offset="0px,10px" aria-expanded="false">
                        <span class="kt-header__topbar-icon">
                            <i class="flaticon2-bell-alarm-symbol"></i><span id="count-notif-karyawan" class="kt-badge kt-badge--username kt-badge--unified-danger kt-badge--lg kt-badge--rounded kt-badge--bold" style="color:white; background-color:red; padding: 10px;">0</span>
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
                                    <span class="btn btn-label-primary btn-sm btn-bold btn-font-md" id="count-notif-karyawan2">0</span>
                                </h3>
                                <ul class="nav nav-tabs nav-tabs-line nav-tabs-bold nav-tabs-line-3x nav-tabs-line-brand  kt-notification-item-padding-x" role="tablist">
                                    &nbsp;
                                </ul>
                            </div>
                            <!--end: Head -->
                            <div class="tab-content">
                                <div class="tab-pane active show" id="topbar_notifications_notifications" role="tabpanel">
                                    <div class="kt-notification kt-margin-t-10 kt-margin-b-10 kt-scroll ps" data-scroll="true" data-height="300" data-mobile-height="200" style="height: 300px; overflow: hidden;">
                                        <div id="content-notif-karyawan">

                                        </div>
                                    
                                        <div class="ps__rail-x" style="left: 0px; bottom: 0px;"><div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div></div><div class="ps__rail-y" style="top: 0px; right: 0px;"><div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div></div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!--end: Notif -->

                <!--begin: User bar -->
                <div class="kt-header__topbar-item kt-header__topbar-item--user">
                    <div class="kt-header__topbar-wrapper" data-toggle="dropdown" data-offset="0px,10px">
                        <span class="kt-header__topbar-welcome kt-visible-desktop">Hi,</span>
                        <span class="kt-header__topbar-username kt-visible-desktop">{{Auth::guard('karyawan')->user()->name}}</span>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white" style="width:38px;height:38px">{{ strtoupper(substr(Auth::guard('karyawan')->user()->name, 0, 1)) }}</span>
                        <span class="kt-header__topbar-icon kt-bg-brand kt-font-lg kt-font-bold kt-font-light kt-hidden">S</span>
                        <span class="kt-header__topbar-icon kt-hidden"><i class="flaticon2-user-outline-symbol"></i></span>
                    </div>
                    <div class="dropdown-menu dropdown-menu-fit dropdown-menu-right dropdown-menu-anim dropdown-menu-xl">

                        <!--begin: Head -->
                        <div class="kt-user-card kt-user-card--skin-light kt-notification-item-padding-x">
                            <div class="kt-user-card__avatar">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white" style="width:48px;height:48px">{{ strtoupper(substr(Auth::guard('karyawan')->user()->name, 0, 1)) }}</span>

                                <!--use below badge element instead the user avatar to display username's first letter(remove kt-hidden class to display it) -->
                                <span class="kt-badge kt-badge--username kt-badge--unified-success kt-badge--lg kt-badge--rounded kt-badge--bold kt-hidden">S</span>
                            </div>
                            <div class="kt-user-card__name">
                                {{Auth::guard('karyawan')->user()->name}}
                            </div>
                            <div class="kt-user-card__badge">
                                <span class="btn btn-label-primary btn-sm btn-bold btn-font-md">{{Auth::guard('karyawan')->user()->role}}</span>
                            </div>
                        </div>

                        <!--end: Head -->

                        <!--begin: Navigation -->
                        <div class="kt-notification">
                            <a href="{{url("karyawan/profil/".Auth::guard('karyawan')->user()->id)}}" class="kt-notification__item">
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
                                <a  href="{{ route('employee.logout') }}"  class="btn btn-label btn-label-brand btn-sm btn-bold">
                                    Logout
                                </a>
                                {{-- <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form> --}}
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
                        <li class="kt-menu__item  kt-menu__item--open @if($pages == 'dashboard') {{"kt-menu__item--here"}} @endif"><a href="{{route('employee.dashboard')}}" class="kt-menu__link "><span class="kt-menu__link-text">Dashboard</span><i class="kt-menu__hor-arrow flaticon-home"></i><i class="kt-menu__ver-arrow la la-angle-right"></i></a></li>
                        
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

    var channel = pusher.subscribe('notif-employee-channel');
    channel.bind('notif-employee-event', function(data) {
      data.name;
      data.description;
      playSound();
      shownotif();
    });
    function playSound() {
        const audio = new Audio('../../ring/eventually.mp3');
        audio.play();
    }
    shownotif();
    function shownotif(){
        var temp = '<div id="content-notif-karyawan"></div>'
        $.get("{{ url('/karyawan/notif/get') }}",function(data){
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
                if(value.read_at == 2){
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
                $("#content-notif-karyawan").html(temp);
            });
            $("#count-notif-karyawan").html(data.count);
            $("#count-notif-karyawan2").html(data.count);
        });
    }
    function readAt(id){
        var id = $(id).data("id");
        $.get("{{ url('/karyawan/notif/readat')}}"+"/"+id, function(data){
           console.log(data);
           
           location.reload();
        });
    }
</script>
@endpush
