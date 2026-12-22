<?php

// Home
Breadcrumbs::for('home', function ($trail) {
    $trail->push('Home', route('home'));
});

// Home
Breadcrumbs::for('/', function ($trail) {
    $trail->push('Home', route('/'));
});

// Home > Configuration
Breadcrumbs::for('configuration.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Configuration', route('configuration.view'));
});

//--------------------------------------------------------
// Users
// Home > Users
Breadcrumbs::for('viewuser', function ($trail) {
    $trail->parent('home');
    $trail->push('Users', route('viewuser'));
});
// Home > User > Create
Breadcrumbs::for('createuser', function ($trail) {
    $trail->parent('viewuser');
    $trail->push('New User', route('createuser'));
});
// Home > User > Edit
Breadcrumbs::for('edituser', function ($trail, $id) {
    $trail->parent('viewuser');
    $trail->push('Edit User', route('edituser', $id));
});
Breadcrumbs::for('edituserprofile', function ($trail, $id) {
    $trail->parent('viewuser');
    $trail->push('Edit User Profile', route('edituserprofile', $id));
});
//--------------------------------------------------------
// Study Mode
// Home > Study Mode
Breadcrumbs::for('studymode.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Study Mode', route('studymode.view'));
});
// Home > Study Mode > Create
Breadcrumbs::for('studymode.create', function ($trail) {
    $trail->parent('studymode.view');
    $trail->push('New Study Mode', route('studymode.create'));
});
// Home > Study Mode > Edit
Breadcrumbs::for('studymode.edit', function ($trail, $id) {
    $trail->parent('studymode.view');
    $trail->push('Edit Study Mode', route('studymode.edit', $id));
});

//--------------------------------------------------------
// Role
// Home > Role
Breadcrumbs::for('role.list', function ($trail) {
    $trail->parent('home');
    $trail->push('System Roles', route('role.list'));
});
// Home > Role > Create
Breadcrumbs::for('role.create', function ($trail) {
    $trail->parent('role.list');
    $trail->push('New System Role', route('role.create'));
});
// Home > Role > Edit
Breadcrumbs::for('role.edit', function ($trail, $id) {
    $trail->parent('role.list');
    $trail->push('Edit System Role', route('role.edit', $id));
});
//Home > Role > Access Right
Breadcrumbs::for('role.viewaccessright', function ($trail, $id) {
    $trail->parent('role.list');
    $trail->push('Access Right', route('role.viewaccessright', $id));
});
//Home > Role > Compare
Breadcrumbs::for('role.compare', function ($trail) {
    $trail->parent('role.list');
    $trail->push('Compare Roles', route('role.compare'));
});
//--------------------------------------------------------
// Domain
// Home > Domain
Breadcrumbs::for('viewdomain', function ($trail) {
    $trail->parent('home');
    $trail->push('Domain', route('viewdomain'));
});
// Home > Domain > Create
Breadcrumbs::for('createdomain', function ($trail) {
    $trail->parent('viewdomain');
    $trail->push('New Domain', route('createdomain'));
});
// Home > Domain > Edit
Breadcrumbs::for('editdomain', function ($trail, $id) {
    $trail->parent('viewdomain');
    $trail->push('Edit Domain', route('editdomain', $id));
});
//--------------------------------------------------------
// Holiday
// Home > Holiday
Breadcrumbs::for('viewholiday', function ($trail) {
    $trail->parent('home');
    $trail->push('Holiday', route('viewholiday'));
});
// Home > Holiday > Create
Breadcrumbs::for('createholiday', function ($trail) {
    $trail->parent('viewholiday');
    $trail->push('New Holiday', route('createholiday'));
});
// Home > Holiday > Edit
Breadcrumbs::for('editholiday', function ($trail, $id) {
    $trail->parent('viewholiday');
    $trail->push('Edit Holiday', route('editholiday', $id));
});
//--------------------------------------------------------

