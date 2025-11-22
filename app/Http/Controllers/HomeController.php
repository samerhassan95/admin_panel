<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use App\Models\Currency;
use App\Models\Driver;
use App\Models\Requests;
use App\Models\UserApp;
use App\Models\Vehicle;
use App\Models\ParcelOrder;
use App\Models\RentalOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\Helper;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $date_start = date('Y-m-d 00:00:00');
        $date_end = date('Y-m-d 23:59:59');

        $currency = Currency::where('statut', 'yes')->first();

        $total_users = UserApp::count();       
        $total_drivers = Driver::where('role', 'driver')->where('isOwner', 'false')->where('ownerId', null)->count();
        $total_owners = Driver::leftJoin('vehicule', 'vehicule.id_conducteur', '=', 'conducteur.id')
            ->leftJoin('type_vehicule', 'type_vehicule.id', '=', 'vehicule.id_type_vehicule')->where('conducteur.role', '=', 'owner')->count();

        $total_fleet_drivers = Driver::leftJoin('vehicule', 'vehicule.id_conducteur', '=', 'conducteur.id')
            ->leftJoin('conducteur as owner', 'conducteur.ownerId', '=', 'owner.id')
            ->leftJoin('type_vehicule', 'type_vehicule.id', '=', 'vehicule.id_type_vehicule')
            ->where('conducteur.role', '=', 'driver')
            ->where('conducteur.ownerId', '!=', NULL)
            ->where('conducteur.ownerId', '!=', '')
            ->count();

        $today_users = UserApp::whereBetween('creer', [$date_start, $date_end])->count('id');
        $today_drivers = Driver::join('vehicule', 'vehicule.id_conducteur', '=', 'conducteur.id')
            ->join('type_vehicule', 'type_vehicule.id', '=', 'vehicule.id_type_vehicule')->where('conducteur.role', '=', 'driver')
            ->whereBetween('conducteur.creer', [$date_start, $date_end])->count();
        $today_owners = Driver::where('conducteur.role', '=', 'owner')
            ->whereBetween('conducteur.creer', [$date_start, $date_end])->count();            

        $today_fleet_drivers = Driver::join('vehicule', 'vehicule.id_conducteur', '=', 'conducteur.id')
            ->leftJoin('conducteur as owner', 'conducteur.ownerId', '=', 'owner.id')
            ->leftJoin('type_vehicule', 'type_vehicule.id', '=', 'vehicule.id_type_vehicule')
            ->where('conducteur.role', '=', 'driver')
            ->where('conducteur.ownerId', '!=', NULL)
            ->where('conducteur.ownerId', '!=', '')
            ->whereBetween('conducteur.creer', [$date_start, $date_end])->count();


        $new_rides = Requests::where('statut', 'new')->count('id');
        $on_rides = Requests::where('statut', 'on ride')->count('id');

        $confirmed_ride_rides = Requests::where('statut', 'confirmed')
            ->whereNull('deleted_at')
            ->count();

        $confirmed_parcel_rides = ParcelOrder::
            where('status', 'confirmed')
            ->count();

        $confirmed_rental_rides = RentalOrder::
            where('status', 'confirmed')
            ->count();

        $confirmed_rides = $confirmed_ride_rides + $confirmed_parcel_rides + $confirmed_rental_rides;


        $today_confirmed_ride_rides = Requests::where('statut', 'confirmed')
            ->whereNull('deleted_at')->whereBetween('requete.creer', [$date_start, $date_end])->count();

        $today_parcel_confirmed_rides = ParcelOrder::where('status', 'confirmed')->whereBetween('created_at', [$date_start, $date_end])->count();
        $today_rental_confirmed_rides = RentalOrder::where('status', 'confirmed')->whereBetween('created_at', [$date_start, $date_end])->count();

        $today_confirmed_rides = $today_confirmed_ride_rides + $today_parcel_confirmed_rides + $today_rental_confirmed_rides;
      
        $completed_ride_rides = Requests::leftjoin('user_app', 'requete.id_user_app', '=', 'user_app.id')
            ->join('conducteur', 'requete.id_conducteur', '=', 'conducteur.id')
            ->join('payment_method', 'requete.id_payment_method', '=', 'payment_method.id')
            ->where('requete.deleted_at', '=', NULL)
            ->where('requete.statut', 'completed')->count('requete.id');        

        $completed_parcel_rides = ParcelOrder::
            where('status', 'completed')->count();

        $completed_rental_rides = RentalOrder::where('status', 'completed')->count();

        $completed_rides = $completed_ride_rides + $completed_parcel_rides + $completed_rental_rides;

        $today_completed_ride_rides = Requests::leftjoin('user_app', 'requete.id_user_app', '=', 'user_app.id')
            ->join('conducteur', 'requete.id_conducteur', '=', 'conducteur.id')
            ->join('payment_method', 'requete.id_payment_method', '=', 'payment_method.id')
            ->where('requete.deleted_at', '=', NULL)
            ->where('requete.statut', 'completed')->whereBetween('requete.creer', [$date_start, $date_end])->count('requete.id');

        $today_parcel_completed_rides = ParcelOrder::where('status', 'completed')->whereBetween('created_at', [$date_start, $date_end])->count();
        $today_rental_completed_rides = RentalOrder::where('status', 'completed')->whereBetween('created_at', [$date_start, $date_end])->count();

        $today_completed_rides = $today_completed_ride_rides + $today_parcel_completed_rides + $today_rental_completed_rides;

        $canceled_ride_rides = Requests::leftjoin('user_app', 'requete.id_user_app', '=', 'user_app.id')
            ->join('conducteur', 'requete.id_conducteur', '=', 'conducteur.id')
            ->join('payment_method', 'requete.id_payment_method', '=', 'payment_method.id')
            ->where('requete.statut', 'canceled')
            ->orwhere('requete.statut', 'rejected')
            ->where('requete.deleted_at', '=', NULL)->count('requete.id');

        $canceled_parcel_rides = ParcelOrder::leftjoin('user_app', 'parcel_orders.id_user_app', '=', 'user_app.id')
            ->join('conducteur', 'parcel_orders.id_conducteur', '=', 'conducteur.id')
            ->join('payment_method', 'parcel_orders.id_payment_method', '=', 'payment_method.id')
            ->where('parcel_orders.status', 'canceled')
            ->orwhere('parcel_orders.status', 'rejected')
            ->count('parcel_orders.id');
        $canceled_rental_rides = RentalOrder::leftjoin('user_app', 'rental_orders.id_user_app', '=', 'user_app.id')
            ->join('conducteur', 'rental_orders.id_conducteur', '=', 'conducteur.id')
            ->join('payment_method', 'rental_orders.id_payment_method', '=', 'payment_method.id')
            ->where('rental_orders.status', 'canceled')
            ->orwhere('rental_orders.status', 'rejected')
            ->count('rental_orders.id');

        $canceled_rides =  $canceled_ride_rides +  $canceled_parcel_rides + $canceled_rental_rides;


        $today_canceled_ride_rides = Requests::leftjoin('user_app', 'requete.id_user_app', '=', 'user_app.id')
            ->join('conducteur', 'requete.id_conducteur', '=', 'conducteur.id')
            ->join('payment_method', 'requete.id_payment_method', '=', 'payment_method.id')
            ->where('requete.deleted_at', '=', NULL)
            ->whereIn('requete.statut', ['canceled', 'rejected'])->whereBetween('requete.creer', [$date_start, $date_end])->count('requete.id');

        $today_parcel_canceled_rides = ParcelOrder::leftjoin('user_app', 'parcel_orders.id_user_app', '=', 'user_app.id')
            ->join('conducteur', 'parcel_orders.id_conducteur', '=', 'conducteur.id')
            ->join('payment_method', 'parcel_orders.id_payment_method', '=', 'payment_method.id')
            ->whereIn('parcel_orders.status', ['canceled', 'rejected'])->whereBetween('parcel_orders.created_at', [$date_start, $date_end])->count('parcel_orders.id');
        $today_rental_canceled_rides = RentalOrder::leftjoin('user_app', 'rental_orders.id_user_app', '=', 'user_app.id')
            ->join('conducteur', 'rental_orders.id_conducteur', '=', 'conducteur.id')
            ->join('payment_method', 'rental_orders.id_payment_method', '=', 'payment_method.id')
            ->whereIn('rental_orders.status', ['canceled', 'rejected'])->whereBetween('rental_orders.created_at', [$date_start, $date_end])->count('rental_orders.id');
        $today_canceled_rides = $today_canceled_ride_rides +  $today_parcel_canceled_rides + $today_rental_canceled_rides;


        
        $total_ride_commission = Requests::where('statut', 'completed')->sum('admin_commission');
        $total_parcel_admin_commission = ParcelOrder::where('status', 'completed')->sum('admin_commission');
        $total_rental_admin_commission = RentalOrder::where('status', 'completed')->sum('admin_commission');
        $total_admin_commission = $total_ride_commission + $total_parcel_admin_commission + $total_rental_admin_commission;

        $today_ride_commission = Requests::where('statut', 'completed')->whereBetween('creer', [$date_start, $date_end])->sum('admin_commission');
        $today_parcel_admin_commission = ParcelOrder::where('status', 'completed')->whereBetween('created_at', [$date_start, $date_end])->sum('admin_commission');
        $today_rental_admin_commission = RentalOrder::where('status', 'completed')->whereBetween('created_at', [$date_start, $date_end])->sum('admin_commission');
        $today_admin_commission = $today_ride_commission + $today_parcel_admin_commission +  $today_rental_admin_commission;

        $saletoday = Requests::where('statut', 'completed')->whereBetween('creer', [$date_start, $date_end])->count('id');
        $commitionfortoday = Commission::where('statut', 'yes')->whereBetween('creer', [$date_start, $date_end])->sum('value');

        $day = date('w');
        $week_start = date('Y-m-d', strtotime('-' . $day . ' days'));
        $week_end = date('Y-m-d', strtotime('+' . (6 - $day) . ' days'));
        $week_start = date('Y-m-d', strtotime($week_start . ' +1 day'));
        $week_end = date('Y-m-d', strtotime($week_end . ' +1 day'));
        $commitionforweek = Commission::where('statut', 'yes')->whereBetween('creer', [$week_start, $week_end])->sum('value');

        $date_heure = date('Y-m-d');
        $date_start = date("Y-m-d", strtotime(date('Y-m-1')));
        $date_end = date("Y-m-t", strtotime($date_heure));
        $commitionformonth = Commission::where('statut', 'yes')->whereBetween('creer', [$date_start, $date_end])->sum('value');

        $drivers = Driver::where('statut', '=', 'no')->get();
        $active_drivers = Driver::where('statut', '=', 'yes')->inRandomOrder()->limit(10)->get();

        $latest_rides = Requests::leftjoin('user_app', 'requete.id_user_app', '=', 'user_app.id')
            ->join('conducteur', 'requete.id_conducteur', '=', 'conducteur.id')
            ->join('payment_method', 'requete.id_payment_method', '=', 'payment_method.id')
            ->select('requete.id', 'requete.statut', 'requete.statut_paiement', 'requete.depart_name', 'requete.destination_name', 'requete.distance', 'requete.montant', 'requete.creer', 'conducteur.id as driver_id', 'conducteur.prenom as driverPrenom', 'conducteur.nom as driverNom', 'user_app.id as user_id', 'user_app.prenom as userPrenom', 'user_app.nom as userNom', 'payment_method.libelle', 'payment_method.image')
            ->where('requete.statut', 'completed')->inRandomOrder()->limit(10)->get();

        $total_parcel_earnings = $this->getParcelTotalEarnings();
        $today_parcel_earnings = $this->getParcelTotalEarnings('today');

        $total_rental_earnings = $this->getRentalTotalEarnings();
        $today_rental_earnings = $this->getRentalTotalEarnings('today');

        $total_ride_earnings = $this->getTotalEarnings();
        $today_ride_earnings = $this->getTotalEarnings('today');

        $total_earnings = $total_parcel_earnings +  $total_rental_earnings + $total_ride_earnings;
        $today_earnings =  $today_parcel_earnings + $today_rental_earnings + $today_ride_earnings;

        $admin_commision = $currency->symbole . '0';

        $vehicles = Vehicle::leftjoin('type_vehicule', 'type_vehicule.id', '=', 'vehicule.id_type_vehicule')->where('statut', 'yes')->groupBy('brand')->inRandomOrder()->limit(10)->get();

        $rides = DB::table('requete')
            ->leftjoin('user_app', 'requete.id_user_app', '=', 'user_app.id')
            ->leftjoin('conducteur', 'requete.id_conducteur', '=', 'conducteur.id')
            ->leftjoin('payment_method', 'requete.id_payment_method', '=', 'payment_method.id')
            ->select('requete.id', 'requete.ride_type', 'requete.dispatcher_id', 'requete.user_info', 'requete.statut', 'requete.tip_amount', 'requete.admin_commission', 'requete.tax', 'requete.discount', 'requete.statut_paiement', 'requete.depart_name', 'requete.destination_name', 'requete.distance', 'requete.montant', 'requete.creer', 'requete.booking_number', 'conducteur.id as driver_id', 'conducteur.prenom as driverPrenom', 'conducteur.nom as driverNom', 'user_app.id as user_id', 'user_app.prenom as userPrenom', 'user_app.nom as userNom', 'payment_method.libelle', 'payment_method.image')
            ->where('requete.deleted_at', '=', NULL)->orderBy('requete.creer', 'desc')->limit(10)->get();


        $topDrivers = DB::table('requete')
            ->select('conducteur.id', 'conducteur.prenom', 'conducteur.nom', 'conducteur.email','conducteur.phone', 'conducteur.photo_path', 'conducteur.is_verified', DB::raw('COUNT(requete.id) as total_rides'))
            ->join('conducteur', 'requete.id_conducteur', '=', 'conducteur.id')
            ->whereNotNull('requete.id_conducteur')
            ->groupBy('conducteur.id', 'conducteur.prenom', 'conducteur.nom')
            ->orderByDesc('total_rides')
            ->limit(10)
            ->get();      
        $topDrivers->map(function ($driver) {
            if (!empty($driver->email)) {
                $driver->email = Helper::shortEmail($driver->email);
            }
            if (!empty($driver->phone)) {
                $driver->phone = Helper::shortNumber($driver->phone);
            }
            return $driver;
        }); 


        return view('home')->with("total_users", $total_users)
            ->with("total_drivers", $total_drivers)
            ->with("today_users", $today_users)
            ->with("today_drivers", $today_drivers)
            ->with("vehicles", $vehicles)
            ->with("new_rides", $new_rides)
            ->with("on_rides", $on_rides)
            ->with("confirmed_rides", $confirmed_rides)
            ->with("confirmed_parcel_rides", $confirmed_parcel_rides)
            ->with("today_confirmed_rides", $today_confirmed_rides)
            ->with("today_parcel_confirmed_rides", $today_parcel_confirmed_rides)
            ->with("completed_rides", $completed_rides)
            ->with("completed_parcel_rides", $completed_parcel_rides)
            ->with("todays_completed_ride", $today_completed_rides)
            ->with("today_parcel_completed_rides", $today_parcel_completed_rides)
            ->with("canceled_rides", $canceled_rides)
            ->with("canceled_parcel_rides", $canceled_parcel_rides)
            ->with("today_canceled_rides", $today_canceled_rides)
            ->with("today_parcel_canceled_rides", $today_parcel_canceled_rides)
            ->with("saletoday", $saletoday)
            ->with("commitionfortoday", $commitionfortoday)
            ->with("commitionforweek", $commitionforweek)
            ->with("commitionformonth", $commitionformonth)
            ->with("currency", $currency)
            ->with("drivers", $drivers)
            ->with("active_drivers", $active_drivers)
            ->with("total_earnings", $total_earnings)
            ->with("total_parcel_earnings", $total_parcel_earnings)
            ->with("today_earnings", $today_earnings)
            ->with("today_parcel_earnings", $today_parcel_earnings)
            ->with("rides", $rides)
            ->with("admin_commision", $admin_commision)
            ->with("today_admin_commission", $today_admin_commission)
            ->with("today_parcel_admin_commission", $today_parcel_admin_commission)
            ->with('total_admin_commission', $total_admin_commission)
            ->with('total_parcel_admin_commission', $total_parcel_admin_commission)
            ->with('latest_rides', $latest_rides)
            ->with('topDrivers', $topDrivers)
            ->with('total_rental_earnings', $total_rental_earnings)
            ->with('today_rental_earnings', $today_rental_earnings)
            ->with('total_rental_admin_commission', $total_rental_admin_commission)
            ->with('today_rental_admin_commission', $today_rental_admin_commission)
            ->with('completed_rental_rides', $completed_rental_rides)
            ->with('today_rental_completed_rides', $today_rental_completed_rides)
            ->with('confirmed_rental_rides', $confirmed_rental_rides)
            ->with('today_rental_confirmed_rides', $today_rental_confirmed_rides)
            ->with('canceled_rental_rides', $canceled_rental_rides)
            ->with('today_rental_canceled_rides', $today_rental_canceled_rides)
            ->with('total_ride_earnings', $total_ride_earnings)
            ->with('today_ride_earnings', $today_ride_earnings)
            ->with('total_ride_commission', $total_ride_commission)
            ->with('today_ride_commission', $today_ride_commission)
            ->with('completed_ride_rides', $completed_ride_rides)
            ->with('today_completed_ride_rides', $today_completed_ride_rides)
            ->with('confirmed_ride_rides', $confirmed_ride_rides)
            ->with('today_confirmed_ride_rides', $today_confirmed_ride_rides)
            ->with('canceled_ride_rides', $canceled_ride_rides)
            ->with('today_canceled_ride_rides', $today_canceled_ride_rides)
            ->with('total_owners', $total_owners)
            ->with('today_owners', $today_owners)
            ->with('total_fleet_drivers', $total_fleet_drivers)
            ->with('today_fleet_drivers', $today_fleet_drivers);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function welcome()
    {
        return view('welcome');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function users()
    {
        return view('users');
    }

    public function updateDriverStatus(Request $request, $id)
    {
        $driver = Driver::find($id);
        if ($driver) {
            $driver->statut = 'yes';
        }
        $driver->save();
        return redirect()->back();
    }

    public function getTotalEarnings($type = null)
    {
        $date_start = date('Y-m-d 00:00:00');
        $date_end = date('Y-m-d 23:59:59');
        $trip = Requests::where('statut', 'completed');
        if ($type == "today") {
            $trip->whereBetween('requete.creer', [$date_start, $date_end]);
        }
        $trip = $trip->get();

        $total_earning = 0;
        foreach ($trip as $value) {
            $totalAmount = 0;
            $totalAmount = $totalAmount + floatval($value->montant);
            $totalAmount = $totalAmount - floatval($value->discount);
            $tax = json_decode($value->tax, true);
            $totalTaxAmount = 0;

            if (! empty($tax)) {
                for ($i = 0; $i < sizeof($tax); $i++) {
                    $data = $tax[$i];
                    if ($data['type'] == "Percentage") {
                        $taxValue = (floatval($data['value']) * $totalAmount) / 100;
                    } else {
                        $taxValue = floatval($data['value']);
                    }
                    $totalTaxAmount += floatval($taxValue);
                }
                $totalAmount = floatval($totalAmount) + floatval($totalTaxAmount);
            }
            $total_earning += $totalAmount;

            if (!empty($value->tip_amount)) {
                $total_earning += floatval($value->tip_amount);
            }
        }
        return $total_earning;
    }
    public function getParcelTotalEarnings($type = null)
    {
        $date_start = date('Y-m-d 00:00:00');
        $date_end = date('Y-m-d 23:59:59');
        $trip = ParcelOrder::where('status', 'completed');
        if ($type == "today") {
            $trip->whereBetween('parcel_orders.created_at', [$date_start, $date_end]);
        }
        $trip = $trip->get();

        $total_earning = 0;
        foreach ($trip as $value) {
            $totalAmount = 0;
            $totalAmount = $totalAmount + floatval($value->amount);
            $totalAmount = $totalAmount - floatval($value->discount);
            $tax = json_decode($value->tax, true);
            $totalTaxAmount = 0;

            if (! empty($tax)) {
                for ($i = 0; $i < sizeof($tax); $i++) {
                    $data = $tax[$i];
                    if ($data['type'] == "Percentage") {
                        $taxValue = (floatval($data['value']) * $totalAmount) / 100;
                    } else {
                        $taxValue = floatval($data['value']);
                    }
                    $totalTaxAmount += floatval($taxValue);
                }
                $totalAmount = floatval($totalAmount) + floatval($totalTaxAmount);
            }
            $total_earning += $totalAmount;
            if (!empty($value->tip_amount)) {
                $total_earning += floatval($value->tip_amount);
            }
        }

        return $total_earning;
    }


    public function getRentalTotalEarnings($type = null)
    {
        $date_start = date('Y-m-d 00:00:00');
        $date_end = date('Y-m-d 23:59:59');
        $trip = RentalOrder::where('status', 'completed');
        if ($type == "today") {
            $trip->whereBetween('created_at', [$date_start, $date_end]);
        }
        $trip = $trip->get();

        $total_earning = 0;
        foreach ($trip as $value) {
            $totalAmount = 0;
            $totalAmount = $totalAmount + floatval($value->amount);
            $totalAmount = $totalAmount - floatval($value->discount);
            $tax = json_decode($value->tax, true);
            $totalTaxAmount = 0;

            if (! empty($tax)) {
                for ($i = 0; $i < sizeof($tax); $i++) {
                    $data = $tax[$i];
                    if ($data['type'] == "Percentage") {
                        $taxValue = (floatval($data['value']) * $totalAmount) / 100;
                    } else {
                        $taxValue = floatval($data['value']);
                    }
                    $totalTaxAmount += floatval($taxValue);
                }
                $totalAmount = floatval($totalAmount) + floatval($totalTaxAmount);
            }
            $total_earning += $totalAmount;
            if (!empty($value->tip_amount)) {
                $total_earning += floatval($value->tip_amount);
            }
        }

        return $total_earning;
    }

    public function getSalesOverview(Request $request)
    {
        $view = $request->input('view');
        $year = $request->input('year', date('Y'));
        $month = $request->input('month');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $monthlySalesRides = array_fill(1, 12, 0);
        $monthlySalesParcel = array_fill(1, 12, 0);
        $monthlySalesRental = array_fill(1, 12, 0);
        $orders = Requests::where('statut', 'completed');
        $parcelOrders = ParcelOrder::where('status', 'completed');
        $rentalOrders = RentalOrder::where('status', 'completed');
        $currency = Currency::where('statut', 'yes')->first();
        if ($view === 'year') {
            $orders->whereYear('creer', $year);
            $parcelOrders->whereYear('created_at', $year);
            $rentalOrders->whereYear('created_at', $year);
        } elseif ($view === 'month') {
            $orders->whereYear('creer', $year)->whereMonth('creer', $month);
            $parcelOrders->whereYear('created_at', $year)->whereMonth('created_at', $month);
            $rentalOrders->whereYear('created_at', $year)->whereMonth('created_at', $month);
        } elseif ($view === 'custom') {

            if ($startDate && $endDate) {
                $orders->whereBetween('creer', [
                    $startDate . ' 00:00:00',
                    $endDate . ' 23:59:59'
                ]);
                $parcelOrders->whereBetween('created_at', [
                    $startDate . ' 00:00:00',
                    $endDate . ' 23:59:59'
                ]);
                $rentalOrders->whereBetween('created_at', [
                    $startDate . ' 00:00:00',
                    $endDate . ' 23:59:59'
                ]);
            }
        }
        $orders = $orders->get();
        $parcelOrders = $parcelOrders->get();
        $rentalOrders = $rentalOrders->get();
        foreach ($orders as $order) {
            $price = floatval($order->montant) - intval($order->discount);
            $tax = json_decode($order->tax, true);
            $totalTaxAmount = 0;

            if (! empty($tax)) {
                for ($i = 0; $i < sizeof($tax); $i++) {
                    $data = $tax[$i];

                    if ($data['type'] == 'Percentage') {
                        $taxValue = (floatval($data['value']) * $price) / 100;
                    } else {
                        $taxValue = floatval($data['value']);
                    }

                    $totalTaxAmount += floatval($taxValue);
                }


                $price = floatval($price) + $totalTaxAmount;
            }
            if ($order->tip_amount) {
                $price = floatval($price) + floatval($order->tip_amount);
            }
            $price = round($price, $currency->decimal_digit);
            $monthRides = (int) date('m', strtotime($order->creer));
            $monthlySalesRides[$monthRides] += $price;
        }
        foreach ($parcelOrders as $parcel) {
            $parcelPrice = floatval($parcel->amount) - intval($parcel->discount);
            $tax = json_decode($parcel->tax, true);
            $totalTaxAmount = 0;

            if (! empty($tax)) {
                for ($i = 0; $i < sizeof($tax); $i++) {
                    $data = $tax[$i];

                    if ($data['type'] == 'Percentage') {
                        $taxValue = (floatval($data['value']) * $parcelPrice) / 100;
                    } else {
                        $taxValue = floatval($data['value']);
                    }

                    $totalTaxAmount += floatval($taxValue);                    
                }


                $parcelPrice = floatval($parcelPrice) + $totalTaxAmount;
            }
            if ($parcel->tip) {
                $parcelPrice = floatval($parcelPrice) + floatval($parcel->tip);
            }

            $parcelPrice = number_format($parcelPrice, $currency->decimal_digit);
            $monthParcel = (int) date('m', strtotime($parcel->created_at));
            $monthlySalesParcel[$monthParcel] +=  (float) $parcelPrice;         
        }

        foreach ($rentalOrders as $rental) {
            $rentalPrice = floatval($rental->amount) - intval($rental->discount);
            $tax = json_decode($rental->tax, true);
            $totalTaxAmount = 0;

            if (! empty($tax)) {
                for ($i = 0; $i < sizeof($tax); $i++) {
                    $data = $tax[$i];
                    if ($data['type'] == 'Percentage') {
                        $taxValue = (floatval($data['value']) * $rentalPrice) / 100;
                    } else {
                        $taxValue = floatval($data['value']);
                    }
                    $totalTaxAmount += floatval($taxValue);
                }
                $rentalPrice = floatval($rentalPrice) + $totalTaxAmount;
            }

            if ($rental->tip) {
                $rentalPrice = floatval($rentalPrice) + floatval($rental->tip);
            }

            $rentalPrice = floatval($rentalPrice); 
            $monthRental = (int) date('m', strtotime($rental->created_at));
            $monthlySalesRental[$monthRental] += round($rentalPrice, $currency->decimal_digit);
        }

        $rideData = [];
        $parcelData = [];
        $rentalData = [];

        foreach (range(1, 12) as $i) {
            $rideData["v{$i}"] = $monthlySalesRides[$i];
            $parcelData["v{$i}"] = $monthlySalesParcel[$i];
            $rentalData["v{$i}"] = $monthlySalesRental[$i];
        }

        return response()->json([
            'ride' => $rideData,
            'parcel' => $parcelData,
            'rental' => $rentalData,
        ]);
    }
}
