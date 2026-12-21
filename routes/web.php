<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\RegionController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\PoliceStationController;
use App\Http\Controllers\Admin\PolicePostController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'permission:reports.view'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Department Management
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Region Management
    Route::get('/regions', [RegionController::class, 'index'])
        ->middleware('permission:regions.view')
        ->name('regions.index');

    Route::get('/regions/create', [RegionController::class, 'create'])
        ->middleware('permission:regions.create')
        ->name('regions.create');

    Route::post('/regions', [RegionController::class, 'store'])
        ->middleware('permission:regions.create')
        ->name('regions.store');

    Route::get('/regions/{region}', [RegionController::class, 'show'])
        ->middleware('permission:regions.view')
        ->name('regions.show');

    Route::get('/regions/{region}/edit', [RegionController::class, 'edit'])
        ->middleware('permission:regions.update')
        ->name('regions.edit');

    Route::put('/regions/{region}', [RegionController::class, 'update'])
        ->middleware('permission:regions.update')
        ->name('regions.update');

    Route::patch('/regions/{region}/status', [RegionController::class, 'toggleStatus'])
        ->middleware('permission:regions.update')
        ->name('regions.status');
    Route::get('/departments', [DepartmentController::class, 'index'])
        ->middleware('permission:departments.view')
        ->name('departments.index');

    Route::get('/departments/create', [DepartmentController::class, 'create'])
        ->middleware('permission:departments.create')
        ->name('departments.create');

    Route::post('/departments', [DepartmentController::class, 'store'])
        ->middleware('permission:departments.create')
        ->name('departments.store');

    Route::get('/departments/{department}', [DepartmentController::class, 'show'])
        ->middleware('permission:departments.view')
        ->name('departments.show');

    Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])
        ->middleware('permission:departments.update')
        ->name('departments.edit');

    Route::put('/departments/{department}', [DepartmentController::class, 'update'])
        ->middleware('permission:departments.update')
        ->name('departments.update');

    Route::patch('/departments/{department}/status', [DepartmentController::class, 'toggleStatus'])
        ->middleware('permission:departments.update')
        ->name('departments.status');
// Division Management
Route::get('/divisions', [DivisionController::class, 'index'])
    ->middleware('permission:divisions.view')
    ->name('divisions.index');

Route::get('/divisions/create', [DivisionController::class, 'create'])
    ->middleware('permission:divisions.create')
    ->name('divisions.create');

Route::post('/divisions', [DivisionController::class, 'store'])
    ->middleware('permission:divisions.create')
    ->name('divisions.store');

Route::get('/divisions/{division}', [DivisionController::class, 'show'])
    ->middleware('permission:divisions.view')
    ->name('divisions.show');

Route::get('/divisions/{division}/edit', [DivisionController::class, 'edit'])
    ->middleware('permission:divisions.update')
    ->name('divisions.edit');

Route::put('/divisions/{division}', [DivisionController::class, 'update'])
    ->middleware('permission:divisions.update')
    ->name('divisions.update');

Route::patch('/divisions/{division}/status', [DivisionController::class, 'toggleStatus'])
    ->middleware('permission:divisions.update')
    ->name('divisions.status');

// Police Stations Management
Route::get('/police-stations', [PoliceStationController::class, 'index'])
    ->middleware('permission:stations.view')
    ->name('police-stations.index');

Route::get('/police-stations/create', [PoliceStationController::class, 'create'])
    ->middleware('permission:stations.create')
    ->name('police-stations.create');

Route::post('/police-stations', [PoliceStationController::class, 'store'])
    ->middleware('permission:stations.create')
    ->name('police-stations.store');

Route::get('/police-stations/{policeStation}', [PoliceStationController::class, 'show'])
    ->middleware('permission:stations.view')
    ->name('police-stations.show');

Route::get('/police-stations/{policeStation}/edit', [PoliceStationController::class, 'edit'])
    ->middleware('permission:stations.update')
    ->name('police-stations.edit');

Route::put('/police-stations/{policeStation}', [PoliceStationController::class, 'update'])
    ->middleware('permission:stations.update')
    ->name('police-stations.update');

Route::patch('/police-stations/{policeStation}/status', [PoliceStationController::class, 'toggleStatus'])
    ->middleware('permission:stations.update')
    ->name('police-stations.status');

Route::delete('/police-stations/{policeStation}', [PoliceStationController::class, 'destroy'])
    ->middleware('permission:stations.delete')
    ->name('police-stations.destroy');
// Police Posts Management

Route::middleware('permission:police_posts.view')->group(function () {
    Route::get('/police-posts', [PolicePostController::class, 'index'])
        ->name('police-posts.index');
});

Route::middleware('permission:police_posts.create')->group(function () {
    Route::get('/police-posts/create', [PolicePostController::class, 'create'])
        ->name('police-posts.create');

    Route::post('/police-posts', [PolicePostController::class, 'store'])
        ->name('police-posts.store');
});

Route::middleware('permission:police_posts.view')->group(function () {
    Route::get('/police-posts/{policePost}', [PolicePostController::class, 'show'])
        ->name('police-posts.show');
});
// Police Posts Update Management
Route::middleware('permission:police_posts.update')->group(function () {
    Route::get('/police-posts/{policePost}/edit', [PolicePostController::class, 'edit'])
        ->name('police-posts.edit');

    Route::put('/police-posts/{policePost}', [PolicePostController::class, 'update'])
        ->name('police-posts.update');

    Route::patch('/police-posts/{policePost}/status', [PolicePostController::class, 'toggleStatus'])
        ->name('police-posts.status');
});

// Police Posts Deletion
Route::delete('/police-posts/{policePost}', [PolicePostController::class, 'destroy'])
    ->middleware('permission:police_posts.delete')
    ->name('police-posts.destroy');

// Close the main admin route group
});