// Event Owner
// Home > Event Owner
Breadcrumbs::for('vieweventowner', function ($trail) {
    $trail->parent('home');
    $trail->push('Activity Action By', route('vieweventowner'));
});
// Home > Event Owner > Create
Breadcrumbs::for('createeventowner', function ($trail) {
    $trail->parent('vieweventowner');
    $trail->push('New Activity Action By', route('createeventowner'));
});
// Home > Event Owner> Edit
Breadcrumbs::for('editeventowner', function ($trail, $id) {
    $trail->parent('vieweventowner');
    $trail->push('Edit Activity Action By', route('editeventowner', $id));
});
//--------------------------------------------------------

// Activity Type
// Home > Activity Type
Breadcrumbs::for('viewacttype', function ($trail) {
    $trail->parent('home');
    $trail->push('Academic Activity Type', route('viewacttype'));
});
// Home > Activity Type > Create
Breadcrumbs::for('createacttype', function ($trail) {
    $trail->parent('viewacttype');
    $trail->push('New Academic Activity Type', route('createacttype'));
});

// Home > Activity Type > Edit
Breadcrumbs::for('editacttype', function ($trail, $id) {
    $trail->parent('viewacttype');
    $trail->push('Edit Academic Activity Type', route('editacttype', $id));
});
//--------------------------------------------------------

// Educator
// Home > Educator
Breadcrumbs::for('educator.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Educator', route('educator.view'));
});
// Home > Educator > Create
Breadcrumbs::for('educator.create', function ($trail) {
    $trail->parent('educator.view');
    $trail->push('New Educator', route('educator.create'));
});

// Home > Educator > Edit
Breadcrumbs::for('educator.edit', function ($trail, $id) {
    $trail->parent('educator.view');
    $trail->push('Edit Educator', route('educator.edit', $id));
});
//--------------------------------------------------------

// Subject (Course)
// Home > Subject
Breadcrumbs::for('subject.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Course', route('subject.view'));
});
// Home > Subject > Create
Breadcrumbs::for('subject.create', function ($trail) {
    $trail->parent('subject.view');
    $trail->push('New Course', route('subject.create'));
});

// Home > Subject > Edit
Breadcrumbs::for('subject.edit', function ($trail, $id) {
    $trail->parent('subject.view');
    $trail->push('Edit Course', route('subject.edit', $id));
});

// Home > Subject
Breadcrumbs::for('subjectconstraint', function ($trail) {
    $trail->parent('home');
    $trail->push('Subject Constraint', route('subject.viewconstraint'));
});
//--------------------------------------------------------

// Program
// Home > Program
Breadcrumbs::for('program.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Program', route('program.view'));
});
// Home > Program > Create
Breadcrumbs::for('program.create', function ($trail) {
    $trail->parent('program.view');
    $trail->push('New Program', route('program.create'));
});

// Home > Program > Edit
Breadcrumbs::for('program.edit', function ($trail, $id) {
    $trail->parent('program.view');
    $trail->push('Edit Program', route('program.edit', $id));
});
//--------------------------------------------------------

// Lecturer Track
// Home > Lecturer Track
Breadcrumbs::for('lecturertrack.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Lecturer Track', route('lecturertrack.view'));
});
// Home > Lecturer Track > Create
Breadcrumbs::for('lecturertrack.create', function ($trail) {
    $trail->parent('lecturertrack.view');
    $trail->push('New Lecturer Track', route('lecturertrack.create'));
});

// Home > Lecturer Track > Edit
Breadcrumbs::for('lecturertrack.edit', function ($trail, $id) {
    $trail->parent('lecturertrack.view');
    $trail->push('Edit Lecturer Track', route('lecturertrack.edit', $id));
});
//--------------------------------------------------------

// Group
// Home > Group
Breadcrumbs::for('group.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Student Groups', route('group.view'));
});
// Home > Group > Create
Breadcrumbs::for('group.create', function ($trail) {
    $trail->parent('group.view');
    $trail->push('New Student Group', route('group.create'));
});

