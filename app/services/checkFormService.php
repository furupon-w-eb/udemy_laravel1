<?php 

namespace App\Services;

class CheckFormService{
  public static function checkGender($date){
    if($date->gender === 0){
    $gender = '男性';
}else{
    $gender = '女性';
}
return $gender;
  }


  public static function checkAge($date){
    if($date->age === 1){
    $age = '~19歳';
}else
if($date->age === 2){
    $age = '20歳~29歳';
}else
if($date->age === 3){
    $age = '30歳~39歳';
}else
if($date->age === 4){
    $age = '40歳~49歳';
}
if($date->age === 5){
    $age = '50歳~59歳';
}
if($date->age === 6){
    $age = '60歳~';
}

return $age;
  }
}