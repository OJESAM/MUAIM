<?php

use Illuminate\Support\Facades\DB;

Route::get('/db-test', function () {
    try {
        DB::connection()->getPdo();
        return "✅ DATABASE CONNECTED SUCCESSFULLY";
    } catch (Exception $e) {
        return "❌ DB ERROR: " . $e->getMessage();
    }
});