// Home > Group > Edit
Breadcrumbs::for('group.edit', function ($trail, $id) {
    $trail->parent('group.view');
    $trail->push('Edit Student Group', route('group.edit', $id));
});
//--------------------------------------------------------

// Calendar Holiday
// Home > Calendar Holiday
Breadcrumbs::for('calendarholiday.list', function ($trail) {
    $trail->parent('home');
    $trail->push('Calendar Holiday', route('calendarholiday.list'));
});
// Home > Calendar Holiday > Create
Breadcrumbs::for('calendarholiday.create', function ($trail, $id) {
    $trail->parent('calendarholiday.list');
    $trail->push('New Calendar Holiday', route('calendarholiday.create', $id));
});

// Home > Calendar Holiday > Edit
Breadcrumbs::for('calendarholiday.edit', function ($trail, $id) {
    $trail->parent('calendarholiday.list');
    $trail->push('Edit Calendar Holiday', route('calendarholiday.edit', $id));
});

// Home > Calendar Holiday > Duplicate
Breadcrumbs::for('calendarholiday.duplicate', function ($trail) {
    $trail->parent('calendarholiday.list');
    $trail->push('Duplicate Calendar Holiday', route('calendarholiday.duplicate'));
});

// Home > Calendar Holiday > Year > Detail
Breadcrumbs::for('calendarholiday.detail', function ($trail, $id) {
    $trail->parent('calendarholiday.list');
    $trail->push('Detail Year Calendar Holiday', route('calendarholiday.detail', $id));
});

//--------------------------------------------------------

// Faculty
// Home > Faculty
Breadcrumbs::for('faculty.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Faculty', route('faculty.view'));
});
// Home > Faculty > Create
Breadcrumbs::for('faculty.create', function ($trail) {
    $trail->parent('faculty.view');
    $trail->push('New Faculty', route('faculty.create'));
});

// Home > Faculty > Edit
Breadcrumbs::for('faculty.edit', function ($trail, $id) {
    $trail->parent('faculty.view');
    $trail->push('Edit Faculty', route('faculty.edit', $id));
});
//--------------------------------------------------------

//Constraint
// Home > Constraint
Breadcrumbs::for('constraint.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Constraint', route('constraint.view'));
});

// Home > Constraint > Edit
Breadcrumbs::for('constraint.edit', function ($trail, $id) {
    $trail->parent('constraint.view');
    $trail->push('Edit Constraint', route('constraint.edit', $id));
});

// Home > Constraint
Breadcrumbs::for('constraint.create', function ($trail) {
    $trail->parent('constraint.view');
    $trail->push('New Constraint', route('constraint.create'));
});
//--------------------------------------------------------

//Constraint Type
// Home > Constraint Type
Breadcrumbs::for('constrainttype.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Constraint Type', route('constrainttype.view'));
});

// Home > Constraint > Edit Type
Breadcrumbs::for('constrainttype.edit', function ($trail, $id) {
    $trail->parent('constrainttype.view');
    $trail->push('Edit Constraint Type', route('constrainttype.edit', $id));
});

// Home > Constraint Type
Breadcrumbs::for('constrainttype.create', function ($trail) {
    $trail->parent('constrainttype.view');
    $trail->push('New Constraint Type', route('constrainttype.create'));
});
//--------------------------------------------------------

// Status
// Home > Status
Breadcrumbs::for('status.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Status', route('status.view'));
});
// Home > Status > Create
Breadcrumbs::for('status.create', function ($trail) {
    $trail->parent('status.view');
    $trail->push('New  Status', route('status.create'));
});

// Home > Status > Edit
Breadcrumbs::for('status.edit', function ($trail, $id) {
    $trail->parent('status.view');
    $trail->push('Edit Status', route('status.edit', $id));
});

//--------------------------------------------------------

