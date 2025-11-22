@extends('layouts.app')

@section('content')
    <div id="main-wrapper" class="page-wrapper">

        <!-- start container-->

        <div class="container-fluid">

            <!-- start row -->

            <div class="card mb-3 mt-4 business-analytics">

                <div class="card-body">

                    <div class="row trip-info total top">

                        <!-- column -->

                        <div class="col-lg-12">

                            <h3 class="card-title">{{ trans('lang.dashboard_totals_trip') }}</h3>

                        </div>

                        <!-- column -->

                        <div class="col-lg-3">

                            <div class="card card-box-with-icon bg--1">

                                <a href="{{ route('users.index') }}">

                                    <div class="card-body d-flex icon-blue">

                                        <div class="card-left">

                                            <h3 class="m-b-0 text-dark font-medium mb-2 users_count" id="users_count">{{ $total_users }}</h3>

                                            <h5 class="text-dark m-b-0">{{ trans('lang.dashboard_total_users') }}</h5>

                                        </div>

                                        <div class="card-right ml-auto">

                                            <i class="mdi mdi-account-multiple"></i>

                                        </div>

                                    </div>

                                </a>

                            </div>

                        </div>

                        <!-- column -->

                        <div class="col-lg-3">

                            <div class="card card-box-with-icon bg--5">

                                <a href="{{ route('drivers.index') }}">

                                    <div class="card-body d-flex icon-red">

                                        <div class="card-left">

                                            <h3 class="m-b-0 text-dark font-medium mb-2 driver_count" id="driver_count">{{ $total_drivers }}</h3>

                                            <h5 class="text-dark m-b-0">{{ trans('lang.dashboard_total_drivers') }}</h5>

                                        </div>

                                        <div class="card-right ml-auto">

                                            <i class="mdi mdi-car"></i>

                                        </div>

                                    </div>

                                </a>

                            </div>

                        </div>

                        <div class="col-lg-3">

                            <div class="card card-box-with-icon bg--6">

                                <a href="{{ route('owners.index') }}">

                                    <div class="card-body d-flex icon-red">

                                        <div class="card-left">

                                            <h3 class="m-b-0 text-dark font-medium mb-2 owners_count" id="owners_count">{{ $total_owners }}</h3>

                                            <h5 class="text-dark m-b-0">{{ trans('lang.owner_plural') }}</h5>

                                        </div>

                                        <div class="card-right ml-auto">

                                            <i class="mdi mdi-account-multiple"></i>

                                        </div>

                                    </div>

                                </a>

                            </div>

                        </div>

                        <div class="col-lg-3">

                            <div class="card card-box-with-icon bg--21">

                                <a href="{{ route('fleetdrivers.index') }}">

                                    <div class="card-body d-flex icon-red">

                                        <div class="card-left">

                                            <h3 class="m-b-0 text-dark font-medium mb-2 fleet_driver_count" id="fleet_driver_count">{{ $total_fleet_drivers }}</h3>

                                            <h5 class="text-dark m-b-0">{{ trans('lang.fleet_drivers') }}</h5>

                                        </div>

                                        <div class="card-right ml-auto">

                                            <i class="mdi mdi-account-multiple"></i>

                                        </div>

                                    </div>

                                </a>

                            </div>

                        </div>

                        <!-- column -->

                        <div class="col-lg-3">

                            <div class="card card-box-with-icon bg--24">

                                <div class="card-body icon-orange">

                                  <div class="d-flex">  

                                    <div class="card-left">

                                        <a href="{{ route('rides.index', ['status_selector' => 'completed']) }}">

                                            <h3 class="m-b-0 text-dark font-medium mb-2 total_earning" id="">

                                                @if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($total_earnings, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($total_earnings, $currency->decimal_digit) }}
                                                @endif

                                            </h3>

                                        </a>

                                        <a href="{{ route('rides.index', ['status_selector' => 'completed']) }}">

                                            <h6 id="earnings_count_ride" class="text-dark"><span>{{ trans('lang.dashboard_ride_total_earnings') }}</span>
                                                
                                             <strong>
                                                @if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($total_ride_earnings, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($total_ride_earnings, $currency->decimal_digit) }}
                                                @endif
                                            </strong>
                                            </h6>
                                        </a>

                                        <a href="{{ route('parcel.index', ['status_selector' => 'completed']) }}">

                                            <h6 id="earnings_count_today_intercity" class="text-dark"><span>{{ trans('lang.dashboard_parcel_total_earnings') }}</span>
                                                
                                            <strong>
                                                @if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($total_parcel_earnings, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($total_parcel_earnings, $currency->decimal_digit) }}
                                                @endif
                                            </strong>
                                            </h6>
                                        </a>
                                        <a href="{{ route('rental-orders.index',['status_selector' => 'completed']) }}">


                                            <h6 id="total_earning_rental" class="text-dark"><span>{{ trans('lang.dashboard_rental_total_earnings') }}</span>
                                                
                                             <strong>
                                                @if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($total_rental_earnings, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($total_rental_earnings, $currency->decimal_digit) }}
                                                @endif
                                            </strong>

                                            </h6>
                                        </a>
                                    </div>

                                    <div class="card-right ml-auto">

                                        <i class="mdi mdi-wallet"></i>

                                    </div>
                                  </div>

                                  <div class="total-earnings pt-2">  
                                    <h5 class="text-dark d-flex align-items-center justify-content-between"><span>  
                                        @if ($currency->symbol_at_right == 'true')
                                            {{ number_format($total_earnings, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                        @else
                                            {{ $currency->symbole . ' ' . number_format($total_earnings, $currency->decimal_digit) }}
                                        @endif
                                        </span>
                                        <input type="number" value="{{ $total_earnings }}" id="total_earning" hidden />

                                        <strong>{{ trans('lang.dashboard_total_earnings') }}</strong>
                                        
                                     </h5> 
                                 </div>

                                </div>

                            </div>

                        </div>

                        <div class="col-lg-3">

                            <div class="card card-box-with-icon bg--14">

                                <div class="card-body icon-orange">
                                  <div class="d-flex">
                                    <div class="card-left">

                                        <a href="{{ route('rides.index', ['status_selector' => 'completed']) }}">

                                            <h3 class="m-b-0 text-dark font-medium mb-2 admin_commission" id="">

                                                @if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($total_admin_commission, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($total_admin_commission, $currency->decimal_digit) }}
                                                @endif

                                            </h3>

                                        </a>
                                        <a href="{{ route('parcel.index', ['status_selector' => 'completed']) }}">

                                            <h6 id="parcel_admin_commission" class="text-dark"><span>{{ trans('lang.dashboard_ride_total_earnings') }}</span>

                                              <strong>
                                                @if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($total_ride_commission, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($total_ride_commission, $currency->decimal_digit) }}
                                                @endif
                                              </strong>    

                                            </h6>

                                        </a>


                                        <a href="{{ route('parcel.index', ['status_selector' => 'completed']) }}">

                                            <h6 id="parcel_admin_commission" class="text-dark"><span>{{ trans('lang.dashboard_parcel_total_earnings') }}</span>

                                              <strong>
                                                @if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($total_parcel_admin_commission, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($total_parcel_admin_commission, $currency->decimal_digit) }}
                                                @endif
                                              </strong>    

                                            </h6>

                                        </a>

                                        <a href="{{ route('rental-orders.index',['status_selector' => 'completed']) }}">

                                            <h6 id="rental_admin_commission" class="text-dark"><span>{{ trans('lang.dashboard_rental_total_earnings') }}</span>

                                              <strong>
                                                @if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($total_rental_admin_commission, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($total_rental_admin_commission, $currency->decimal_digit) }}
                                                @endif
                                              </strong>    

                                            </h6>

                                        </a>


                                    </div>

                                    <div class="card-right ml-auto">

                                        <i class="mdi mdi-wallet"></i>

                                    </div>

                                   </div>

                                    <div class="total-earnings pt-2">
                                        <input type="number" value="{{ $total_admin_commission }}" id="admin_commission" hidden />

                                        <h5 class="text-dark m-b-0">{{ trans('lang.dashboard_total_admin_commission') }}</h5>
                                   </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- start row -->

                    <div class="row trip-info total bottom">

                        <!-- column -->

                        <div class="col-lg-12 col-md-12">

                            <div class="row">

                                <div class="col-md-3">

                                    <div class="card">

                                        <div class="card-body card-blue icon-white">
                                          <div class="d-flex">  

                                            <div class="card-left">

                                                <a href="{{ route('rides.index', ['status_selector' => 'completed']) }}">

                                                    <h2 class="m-b-0 text-white font-medium">{{ $completed_rides }}</h2>

                                                </a>

                                                <a href="{{ route('rides.index', ['status_selector' => 'completed']) }}">

                                                    <h6 class="mb-2 text-white font-medium"><span>{{ trans('lang.dashboard_ride_total_earnings') }}</span> <strong>{{ $completed_ride_rides }}</strong></h6>

                                                </a>

                                                <a href="{{ route('parcel.index', ['status_selector' => 'completed']) }}">

                                                    <h6 class="mb-2 text-white font-medium"><span>{{ trans('lang.dashboard_parcel_total_earnings') }}</span> <strong>{{ $completed_parcel_rides }}</strong></h6>

                                                </a>

                                                <a href="{{ route('rental-orders.index', ['status_selector' => 'completed']) }}">

                                                    <h6 class="mb-2 text-white font-medium"><span>{{ trans('lang.dashboard_rental_total_earnings') }}</span> <strong>{{ $completed_rental_rides }}</strong></h6>

                                                </a>


                                            </div>

                                            <div class="card-right ml-auto">

                                                <i class="mdi mdi-calendar-check"></i>

                                            </div>
                                           </div> 


                                             <div class="total-earnings pt-2">   

                                                <h5 class="m-b-0 text-white">{{ trans('lang.dashboard_completed_trip') }}</h5>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-3">

                                    <div class="card">

                                        <div class="card-body card-graph icon-red">
                                          <div class="d-flex">
                                            <div class="card-left">

                                                <a href="{{ route('rides.index', ['status_selector' => 'confirmed']) }}">

                                                    <h3 class="m-b-0 text-dark font-medium">{{ $confirmed_rides }}</h3>

                                                </a>
                                                <a href="{{ route('rides.index', ['status_selector' => 'confirmed']) }}">

                                                    <h6 class="mb-2 text-dark font-medium"><span>{{ trans('lang.dashboard_ride_total_earnings') }}</span>
                                                     <strong>{{ $confirmed_ride_rides }}</strong>  </h6>

                                                </a>

                                                <a href="{{ route('parcel.index', ['status_selector' => 'confirmed']) }}">

                                                    <h6 class="mb-2 text-dark font-medium"><span>{{ trans('lang.dashboard_parcel_total_earnings') }}</span> <strong>{{ $confirmed_parcel_rides }}</strong>  </h6>

                                                </a>

                                                <a href="{{ route('rental-orders.index', ['status_selector' => 'confirmed']) }}">

                                                    <h6 class="mb-2 text-dark font-medium"><span>{{ trans('lang.dashboard_rental_total_earnings') }}</span> <strong>  {{ $confirmed_rental_rides }}</strong>  </h6>

                                                </a>


                                            </div>

                                            <div class="card-right ml-auto">

                                                <i class="mdi mdi-car-connected"></i>

                                            </div>
                                           </div> 

                                            <div class="total-earnings pt-2">    

                                                <h5 class="text-dark m-b-0">{{ trans('lang.dashboard_confirmed_trip') }}</h5>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-3">

                                    <div class="card">

                                        <div class="card-body card-red icon-white">

                                            <div class="d-flex">


                                            <div class="card-left">

                                                <a href="{{ route('rides.index', ['status_selector' => 'rejected']) }}">

                                                    <h2 class="m-b-0 text-white font-medium" >{{ $canceled_rides }}</h2>

                                                </a>
                                                <a href="{{ route('rides.index',['status_selector' => 'rejected']) }}">

                                                    <h6 class="mb-2 text-white font-medium"><span>{{ trans('lang.dashboard_ride_total_earnings') }}</span><strong>{{ $canceled_ride_rides }}</strong> </h6>

                                                </a>

                                                <a href="{{ route('parcel.index', ['status_selector' => 'rejected']) }}">

                                                    <h6 class="mb-2 text-white font-medium"><span>{{ trans('lang.dashboard_parcel_total_earnings') }}</span><strong>{{ $canceled_parcel_rides }}</strong> </h6>

                                                </a>
                                                <a href="{{ route('rental-orders.index', ['status_selector' => 'rejected']) }}">

                                                    <h6 class="mb-2 text-white font-medium"><span>{{ trans('lang.dashboard_rental_total_earnings') }}</span><strong>{{ $canceled_rental_rides }}</strong> </h6>

                                                </a>


                                            </div>

                                            <div class="card-right ml-auto position-relative over-icon-box">

                                                <i class="mdi mdi-car"></i>

                                                <i class="mdi mdi-close position-absolute over-icon"></i>

                                            </div>

                                           </div>

                                            <div class="total-earnings pt-2">

                                                <h5 class="m-b-0 text-white">{{ trans('lang.dashboard_cancelled_trip') }}</h5>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- end row -->

                </div>

            </div>

            <!-- end row -->

            <!-- start row -->

            <div class="card mb-3 mt-4 business-analytics">

                <div class="card-body">

                    <div class="row trip-info today top">

                        <!-- column -->

                        <div class="col-lg-12">

                            <h3 class="card-title">{{ trans('lang.dashboard_today_trip') }}</h3>

                        </div>

                        <!-- column -->

                        <div class="col-lg-3">

                            <div class="card card-box-with-icon bg--1">

                                <a href="{{ route('users.index') }}">

                                    <div class="card-body d-flex icon-blue">

                                        <div class="card-left">

                                            <h3 class="m-b-0 text-dark font-medium mb-2">{{ $today_users }}</h3>

                                            <h5 class="text-dark m-b-0">{{ trans('lang.dashboard_today_users') }}</h5>

                                        </div>

                                        <div class="card-right ml-auto">

                                            <i class="mdi mdi-account-multiple-plus"></i>

                                        </div>

                                    </div>

                                </a>

                            </div>

                        </div>

                        <!-- column -->

                        <div class="col-lg-3">

                            <div class="card card-box-with-icon bg--5">

                                <a href="{{ route('drivers.index') }}">

                                    <div class="card-body d-flex icon-red">

                                        <div class="card-left">

                                            <h3 class="m-b-0 text-dark font-medium mb-2">{{ $today_drivers }}</h3>

                                            <h5 class="text-dark m-b-0">{{ trans('lang.dashboard_today_drivers') }}</h5>

                                        </div>

                                        <div class="card-right ml-auto">

                                            <i class="mdi mdi-car"></i>

                                        </div>

                                    </div>

                                </a>

                            </div>

                        </div>

                        <div class="col-lg-3">

                            <div class="card card-box-with-icon bg--6">

                                <a href="{{ route('owners.index') }}">

                                    <div class="card-body d-flex icon-red">

                                        <div class="card-left">

                                            <h3 class="m-b-0 text-dark font-medium mb-2">{{ $today_owners }}</h3>

                                            <h5 class="text-dark m-b-0">{{ trans('lang.owner_plural') }}</h5>

                                        </div>

                                        <div class="card-right ml-auto">

                                            <i class="mdi mdi-account-multiple-plus"></i>

                                        </div>

                                    </div>

                                </a>

                            </div>

                        </div>

                        <div class="col-lg-3">

                            <div class="card card-box-with-icon bg--21">

                                <a href="{{ route('fleetdrivers.index') }}">

                                    <div class="card-body d-flex icon-red">

                                        <div class="card-left">

                                            <h3 class="m-b-0 text-dark font-medium mb-2">{{ $today_fleet_drivers }}</h3>

                                            <h5 class="text-dark m-b-0">{{ trans('lang.fleet_drivers') }}</h5>

                                        </div>

                                        <div class="card-right ml-auto">

                                            <i class="mdi mdi-account-multiple-plus"></i>

                                        </div>

                                    </div>

                                </a>

                            </div>

                        </div>


                        <!-- column -->

                        <div class="col-lg-3">

                            <div class="card card-box-with-icon bg--24">

                                <div class="card-body icon-red">

                                  <div class="d-flex">  

                                    <div class="card-left">

                                        <a href="{{ route('rides.index', ['status_selector' => 'completed']) }}">

                                            <h3 class="m-b-0 text-dark font-medium mb-2">

                                                @if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($today_earnings, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($today_earnings, $currency->decimal_digit) }}
                                                @endif

                                            </h3>

                                        </a>
                                        <a href="{{ route('rides.index', ['status_selector' => 'completed']) }}">

                                            <h6 id="ride_total_earnings" class="text-dark"><span>{{ trans('lang.dashboard_ride_total_earnings') }}</span>

                                              <strong>
                                                @if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($today_ride_earnings, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($today_ride_earnings, $currency->decimal_digit) }}
                                                @endif
                                            </strong>

                                            </h6>

                                        </a>

                                        <a href="{{ route('parcel.index', ['status_selector' => 'completed']) }}">

                                            <h6 id="parcel_total_earnings" class="text-dark"><span>{{ trans('lang.dashboard_parcel_total_earnings') }}</span><strong>@if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($today_parcel_earnings, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($today_parcel_earnings, $currency->decimal_digit) }}
                                                @endif
                                            </strong>

                                            </h6>

                                        </a>
                                        <a href="{{ route('rental-orders.index',  ['status_selector' => 'completed']) }}">

                                            <h6 id="rental_today_earnings" class="text-dark"><span>{{ trans('lang.dashboard_rental_total_earnings') }}</span><strong>@if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($today_rental_earnings, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($today_rental_earnings, $currency->decimal_digit) }}
                                                @endif
                                            </strong>

                                            </h6>

                                        </a>

                                    </div>

                                    <div class="card-right ml-auto">

                                        <i class="mdi mdi-car"></i>

                                    </div>

                                    </div>

                                    <div class="total-earnings pt-2">
                                        <h5 class="text-dark m-b-0">{{ trans('lang.dashboard_total_earnings') }}</h5>
                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- column -->

                        <div class="col-lg-3">

                            <div class="card card-box-with-icon bg--14">

                                <div class="card-body icon-orange">

                                    <div class="d-flex">

                                    <div class="card-left">

                                        <a href="{{ route('rides.index', ['status_selector' => 'completed']) }}">

                                            <h3 class="m-b-0 text-dark font-medium mb-2 admin_commission" id="admin_commission">

                                                @if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($today_admin_commission, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($today_admin_commission, $currency->decimal_digit) }}
                                                @endif

                                            </h3>

                                        </a>
                                        <a href="{{  route('rides.index', ['status_selector' => 'completed']) }}">

                                            <h6 id="ride_admin_commission" class="text-dark"><span>{{ trans('lang.dashboard_ride_total_earnings') }}</span><strong>@if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($today_ride_commission, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($today_ride_commission, $currency->decimal_digit) }}
                                                @endif
                                              </strong>  

                                            </h6>

                                        </a>

                                        <a href="{{ route('parcel.index', ['status_selector' => 'completed']) }}">

                                            <h6 id="parcel_admin_commission" class="text-dark"><span>{{ trans('lang.dashboard_parcel_total_earnings') }}</span><strong>@if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($today_parcel_admin_commission, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($today_parcel_admin_commission, $currency->decimal_digit) }}
                                                @endif
                                              </strong>  

                                            </h6>

                                        </a>
                                        <a href="{{ route('parcel.index', ['status_selector' => 'completed']) }}">

                                            <h6 id="today_rental_admin_commission" class="text-dark"><span>{{ trans('lang.dashboard_rental_total_earnings') }}</span><strong>@if ($currency->symbol_at_right == 'true')
                                                    {{ number_format($today_rental_admin_commission, $currency->decimal_digit) . ' ' . $currency->symbole }}
                                                @else
                                                    {{ $currency->symbole . ' ' . number_format($today_rental_admin_commission, $currency->decimal_digit) }}
                                                @endif
                                              </strong>  

                                            </h6>

                                        </a>

                                        

                                    </div>

                                    <div class="card-right ml-auto">

                                        <i class="mdi mdi-wallet"></i>

                                    </div>

                                </div>

                                <div class="total-earnings pt-2">
                                    <h5 class="text-dark m-b-0">{{ trans('lang.dashboard_total_admin_commission') }}</h5>
                                </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- start row -->

                    <div class="row trip-info today bottom">

                        <!-- column -->

                        <div class="col-lg-12 col-md-12">

                            <div class="row">

                                <div class="col-md-3">

                                    <div class="card">

                                        <div class="card-body card-blue icon-white">
                                          <div class="d-flex">

                                            <div class="card-left">

                                                <a href="{{ route('rides.index', ['status_selector' => 'completed']) }}">

                                                    <h2 class="m-b-0 text-white font-medium">{{ $todays_completed_ride }}</h2>

                                                </a>

                                                <a href="{{ route('rides.index', ['status_selector' => 'completed']) }}">

                                                    <h6 class="mb-2 text-light font-medium"><span>{{ trans('lang.dashboard_ride_total_earnings') }}</span><strong>{{ $today_completed_ride_rides }}</strong></h6>

                                                </a>

                                                <a href="{{ route('parcel.index', ['status_selector' => 'completed']) }}">

                                                    <h6 class="mb-2 text-light font-medium"><span>{{ trans('lang.dashboard_parcel_total_earnings') }}</span><strong>{{ $today_parcel_completed_rides }}</strong></h6>

                                                </a>
                                                <a href="{{ route('rental-orders.index', ['status_selector' => 'completed']) }}">

                                                    <h6 class="mb-2 text-light font-medium"><span>{{ trans('lang.dashboard_rental_total_earnings') }}</span><strong>{{ $today_rental_completed_rides }}</strong></h6>

                                                </a>

                                                

                                            </div>

                                            <div class="card-right ml-auto">

                                                <i class="mdi mdi-calendar-check"></i>

                                            </div>
                                        </div>
                                         <div class="total-earnings pt-2">
                                           <h5 class="m-b-0 text-white">{{ trans('lang.dashboard_completed_trip') }}</h5>
                                         </div>
                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-3">

                                    <div class="card">

                                        <div class="card-body card-graph icon-red">

                                          <div class="d-flex">

                                            <div class="card-left">

                                                <a href="{{ route('rides.index', ['status_selector' => 'confirmed']) }}">

                                                    <h3 class="m-b-0 text-dark font-medium">{{ $today_confirmed_rides }}</h3>

                                                </a>

                                                <a href="{{ route('rides.index', ['status_selector' => 'confirmed']) }}">

                                                    <h6 class="mb-2 text-dark font-medium"><span>{{ trans('lang.dashboard_ride_total_earnings') }}</span><strong>{{ $today_confirmed_ride_rides }}</strong></h6>

                                                </a>

                                                <a href="{{ route('parcel.index', ['status_selector' => 'confirmed']) }}">

                                                    <h6 class="mb-2 text-dark font-medium"><span>{{ trans('lang.dashboard_parcel_total_earnings') }}</span><strong>{{ $today_parcel_confirmed_rides }}</strong></h6>

                                                </a>
                                                <a href="{{ route('rental-orders.index', ['status_selector' => 'confirmed']) }}">

                                                    <h6 class="mb-2 text-dark font-medium"><span>{{ trans('lang.dashboard_rental_total_earnings') }}</span><strong>{{ $today_rental_confirmed_rides }}</strong></h6>

                                                </a>

                                                

                                            </div>

                                            <div class="card-right ml-auto">

                                                <i class="mdi mdi-car-connected"></i>

                                            </div>
                                        </div>
                                       <div class="total-earnings pt-2">
                                        <h5 class="text-dark m-b-0">{{ trans('lang.dashboard_confirmed_trip') }}</h5>
                                       </div>


                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-3">

                                    <div class="card">

                                        <div class="card-body card-red icon-white">

                                          <div class="d-flex">

                                            <div class="card-left">

                                                <a href="{{ route('rides.index',  ['status_selector' => 'rejected']) }}">

                                                    <h2 class="m-b-0 text-white font-medium">{{ $today_canceled_rides }}</h2>

                                                </a>

                                                <a href="{{ route('rides.index', ['status_selector' => 'rejected']) }}">

                                                    <h6 class="mb-2 text-light font-medium"><span>{{ trans('lang.dashboard_ride_total_earnings') }}</span><strong>{{ $today_canceled_ride_rides }}</strong></h6>

                                                </a>

                                                <a href="{{ route('parcel.index', ['status_selector' => 'rejected']) }}">

                                                    <h6 class="mb-2 text-light font-medium"><span>{{ trans('lang.dashboard_parcel_total_earnings') }}</span><strong>{{ $today_parcel_canceled_rides }}</strong></h6>

                                                </a>

                                                <a href="{{ route('rental-orders.index', ['status_selector' => 'rejected']) }}">

                                                    <h6 class="mb-2 text-light font-medium"><span>{{ trans('lang.dashboard_rental_total_earnings') }}</span><strong>{{ $today_rental_canceled_rides }}</strong></h6>

                                                </a>

                                                

                                            </div>

                                            <div class="card-right ml-auto position-relative over-icon-box">

                                                <i class="mdi mdi-car"></i>

                                                <i class="mdi mdi-close position-absolute over-icon"></i>

                                            </div>
                                        </div>

                                        <div class="total-earnings pt-2">
                                            <h5 class="m-b-0 text-white">{{ trans('lang.dashboard_cancelled_trip') }}</h5>
                                        </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- end row -->

                </div>

            </div>

            <!-- end row -->

            <!--charts Start-->

            <div class=" daes-sec-sec">

                <div class="col-lg-12">

                    <div class="card">

                        <div class="card-header no-border">

                            <div class="d-flex justify-content-between">

                                <h3 class="card-title">{{ trans('lang.total_sales') }}</h3>

                            </div>

                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="sis-card-head-select-box d-flex align-items-center gap-2 mb-4">
                                        <div class="head-select-box">
                                            <div class="head-select-box-inner d-flex align-items-center">
                                                <label class="mb-0" for="">{{trans('lang.filter_by')}} </label>
                                                <select id="viewFilter" class="form-control">
                                                    <option value="year">{{trans('lang.view_full_year')}}</option>
                                                    <option value="month">{{trans('lang.view_by_month')}}</option>
                                                    <option value="custom">{{trans('lang.custom_date_range')}}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div id="monthYearFilters" class="head-select-box" style="display:inline-block;">
                                            <div class="head-select-box-inner d-flex align-items-center gap-2">
                                                <select id="monthFilter" class="form-control" style="display: none;"></select>
                                                <select id="yearFilter" class="form-control"></select>
                                            </div>
                                        </div>
                                        <div id="customDateFilters" class="head-select-box" style="display: none;">
                                            <div class="head-select-box-inner d-flex align-items-center gap-2">
                                                <input class="form-control" type="date" id="startDate" />
                                                <input class="form-control" type="date" id="endDate" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="position-relative mb-4">

                                <canvas id="sales-chart" height="200"></canvas>

                            </div>

                        </div>

                    </div>

                </div>
                <div class="row">
                    <div class="col-lg-6 mt-3">

                        <div class="card">

                            <div class="card-header no-border">

                                <div class="d-flex justify-content-between">

                                    <h3 class="card-title">{{ trans('lang.service_overview') }}</h3>

                                </div>

                            </div>

                            <div class="card-body">

                                <div class="flex-row">

                                    <canvas id="visitors" height="200"></canvas>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-6 mt-3">

                        <div class="card">

                            <div class="card-header no-border">

                                <div class="d-flex justify-content-between">

                                    <h3 class="card-title">{{ trans('lang.sales_overview') }}</h3>

                                </div>

                            </div>

                            <div class="card-body">

                                <div class="flex-row">

                                    <canvas id="commissions" height="200"></canvas>

                                </div>

                            </div>

                        </div>

                    </div>
                </div>

            </div>

            <!--charts End-->

            <div class="row">
            
                <div class="col-lg-6 mt-3">

                    <div class="card">

                        <div class="card-header no-border">

                            <div class="d-flex justify-content-between">

                                <h3 class="card-title">{{ trans('lang.latest_rides') }}</h3>

                            </div>

                        </div>

                        <div class="card-body">
                            <div class="table-responsive m-t-10">

                                <table id="example24" class="display nowrap table table-hover table-striped table-bordered table table-striped" cellspacing="0" width="100%">

                                    <thead>

                                        <tr>
                                            
                                            <th>{{ trans('lang.ride_id') }}</th>

                                            <th>{{ trans('lang.order_number') }}</th>

                                            <th>{{ trans('lang.userName') }}</th>

                                            <th>{{ trans('lang.driver_name') }}</th>                                            

                                            <th>{{ trans('lang.cost_amount') }}</th>

                                            <th>{{ trans('lang.status') }}</th>

                                            <th>{{ trans('lang.created') }}</th>

                                        </tr>

                                    </thead>

                                    <tbody id="append_list12">

                                        @if (count($rides) > 0)
                                            @foreach ($rides as $ride)
                                                <tr>                                                 

                                                    <td><a href="{{ route('ride.show', ['id' => $ride->id]) }}">{{ $ride->id }}</a>

                                                    <td><a href="{{ route('ride.show', ['id' => $ride->id]) }}">{{ $ride->booking_number }}</a>

                                                    </td>

                                                    <td>

                                                        @if ($ride->user_id != null)
                                                            <a href="{{ route('users.show', ['id' => $ride->user_id]) }}">{{ $ride->userPrenom }} {{ $ride->userNom }}

                                                            </a>
                                                        @else
                                                            @php

                                                                $userInfo = json_decode($ride->user_info, true);

                                                            @endphp

                                                            {{ $userInfo ? $userInfo['name'] : '' }}
                                                        @endif

                                                    </td>

                                                    <td>
                                                        @if($ride->driver_id)
                                                            <a href="{{ route('driver.show', ['id' => $ride->driver_id]) }}">{{ $ride->driverPrenom }} {{ $ride->driverNom }}</a>
                                                        @endif
                                                    </td>

                                                    
                                                    <?php $montant = floatval($ride->montant);
                                                    
                                                    $total_price = $montant;
                                                    
                                                    $discount = floatval($ride->discount);

                                                    if ($discount) {
                                                        $total_price = $montant - $discount;
                                                    }
                                                    
                                                    $tax = json_decode($ride->tax, true);
                                                    
                                                    $totalTaxAmount = 0;
                                                    
                                                    if (!empty($tax)) {
                                                        for ($i = 0; $i < sizeof($tax); $i++) {
                                                            $data = $tax[$i];
                                                    
                                                            if ($data['type'] == 'Percentage') {
                                                                $taxValue = (floatval($data['value']) * $total_price) / 100;
                                                            } else {
                                                                $taxValue = floatval($data['value']);
                                                            }
                                                    
                                                            $totalTaxAmount += floatval(number_format($taxValue, $currency->decimal_digit));
                                                        }
                                                    
                                                        $total_price = floatval($total_price) + $totalTaxAmount;
                                                    }
                                                    
                                                    if ($ride->tip_amount) {
                                                        $total_price = floatval($total_price) + floatval($ride->tip_amount);
                                                    }
                                                    
                                                    ?>

                                                    <td>

                                                        @if ($currency->symbol_at_right == 'true')
                                                            {{ number_format(floatval($total_price), $currency->decimal_digit) . '' . $currency->symbole }}
                                                        @else
                                                            {{ $currency->symbole . '' . number_format(floatval($total_price), $currency->decimal_digit) }}
                                                        @endif

                                                        </span>

                                                    </td>

                                                    <td>

                                                        @if ($ride->statut == 'completed')
                                                            <span class="badge badge-success">{{ $ride->statut }}<span>
                                                                @elseif($ride->statut == 'confirmed')
                                                                    <span class="badge badge-secondary">{{ $ride->statut }}<span>
                                                                        @elseif($ride->statut == 'new')
                                                                            <span class="badge badge-primary">{{ $ride->statut }}<span>
                                                                                @elseif($ride->statut == 'rejected')
                                                                                    <span class="badge badge-danger">{{ $ride->statut }}<span>
                                                                                        @elseif($ride->statut == 'driver_rejected')
                                                                                            <span class="badge badge-danger">{{ trans('lang.driver_rejected') }}<span>
                                                                                                @else
                                                                                                    <span class="badge badge-warning">{{ $ride->statut }}<span>
                                                        @endif

                                                    </td>

                                                    <td class="dt-time"><span class="date">{{ date('d F Y', strtotime($ride->creer)) }}</span>

                                                        <span class="time">{{ date('h:i A', strtotime($ride->creer)) }}</span>

                                                    </td>

                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="11" align="center">{{ trans('lang.no_result') }}</td>
                                            </tr>
                                        @endif

                                    </tbody>

                                </table>                                                            
                                
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-6 mt-3">
                    <div class="card">
                        <div class="card-header no-border">

                            <div class="d-flex justify-content-between">

                                <h3 class="card-title">{{ trans('lang.top_drivers') }}</h3>

                            </div>

                        </div>

                        <div class="card-body">
                            <div class="table-responsive m-t-10">
                                
                                <table id="example24"

                                    class="display nowrap table table-hover table-striped table-bordered table table-striped"

                                    cellspacing="0" width="100%">

                                    <thead>

                                        <tr>                                

                                            <th>{{trans('lang.driver_name')}}</th>

                                            <th>{{trans('lang.email')}}</th>

                                            <th>{{trans('lang.user_phone')}}</th>
                                        
                                            <th>{{trans('lang.total_ride')}}</th>
                                        

                                        </tr>

                                    </thead>

                                    <tbody id="append_list12">

                                        @if(count($topDrivers) > 0)

                                            @foreach($topDrivers as $driver)
                                                <tr>                             

                                                    <td> 
                                                        @if (file_exists(public_path('assets/images/driver' . '/' . $driver->photo_path)) && !empty($driver->photo_path))
                                                            <img class="rounded" style="width:50px" src="{{ asset('assets/images/driver') . '/' . $driver->photo_path }}" alt="image">
                                                        @else
                                                            <img class="rounded" style="width:50px" src="{{ asset('assets/images/placeholder_image.jpg') }}" alt="image">
                                                        @endif
                                                        <a href="{{ route('driver.show', ['id' => $driver->id]) }}"> 
                                                            {{ $driver->prenom }} {{ $driver->nom }}
                                                        </a>
                                                        @if($driver->is_verified)
                                                            <i class="mdi mdi-verified verified-icon" title="Verified"></i>
                                                        @endif
                                                    </td>                                
                                                    <td>{{ $driver->email}}</td>
                                                    <td>{{ $driver->phone}}</td>   
                                                    <td>{{ $driver->total_rides }}</td>  
                                                </tr>

                                            @endforeach

                                        @else

                                            <tr>
                                                <td colspan="11" align="center">{{trans("lang.no_result")}}</td>
                                            </tr>

                                        @endif

                                    </tbody>

                                </table>                                                          
                                
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <!-- end container -->

    </div>

    <!-- end page-wrapper -->
