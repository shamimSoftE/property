<div class="sidebar">
    <button class="res-sidebar-close-btn"><i class="las la-times"></i></button>
    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a href="{{route('dashboard')}}" class="sidebar__main-logo"><img
                    src="{{ asset(getInfo()?->logo) }}" alt="@lang('image')"></a>
        </div>

        <div class="sidebar__menu-wrapper" id="sidebar__menuWrapper">
            <ul class="sidebar__menu">
                <li class="sidebar-menu-item  {{ menuActive('dashboard') }}">
                    <a href="{{route('dashboard')}}" class="nav-link ">
                        <i class="menu-icon las la-chart-line"></i>
                        <span class="menu-title">@lang('Dashboard')</span>
                    </a>
                </li>
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{ menuActive(['house.*','flat.*','client.*','month.*','floor.*','category.*','room.*','user.*'],3)}}">
                        <i class="menu-icon las la-bell"></i>
                        <span class="menu-title">@lang('Administration')</span>
                    </a>
                    <div class="sidebar-submenu {{menuActive(['house.*','flat.*','client.','month.*','floor.*','category.*','room.*','user.*'],2)}} ">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive('month.index')}} ">
                                <a href="{{route('month.index')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('Month')</span>
                                </a>
                            </li>
                            <!-- <li class="sidebar-menu-item {{menuActive('category.index')}} ">
                                <a href="{{route('category.index')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('Category')</span>
                                </a>
                            </li> -->
                            <li class="sidebar-menu-item {{menuActive('house.index')}} ">
                                <a href="{{route('house.index')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('House')</span>
                                </a>
                            </li>
                            <!-- <li class="sidebar-menu-item {{menuActive('floor.index')}} ">
                                <a href="{{route('floor.index')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('Floor')</span>
                                </a>
                            </li> -->
                            <li class="sidebar-menu-item {{menuActive('flat.index')}} ">
                                <a href="{{route('flat.index')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('Flat')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('client.index')}} ">
                                <a href="{{route('client.index')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('Client')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('flatBooking')}} ">
                                <a href="{{route('flatBooking')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('Flat Booking')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('user.index')}} ">
                                <a href="{{route('user.index')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('User')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{ menuActive(['transaction.*','bank.account.*','cash.transaction.create','cash.transaction.edit','bank.transaction.*','client.payment.index'],3)}}">
                        <i class="menu-icon las la-bell"></i>
                        <span class="menu-title">@lang('Accounts')</span>
                    </a>
                    <div class="sidebar-submenu {{menuActive(['transaction.*','bank.account.*','cash.transaction.create','cash.transaction.edit','bank.transaction.*','client.payment.index'],2)}} ">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive('transaction.index')}} ">
                                <a href="{{route('transaction.index')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('Transaction')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('bank.account.index')}} ">
                                <a href="{{route('bank.account.index')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('Bank Account')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('bank.transaction.index')}} ">
                                <a href="{{route('bank.transaction.index')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('Bank Transaction')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive(['cash.transaction.create','cash.transaction.edit'])}} ">
                                <a href="{{route('cash.transaction.create')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('Cash Transaction')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('client.payment.index')}} ">
                                <a href="{{route('client.payment.index')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('Client Payment')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{ menuActive(['reports.*','cash.transaction.index','client.payment.edit'],3)}}">
                        <i class="menu-icon las la-bell"></i>
                        <span class="menu-title">@lang('Reports')</span>
                    </a>
                    <div class="sidebar-submenu {{menuActive(['reports.*','cash.transaction.index','client.payment.edit'],2)}} ">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive(['reports.house.ledger','client.payment.edit'])}} ">
                                <a href="{{route('reports.house.ledger')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('House Ledger')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('reports.customer.ledger')}} ">
                                <a href="{{route('reports.customer.ledger')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('Customer Ledger')</span>
                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('cash.transaction.index')}} ">
                                <a href="{{route('cash.transaction.index')}}" class="nav-link">
                                    <i class="menu-icon las la-caret-right"></i>
                                    <span class="menu-title">@lang('Cash Transaction Reports')</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="sidebar-menu-item  {{menuActive('setting.*')}}">
                    <a href="{{route('setting.index')}}" class="nav-link"
                        data-default-url="{{ route('setting.index') }}">
                        <i class="menu-icon las la-gift menu-icon"></i>
                        <span class="menu-title">@lang('Setting') </span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- sidebar end -->

@push('script')
<script>
    if ($('li').hasClass('active')) {
        $('#sidebar__menuWrapper').animate({
            scrollTop: eval($(".active").offset().top - 320)
        }, 500);
    }
</script>
@endpush