// Approval Role
// Home > Approval Role
Breadcrumbs::for('approvalrole.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Approval Role', route('approvalrole.view'));
});
// Home > Approval Role > Create
Breadcrumbs::for('approvalrole.create', function ($trail) {
    $trail->parent('approvalrole.view');
    $trail->push('New Role', route('approvalrole.create'));
});

// Home > Approval Role > Edit
Breadcrumbs::for('approvalrole.edit', function ($trail, $id) {
    $trail->parent('approvalrole.view');
    $trail->push('Edit Role', route('approvalrole.edit', $id));
});
//--------------------------------------------------------

///Time Slot
// Home > Time Slot
Breadcrumbs::for('timeslot.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Time Slot', route('timeslot.view'));
});

// Home > Time Slot > Edit Time Slot
Breadcrumbs::for('timeslot.edit', function ($trail, $id) {
    $trail->parent('timeslot.view');
    $trail->push('Edit Time Slot', route('timeslot.edit', $id));
});

// Home > Time Slot > View Time Slot
Breadcrumbs::for('timeslot.viewdetail', function ($trail, $id) {
    $trail->parent('timeslot.view');
    $trail->push('View Time Slot', route('timeslot.viewdetail', $id));
});

// Home > Time Slot
Breadcrumbs::for('timeslot.create', function ($trail) {
    $trail->parent('timeslot.view');
    $trail->push('New Time Slot', route('timeslot.create'));
});

// Home > Academic Calendar
Breadcrumbs::for('academiccalendar.list', function ($trail) {
    $trail->parent('home');
    $trail->push('Academic Calendar', route('academiccalendar.list'));
});

// Home > New Academic Calendar
Breadcrumbs::for('academiccalendar.create', function ($trail) {
    $trail->parent('academiccalendar.list');
    $trail->push('New Academic Calendar', route('academiccalendar.create'));
});

// Home > Edit Academic Calendar
Breadcrumbs::for('academiccalendar.edit', function ($trail, $id) {
    $trail->parent('academiccalendar.list');
    $trail->push('Edit Academic Calendar', route('academiccalendar.edit', $id));
});

//------------------------------------------------------------
// Home > Academic Session Group
Breadcrumbs::for('academicsessiongroup.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Academic Session Group', route('academicsessiongroup.view'));
});

// Home > New Academic Session Group
Breadcrumbs::for('academicsessiongroup.create', function ($trail) {
    $trail->parent('academicsessiongroup.view');
    $trail->push('New Academic Session Group', route('academicsessiongroup.create'));
});

// Home > Edit Academic Session Group
Breadcrumbs::for('academicsessiongroup.edit', function ($trail, $id) {
    $trail->parent('academicsessiongroup.view');
    $trail->push('Edit Academic Session Group', route('academicsessiongroup.edit', $id));
});
//------------------------------------------------------------

// Home > Academic Session
Breadcrumbs::for('academicsession.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Academic Session', route('academicsession.view'));
});

// Home > New Academic Session
Breadcrumbs::for('academicsession.create', function ($trail) {
    $trail->parent('academicsession.view');
    $trail->push('New Academic Session', route('academicsession.create'));
});

// Home > Edit Academic Session
Breadcrumbs::for('academicsession.edit', function ($trail, $id) {
    $trail->parent('academicsession.view');
    $trail->push('Edit Academic Session', route('academicsession.edit', $id));
});

// Home > View Academic Session
Breadcrumbs::for('academicsession.viewdetail', function ($trail, $id) {
    $trail->parent('academicsession.view');
    $trail->push('View Academic Session', route('academicsession.viewdetail', $id));
});

// Home > Academic Calendar > Activity
Breadcrumbs::for('activitycalendar.list', function ($trail, $id) {
    $trail->parent('academiccalendar.list');
    $trail->push('Academic Calendar Activity', route('activitycalendar.list', $id));
});

