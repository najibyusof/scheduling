<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


    Route::middleware(['integration:api', 'auth:api'])->get('/user', function (Request $request) {
        return $request->user();
    });

    Route::middleware('integration:api')->group(function () {
        // public routes
        // Login
        Route::post('/register','API\AuthController@register')->name('register.api');
        Route::post('/login', 'API\AuthController@login')->name('login.api');

        // private routes
        Route::middleware('auth:api')->group(function () {
            Route::group(['middleware' => ['json.response']], function () {

                Route::post('saveRoom', 'API\RoomController@store');
                Route::put('saveRoom', 'API\RoomController@update');

                Route::post('updateTeaching', 'API\TeachingLearningController@SaveTeaching');
                Route::post('updateBatch', 'API\BatchController@SaveBatch');
                Route::post('updateCourse', 'API\CourseController@SaveCourse');
                Route::post('updateProgram', 'API\ProgramController@SaveProgram');
                Route::post('updateStudyPlan', 'API\StudyPlanController@SaveStudyPlan');

                Route::post('getCalendarHoliday', 'API\CalendarHolidayController@list');

                Route::post('getAcademicCalendarDetail', 'API\AcademicCalendarController@getAcademicCalendarDetail');

                // Logout
                Route::get('/logout', 'API\AuthController@logout')->name('logout.api');
            });
        });
    });
