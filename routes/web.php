<?php

declare(strict_types=1);

$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->post('/logout', 'AuthController@logout');
$router->post('/language', 'LanguageController@change');

$router->get('/', 'HomeController@index');

/*
 * User Management, all the six controllers require the ADMIN role.
 */
$router->get('/users', 'UserController@index');
$router->get('/users/create', 'UserController@create');
$router->post('/users', 'UserController@store');

$router->get('/users/:id/edit', 'UserController@edit');
$router->post('/users/:id/update', 'UserController@update');
$router->post('/users/:id/deactivate', 'UserController@deactivate');

// =====================================================
// ORDERS
// =====================================================

$router->get('/orders', 'OrderController@index');

$router->get('/orders/create', 'OrderController@create');
$router->post('/orders', 'OrderController@store');

$router->get('/orders/:id', 'OrderController@show');
$router->get('/orders/:id/edit', 'OrderController@edit');
$router->post('/orders/:id/update', 'OrderController@update');

$router->get(
    '/orders/customer/:id/contacts',
    'OrderController@contacts'
);

// =====================================================
// QUOTATIONS
// =====================================================

$router->get('/quotations', 'QuotationController@index');

$router->get('/quotations/create', 'QuotationController@create');
$router->post('/quotations', 'QuotationController@store');

$router->get('/quotations/:id', 'QuotationController@show');
$router->get('/quotations/:id/edit', 'QuotationController@edit');
$router->post('/quotations/:id/update', 'QuotationController@update');
$router->post('/quotations/:id/acceptance', 'QuotationController@recordAcceptance');

// Customer-dependent dropdowns
$router->get('/quotations/customer/:id/contacts', 'QuotationController@contacts');
$router->get('/quotations/customer/:id/orders', 'QuotationController@orders');
// Course content autofill
$router->get('/quotations/course/:id/details', 'QuotationController@courseDetails');

// Training Events
$router->get('/training-events', 'TrainingEventController@index');
$router->get('/training-events/create', 'TrainingEventController@create');
$router->post('/training-events', 'TrainingEventController@store');
$router->get('/training-events/:id', 'TrainingEventController@show');
$router->get('/training-events/:id/edit', 'TrainingEventController@edit');
$router->post('/training-events/:id/update', 'TrainingEventController@update');
$router->post('/training-events/:id/instructors', 'TrainingEventController@assignInstructor');
// Assign instructor to training event
$router->post(
    '/training-events/:id/instructors',
    'TrainingEventController@assignInstructor'
);

$router->post(
    '/training-events/:id/instructors/:assignmentId/update',
    'TrainingEventController@updateInstructorAssignment'
);

$router->post(
    '/training-events/:id/instructors/:assignmentId/delete',
    'TrainingEventController@deleteInstructorAssignment'
);

$router->post(
    '/training-events/:id/instructors/check-conflicts',
    'TrainingEventController@checkInstructorConflicts'
);


// Training Groups
$router->get('/training-groups', 'TrainingGroupController@index');
$router->get('/training-groups/create', 'TrainingGroupController@create');
$router->post('/training-groups', 'TrainingGroupController@store');
$router->get('/training-groups/:id', 'TrainingGroupController@show');
$router->get('/training-groups/:id/edit', 'TrainingGroupController@edit');
$router->post('/training-groups/:id/update', 'TrainingGroupController@update');

// Group Enrollments
$router->get(
    '/training-groups/:id/enrollments',
    'EnrollmentController@index'
);

$router->post(
    '/training-groups/:id/enrollments',
    'EnrollmentController@store'
);

$router->get(
    '/participants/search',
    'EnrollmentController@searchParticipants'
);

// Participants
$router->get('/participants', 'ParticipantController@index');
$router->get('/participants/create', 'ParticipantController@create');
$router->post('/participants', 'ParticipantController@store');
$router->get('/participants/:id', 'ParticipantController@show');
$router->get('/participants/:id/edit', 'ParticipantController@edit');
$router->post('/participants/:id/update', 'ParticipantController@update');

$router->post('/participants/:id/deactivate', 'ParticipantController@deactivate');
$router->post('/participants/:id/activate', 'ParticipantController@activate');
$router->post('/participants/:id/delete', 'ParticipantController@delete');

// Check possible duplicate participants
$router->post(
    '/participants/check-duplicates',
    'EnrollmentController@checkDuplicates'
);

// Withdraw participant from a group
$router->post(
    '/training-groups/:id/enrollments/:enrollmentId/withdraw',
    'EnrollmentController@withdraw'
);

// =====================================================
// INSTRUCTOR MANAGEMENT
// =====================================================

$router->get(
    '/instructors',
    'InstructorController@index'
);
$router->get(
    '/instructors/create',
    'InstructorController@create'
);

$router->post(
    '/instructors',
    'InstructorController@store'
);

$router->get(
    '/instructors/:id/edit',
    'InstructorController@edit'
);

$router->post(
    '/instructors/:id/update',
    'InstructorController@update'
);

$router->get(
    '/instructors/:id',
    'InstructorController@show'
);

//=============================
// INSTRUCTOR QUALIFICATIONS
//=============================

$router->post(
    '/instructors/:id/qualifications',
    'InstructorController@addQualification'
);

$router->post(
    '/instructors/:id/qualifications/:qualificationId/update',
    'InstructorController@updateQualification'
);

$router->post(
    '/instructors/:id/qualifications/:qualificationId/delete',
    'InstructorController@deleteQualification'
);

// INSTRUCTOR PROFESSIONAL EXPERIENCE

$router->post(
    '/instructors/:id/experience',
    'InstructorController@addExperience'
);

$router->post(
    '/instructors/:id/experience/:experienceId/update',
    'InstructorController@updateExperience'
);

$router->post(
    '/instructors/:id/experience/:experienceId/delete',
    'InstructorController@deleteExperience'
);

// INSTRUCTOR UNAVAILABILITY

$router->post(
    '/instructors/:id/unavailability',
    'InstructorController@addUnavailability'
);

$router->post(
    '/instructors/:id/unavailability/:unavailabilityId/delete',
    'InstructorController@deleteUnavailability'
);




/*
 * RBAC verification route:
 * Only users whose roles.role_code is ADMIN can access this route.
 * Keep this route temporarily for testing the authorization guard.
 */
$router->get('/admin-access-test', 'HomeController@adminAccessTest');