// Home > Academic Calendar > Activity > New Activity
Breadcrumbs::for('activitycalendar.create', function ($trail, $id) {
    $trail->parent('activitycalendar.list', $id);
    $trail->push('New Academic Calendar Activity', route('activitycalendar.create', $id));
});

// Home > Academic Calendar > Activity > Edit Activity
Breadcrumbs::for('activitycalendar.edit', function ($trail, $id) {
    $trail->parent('activitycalendar.list', $id);
    $trail->push('Edit Academic Calendar Activity', route('activitycalendar.edit', $id));
});

// Home > Campus
Breadcrumbs::for('campus.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Campus', route('campus.view'));
});

// Home > New Campus
Breadcrumbs::for('campus.create', function ($trail) {
    $trail->parent('campus.view');
    $trail->push('New Campus', route('campus.create'));
});

// Home > Edit Campus
Breadcrumbs::for('campus.edit', function ($trail, $id) {
    $trail->parent('campus.view');
    $trail->push('Edit Campus', route('campus.edit', $id));
});

// Home > Zone
Breadcrumbs::for('zone.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Zone', route('zone.view'));
});

// Home > New Zone
Breadcrumbs::for('zone.create', function ($trail) {
    $trail->parent('zone.view');
    $trail->push('New Zone', route('zone.create'));
});

// Home > Edit Zone
Breadcrumbs::for('zone.edit', function ($trail, $id) {
    $trail->parent('zone.view');
    $trail->push('Edit Zone', route('zone.edit', $id));
});

// Home > Building
Breadcrumbs::for('building.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Building', route('building.view'));
});

// Home > New Building
Breadcrumbs::for('building.create', function ($trail) {
    $trail->parent('building.view');
    $trail->push('New Building', route('building.create'));
});

// Home > Edit Building
Breadcrumbs::for('building.edit', function ($trail, $id) {
    $trail->parent('building.view');
    $trail->push('Edit Building', route('building.edit', $id));
});

// Home > Level
Breadcrumbs::for('level.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Level', route('level.view'));
});

// Home > New Level
Breadcrumbs::for('level.create', function ($trail) {
    $trail->parent('level.view');
    $trail->push('New Level', route('level.create'));
});

// Home > Edit Level
Breadcrumbs::for('level.edit', function ($trail, $id) {
    $trail->parent('level.view');
    $trail->push('Edit Level', route('level.edit', $id));
});

// Home > Room Type
Breadcrumbs::for('roomtype.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Room Type', route('roomtype.view'));
});

// Home > New Room Type
Breadcrumbs::for('roomtype.create', function ($trail) {
    $trail->parent('roomtype.view');
    $trail->push('New Room Type', route('roomtype.create'));
});

// Home > Edit Room Type
Breadcrumbs::for('roomtype.edit', function ($trail, $id) {
    $trail->parent('roomtype.view');
    $trail->push('Edit Room Type', route('roomtype.edit', $id));
});

// Home > Room
Breadcrumbs::for('room.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Room', route('room.view'));
});

// Home > New Room
Breadcrumbs::for('room.create', function ($trail) {
    $trail->parent('room.view');
    $trail->push('New Room', route('room.create'));
});

// Home > Edit Room
Breadcrumbs::for('room.edit', function ($trail, $id) {
    $trail->parent('room.view');
    $trail->push('Edit Room', route('room.edit', $id));
});

// Home > Room Calendar
Breadcrumbs::for('room.calendar', function ($trail, $id) {
    $trail->parent('room.view');
    $trail->push('Room Calendar', route('room.calendar', $id));
});

// Home > Combine Room
Breadcrumbs::for('combineroom.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Combine Room', route('combineroom.view'));
});

// Home > New Combine Room
Breadcrumbs::for('combineroom.create', function ($trail) {
    $trail->parent('combineroom.view');
    $trail->push('New Combine Room', route('combineroom.create'));
});

