<?php

class Config {
    /**
     * Engine Geographic Region
     * Current supported values: "EU"
     */
    const GEO = 'EU';

    /**
     * Thresholds for the 8-Phase Fishing Calendar (Day of Year)
     */
    const CALENDAR_THRESHOLDS = [
        'early_spring' => 69,  // March 10
        'spring'       => 111, // April 21
        'summer'       => 167, // June 16
        'top_summer'   => 197, // July 16
        'autumn'       => 233, // August 21
        'late_autumn'  => 284, // October 11
        'early_winter' => 325, // November 21
    ];

    /**
     * Application Metadata
     */
    const APP_NAME = 'Fishing Advice Engine';
    const VERSION = '0.2.0';
}
