<?php

use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    Route::prefix('settings')->name('settings.')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Index Page Routes
        |--------------------------------------------------------------------------
        */
        Route::get('/', [SettingController::class, 'index'])->name('index');

        /*
        |--------------------------------------------------------------------------
        | Activity Type Routes
        |--------------------------------------------------------------------------
        */
        Route::get('activity_type', [SettingController::class, 'activity_type'])->name('activity_type');
        Route::post('activity_type', [SettingController::class, 'activity_type_store'])->name('activity_type.store');
        Route::post('activity_type/update/{id}', [SettingController::class, 'activity_type_update'])->name('activity_type.update');

        /*
        |--------------------------------------------------------------------------
        | Competitor Routes
        |--------------------------------------------------------------------------
        */
        Route::get('competitor', [SettingController::class, 'competitor'])->name('competitor');
        Route::post('competitor', [SettingController::class, 'competitor_store'])->name('competitor.store');
        Route::post('competitor/update/{id}', [SettingController::class, 'competitor_update'])->name('competitor.update');

        /*
        |--------------------------------------------------------------------------
        | Industry Routes
        |--------------------------------------------------------------------------
        */
        Route::get('industry', [SettingController::class, 'industry'])->name('industry');
        Route::post('industry', [SettingController::class, 'industry_store'])->name('industry.store');
        Route::post('industry/update/{id}', [SettingController::class, 'industry_update'])->name('industry.update');

        /*
        |--------------------------------------------------------------------------
        | Channel Source Routes
        |--------------------------------------------------------------------------
        */
        Route::get('channel_source', [SettingController::class, 'channel_source'])->name('channel_source');
        Route::post('channel_source', [SettingController::class, 'source_store'])->name('source.store');
        Route::post('channel_source/update/{id}', [SettingController::class, 'source_update'])->name('source.update');

        /*
        |--------------------------------------------------------------------------
        | Company Type Routes
        |--------------------------------------------------------------------------
        */
        Route::get('company_type', [SettingController::class, 'company_type'])->name('company_type');
        Route::post('company_type', [SettingController::class, 'company_type_store'])->name('company_type.store');
        Route::post('company_type/update/{id}', [SettingController::class, 'company_type_update'])->name('company_type.update');

        /*
        |--------------------------------------------------------------------------
        | Market Routes
        |--------------------------------------------------------------------------
        */
        Route::get('market', [SettingController::class, 'market'])->name('market');
        Route::post('market', [SettingController::class, 'market_store'])->name('market.store');
        Route::post('market/update/{id}', [SettingController::class, 'market_update'])->name('market.update');

        /*
        |--------------------------------------------------------------------------
        | Tag Routes
        |--------------------------------------------------------------------------
        */
        Route::get('tag', [SettingController::class, 'tag'])->name('tag');
        Route::post('tag', [SettingController::class, 'tag_store'])->name('tag.store');
        Route::post('tag/update/{id}', [SettingController::class, 'tag_update'])->name('tag.update');

        /*
        |--------------------------------------------------------------------------
        | Product Routes
        |--------------------------------------------------------------------------
        */
        Route::get('product', [SettingController::class, 'product'])->name('product');
        Route::post('product', [SettingController::class, 'product_store'])->name('product.store');
        Route::post('product/update/{id}', [SettingController::class, 'product_update'])->name('product.update');

        /*
        |--------------------------------------------------------------------------
        | Territory Routes
        |--------------------------------------------------------------------------
        */
        Route::get('territory', [SettingController::class, 'territory'])->name('territory');
        Route::post('territory', [SettingController::class, 'territory_store'])->name('territory.store');
        Route::post('territory/update/{id}', [SettingController::class, 'territory_update'])->name('territory.update');
        Route::post('territory/update-locations/{id}', [SettingController::class, 'territory_update_locations'])->name('territory.update_locations');

        /*
        |--------------------------------------------------------------------------
        | Vehicle Routes
        |--------------------------------------------------------------------------
        */
        Route::get('vehicle', [SettingController::class, 'vehicle'])->name('vehicle');
        Route::post('vehicle', [SettingController::class, 'vehicle_store'])->name('vehicle.store');
        Route::post('vehicle/update/{id}', [SettingController::class, 'vehicle_update'])->name('vehicle.update');

        /*
        |--------------------------------------------------------------------------
        | Resource Library (SOP Documents) Routes
        |--------------------------------------------------------------------------
        */
        Route::get('sop_document', [SettingController::class, 'sop_document'])->name('sop_document');
        Route::post('sop_document', [SettingController::class, 'sop_document_store'])->name('sop_document.store');
        Route::post('sop_document/update/{id}', [SettingController::class, 'sop_document_update'])->name('sop_document.update');
        Route::post('sop_document/delete/{id}', [SettingController::class, 'sop_document_destroy'])->name('sop_document.destroy');
        Route::post('sop_section', [SettingController::class, 'sop_section_store'])->name('sop_section.store');
        Route::post('sop_section/update/{id}', [SettingController::class, 'sop_section_update'])->name('sop_section.update');
        Route::post('sop_section/delete/{id}', [SettingController::class, 'sop_section_destroy'])->name('sop_section.destroy');

        /*
        |--------------------------------------------------------------------------
        | Sales Video Routes
        |--------------------------------------------------------------------------
        */
        Route::get('sales_video', [SettingController::class, 'sales_video'])->name('sales_video');
        Route::post('sales_video', [SettingController::class, 'sales_video_store'])->name('sales_video.store');
        Route::post('sales_video/update/{id}', [SettingController::class, 'sales_video_update'])->name('sales_video.update');
        Route::post('sales_video/delete/{id}', [SettingController::class, 'sales_video_destroy'])->name('sales_video.destroy');

        /*
        |--------------------------------------------------------------------------
        | Reference Document Routes
        |--------------------------------------------------------------------------
        */
        Route::get('reference_document', [SettingController::class, 'reference_document'])->name('reference_document');
        Route::post('reference_document', [SettingController::class, 'reference_document_store'])->name('reference_document.store');
        Route::post('reference_document/update/{id}', [SettingController::class, 'reference_document_update'])->name('reference_document.update');
        Route::post('reference_document/delete/{id}', [SettingController::class, 'reference_document_destroy'])->name('reference_document.destroy');

    });


});

Route::get('/states/{countryId}', [SettingController::class, 'getStatesByCountry'])->name('get.states');
Route::get('/cities/{stateId}', [SettingController::class, 'getCitiesByState'])->name('get.cities');