// Home > Combine Room > Edit Combine Room
Breadcrumbs::for('combineroom.edit', function ($trail, $id) {
    $trail->parent('combineroom.view');
    $trail->push('Edit Combine Room', route('combineroom.edit', $id));
});

// Home > Zone
Breadcrumbs::for('buildingzone.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Zone', route('buildingzone.view'));
});

// Home > New Zone
Breadcrumbs::for('buildingzone.create', function ($trail) {
    $trail->parent('buildingzone.view');
    $trail->push('New Zone', route('buildingzone.create'));
});

// Home > Edit Zone
Breadcrumbs::for('buildingzone.edit', function ($trail, $id) {
    $trail->parent('buildingzone.view');
    $trail->push('Edit Zone', route('buildingzone.edit', $id));
});

// Home > Class Activity
Breadcrumbs::for('classactivity.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Class Activity', route('classactivity.view'));
});

// Home > New Class Activity
Breadcrumbs::for('classactivity.create', function ($trail) {
    $trail->parent('classactivity.view');
    $trail->push('New Class Activity', route('classactivity.create'));
});

// Home > Edit Class Activity
Breadcrumbs::for('classactivity.edit', function ($trail, $id) {
    $trail->parent('classactivity.view');
    $trail->push('Edit Class Activity', route('classactivity.edit', $id));
});

// Home > Teaching & Learning Activity
Breadcrumbs::for('teachinglearning.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Teaching & Learning Activity', route('teachinglearning.view'));
});

// Home > New Teaching & Learning Activity
Breadcrumbs::for('teachinglearning.create', function ($trail) {
    $trail->parent('teachinglearning.view');
    $trail->push('New Teaching & Learning Activity', route('teachinglearning.create'));
});

// Home > Edit Teaching & Learning Activity
Breadcrumbs::for('teachinglearning.edit', function ($trail, $id) {
    $trail->parent('teachinglearning.view');
    $trail->push('Edit Teaching & Learning Activity', route('teachinglearning.edit', $id));
});

// Home > Course
Breadcrumbs::for('course.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Course', route('course.view'));
});

// Home > New Course
Breadcrumbs::for('course.create', function ($trail) {
    $trail->parent('course.view');
    $trail->push('New Course', route('course.create'));
});

// Home > Edit Course
Breadcrumbs::for('course.edit', function ($trail, $id) {
    $trail->parent('course.view');
    $trail->push('Edit Course', route('course.edit', $id));
});

// Home > Lecturer Config
Breadcrumbs::for('lecturerconfig.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Lecturer Configuration', route('lecturerconfig.view'));
});

// Home > New Lecturer Config
Breadcrumbs::for('lecturerconfig.create', function ($trail) {
    $trail->parent('lecturerconfig.view');
    $trail->push('New Lecturer Configuration', route('lecturerconfig.create'));
});

// Home > Edit Lecturer Config
Breadcrumbs::for('lecturerconfig.edit', function ($trail, $id) {
    $trail->parent('lecturerconfig.view');
    $trail->push('Edit Lecturer Configuration', route('lecturerconfig.edit', $id));
});

// Home > Curriculum
Breadcrumbs::for('curriculum.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Curriculum Settings', route('curriculum.view'));
});

// Home > Study Plan
Breadcrumbs::for('studyplan.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Study Plan', route('studyplan.view'));
});

// Home > New Study Plan
Breadcrumbs::for('studyplan.create', function ($trail) {
    $trail->parent('studyplan.view');
    $trail->push('New Study Plan', route('studyplan.create'));
});

// Home > Edit Study Plan
Breadcrumbs::for('studyplan.edit', function ($trail, $id) {
    $trail->parent('studyplan.view');
    $trail->push('Edit Study Plan', route('studyplan.edit', $id));
});

// Home > Delete Study Plan Subject
Breadcrumbs::for('studyplan.deleteSubject', function ($trail, $id) {
    $trail->parent('studyplan.view');
    $trail->push('Delete Study Plan Subject', route('studyplan.deleteSubject', $id));
});

