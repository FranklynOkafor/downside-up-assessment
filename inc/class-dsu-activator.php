<?php

if (!defined('ABSPATH')) {
    exit;
}

class DSU_Activator
{
    public static function activate()
    {
        DSU_Database::create_tables();
    }
}