<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:merene', function (): void {
    $this->line('Merene Tour and Travel Laravel application.');
})->purpose('Display the Merene application description');