// Home > Timetable
Breadcrumbs::for('timetable.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Timetable', route('timetable.view'));
});

// Home > New Timetable
Breadcrumbs::for('timetable.create', function ($trail) {
    $trail->parent('timetable.view');
    $trail->push('New Timetable', route('timetable.create'));
});

// Home > Edit Timetable
Breadcrumbs::for('timetable.edit', function ($trail, $id) {
    $trail->parent('timetable.view');
    $trail->push('Edit Timetable', route('timetable.edit', $id));
});

// Home > View Schedular
Breadcrumbs::for('timetable.viewschedular', function ($trail, $id) {
    $trail->parent('timetable.view');
    $trail->push('View Schedular', route('timetable.viewschedular', $id));
});

// Home > View Calendar
Breadcrumbs::for('timetable.viewfullcalendar', function ($trail, $id) {
    $trail->parent('timetable.view');
    $trail->push('View Schedular', route('timetable.viewfullcalendar', $id));
});

Breadcrumbs::for('timetable.publishTimetable', function ($trail, $id) {
    $trail->parent('timetable.view');
    $trail->push('View Timetable', route('timetable.publishTimetable', $id));
});

Breadcrumbs::for('timetable.unpublishTimetable', function ($trail, $id) {
    $trail->parent('timetable.view');
    $trail->push('View Timetable', route('timetable.unpublishTimetable', $id));
});
// Suitability
// Home > Suitability
Breadcrumbs::for('suitability.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Suitability', route('suitability.view'));
});
// Home > Suitability > Create
Breadcrumbs::for('suitability.create', function ($trail) {
    $trail->parent('suitability.view');
    $trail->push('New Suitability', route('suitability.create'));
});

// Home > Suitability > Edit
Breadcrumbs::for('suitability.edit', function ($trail, $id) {
    $trail->parent('suitability.view');
    $trail->push('Edit Suitability', route('suitability.edit', $id));
});

// Batch
// Home > Batch
Breadcrumbs::for('batch.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Batch', route('batch.view'));
});
// Home > Suitability > Create
Breadcrumbs::for('batch.create', function ($trail) {
    $trail->parent('batch.view');
    $trail->push('New Batch', route('batch.create'));
});

// Home > Suitability > Edit
Breadcrumbs::for('batch.edit', function ($trail, $id) {
    $trail->parent('batch.view');
    $trail->push('Edit Batch', route('batch.edit', $id));
});

// Examination
// Home > Examination
Breadcrumbs::for('examinationschedule.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Examination', route('examinationschedule.view'));
});

// Home > Examination > Create
Breadcrumbs::for('examinationschedule.create', function ($trail) {
    $trail->parent('examinationschedule.view');
    $trail->push('New Examination Timetable', route('examinationschedule.create'));
});

// Home > Examination > Edit
Breadcrumbs::for('examinationschedule.edit', function ($trail, $id) {
    $trail->parent('examinationschedule.view');
    $trail->push('Edit Examination Timetable', route('examinationschedule.edit', $id));
});

// Examination
// Home > Examination
Breadcrumbs::for('examslot.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Examination Time Slot', route('examslot.view'));
});

// Home > Examination > Create
Breadcrumbs::for('examslot.create', function ($trail) {
    $trail->parent('examslot.view');
    $trail->push('New Examination Time Slot', route('examslot.create'));
});

// Home > Examination > Edit
Breadcrumbs::for('examslot.edit', function ($trail, $id) {
    $trail->parent('examslot.view');
    $trail->push('Edit Examination Time Slot', route('examslot.edit', $id));
});

