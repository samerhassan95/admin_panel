<?php

namespace App\Helpers;

use App\Models\Note;
use App\Models\UserNote;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\Settings;
use App\Models\Zone;

class Helper {

    public static function shortEmail($email, $mask = "**********") {
        
        return $email;
    }

    public static function shortNumber($number, $mask = "**********") {
        
        return $number;
    }

    public static function compressFile($source, $destination, $quality) { 
        // Get image info 
        $imgInfo = getimagesize($source); 
        $mime = $imgInfo['mime']; 
        // Create a new image from file 
        switch($mime){ 
            case 'image/jpeg': 
                $image = imagecreatefromjpeg($source); 
               imagejpeg($image, $destination, $quality);
                break; 
            case 'image/png': 
                $image = imagecreatefrompng($source); 
                imagepng($image, $destination, $quality);
                break; 
            case 'image/gif': 
                $image = imagecreatefromgif($source); 
                imagegif($image, $destination, $quality);
                break; 
            default: 
                $image = imagecreatefromjpeg($source); 
               imagejpeg($image, $destination, $quality);
        } 
        // Return compressed image 
        return $destination; 
    } 

    public static function getVehicleDetails($driverId){

        $vehicle = 
        Vehicle::where('id_conducteur', $driverId)
        ->leftjoin('brands', 'vehicule.brand', '=', 'brands.id')
        ->leftjoin('car_model', 'vehicule.model', '=', 'car_model.id')
        ->leftjoin('type_vehicule', 'vehicule.id_type_vehicule', '=', 'type_vehicule.id')
        ->addSelect('vehicule.brand', 'vehicule.model', 'vehicule.car_make', 'vehicule.numberplate', 'type_vehicule.libelle as type', 'type_vehicule.image','brands.name as brand', 'car_model.name as model')
        ->where('vehicule.statut', 'yes')->first();
        if (!$vehicle) {
            return [];
        }

        $data = $vehicle->toArray();
        
        if(!empty($data['image']) && file_exists(public_path('assets/images/type_vehicle'. '/'.$data['image']))){
            $data['image'] = asset('assets/images/type_vehicle') . '/' . $data['image'];
        }else{
            $data['image'] = asset('assets/images/placeholder_image.jpg');
        }

        return $data;
    }

    public static function isDriverBookingAllowed($driverId, $fieldname)
    {
        $fields = ['subscriptionTotalOrders', 'subscriptionTotalVehicle', 'subscriptionTotalDriver' ];
        if (!in_array($fieldname, $fields)) {
            return true;
        }

        $settings = Settings::first();
        $subscriptionModel = $settings?->subscription_model;
        
        $driverData = Driver::find($driverId);
        if (!empty($driverData->ownerId)) {
            $driverData = Driver::find($driverData->ownerId);
        }

        if ($subscriptionModel === "true") {
            $hasActivePlan = !is_null($driverData->subscriptionPlanId);
            $hasRemaining = $driverData->{$fieldname} == -1 || $driverData->{$fieldname} > 0;
            $notExpired = is_null($driverData->subscriptionExpiryDate) || $driverData->subscriptionExpiryDate > now();

            if ($hasActivePlan && $hasRemaining && $notExpired) {
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }

    public static function resetDriverSubscriptionLimit($driverId, $fieldname, $action){

        $settings = Settings::first();
        $subscriptionModel = $settings?->subscription_model;
        if ($subscriptionModel !== "true") {
            return true;
        }
        
        $maindriverData = Driver::find($driverId);
        $driverData = !empty($maindriverData->ownerId) ? Driver::find($maindriverData->ownerId) : $maindriverData;

        $hasActivePlan = !is_null($driverData->subscriptionPlanId);
        $hasNotExpired = is_null($driverData->subscriptionExpiryDate) || $driverData->subscriptionExpiryDate > now(); 

        if (!$hasActivePlan || !$hasNotExpired) {
            return true;
        }

        $fields = ['subscriptionTotalOrders', 'subscriptionTotalVehicle', 'subscriptionTotalDriver' ];
        if (!in_array($fieldname, $fields)) {
            return true;
        }

        $currentValue = $driverData->{$fieldname};
        
        if ($currentValue != -1) {
            $currentValue = (int) $currentValue;
            if ($action == 'inc') {
                $newValue = $currentValue + 1;
            }else{
                $newValue = $currentValue - 1;
            }
            Driver::where('id', $driverData->id)->update([$fieldname => $newValue]);
        }

        return true;
    }

    public static function getUserZoneId($source_lat, $source_lng)
    {
        $zones = Zone::where('status','yes')->get();
        
        foreach ($zones as $zone) {
            $zone_area_json = $zone->area->toJson();
            $zone_area_array = json_decode($zone_area_json, true);

            if (!isset($zone_area_array['coordinates'])) {
                continue; // skip malformed zone
            }

            $vertices_x = $vertices_y = [];
            foreach ($zone_area_array['coordinates'] as $ring) {
                foreach ($ring as $v) {
                    $vertices_x[] = $v[1]; // lat
                    $vertices_y[] = $v[0]; // lng
                }
            }

            $points_polygon = count($vertices_x) - 1;

            if (self::isInPolygon($points_polygon, $vertices_x, $vertices_y, $source_lat, $source_lng)) {
                return $zone->id;
            }
        }

        return null;
    }

    public static function driverInZone($driver_id, $source_lat, $source_lng)
    {
        $driver = Driver::find($driver_id);
        if (empty($driver)) {
            return false;
        }
        if (empty($driver->zone_id)) {
            return false;
        }
        $driver_zone_ids = explode(',', $driver->zone_id);
        if (count($driver_zone_ids) === 0) {
            return false;
        }
        
        $zones = Zone::whereIn('id', $driver_zone_ids)->where('status', 'yes')->get();
        
        if ($zones->isEmpty()) {
            return false;
        }
        foreach ($zones as $zone) {

            $zone_area_json = $zone->area->toJson();
            $zone_area_array = json_decode($zone_area_json, true);

            if (!isset($zone_area_array['coordinates'])) {
                continue; // skip malformed zone
            }

            $vertices_x = $vertices_y = [];
            foreach ($zone_area_array['coordinates'] as $data) {
                foreach ($data as $v) {
                    $vertices_x[] = $v[1]; // lat
                    $vertices_y[] = $v[0]; // lng
                }
            }
            $points_polygon = count($vertices_x) - 1;
            if (self::isInPolygon($points_polygon, $vertices_x, $vertices_y, $source_lat, $source_lng)) {
                return true; 
            }
        }
        return false;
    }

    public static function isInPolygon($points_polygon, $vertices_x, $vertices_y, $longitude_x, $latitude_y){
		$i = $j = $c = $point = 0;
		for ($i = 0, $j = $points_polygon ; $i < $points_polygon; $j = $i++) {
			$point = $i;
			if( $point == $points_polygon )
				$point = 0;
			if ( (($vertices_y[$point]  >  $latitude_y != ($vertices_y[$j] > $latitude_y)) && ($longitude_x < ($vertices_x[$j] - $vertices_x[$point]) * ($latitude_y - $vertices_y[$point]) / ($vertices_y[$j] - $vertices_y[$point]) + $vertices_x[$point]) ) )
				$c = !$c;
		}
		return $c;
	}
}   
?>