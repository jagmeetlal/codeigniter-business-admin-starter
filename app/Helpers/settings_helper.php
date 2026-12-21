<?php

use App\Models\SettingModel;

if (! function_exists('business_name')) {
    /**
     * The configured business name, falling back to the starter
     * name before settings are seeded or if the name is blank.
     */
    function business_name(): string
    {
        $name = trim((string) (new SettingModel())->getValue('business_name', 'Business Admin Starter'));

        return $name !== '' ? $name : 'Business Admin Starter';
    }
}