// StudentSubject
// Home > StudentSubject
Breadcrumbs::for('studentsubject.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Student Subject', route('studentsubject.view'));
});
// Home > Event Owner > Create
Breadcrumbs::for('studentsubject.create', function ($trail) {
    $trail->parent('studentsubject.view');
    $trail->push('New Student Subject', route('studentsubject.create'));
});
// Home > Event Owner> Edit
Breadcrumbs::for('studentsubject.edit', function ($trail, $id) {
    $trail->parent('studentsubject.view');
    $trail->push('Edit Student Subject', route('studentsubject.edit', $id));
});
//--------------------------------------------------------

// Home > View Calendar
Breadcrumbs::for('examinationschedule.viewfullcalendar', function ($trail, $id) {
    $trail->parent('examinationschedule.view');
    $trail->push('View Schedular', route('examinationschedule.viewfullcalendar', $id));
});
//--------------------------------------------------------

// Absent Reason
// Home > Absent Reason
Breadcrumbs::for('absentreason.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Absent Reason', route('absentreason.view'));
});
// Home > Event Owner > Create
Breadcrumbs::for('absentreason.create', function ($trail) {
    $trail->parent('absentreason.view');
    $trail->push('New Absent Reason', route('absentreason.create'));
});
// Home > Event Owner> Edit
Breadcrumbs::for('absentreason.edit', function ($trail, $id) {
    $trail->parent('absentreason.view');
    $trail->push('Edit Absent Reason', route('absentreason.edit', $id));
});
//--------------------------------------------------------

// Absent Reason
// Home > Absent Reason
Breadcrumbs::for('class.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Class', route('class.view'));
});
// Home > Event Owner > Create
Breadcrumbs::for('class.create', function ($trail) {
    $trail->parent('class.view');
    $trail->push('New Class', route('class.create'));
});
// Home > Event Owner> Edit
Breadcrumbs::for('class.edit', function ($trail, $id) {
    $trail->parent('class.view');
    $trail->push('Edit Class', route('class.edit', $id));
});
//--------------------------------------------------------

// Home > Department
Breadcrumbs::for('department.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Department', route('department.view'));
});

// Home > New Department
Breadcrumbs::for('department.create', function ($trail) {
    $trail->parent('department.view');
    $trail->push('New Department', route('department.create'));
});

// Home > Edit Department
Breadcrumbs::for('department.edit', function ($trail, $id) {
    $trail->parent('department.view');
    $trail->push('Edit Department', route('department.edit', $id));
});

// Home > Report Timetable
Breadcrumbs::for('report.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Class Timetable Report', route('report.view'));
});

// Home > Report KS
Breadcrumbs::for('report.viewKS', function ($trail) {
    $trail->parent('home');
    $trail->push('KS Hour Report', route('report.viewKS'));
});

// Home > Room Utilisation Report
Breadcrumbs::for('report.viewRoomUtilisation', function ($trail) {
    $trail->parent('home');
    $trail->push('Room Utilisation Report', route('report.viewRoomUtilisation'));
});

// Home > Conflict Report
Breadcrumbs::for('report.viewConflictReport', function ($trail) {
    $trail->parent('home');
    $trail->push('Conflict Report', route('report.viewConflictReport'));
});

// Home > Lecturer Workload Report
Breadcrumbs::for('report.viewLecturerWorkload', function ($trail) {
    $trail->parent('home');
    $trail->push('Lecturer Workload Report', route('report.viewLecturerWorkload'));
});

// Home > Timetable Result
Breadcrumbs::for('timetable.viewResult', function ($trail,$id) {
    $trail->parent('timetable.view');
    $trail->push('View result', route('timetable.viewResult',$id));
});

// Audit Trail
// Home > Audit Trail
Breadcrumbs::for('audittrail.view', function ($trail) {
    $trail->parent('home');
    $trail->push('Audit Log', route('audittrail.view'));
});

// ICRESS
// Home > ICRESS Timetable
Breadcrumbs::for('studentview.viewStudentTimetable', function ($trail) {
    $trail->parent('home');
    $trail->push('Student View Timetable', route('studentview.viewStudentTimetable'));
});
