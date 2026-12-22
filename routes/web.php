<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('home') : view('welcome');
})->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::get('auth/login','Admin\LoginController@login');

// Route::group(['middleware' => ['web']], function () {
Route::middleware(['auth', 'module.permission'])->group(function () {
    //Curriculum Settings
    Route::get('curriculum/view','Admin\CurriculumController@index')->name('curriculum.view');

    //Users Impersonate
    Route::get('/admin/impersonate/{id}','UserController@impersonate')->name('impersonate');

    //Users Route
    Route::get('/admin/users/create','UserController@create')->name('createuser');
    Route::post('/admin/users/store','UserController@store')->name('storeuser');
    Route::get('/admin/users/index','UserController@index')->name('viewuser');
    Route::post('/admin/users/index','UserController@index')->name('viewuser');
    Route::get('/admin/users/edit/{id}','UserController@edit')->name('edituser');
    Route::get('/admin/users/editprofile/{id}','UserController@editProfile')->name('edituserprofile');
    Route::post('/admin/users/update/{id}','UserController@update')->name('updateuser');
    Route::post('/admin/users/updateprofile/{id}','UserController@updateProfile')->name('updateuserprofile');
    Route::post('/admin/users/delete','UserController@destroy')->name('deleteuser');
    Route::post('/admin/users/updateStatus','UserController@updateStatus')->name('updatestatususer');
    Route::post('/admin/users/bulk-status','UserController@bulkUpdateStatus')->name('user.bulkstatus');
    Route::post('/admin/users/bulk-delete','UserController@bulkDelete')->name('user.bulkdelete');
    Route::post('/admin/users/matching-ids','UserController@matchingUserIds')->name('user.matchingids');
    Route::post('/admin/users/role-counts','UserController@roleCounts')->name('user.rolecounts');
    Route::post('/admin/users/updateRole/{id}','UserController@updateRole')->name('user.updateRole');
    Route::get('/admin/users/searchRoleModal/{id}/{roleid}/{type}','UserController@searchRoleModal')->name('user.searchRoleModal');
    Route::get('/admin/users/viewUserRole','UserController@viewUserRole')->name('user.viewUserRole');
    Route::post('/admin/users/deleteUserRole/{id}','UserController@deleteUserRole')->name('user.deleteUserRole');
    Route::post('/admin/users/changeRole','UserController@changeRole')->name('user.changeRole');
    Route::post('admin/users/listuser','UserController@listuser')->name('user.listuser');
    Route::post('/admin/users/syncuser','UserController@syncUserData')->name('syncuser');

    //Domain Route
    Route::get('/admin/domain/create','DomainController@create')->name('createdomain');
    Route::post('/admin/domain/store','DomainController@store')->name('storedomain');
    Route::get('/admin/domain/index','DomainController@index')->name('viewdomain');
    Route::get('/admin/domain/edit/{id}','DomainController@edit')->name('editdomain');
    Route::post('/admin/domain/update/{id}','DomainController@update')->name('updatedomain');
    Route::post('/admin/domain/delete','DomainController@destroy')->name('deletedomain');
    Route::post('/admin/domain/updateStatus','DomainController@updateStatus')->name('updatestatusdomain');

    //system role
    Route::get('/admin/systemroles/list', 'Admin\RoleController@view')->name('role.list');
    Route::post('/admin/systemroles/list', 'Admin\RoleController@view')->name('role.list');
    Route::get('/admin/systemroles/create', 'Admin\RoleController@create')->name('role.create');
    Route::post('admin/systemroles/store','Admin\RoleController@store')->name('role.store');
    Route::get('/admin/systemroles/edit/{id}','Admin\RoleController@edit')->name('role.edit');
    Route::post('admin/systemroles/update/{id}','Admin\RoleController@update')->name('role.update');
    Route::post('/admin/systemroles/delete', 'Admin\RoleController@delete')->name('role.delete');
    Route::post('/admin/systemroles/clone', 'Admin\RoleController@cloneRole')->name('role.clone');
    Route::post('/admin/systemroles/updateStatus', 'Admin\RoleController@updateStatus')->name('role.updatestatus');

    //Role comparison
    Route::get('/admin/systemroles/compare', 'Admin\RoleController@compare')->name('role.compare');

    //Access Right
    Route::get('/admin/systemroles/accessright/{id}', 'Admin\RoleController@viewAccessRight')->name('role.viewaccessright');
    Route::post('/admin/systemroles/updateaccessright', 'Admin\RoleController@updateAccessRight')->name('role.updateaccessright');

    //Activity Type Route
    Route::get('admin/activitytype/create','Admin\ActivityTypeController@create')->name('createacttype');
    Route::post('admin/activitytype/store','Admin\ActivityTypeController@store')->name('storeacttype');
    Route::get('admin/activitytype/index','Admin\ActivityTypeController@index')->name('viewacttype');
    Route::post('admin/activitytype/index','Admin\ActivityTypeController@index')->name('viewacttype');
    Route::get('admin/activitytype/edit/{id}','Admin\ActivityTypeController@edit')->name('editacttype');
    Route::post('admin/activitytype/update/{id}','Admin\ActivityTypeController@update')->name('updateacttype');
    Route::post('admin/activitytype/delete','Admin\ActivityTypeController@destroy')->name('deleteacttype');
    Route::post('admin/activitytype/updateStatus','Admin\ActivityTypeController@updateStatus')->name('updatestatusacttype');

    //Holiday Route
    Route::get('admin/holiday/create','Admin\HolidayController@create')->name('createholiday');
    Route::post('admin/holiday/store','Admin\HolidayController@store')->name('storeholiday');
    Route::get('admin/holiday/index','Admin\HolidayController@index')->name('viewholiday');
    Route::get('admin/holiday/edit/{id}','Admin\HolidayController@edit')->name('editholiday');
    Route::post('admin/holiday/update/{id}','Admin\HolidayController@update')->name('updateholiday');
    Route::post('admin/holiday/delete','Admin\HolidayController@destroy')->name('deleteholiday');
    Route::post('admin/holiday/updateStatus','Admin\HolidayController@updateStatus')->name('updatestatusholiday');

    //Event Owner Route
    Route::get('admin/eventowner/create','Admin\EventOwnerController@create')->name('createeventowner');
    Route::post('admin/eventowner/store','Admin\EventOwnerController@store')->name('storeeventowner');
    Route::get('admin/eventowner/index','Admin\EventOwnerController@index')->name('vieweventowner');
    Route::post('admin/eventowner/index','Admin\EventOwnerController@index')->name('vieweventowner');
    Route::get('admin/eventowner/edit/{id}','Admin\EventOwnerController@edit')->name('editeventowner');
    Route::post('admin/eventowner/update/{id}','Admin\EventOwnerController@update')->name('updateeventowner');
    Route::post('admin/eventowner/delete','Admin\EventOwnerController@destroy')->name('deleteeventowner');
    Route::post('admin/eventowner/updateStatus','Admin\EventOwnerController@updateStatus')->name('updatestatuseventowner');

    //Academic calendar
    Route::get('/admin/academiccalendar/list', 'Admin\AcademicCalendarController@view')->name('academiccalendar.list');
    Route::get('/admin/academiccalendar/create', 'Admin\AcademicCalendarController@create')->name('academiccalendar.create');
    Route::post('/admin/academiccalendar/store', 'Admin\AcademicCalendarController@store')->name('academiccalendar.store');
    Route::get('/admin/academiccalendar/edit/{id}', 'Admin\AcademicCalendarController@edit')->name('academiccalendar.edit');
    Route::post('/admin/academiccalendar/update/{id}', 'Admin\AcademicCalendarController@update')->name('academiccalendar.update');
    Route::post('/admin/academiccalendar/delete', 'Admin\AcademicCalendarController@delete')->name('academiccalendar.delete');
    Route::get('/admin/academiccalendar/search', 'Admin\AcademicCalendarController@search')->name('academiccalendar.search');
    Route::post('/admin/academiccalendar/updateStatus','Admin\AcademicCalendarController@updateStatus')->name('academiccalendar.updatestatus');
    Route::get('admin/academiccalendar/searchBatchModal/{id}','Admin\AcademicCalendarController@searchBatchModal')->name('academiccalendar.searchBatchModal');
    Route::post('/admin/academiccalendar/storebatch', 'Admin\AcademicCalendarController@storebatch')->name('academiccalendar.storebatch');
    Route::get('admin/academiccalendar/viewBatch','Admin\AcademicCalendarController@viewBatch')->name('academiccalendar.viewBatch');
    Route::get('admin/academiccalendar/deleteBatch/{id}','Admin\AcademicCalendarController@deleteBatch')->name('academiccalendar.deleteBatch');
    Route::post('admin/academiccalendar/duplicate','Admin\AcademicCalendarController@duplicate')->name('academiccalendar.duplicate');

    // Calendar Holiday
    Route::get('/admin/calendarholiday/list', 'Admin\CalendarHolidayController@view')->name('calendarholiday.list');
    Route::get('/admin/calendarholiday/create/{id}', 'Admin\CalendarHolidayController@create')->name('calendarholiday.create');
    Route::post('/admin/calendarholiday/store', 'Admin\CalendarHolidayController@store')->name('calendarholiday.store');
    Route::get('/admin/calendarholiday/edit/{id}', 'Admin\CalendarHolidayController@edit')->name('calendarholiday.edit');
    Route::post('/admin/calendarholiday/update/{id}', 'Admin\CalendarHolidayController@update')->name('calendarholiday.update');
    Route::post('/admin/calendarholiday/delete', 'Admin\CalendarHolidayController@delete')->name('calendarholiday.delete');
    Route::get('/admin/calendarholiday/export', 'Admin\CalendarHolidayController@exportcalendar')->name('calendarholiday.export');
    Route::get('/admin/calendarholiday/duplicate', 'Admin\CalendarHolidayController@duplicate')->name('calendarholiday.duplicate');
    Route::get('/admin/calendarholiday/detail/{id}', 'Admin\CalendarHolidayController@view_detail')->name('calendarholiday.detail');
    Route::post('/admin/calendarholiday/detail/{id}', 'Admin\CalendarHolidayController@view_detail')->name('calendarholiday.detail');
    Route::post('/admin/calendarholiday/storeduplicate', 'Admin\CalendarHolidayController@storeduplicate')->name('calendarholiday.storeduplicate');
    Route::post('admin/calendarholiday/updateStatus','Admin\CalendarHolidayController@updateStatus')->name('calendarholiday.updatestatus');

    // calendar activity
    Route::get('/admin/activitycalendar/list/{id?}', 'Admin\ActivityCalendarController@view')->name('activitycalendar.list');
    Route::post('/admin/activitycalendar/list/{id?}', 'Admin\ActivityCalendarController@view')->name('activitycalendar.list');
    Route::get('/admin/activitycalendar/create/{id}', 'Admin\ActivityCalendarController@create')->name('activitycalendar.create');
    Route::post('/admin/activitycalendar/store/{id}', 'Admin\ActivityCalendarController@store')->name('activitycalendar.store');
    Route::get('/admin/activitycalendar/edit/{id}', 'Admin\ActivityCalendarController@edit')->name('activitycalendar.edit');
    Route::post('/admin/activitycalendar/update/{id}', 'Admin\ActivityCalendarController@update')->name('activitycalendar.update');
    Route::post('/admin/activitycalendar/delete', 'Admin\ActivityCalendarController@delete')->name('activitycalendar.delete');
    Route::get('/admin/activitycalendar/viewAcademicActivity/{id}', 'Admin\ActivityCalendarController@viewAcademicActivity')->name('activitycalendar.viewacademicactivity');
    Route::get('/admin/activitycalendar/exportAcademicCalendar/{id}', 'Admin\ActivityCalendarController@exportAcademicCalendar')->name('activitycalendar.exportacademiccalendar');
    Route::get('/admin/activitycalendar/exportAcademicActivityStudent/{id}', 'Admin\ActivityCalendarController@exportAcademicActivityStudent')->name('activitycalendar.exportacademicactivitystudent');
    Route::get('/admin/activitycalendar/exportAcademicActivity/{id}', 'Admin\ActivityCalendarController@exportAcademicActivity')->name('activitycalendar.exportacademicactivity');
    Route::get('/admin/activitycalendar/programCalendarActivity', 'Admin\ActivityCalendarController@programCalendarActivity')->name('activitycalendar.programCalendarActivity');
    Route::get('/admin/activitycalendar/getStartEndDate', 'Admin\ActivityCalendarController@getStartEndDate')->name('activitycalendar.getStartEndDate');
    Route::post('/admin/activitycalendar/updateStatus','Admin\ActivityCalendarController@updateStatus')->name('activitycalendar.updatestatus');
    Route::post('/admin/activitycalendar/updateStudentVisible','Admin\ActivityCalendarController@updateStudentVisible')->name('activitycalendar.updatestudentvisible');

    Route::get('/pdf','PdfController@index')->name('pdf.export');

    // Educator
    Route::get('admin/educator/create','Admin\EducatorController@create')->name('educator.create');
    Route::post('admin/educator/store','Admin\EducatorController@store')->name('educator.store');
    Route::get('admin/educator/view','Admin\EducatorController@view')->name('educator.view');
    Route::get('admin/educator/edit/{id}','Admin\EducatorController@edit')->name('educator.edit');
    Route::post('admin/educator/update/{id}','Admin\EducatorController@update')->name('educator.update');
    Route::post('admin/educator/delete','Admin\EducatorController@delete')->name('educator.delete');
    Route::post('admin/educator/updateStatus','Admin\EducatorController@updateStatus')->name('educator.updatestatus');

    // Class
    Route::get('admin/class/create','Admin\ClassController@create')->name('class.create');
    Route::get('admin/class/autocreate','Admin\ClassController@autocreate')->name('class.autocreate');
    Route::post('admin/class/store','Admin\ClassController@store')->name('class.store');
    Route::post('admin/class/storeAuto','Admin\ClassController@storeAuto')->name('class.storeAuto');
    Route::get('admin/class/view','Admin\ClassController@index')->name('class.view');
    Route::post('admin/class/view','Admin\ClassController@index')->name('class.view');
    Route::get('admin/class/edit/{id}','Admin\ClassController@edit')->name('class.edit');
    Route::post('admin/class/update/{id}','Admin\ClassController@update')->name('class.update');
    Route::post('admin/class/delete','Admin\ClassController@delete')->name('class.delete');
    Route::post('admin/class/deletebulk','Admin\ClassController@deletebulk')->name('class.deletebulk');
    Route::post('admin/class/updateStatus','Admin\ClassController@updateStatus')->name('class.updatestatus');
    Route::get('admin/class/searchAddClassModal/{id}','Admin\ClassController@searchAddClassModal')->name('class.searchAddClassModal');
    Route::get('admin/class/searchEditClassModal/{id}','Admin\ClassController@searchEditClassModal')->name('class.searchEditClassModal');
    Route::post('admin/class/updateClassModal','Admin\ClassController@updateClassModal')->name('class.updateClassModal');
    Route::get('admin/class/viewClass','Admin\ClassController@viewClass')->name('class.viewClass');
    Route::get('admin/class/addLecturer/{id?}','Admin\ClassController@addLecturer')->name('class.addlecturer');
    Route::get('admin/class/editLecturer/{id?}', 'Admin\ClassController@editLecturer')->name('class.editlecturer');
    Route::post('admin/class/storeLecturer', 'Admin\ClassController@storeLecturer')->name('class.storelecturer');
    Route::get('admin/class/listLecturer','Admin\ClassController@listLecturer')->name('class.listlecturer');
    Route::post('admin/class/deleteLecturer','Admin\ClassController@deleteLecturer')->name('class.deletelecturer');
    Route::get('admin/class/storeGroup','Admin\ClassController@storeGroup')->name('class.storeGroup');
    Route::post('admin/class/listClass','Admin\ClassController@listClass')->name('class.listClass');
    Route::get('admin/class/addSpaceModal/{id}','Admin\ClassController@addSpaceModal')->name('class.addSpaceModal');
    Route::post('admin/class/preferroom','Admin\ClassController@preferroom')->name('class.preferroom');
    Route::post('admin/class/preferStart','Admin\ClassController@preferStart')->name('class.preferStart');
    Route::post('admin/class/preferEnd','Admin\ClassController@preferEnd')->name('class.preferEnd');
    Route::post('admin/class/preferDay','Admin\ClassController@preferDay')->name('class.preferDay');
    Route::post('admin/class/blockslot','Admin\ClassController@blockslot')->name('class.blockslot');
    Route::post('admin/class/sameday','Admin\ClassController@sameday')->name('class.sameday');
    Route::post('admin/class/setpriority','Admin\ClassController@setpriority')->name('class.setpriority');

    //subject
    Route::get('admin/subject/create','Admin\SubjectController@create')->name('subject.create');
    Route::post('admin/subject/store','Admin\SubjectController@store')->name('subject.store');
    Route::get('admin/subject/view','Admin\SubjectController@view')->name('subject.view');
    Route::get('admin/subject/edit/{id}','Admin\SubjectController@edit')->name('subject.edit');
    Route::post('admin/subject/update/{id}','Admin\SubjectController@update')->name('subject.update');
    Route::post('admin/subject/delete','Admin\SubjectController@delete')->name('subject.delete');
    Route::post('admin/subject/updateStatus','Admin\SubjectController@updateStatus')->name('subject.updatestatus');
    Route::get('admin/subject/searchLecturerModal/{id}','Admin\SubjectController@searchLecturerModal')->name('subject.searchLecturerModal');
    Route::post('admin/subject/storeLecturer','Admin\SubjectController@storeLecturer')->name('subject.storeLecturer');
    Route::get('admin/subject/viewLecturer','Admin\SubjectController@viewSubjectLecturer')->name('subject.viewLecturer');
    Route::post('admin/subject/deleteLecturer','Admin\SubjectController@deleteLecturer')->name('subject.deleteLecturer');
    Route::get('admin/subject/searchGroupModal/{id}','Admin\SubjectController@searchGroupModal')->name('subject.searchGroupModal');
    Route::get('admin/subject/searchAcademicSessionModal/{id}','Admin\SubjectController@searchAcademicSessionModal')->name('subject.searchAcademicSessionModal');
    Route::get('admin/subject/searchEditGroupModal/{id}','Admin\SubjectController@searchEditGroupModal')->name('subject.searchEditGroupModal');
    Route::get('admin/subject/viewGroup','Admin\SubjectController@viewGroup')->name('subject.viewGroup');
    Route::post('admin/subject/storeGroup','Admin\SubjectController@storeGroup')->name('subject.storeGroup');
    Route::post('admin/subject/storeEditGroup','Admin\SubjectController@storeEditGroup')->name('subject.storeEditGroup');
    Route::get('admin/subject/deleteGroup/{id}','Admin\SubjectController@deleteGroup')->name('subject.deleteGroup');
    Route::get('admin/subject/facultysubject','Admin\SubjectController@getfacultysubject')->name('subject.facultysubject');
    Route::get('admin/subject/searchPaperModal/{id}','Admin\SubjectController@searchPaperModal')->name('subject.searchPaperModal');
    Route::get('admin/subject/viewPaper','Admin\SubjectController@viewPaper')->name('subject.viewPaper');
    Route::post('admin/subject/storePaper','Admin\SubjectController@storePaper')->name('subject.storePaper');
    Route::get('admin/subject/deletePaper/{id}','Admin\SubjectController@deletePaper')->name('subject.deletePaper');
    Route::get('admin/subject/viewCalendarModal/{id}','Admin\SubjectController@viewCalendarModal')->name('subject.viewCalendarModal');
    Route::get('admin/subject/exportTimetable/{id}','Admin\SubjectController@exportTimetable')->name('subject.exportTimetable');
    Route::post('admin/subject/storeAcademicSession','Admin\SubjectController@storeAcademicSession')->name('subject.storeAcademicSession');
    Route::post('admin/subject/getAcademicSession/{id}','Admin\SubjectController@getAcademicSession')->name('subject.getAcademicSession');
    Route::get('admin/subject/programsubject','Admin\SubjectController@getprogramsubject')->name('subject.programsubject');
    Route::get('admin/subject/getsubjectlecturer','Admin\SubjectController@getsubjectlecturer')->name('subject.getsubjectlecturer');
    Route::get('admin/subject/getsubjectactivity','Admin\SubjectController@getsubjectactivity')->name('subject.getsubjectactivity');
    Route::get('admin/subject/getfrequency','Admin\SubjectController@getfrequency')->name('subject.getfrequency');
    Route::post('admin/subject/list','Admin\SubjectController@listSubject')->name('subject.list');
    Route::get('admin/subject/checkLecturer','Admin\SubjectController@checkLecturer')->name('subject.checklecturer');
    Route::post('admin/subject/sync','Admin\SubjectController@synschronizeData')->name('subject.sync');

    //Study Mode
    Route::get('admin/studymode/view','Admin\StudyModeController@view')->name('studymode.view');
    Route::post('admin/studymode/view','Admin\StudyModeController@view')->name('studymode.view');
    Route::get('admin/studymode/create','Admin\StudyModeController@create')->name('studymode.create');
    Route::post('admin/studymode/store','Admin\StudyModeController@store')->name('studymode.store');
    Route::get('admin/studymode/edit/{id}','Admin\StudyModeController@edit')->name('studymode.edit');
    Route::post('admin/studymode/update/{id}','Admin\StudyModeController@update')->name('studymode.update');
    Route::post('admin/studymode/updateStatus','Admin\StudyModeController@updateStatus')->name('studymode.updatestatus');
    Route::post('admin/studymode/delete','Admin\StudyModeController@delete')->name('studymode.delete');

    //constraint
    Route::get('admin/constraint/view','Admin\ConstraintController@view')->name('constraint.view');
    Route::get('admin/constraint/create','Admin\ConstraintController@create')->name('constraint.create');
    Route::post('admin/constraint/store','Admin\ConstraintController@store')->name('constraint.store');
    Route::get('admin/constraint/edit/{id}','Admin\ConstraintController@edit')->name('constraint.edit');
    Route::post('admin/constraint/update/{id}','Admin\ConstraintController@update')->name('constraint.update');
    Route::post('admin/constraint/delete','Admin\ConstraintController@delete')->name('constraint.delete');
    Route::post('admin/constraint/updateStatus','Admin\ConstraintController@updateStatus')->name('constraint.updatestatus');

    //program
    Route::get('admin/program/create','Admin\ProgramController@create')->name('program.create');
    Route::post('admin/program/store','Admin\ProgramController@store')->name('program.store');
    Route::get('admin/program/view','Admin\ProgramController@view')->name('program.view');
    Route::get('admin/program/edit/{id}','Admin\ProgramController@edit')->name('program.edit');
    Route::post('admin/program/update/{id}','Admin\ProgramController@update')->name('program.update');
    Route::post('admin/program/delete','Admin\ProgramController@delete')->name('program.delete');
    Route::post('admin/program/updateStatus','Admin\ProgramController@updateStatus')->name('program.updatestatus');
    Route::get('admin/program/getProgram','Admin\ProgramController@getProgram')->name('program.getProgram');
    Route::post('admin/program/list','Admin\ProgramController@listProgram')->name('program.list');
    Route::post('admin/program/sync','Admin\ProgramController@synschronizeData')->name('program.sync');

    //constraint_type
    Route::get('admin/constrainttype/create','Admin\ConstraintTypeController@create')->name('constrainttype.create');
    Route::post('admin/constrainttype/store','Admin\ConstraintTypeController@store')->name('constrainttype.store');
    Route::get('admin/constrainttype/view','Admin\ConstraintTypeController@index')->name('constrainttype.view');
    Route::get('admin/constrainttype/edit/{id}','Admin\ConstraintTypeController@edit')->name('constrainttype.edit');
    Route::post('admin/constrainttype/update/{id}','Admin\ConstraintTypeController@update')->name('constrainttype.update');
    Route::post('admin/constrainttype/delete','Admin\ConstraintTypeController@delete')->name('constrainttype.delete');
    Route::post('admin/constrainttype/updateStatus','Admin\ConstraintTypeController@updateStatus')->name('constrainttype.updatestatus');

    //group
    Route::get('admin/group/create','Admin\GroupController@create')->name('group.create');
    Route::post('admin/group/store','Admin\GroupController@store')->name('group.store');
    Route::get('admin/group/view','Admin\GroupController@view')->name('group.view');
    Route::post('admin/group/view','Admin\GroupController@view')->name('group.view');
    Route::get('admin/group/edit/{id}','Admin\GroupController@edit')->name('group.edit');
    Route::post('admin/group/update/{id}','Admin\GroupController@update')->name('group.update');
    Route::post('admin/group/delete','Admin\GroupController@delete')->name('group.delete');
    Route::post('admin/group/updateStatus','Admin\GroupController@updateStatus')->name('group.updatestatus');
    Route::get('admin/group/getsubjectgroup','Admin\GroupController@getsubjectgroup')->name('group.getsubjectgroup');
    Route::post('admin/group/listGroup','Admin\GroupController@listGroup')->name('group.listgroup');

    //Lecturer Track
    Route::get('admin/lecturertrack/view','Admin\LecturerTrackController@index')->name('lecturertrack.view');
    Route::get('admin/lecturertrack/create','Admin\LecturerTrackController@create')->name('lecturertrack.create');
    Route::post('admin/lecturertrack/store','Admin\LecturerTrackController@store')->name('lecturertrack.store');
    Route::get('admin/lecturertrack/edit/{id}','Admin\LecturerTrackController@edit')->name('lecturertrack.edit');
    Route::post('admin/lecturertrack/update/{id}','Admin\LecturerTrackController@update')->name('lecturertrack.update');
    Route::post('admin/lecturertrack/delete','Admin\LecturerTrackController@destroy')->name('lecturertrack.delete');
    Route::post('admin/lecturertrack/updateStatus','Admin\LecturerTrackController@updateStatus')->name('lecturertrack.updatestatus');
    Route::post('admin/lecturertrack/listLecturerTrack','Admin\LecturerTrackController@listLecturerTrack')->name('lecturertrack.listLecturerTrack');

    //Faculty
    Route::get('admin/faculty/create','Admin\FacultyController@create')->name('faculty.create');
    Route::post('admin/faculty/store','Admin\FacultyController@store')->name('faculty.store');
    Route::get('admin/faculty/view','Admin\FacultyController@view')->name('faculty.view');
    Route::get('admin/faculty/edit/{id}','Admin\FacultyController@edit')->name('faculty.edit');
    Route::post('admin/faculty/update/{id}','Admin\FacultyController@update')->name('faculty.update');
    Route::post('admin/faculty/delete','Admin\FacultyController@delete')->name('faculty.delete');
    Route::post('admin/faculty/updateStatus','Admin\FacultyController@updateStatus')->name('faculty.updatestatus');
    //status
    Route::get('admin/status/create','Admin\StatusController@create')->name('status.create');
    Route::post('admin/status/store','Admin\StatusController@store')->name('status.store');
    Route::get('admin/status/view','Admin\StatusController@view')->name('status.view');
    Route::get('admin/status/edit/{id}','Admin\StatusController@edit')->name('status.edit');
    Route::post('admin/status/update/{id}','Admin\StatusController@update')->name('status.update');
    Route::post('admin/status/delete','Admin\StatusController@delete')->name('status.delete');
    Route::post('admin/status/updateStatus','Admin\StatusController@updateStatus')->name('status.updatestatus');

    //Approval Role
    Route::get('admin/approvalrole/create','Admin\ApprovalRoleController@create')->name('approvalrole.create');
    Route::post('admin/approvalrole/store','Admin\ApprovalRoleController@store')->name('approvalrole.store');
    Route::get('admin/approvalrole/view','Admin\ApprovalRoleController@view')->name('approvalrole.view');
    Route::get('admin/approvalrole/edit/{id}','Admin\ApprovalRoleController@edit')->name('approvalrole.edit');
    Route::post('admin/approvalrole/update/{id}','Admin\ApprovalRoleController@update')->name('approvalrole.update');
    Route::post('admin/approvalrole/delete','Admin\ApprovalRoleController@delete')->name('approvalrole.delete');
    Route::post('admin/approvalrole/updateStatus','Admin\ApprovalRoleController@updateStatus')->name('approvalrole.updatestatus');
    //Time Slot
    Route::get('admin/timeslot/view','Admin\TimeSlotController@view')->name('timeslot.view');
    Route::get('admin/timeslot/create','Admin\TimeSlotController@create')->name('timeslot.create');
    Route::get('admin/timeslot/edit/{id}','Admin\TimeSlotController@edit')->name('timeslot.edit');
    Route::post('admin/timeslot/delete','Admin\TimeSlotController@delete')->name('timeslot.delete');
    Route::post('admin/timeslot/updateStatus','Admin\TimeSlotController@updateStatus')->name('timeslot.updatestatus');
    Route::post('admin/timeslot/update/{id}','Admin\TimeSlotController@update')->name('timeslot.update');
    Route::post('admin/timeslot/store','Admin\TimeSlotController@store')->name('timeslot.store');
    Route::post('admin/timeslot/generate','Admin\TimeSlotController@generate')->name('timeslot.generate');
    Route::post('admin/timeslot/drop','Admin\TimeSlotController@drop')->name('timeslot.drop');
    Route::get('admin/timeslot/viewdetail/{id}','Admin\TimeSlotController@viewdetail')->name('timeslot.viewdetail');

    //Academic Session Group
    Route::get('admin/academicsessiongroup/create','Admin\AcademicSessionGroupController@create')->name('academicsessiongroup.create');
    Route::post('admin/academicsessiongroup/store','Admin\AcademicSessionGroupController@store')->name('academicsessiongroup.store');
    Route::get('admin/academicsessiongroup/view','Admin\AcademicSessionGroupController@index')->name('academicsessiongroup.view');
    Route::get('admin/academicsessiongroup/edit/{id}','Admin\AcademicSessionGroupController@edit')->name('academicsessiongroup.edit');
    Route::post('admin/academicsessiongroup/update/{id}','Admin\AcademicSessionGroupController@update')->name('academicsessiongroup.update');
    Route::post('admin/academicsessiongroup/delete','Admin\AcademicSessionGroupController@destroy')->name('academicsessiongroup.delete');
    Route::post('admin/academicsessiongroup/updateStatus','Admin\AcademicSessionGroupController@updateStatus')->name('academicsessiongroup.updatestatus');

    //Academic Session
    Route::get('admin/academicsession/create','Admin\AcademicSessionController@create')->name('academicsession.create');
    Route::post('admin/academicsession/store','Admin\AcademicSessionController@store')->name('academicsession.store');
    Route::get('admin/academicsession/view','Admin\AcademicSessionController@view')->name('academicsession.view');
    Route::post('admin/academicsession/view','Admin\AcademicSessionController@view')->name('academicsession.view');
    Route::get('admin/academicsession/edit/{id}','Admin\AcademicSessionController@edit')->name('academicsession.edit');
    Route::post('admin/academicsession/update/{id}','Admin\AcademicSessionController@update')->name('academicsession.update');
    Route::post('admin/academicsession/delete','Admin\AcademicSessionController@delete')->name('academicsession.delete');
    Route::post('admin/academicsession/updateStatus','Admin\AcademicSessionController@updateStatus')->name('academicsession.updatestatus');
    Route::get('/admin/academicsession/getStartEndDate', 'Admin\AcademicSessionController@getStartEndDate')->name('academicsession.getStartEndDate');
    Route::get('admin/academicsession/viewdetail/{id}','Admin\AcademicSessionController@viewDetail')->name('academicsession.viewdetail');
    Route::post('admin/academicsession/generate','Admin\AcademicSessionController@generate')->name('academicsession.generate');
    Route::post('admin/academicsession/drop','Admin\AcademicSessionController@drop')->name('academicsession.drop');

    //Campus
    Route::get('admin/campus/create','Admin\CampusController@create')->name('campus.create');
    Route::post('admin/campus/store','Admin\CampusController@store')->name('campus.store');
    Route::get('admin/campus/view','Admin\CampusController@index')->name('campus.view');
    Route::get('admin/campus/edit/{id}','Admin\CampusController@edit')->name('campus.edit');
    Route::post('admin/campus/update/{id}','Admin\CampusController@update')->name('campus.update');
    Route::post('admin/campus/delete','Admin\CampusController@destroy')->name('campus.delete');
    Route::post('admin/campus/updateStatus','Admin\CampusController@updateStatus')->name('campus.updatestatus');

    //Zone
    Route::get('admin/zone/create','Admin\ZoneController@create')->name('zone.create');
    Route::get('admin/zone/campuszone','Admin\ZoneController@getcampuszone')->name('zone.campuszone');
    Route::post('admin/zone/store','Admin\ZoneController@store')->name('zone.store');
    Route::get('admin/zone/view','Admin\ZoneController@index')->name('zone.view');
    Route::get('admin/zone/edit/{id}','Admin\ZoneController@edit')->name('zone.edit');
    Route::post('admin/zone/update/{id}','Admin\ZoneController@update')->name('zone.update');
    Route::post('admin/zone/delete','Admin\ZoneController@destroy')->name('zone.delete');
    Route::post('admin/zone/updateStatus','Admin\ZoneController@updateStatus')->name('zone.updatestatus');

    //Building
    Route::get('admin/building/create','Admin\BuildingController@create')->name('building.create');
    Route::get('admin/building/zonebuilding','Admin\BuildingController@getzonebuilding')->name('building.zonebuilding');
    Route::get('admin/building/campusbuilding','Admin\BuildingController@getcampusbuilding')->name('building.campusbuilding');
    Route::post('admin/building/store','Admin\BuildingController@store')->name('building.store');
    Route::get('admin/building/view','Admin\BuildingController@index')->name('building.view');
    Route::get('admin/building/edit/{id}','Admin\BuildingController@edit')->name('building.edit');
    Route::post('admin/building/update/{id}','Admin\BuildingController@update')->name('building.update');
    Route::post('admin/building/delete','Admin\BuildingController@destroy')->name('building.delete');
    Route::post('admin/building/updateStatus','Admin\BuildingController@updateStatus')->name('building.updatestatus');

    //Level
    Route::get('admin/level/create','Admin\LevelController@create')->name('level.create');
    Route::get('admin/level/buildinglevel','Admin\LevelController@getbuildinglevel')->name('level.buildinglevel');
    Route::post('admin/level/store','Admin\LevelController@store')->name('level.store');
    Route::get('admin/level/view','Admin\LevelController@index')->name('level.view');
    Route::get('admin/level/edit/{id}','Admin\LevelController@edit')->name('level.edit');
    Route::post('admin/level/update/{id}','Admin\LevelController@update')->name('level.update');
    Route::post('admin/level/delete','Admin\LevelController@destroy')->name('level.delete');
    Route::post('admin/level/updateStatus','Admin\LevelController@updateStatus')->name('level.updatestatus');

    // Room type
    Route::get('admin/roomtype/create','Admin\RoomTypeController@create')->name('roomtype.create');
    Route::post('admin/roomtype/store','Admin\RoomTypeController@store')->name('roomtype.store');
    Route::get('admin/roomtype/view','Admin\RoomTypeController@view')->name('roomtype.view');
    Route::get('admin/roomtype/edit/{id}','Admin\RoomTypeController@edit')->name('roomtype.edit');
    Route::post('admin/roomtype/update/{id}','Admin\RoomTypeController@update')->name('roomtype.update');
    Route::post('admin/roomtype/delete','Admin\RoomTypeController@delete')->name('roomtype.delete');
    Route::post('admin/roomtype/updateStatus','Admin\RoomTypeController@updateStatus')->name('roomtype.updatestatus');

    //Room
    Route::get('admin/room/create','Admin\RoomController@create')->name('room.create');
    Route::post('admin/room/store','Admin\RoomController@store')->name('room.store');
    Route::get('admin/room/view','Admin\RoomController@index')->name('room.view');
    Route::get('admin/room/edit/{id}','Admin\RoomController@edit')->name('room.edit');
    Route::get('admin/room/calendar/{id}','Admin\RoomController@calendar')->name('room.calendar');
    Route::post('admin/room/update/{id}','Admin\RoomController@update')->name('room.update');
    Route::post('admin/room/delete','Admin\RoomController@destroy')->name('room.delete');
    Route::post('admin/room/updateStatus','Admin\RoomController@updateStatus')->name('room.updatestatus');
    Route::get('admin/room/levelroom','Admin\RoomController@getlevelroom')->name('room.levelroom');
    Route::get('admin/room/campusroom','Admin\RoomController@getCampusRoom')->name('room.campusroom');
    Route::get('admin/room/searchSuitability/{id}','Admin\RoomController@searchSuitability')->name('room.searchSuitability');
    Route::post('/admin/room/storeSuitability', 'Admin\RoomController@storeSuitability')->name('room.storeSuitability');
    Route::get('admin/room/viewSuitability','Admin\RoomController@viewSuitability')->name('room.viewSuitability');
    Route::get('admin/room/deleteSuitability/{id}','Admin\RoomController@deleteSuitability')->name('room.deleteSuitability');
    Route::post('admin/room/listRoom','Admin\RoomController@listRoom')->name('room.listRoom');

    //Building Zone
    Route::get('admin/buildingzone/create','Admin\BuildingZoneController@create')->name('buildingzone.create');
    Route::post('admin/buildingzone/store','Admin\BuildingZoneController@store')->name('buildingzone.store');
    Route::get('admin/buildingzone/view','Admin\BuildingZoneController@index')->name('buildingzone.view');
    Route::get('admin/buildingzone/edit/{id}','Admin\BuildingZoneController@edit')->name('buildingzone.edit');
    Route::post('admin/buildingzone/update/{id}','Admin\BuildingZoneController@update')->name('buildingzone.update');
    Route::post('admin/buildingzone/delete','Admin\BuildingZoneController@destroy')->name('buildingzone.delete');
    Route::post('admin/buildingzone/updateStatus','Admin\BuildingZoneController@updateStatus')->name('buildingzone.updatestatus');
    Route::post('admin/buildingzone/listBuildingZone','Admin\BuildingZoneController@listBuildingZone')->name('buildingzone.listBuildingZone');

    //Class Activity
    Route::get('admin/classactivity/create','Admin\ClassActivityController@create')->name('classactivity.create');
    Route::post('admin/classactivity/store','Admin\ClassActivityController@store')->name('classactivity.store');
    Route::get('admin/classactivity/view','Admin\ClassActivityController@index')->name('classactivity.view');
    Route::get('admin/classactivity/edit/{id}','Admin\ClassActivityController@edit')->name('classactivity.edit');
    Route::post('admin/classactivity/update/{id}','Admin\ClassActivityController@update')->name('classactivity.update');
    Route::post('admin/classactivity/delete','Admin\ClassActivityController@destroy')->name('classactivity.delete');
    Route::post('admin/classactivity/updateStatus','Admin\ClassActivityController@updateStatus')->name('classactivity.updatestatus');

    //Teaching & Learning Activity
    Route::get('admin/teachinglearning/create','Admin\TeachingLearningController@create')->name('teachinglearning.create');
    Route::post('admin/teachinglearning/store','Admin\TeachingLearningController@store')->name('teachinglearning.store');
    Route::get('admin/teachinglearning/view','Admin\TeachingLearningController@index')->name('teachinglearning.view');
    Route::get('admin/teachinglearning/edit/{id}','Admin\TeachingLearningController@edit')->name('teachinglearning.edit');
    Route::post('admin/teachinglearning/update/{id}','Admin\TeachingLearningController@update')->name('teachinglearning.update');
    Route::post('admin/teachinglearning/delete','Admin\TeachingLearningController@destroy')->name('teachinglearning.delete');
    Route::post('admin/teachinglearning/updateStatus','Admin\TeachingLearningController@updateStatus')->name('teachinglearning.updatestatus');

    //Course
    Route::get('admin/course/create','Admin\CourseController@create')->name('course.create');
    Route::post('admin/course/store','Admin\CourseController@store')->name('course.store');
    Route::get('admin/course/view','Admin\CourseController@index')->name('course.view');
    Route::get('admin/course/edit/{id}','Admin\CourseController@edit')->name('course.edit');
    Route::post('admin/course/update/{id}','Admin\CourseController@update')->name('course.update');
    Route::post('admin/course/delete','Admin\CourseController@destroy')->name('course.delete');
    Route::post('admin/course/updateStatus','Admin\CourseController@updateStatus')->name('course.updatestatus');

    //Lecturer Config
    Route::get('admin/lecturerconfig/create','Admin\LecturerConfigController@create')->name('lecturerconfig.create');
    Route::post('admin/lecturerconfig/store','Admin\LecturerConfigController@store')->name('lecturerconfig.store');
    Route::get('admin/lecturerconfig/view','Admin\LecturerConfigController@index')->name('lecturerconfig.view');
    Route::post('admin/lecturerconfig/view','Admin\LecturerConfigController@index')->name('lecturerconfig.view');
    Route::get('admin/lecturerconfig/edit/{id}','Admin\LecturerConfigController@edit')->name('lecturerconfig.edit');
    Route::post('admin/course/update/{id}','Admin\LecturerConfigController@update')->name('lecturerconfig.update');
    Route::post('admin/lecturerconfig/delete','Admin\LecturerConfigController@destroy')->name('lecturerconfig.delete');
    Route::post('admin/lecturerconfig/updateStatus','Admin\LecturerConfigController@updateStatus')->name('lecturerconfig.updatestatus');
    Route::get('admin/lecturerconfig/searchRoomModal/{id}','Admin\LecturerConfigController@searchRoomModal')->name('lecturerconfig.searchRoomModal');
    Route::post('admin/lecturerconfig/storeRoom','Admin\LecturerConfigController@storeRoom')->name('lecturerconfig.storeRoom');
    Route::get('admin/lecturerconfig/viewRoom','Admin\LecturerConfigController@viewRoom')->name('lecturerconfig.viewRoom');
    Route::get('admin/lecturerconfig/deleteRoom/{id}','Admin\LecturerConfigController@deleteRoom')->name('lecturerconfig.deleteRoom');
    Route::get('admin/lecturerconfig/searchSubjectModal/{id}','Admin\LecturerConfigController@searchSubjectModal')->name('lecturerconfig.searchSubjectModal');
    Route::get('admin/lecturerconfig/searchBlockSlotModal/{id}','Admin\LecturerConfigController@searchBlockSlotModal')->name('lecturerconfig.searchBlockSlotModal');
    Route::post('admin/lecturerconfig/storeSubject','Admin\LecturerConfigController@storeSubject')->name('lecturerconfig.storeSubject');
    Route::get('admin/lecturerconfig/viewSubject','Admin\LecturerConfigController@viewSubject')->name('lecturerconfig.viewSubject');
    Route::get('admin/lecturerconfig/deleteSubject/{id}','Admin\LecturerConfigController@deleteSubject')->name('lecturerconfig.deleteSubject');
    Route::get('admin/lecturerconfig/addBlockSlotModal','Admin\LecturerConfigController@addBlockSlotModal')->name('lecturerconfig.addBlockSlotModal');
    Route::post('admin/lecturerconfig/storeBlockSlot','Admin\LecturerConfigController@storeBlockSlot')->name('lecturerconfig.storeBlockSlot');
    Route::get('admin/lecturerconfig/viewBlockSlot','Admin\LecturerConfigController@viewBlockSlot')->name('lecturerconfig.viewBlockSlot');
    Route::get('admin/lecturerconfig/deleteBlockSlot/{id}','Admin\LecturerConfigController@deleteBlockSlot')->name('lecturerconfig.deleteBlockSlot');
    Route::get('admin/lecturerconfig/editBlockSlot/{id}','Admin\LecturerConfigController@editBlockSlot')->name('lecturerconfig.editBlockSlot');
    Route::post('admin/lecturerconfig/updateBlockSlot','Admin\LecturerConfigController@updateBlockSlot')->name('lecturerconfig.updateBlockSlot');
    Route::post('admin/lecturerconfig/getTrack','Admin\LecturerConfigController@getTrack')->name('lecturerconfig.gettrack');
    Route::post('admin/lecturerconfig/listLecturerConfig','Admin\LecturerConfigController@listLecturerConfig')->name('lecturerconfig.listLecturerConfig');

    //Study Plan
    Route::get('admin/studyplan/view','Admin\StudyPlanController@index')->name('studyplan.view');
    Route::get('admin/studyplan/create','Admin\StudyPlanController@create')->name('studyplan.create');
    Route::get('admin/studyplan/edit/{id}','Admin\StudyPlanController@edit')->name('studyplan.edit');
    Route::post('admin/studyplan/store','Admin\StudyPlanController@store')->name('studyplan.store');
    Route::post('admin/studyplan/updateStatus','Admin\StudyPlanController@updateStatus')->name('studyplan.updatestatus');
    Route::post('admin/studyplan/delete','Admin\StudyPlanController@destroy')->name('studyplan.delete');
    Route::post('admin/studyplan/update/{id}','Admin\StudyPlanController@update')->name('studyplan.update');
    Route::get('admin/studyplan/searchSubjectModal/{id}','Admin\StudyPlanController@SearchSubjectModal')->name('studyplan.searchSubjectModal');
    Route::post('admin/studyplan/storesubject','Admin\StudyPlanController@storesubject')->name('studyplan.storesubject');
    Route::get('admin/studyplan/viewStudyPlanSubject','Admin\StudyPlanController@viewStudyPlanSubject')->name('studyplan.viewStudyPlanSubject');
    Route::get('admin/studyplan/deleteSubject/{id}','Admin\StudyPlanController@deleteSubject')->name('studyplan.deleteSubject');
    Route::get('admin/studyplan/getstudyplan','Admin\StudyPlanController@getprogramstudyplan')->name('studyplan.getstudyplan');
    Route::get('admin/studyplan/studyplansubject','Admin\StudyPlanController@getstudyplansubject')->name('studyplan.studyplansubject');
    Route::get('admin/studyplan/programsubject','Admin\StudyPlanController@getprogramsubject')->name('studyplan.programsubject');


    //Suitability
    Route::get('admin/suitability/view','Admin\SuitabilityController@index')->name('suitability.view');
    Route::get('admin/suitability/create','Admin\SuitabilityController@create')->name('suitability.create');
    Route::get('admin/suitability/edit/{id}','Admin\SuitabilityController@edit')->name('suitability.edit');
    Route::post('admin/suitability/store','Admin\SuitabilityController@store')->name('suitability.store');
    Route::post('admin/suitability/update/{id}','Admin\SuitabilityController@update')->name('suitability.update');
    Route::post('admin/suitability/updateStatus','Admin\SuitabilityController@updateStatus')->name('suitability.updatestatus');
    Route::post('admin/suitability/delete','Admin\SuitabilityController@destroy')->name('suitability.delete');

    //Timetable
    Route::get('admin/timetable/view','Admin\TimetableController@index')->name('timetable.view');
    Route::post('admin/timetable/view','Admin\TimetableController@index')->name('timetable.view');
    Route::get('admin/timetable/create','Admin\TimetableController@create')->name('timetable.create');
    Route::post('admin/timetable/store','Admin\TimetableController@store')->name('timetable.store');
    Route::get('admin/timetable/edit/{id}','Admin\TimetableController@edit')->name('timetable.edit');
    Route::post('admin/timetable/delete','Admin\TimetableController@destroy')->name('timetable.delete');
    Route::post('admin/timetable/update/{id}','Admin\TimetableController@update')->name('timetable.update');
    Route::post('admin/timetable/updateGroup/{id}','Admin\TimetableController@updateGroup')->name('timetable.updategroup');
    Route::post('admin/timetable/generate','Admin\TimetableController@generate')->name('timetable.generate');
    Route::get('admin/timetable/storeSubject','Admin\TimetableController@storeSubject')->name('timetable.storeSubject');
    Route::get('admin/timetable/getTimetableCourse','Admin\TimetableController@getTimetableCourse')->name('timetable.getTimetableCourse');
    Route::post('admin/timetable/deleteCourse','Admin\TimetableController@deleteCourse')->name('timetable.deleteCourse');
    Route::post('admin/timetable/preferStart','Admin\TimetableController@preferStart')->name('timetable.preferStart');
    Route::post('admin/timetable/preferEnd','Admin\TimetableController@preferEnd')->name('timetable.preferEnd');
    Route::post('admin/timetable/preferDay','Admin\TimetableController@preferDay')->name('timetable.preferDay');
    Route::post('admin/timetable/unslotCourse','Admin\TimetableController@unslotCourse')->name('timetable.unslotCourse');
    Route::post('admin/timetable/sameday','Admin\TimetableController@sameday')->name('timetable.sameday');
    Route::post('admin/timetable/blockslot','Admin\TimetableController@blockslot')->name('timetable.blockslot');
    Route::get('admin/timetable/viewschedular/{id}','Admin\TimetableController@viewschedular')->name('timetable.viewschedular');
    Route::post('admin/timetable/dropSchedular','Admin\TimetableController@dropSchedular')->name('timetable.dropSchedular');
    Route::get('admin/timetable/addSpaceModal/{id}','Admin\TimetableController@addSpaceModal')->name('timetable.addSpaceModal');
    Route::post('admin/timetable/preferroom','Admin\TimetableController@preferroom')->name('timetable.preferroom');
    Route::get('admin/timetable/viewfullcalendar/{id}','Admin\TimetableController@viewfullcalendar')->name('timetable.viewfullcalendar');
    Route::post('admin/timetable/viewfullcalendar1','Admin\TimetableController@viewfullcalendar1')->name('timetable.viewfullcalendar1');
    Route::post('admin/timetable/syncGroup','Admin\TimetableController@syncGroup')->name('timetable.syncGroup');
    Route::post('admin/timetable/syncSubject','Admin\TimetableController@syncSubject')->name('timetable.syncSubject');
    Route::get('admin/timetable/searchCombineSubject/{id}','Admin\TimetableController@searchCombineSubject')->name('timetable.searchCombineSubject');
    Route::post('admin/timetable/addCombineSubject','Admin\TimetableController@addCombineSubject')->name('timetable.addCombineSubject');
    Route::get('admin/timetable/removeCombineSubject','Admin\TimetableController@removeCombineSubject')->name('timetable.removeCombineSubject');
    Route::post('admin/timetable/setpriority','Admin\TimetableController@setpriority')->name('timetable.setpriority');
    Route::get('admin/timetable/addTemplateModal/{id}','Admin\TimetableController@addTemplateModal')->name('timetable.addTemplateModal');
    Route::post('admin/timetable/duplicate','Admin\TimetableController@duplicate')->name('timetable.duplicate');
    Route::get('admin/timetable/viewResult/{id}','Admin\TimetableController@viewResult')->name('timetable.viewResult');
    Route::get('admin/timetable/publishTimetable/{id}','Admin\TimetableController@publishTimetable')->name('timetable.publishTimetable');
    Route::get('admin/timetable/unpublishTimetable/{id}','Admin\TimetableController@unpublishTimetable')->name('timetable.unpublishTimetable');
    Route::post('admin/timetable/listTimetable','Admin\TimetableController@listTimetable')->name('timetable.listTimetable');
    Route::post('admin/timetable/updateSpace','Admin\TimetableController@updateSpace')->name('timetable.updateSpace');
    Route::post('admin/timetable/updateDisplayStatus','Admin\TimetableController@updateDisplayStatus')->name('timetable.updatedisplaystatus');

    //Batch
    Route::get('admin/batch/view','Admin\BatchController@index')->name('batch.view');
    Route::get('admin/batch/create','Admin\BatchController@create')->name('batch.create');
    Route::get('admin/batch/edit/{id}','Admin\BatchController@edit')->name('batch.edit');
    Route::post('admin/batch/store','Admin\BatchController@store')->name('batch.store');
    Route::post('admin/batch/update/{id}','Admin\BatchController@update')->name('batch.update');
    Route::post('admin/batch/updateStatus','Admin\BatchController@updateStatus')->name('batch.updatestatus');
    Route::post('admin/batch/delete','Admin\BatchController@destroy')->name('batch.delete');

    //Exam Slot
    Route::get('admin/examslot/view','Admin\ExamSlotController@index')->name('examslot.view');
    Route::get('admin/examslot/create','Admin\ExamSlotController@create')->name('examslot.create');
    Route::post('admin/examslot/store','Admin\ExamSlotController@store')->name('examslot.store');
    Route::get('admin/examslot/edit/{id}','Admin\ExamSlotController@edit')->name('examslot.edit');
    Route::post('admin/examslot/delete','Admin\ExamSlotController@destroy')->name('examslot.delete');
    Route::post('admin/examslot/update/{id}','Admin\ExamSlotController@update')->name('examslot.update');

    //Examination
    Route::get('admin/examinationschedule/view','Admin\ExaminationController@index')->name('examinationschedule.view');
    Route::get('admin/examinationschedule/create','Admin\ExaminationController@create')->name('examinationschedule.create');
    Route::post('admin/examinationschedule/store','Admin\ExaminationController@store')->name('examinationschedule.store');
    Route::get('admin/examinationschedule/edit/{id}','Admin\ExaminationController@edit')->name('examinationschedule.edit');
    Route::post('admin/examinationschedule/removePaper','Admin\ExaminationController@removePaper')->name('examinationschedule.removePaper');
    Route::post('admin/examinationschedule/update/{id}','Admin\ExaminationController@update')->name('examinationschedule.update');
    Route::get('admin/examinationschedule/storePaper','Admin\ExaminationController@storePaper')->name('examinationschedule.storePaper');
    Route::post('admin/examinationschedule/delete','Admin\ExaminationController@destroy')->name('examinationschedule.delete');
    Route::post('admin/examinationschedule/generate','Admin\ExaminationController@generate')->name('examinationschedule.generate');
    Route::post('admin/examinationschedule/dropSchedular','Admin\ExaminationController@dropSchedular')->name('examinationschedule.dropSchedular');
    Route::post('admin/examinationschedule/duplicate','Admin\ExaminationController@duplicate')->name('examinationschedule.duplicate');
    Route::post('admin/examinationschedule/changeSlot','Admin\ExaminationController@changeSlot')->name('examinationschedule.changeSlot');
    Route::post('admin/examinationschedule/changePriority','Admin\ExaminationController@changePriority')->name('examinationschedule.changePriority');
    Route::post('admin/examinationschedule/changeDate','Admin\ExaminationController@changeDate')->name('examinationschedule.changeDate');
    Route::get('admin/examinationschedule/viewfullcalendar/{id}','Admin\ExaminationController@viewfullcalendar')->name('examinationschedule.viewfullcalendar');
    Route::get('admin/examinationschedule/addSpaceModal/{id}','Admin\ExaminationController@addSpaceModal')->name('examinationschedule.addSpaceModal');
    Route::post('admin/examinationschedule/updateVenue','Admin\ExaminationController@updateVenue')->name('examinationschedule.updateVenue');
    Route::get('admin/examinationschedule/addInvigilatorModal/{id}','Admin\ExaminationController@addInvigilatorModal')->name('examinationschedule.addInvigilatorModal');
    Route::post('admin/examinationschedule/updateInvigilator','Admin\ExaminationController@updateInvigilator')->name('examinationschedule.updateInvigilator');
    Route::get('admin/examinationschedule/exportexamtimetable/{id}','Admin\ExaminationController@exportexamtimetable')->name('examinationschedule.exportexamtimetable');

    //StudentSubject
    Route::get('admin/studentsubject/view','Admin\StudentSubjectController@index')->name('studentsubject.view');
    Route::get('admin/studentsubject/create','Admin\StudentSubjectController@create')->name('studentsubject.create');
    Route::post('admin/studentsubject/store','Admin\StudentSubjectController@store')->name('studentsubject.store');
    Route::get('admin/studentsubject/edit/{id}','Admin\StudentSubjectController@edit')->name('studentsubject.edit');
    Route::post('admin/studentsubject/update/{id}','Admin\StudentSubjectController@update')->name('studentsubject.update');

    //Absent Reason Route
    Route::get('admin/absentreason/create','Admin\AbsentReasonController@create')->name('absentreason.create');
    Route::post('admin/absentreason/store','Admin\AbsentReasonController@store')->name('absentreason.store');
    Route::get('admin/absentreason/index','Admin\AbsentReasonController@index')->name('absentreason.view');
    Route::get('admin/absentreason/edit/{id}','Admin\AbsentReasonController@edit')->name('absentreason.edit');
    Route::post('admin/absentreason/update/{id}','Admin\AbsentReasonController@update')->name('absentreason.update');
    Route::post('admin/absentreason/delete','Admin\AbsentReasonController@destroy')->name('absentreason.delete');
    Route::post('admin/absentreason/updateStatus','Admin\AbsentReasonController@updateStatus')->name('absentreason.updatestatus');

    //Department
    Route::get('admin/department/create','Admin\DepartmentController@create')->name('department.create');
    Route::post('admin/department/store','Admin\DepartmentController@store')->name('department.store');
    Route::get('admin/department/view','Admin\DepartmentController@index')->name('department.view');
    Route::post('admin/department/view','Admin\DepartmentController@index')->name('department.view');
    Route::get('admin/department/edit/{id}','Admin\DepartmentController@edit')->name('department.edit');
    Route::post('admin/department/update/{id}','Admin\DepartmentController@update')->name('department.update');
    Route::post('admin/department/delete','Admin\DepartmentController@destroy')->name('department.delete');
    Route::post('admin/department/updateStatus','Admin\DepartmentController@updateStatus')->name('department.updatestatus');

    //Report
    Route::get('admin/timetablereport/view','Admin\ReportController@index')->name('report.view');
    Route::post('admin/timetablereport/view','Admin\ReportController@index')->name('report.view');
    Route::get('admin/ksreport/viewKS','Admin\ReportController@viewKS')->name('report.viewKS');
    Route::post('admin/report/listtimetable','Admin\ReportController@listtimetable')->name('report.listtimetable');
    Route::post('admin/report/listtimetableks','Admin\ReportController@listtimetableks')->name('report.listtimetableks');
    Route::post('admin/report/viewResult','Admin\ReportController@viewResult')->name('report.viewresult');
    Route::any('admin/report/viewResultPDF', 'Admin\ReportController@viewResultPDF')->name('report.viewresultPDF');
    Route::any('admin/report/viewResultExcel', 'Admin\ReportController@viewResultExcel')->name('report.viewresultExcel');
    Route::any('admin/report/viewListPDF', 'Admin\ReportController@viewListPDF')->name('report.viewlistPDF');
    Route::any('admin/report/viewListExcel', 'Admin\ReportController@viewListExcel')->name('report.viewlistExcel');
    Route::any('admin/report/exportKSPDF', 'Admin\ReportController@exportKSPDF')->name('report.exportKSPDF');
    Route::any('admin/report/exportKSExcel', 'Admin\ReportController@exportKSExcel')->name('report.exportKSExcel');
    Route::get('admin/roomutilisation/view','Admin\ReportController@viewRoomUtilisation')->name('report.viewRoomUtilisation');
    Route::post('admin/report/listRoomUtilisation','Admin\ReportController@listRoomUtilisation')->name('report.listRoomUtilisation');
    Route::any('admin/report/exportRoomUtilisationExcel','Admin\ReportController@exportRoomUtilisationExcel')->name('report.exportRoomUtilisationExcel');
    Route::any('admin/report/exportRoomUtilisationPDF','Admin\ReportController@exportRoomUtilisationPDF')->name('report.exportRoomUtilisationPDF');
    Route::get('admin/conflictreport/view','Admin\ReportController@viewConflictReport')->name('report.viewConflictReport');
    Route::post('admin/report/listConflictReport','Admin\ReportController@listConflictReport')->name('report.listConflictReport');
    Route::get('admin/lecturerworkload/view','Admin\ReportController@viewLecturerWorkload')->name('report.viewLecturerWorkload');
    Route::post('admin/report/listLecturerWorkload','Admin\ReportController@listLecturerWorkload')->name('report.listLecturerWorkload');
    Route::any('admin/report/exportLecturerWorkloadExcel','Admin\ReportController@exportLecturerWorkloadExcel')->name('report.exportLecturerWorkloadExcel');
    Route::any('admin/report/exportLecturerWorkloadPDF','Admin\ReportController@exportLecturerWorkloadPDF')->name('report.exportLecturerWorkloadPDF');

    //Combine Room
    Route::get('admin/combineroom/view','Admin\CombineRoomController@index')->name('combineroom.view');
    Route::post('admin/combineroom/view','Admin\CombineRoomController@index')->name('combineroom.view');
    Route::get('admin/combineroom/create','Admin\CombineRoomController@create')->name('combineroom.create');
    Route::post('admin/combineroom/store','Admin\CombineRoomController@store')->name('combineroom.store');
    Route::get('admin/combineroom/edit/{id}','Admin\CombineRoomController@edit')->name('combineroom.edit');
    Route::post('admin/combineroom/delete','Admin\CombineRoomController@destroy')->name('combineroom.delete');
    Route::post('admin/combineroom/update/{id}','Admin\CombineRoomController@update')->name('combineroom.update');
    Route::post('admin/combineroom/listCombineRoom','Admin\CombineRoomController@listCombineRoom')->name('combineroom.listCombineRoom');

    //Audit Trail
    Route::get('admin/audittrail/view','Admin\AuditTrailController@index')->name('audittrail.view');
    Route::post('admin/audittrail/list','Admin\AuditTrailController@listAuditTrail')->name('audittrail.list');

    //Server-side DataTables
    Route::post('admin/datatable/{module}','Admin\DatatableController@data')->name('datatable.data');

    //Configuration (admin only)
    Route::get('admin/configuration/view','Admin\ConfigurationController@index')->name('configuration.view');
    Route::post('admin/configuration/update','Admin\ConfigurationController@update')->name('configuration.update');
});

Route::get('logout', '\App\Http\Controllers\Auth\LoginController@logout')->name('logout');
Route::get('home', [HomeController::class, 'index'])->middleware(['auth', 'module.permission'])->name('home');

//Student View
Route::get('icressjadual','StudentViewController@view')->name('studentview.viewStudentTimetable');
Route::get('icressenter','StudentViewController@index')->name('studentview.viewEnterStudent');
Route::post('icressjadual','StudentViewController@view')->name('studentview.viewStudentTimetable');
Route::get('icressinfo','StudentViewController@info')->name('studentview.viewTimetableInfo');
Route::post('icressjadual','StudentViewController@listTimetable')->name('studentview.listtimetable');
Route::post('icresspdf','StudentViewController@viewlistPDF')->name('studentview.viewlistPDF');
Route::post('icressexcel','StudentViewController@viewlistExcel')->name('studentview.viewlistExcel');