@endsection

@section('scripts')
    <script src="{{ asset('js/chart.js') }}"></script>

    <script type="text/javascript">
        var currency = '<?php echo $currency->symbole . ' '; ?>';

        var decimal_point = '<?php echo $currency->decimal_digit . ' '; ?>';

        var symbol_at_right = '<?php echo $currency->symbol_at_right; ?>';
        let myChart = null;
        $(document).ready(function() {
            setVisitors();
            setCommision();
            getTotalSales();
        });

        function getTotalSales() {
            const view = viewFilter.value;
            const year = parseInt(yearFilter.value);
            const month = parseInt(monthFilter.value);
            const startDate = $('#startDate').val();
            const endDate = $('#endDate').val();

            $.ajax({

                url: "home/sales_overview",

                method: "GET",
                data: {
                    view: view,
                    year: year,
                    month: month,
                    start_date: startDate,
                    end_date: endDate
                },

                success: function(response) {
                    var rideData = [];
                    var parcelData = [];
                    var rentalData = [];
                    for (let i = 1; i <= 12; i++) {
                        rideData.push(parseFloat(response.ride['v' + i]));
                        parcelData.push(parseFloat(response.parcel['v' + i]));
                        rentalData.push(parseFloat(response.rental['v' + i]));
                    }

                    var labels = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];

                    var $salesChart = $('#sales-chart');

                    renderChart($salesChart, rideData, parcelData, rentalData,labels);

                }



            });

        }


        function renderChart(chartNode, rideData, parcelData,rentalData, labels) {
            var ticksStyle = {
                fontColor: '#495057',
                fontStyle: 'bold'
            };

            var mode = 'index';
            var intersect = true;

            if (myChart) {
                myChart.destroy();
            }

            myChart = new Chart(chartNode, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                            label: "{{trans('lang.ride_sales')}}",
                            backgroundColor: '#2EC7D9',
                            borderColor: '#2EC7D9',
                            data: rideData
                        },
                        {
                            label: "{{trans('lang.parcel_sales')}}",
                            backgroundColor: '#B6A2DE',
                            borderColor: '#B6A2DE',
                            data: parcelData
                        },
                        {
                            label: "{{trans('lang.rental_sales')}}",
                            backgroundColor: '#B1DB6F',
                            borderColor: '#B1DB6F',
                            data: rentalData
                        },
                    ]
                },
                options: {
                    maintainAspectRatio: false,
                    tooltips: {
                        mode: mode,
                        intersect: intersect
                    },
                    hover: {
                        mode: mode,
                        intersect: intersect
                    },
                    legend: {
                        display: true // Show legend now that we have 2 datasets
                    },
                    scales: {
                        yAxes: [{
                            gridLines: {
                                display: true,
                                lineWidth: '4px',
                                color: 'rgba(0, 0, 0, .2)',
                                zeroLineColor: 'transparent'
                            },
                            ticks: $.extend({
                                beginAtZero: true,
                                callback: function(value, index, values) {
                                    return +value.toFixed(decimal_point);
                                }
                            }, ticksStyle)
                        }],
                        xAxes: [{
                            display: true,
                            gridLines: {
                                display: false
                            },
                            ticks: ticksStyle
                        }]
                    },
                    tooltips: {
                        mode: mode,
                        intersect: intersect,
                        callbacks: {
                            label: function(tooltipItem, data) {
                                let datasetLabel = data.datasets[tooltipItem.datasetIndex].label || '';
                                let value = parseFloat(tooltipItem.yLabel).toFixed(2);
                                return datasetLabel + ': ' + value;
                            }
                        }
                    }

                }
            });

            return myChart;
        }


        function setVisitors() {



            const data = {

                labels: [

                    "{{ trans('lang.dashboard_total_users') }}",
                    "{{ trans('lang.individual_drivers') }}",
                    "{{ trans('lang.owner_plural') }}",
                    "{{ trans('lang.fleet_drivers') }}",

                ],

                datasets: [{                    
                    
                    data: [jQuery("#users_count").text(), jQuery("#driver_count").text(), jQuery("#owners_count").text(), jQuery("#fleet_driver_count").text()],

                    backgroundColor: [
                        '#218be1',
                        '#B1DB6F',
                        '#feb84d',
                        '#9b77f8',



                    ],

                    hoverOffset: 4

                }]

            };



            return new Chart('visitors', {

                type: 'doughnut',

                data: data,

                options: {

                    maintainAspectRatio: false,

                }

            })

        }

        function setCommision() {
            const data = {
                labels: [
                    "{{ trans('lang.dashboard_total_earnings') }}",
                    "{{ trans('lang.admin_commission') }}"
                ],
                datasets: [{
                    data: [
                        parseFloat(jQuery("#total_earning").val()), 
                        parseFloat(jQuery("#admin_commission").val())
                    ],
                    backgroundColor: [
                        '#feb84d',
                        '#9b77f8',
                        '#fe95d3'
                    ],
                    hoverOffset: 4
                }]
            };

            return new Chart('commissions', {
                type: 'doughnut',
                data: data,
                options: {
                    maintainAspectRatio: false,
                    tooltips: {
                        callbacks: {
                            label: function(tooltipItem, chartData) {
                                let rawValue = chartData.datasets[0].data[tooltipItem.index];
                                let formattedValue = parseFloat(rawValue).toLocaleString(undefined, {
                                    minimumFractionDigits: decimal_point,
                                    maximumFractionDigits: decimal_point
                                });

                                let amount = (symbol_at_right === "true") 
                                    ? formattedValue + ' ' + currency 
                                    : currency + ' ' + formattedValue;

                                return chartData.labels[tooltipItem.index] + ': ' + amount;
                            }
                        }
                    }
                }
            });
        }
        const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "Octomber", "November", "December"];
        const monthFilter = document.getElementById('monthFilter');
        const yearFilter = document.getElementById('yearFilter');
        const viewFilter = document.getElementById('viewFilter');
        const customDateFilters = document.getElementById('customDateFilters');
        const monthYearFilters = document.getElementById('monthYearFilters');
        const startDateInput = document.getElementById('startDate');
        const endDateInput = document.getElementById('endDate');

        const currentYear = new Date().getFullYear();
        const currentMonth = new Date().getMonth() + 1;

        for (let y = currentYear; y >= currentYear - 5; y--) {
            yearFilter.innerHTML += `<option value="${y}" ${y === currentYear ? 'selected' : ''}>${y}</option>`;
        }

        months.forEach((m, index) => {
            monthFilter.innerHTML += `<option value="${index + 1}" ${index + 1 === currentMonth ? 'selected' : ''}>${m}</option>`;
        });

        viewFilter.addEventListener('change', () => {
            const view = viewFilter.value;

            if (view === 'month') {
                monthFilter.style.display = 'inline-block';
                yearFilter.style.display = 'inline-block';
                customDateFilters.style.display = 'none';
            } else if (view === 'year') {
                monthFilter.style.display = 'none';
                yearFilter.style.display = 'inline-block';
                customDateFilters.style.display = 'none';
            } else if (view === 'custom') {
                monthFilter.style.display = 'none';
                yearFilter.style.display = 'none';
                customDateFilters.style.display = 'inline-block';
            }
            customDateFilters.style.display = view === 'custom' ? 'inline-block' : 'none';
            getTotalSales();
        });
        [monthFilter, yearFilter, startDateInput, endDateInput].forEach(el => {
            el.addEventListener('change', getTotalSales);
        });
    </script>
@endsection
