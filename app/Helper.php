<?php

namespace App;

class Helper{
    public static function isManager($user){
        $isManager = $user->hasAnyRole(['Admin','Manager']);
        return $isManager;
    }
}
