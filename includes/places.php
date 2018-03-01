<?php
/**
 * Shared catalog of destinations served by Tour'by guides.
 *
 * Keys are stored in servedplaces.place, tours.place and users.served_places;
 * values are the human-readable labels shown in the interface.
 */
function places_list()
{
    return array(
        'signalhill' => 'Signal Hill',
        'capspear' => 'Cape Spear',
        'geo' => 'Johnson Geo Centre',
    );
}

function is_valid_place($key)
{
    return is_string($key) && array_key_exists($key, places_list());
}

function place_label($key)
{
    $places = places_list();
    return isset($places[$key]) ? $places[$key] : 'Unknown destination';
}
