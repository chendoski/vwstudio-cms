<?php

// Add this method to app/Config/Services.php

public static function moduleLoader(bool $getShared = true)
{
    if ($getShared) {
        return static::getSharedInstance('moduleLoader');
    }

    return new \App\Services\ModuleLoader();
}
