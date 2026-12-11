
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\RegistrationManagementController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\User\CoursePaymentController;
use App\Http\Controllers\Treasurer\TreasurerPaymentController;
use App\Http\Controllers\Admin\AssessmentController;
use App\Http\Controllers\TrainingCommittee\TrainingCommitteeController;
use App\Http\Controllers\Admin\AssessmentQuestionController;
use App\Http\Controllers\User\AssessmentTakingController;
use App\Http\Controllers\User\ShareSubscriptionController;
use App\Http\Controllers\Admin\AdminShareSubscriptionController;


// Landing Page
Route::get('/', function () {
    return view('landing-page');
})->name('home');

// Show login page
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

// Process login form
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');

// Registration Routes
Route::get('/register', [RegistrationController::class, 'create'])
    ->name('registration');

Route::post('/register', [RegistrationController::class, 'store'])
    ->name('registration.store');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// User and Registration Management Routes
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // User Management Page
        Route::get('/users', [UserManagementController::class, 'index'])
            ->name('users.index');

        // Edit Account
        Route::patch('/users/{user}', [UserManagementController::class, 'updateAccount'])
            ->name('users.update');

         // Registration Management Page
        Route::get('/users/registration-management', [RegistrationManagementController::class, 'index'])
            ->name('users.registration-management');

        // Registration Details Modal
        Route::get('/users/{user}/registration', [RegistrationManagementController::class, 'registrationDetails'])
            ->name('users.registration');

        Route::patch('/registrations/{registrationId}/approve',
            [RegistrationManagementController::class, 'approveRegistration']
            )->name('registrations.approve');

        Route::patch('/registrations/{registrationId}/return',
           [RegistrationManagementController::class, 'returnRegistration']
            )->name('registrations.return');

        Route::patch('/registrations/{registrationId}/reject',
            [RegistrationManagementController::class, 'rejectRegistration']
            )->name('registrations.reject');
            
        // Course Management Route
        Route::get('/courses/course-management', [CourseController::class, 'index'])
            ->name('courses.course-management');

        // Create Course
        Route::get('/courses/create-course', [CourseController::class, 'createCourse'])
            ->name('courses.create-course');

        // Add Course    
        Route::post('/courses/addCourse', [CourseController::class, 'addCourse'])
            ->name('courses.addCourse');

        // View Course
        Route::get('/courses/view-course/{id}', [CourseController::class, 'viewCourse'])
            ->name('courses.viewCourse');

        // Edit Course
        Route::get('/courses/edit-course/{id}', [CourseController::class, 'editCourse'])
            ->name('courses.editCourse');    

        Route::put('/courses/edit-course/{id}', [CourseController::class, 'updateCourse'])
            ->name('courses.updateCourse');        

        //Delete Course
        Route::delete('/courses/{course_id}/delete', [CourseController::class, 'destroy'])
            ->name('courses.deleteCourse');
        
        // Assessment Management Routes
        Route::get('/assessments/assessment', [AssessmentController::class, 'index'])
            ->name('assessments.assessment');

        // Add Assessment Form
        Route::get('/assessments/add-assessment', [AssessmentController::class, 'add'])
            ->name('assessments.add');

        // Store Assessment
        Route::post('/assessments/store', [AssessmentController::class, 'store'])
            ->name('assessments.store');

        // View Assessment
        Route::get('/assessments/view-assessment/{id}', [AssessmentController::class, 'view'])
            ->name('assessments.view');

        // Edit Assessment Form
        Route::get('/assessments/edit-assessment/{id}', [AssessmentController::class, 'edit'])
            ->name('assessments.edit');

        // Update Assessment
        Route::put('/assessments/update-assessment/{id}', [AssessmentController::class, 'update'])
            ->name('assessments.update');

        // Delete Assessment
        Route::delete('/assessments/delete-assessment/{id}', [AssessmentController::class, 'delete'])
            ->name('assessments.delete');

        // Question Management
        Route::get('/assessments/{assessment_id}/questions', [AssessmentQuestionController::class, 'index'])
            ->name('assessments.questions');

        // Add Question Form
        Route::get('/assessments/{assessment_id}/questions/add', [AssessmentQuestionController::class, 'create'])
            ->name('assessments.questions.add');

        // Store Question
        Route::post('/assessments/{assessment_id}/questions/store', [AssessmentQuestionController::class, 'store'])
            ->name('assessments.questions.store');

        // Edit Question
        Route::get('/assessments/{assessment_id}/questions/{question_id}/edit', [AssessmentQuestionController::class, 'edit'])
            ->name('assessments.questions.edit');

        // Update Question
        Route::put('/assessments/{assessment_id}/questions/{question_id}/update', [AssessmentQuestionController::class, 'update'])
            ->name('assessments.questions.update');

        // Delete Question
        Route::delete('/assessments/{assessment_id}/questions/{question_id}/delete', [AssessmentQuestionController::class, 'destroy'])
            ->name('assessments.questions.delete');

        Route::put('/assessments/{assessment_id}/question-limit', [AssessmentQuestionController::class, 'updateQuestionLimit'])
            ->name('assessments.questions.update-limit');

});

    // NORMAL USER COURSE ROUTES
    Route::middleware(['auth']) 
        ->prefix('user')
        ->name('user.')
        ->group(function () {

        // Mandatory Courses
        Route::get('/courses/mandatory-course', [CourseController::class, 'showMandatoryCourse'])
            ->name('courses.mandatory-course');

        // View Mandatory Course
        Route::get('/courses/mandatory/{course_id}', [CourseController::class, 'viewUserCourse'])
            ->name('courses.view');

        // Non-Mandatory Courses
        Route::get('/courses/non-mandatory-course', [CourseController::class, 'showNonMandatoryCourse'])
            ->name('courses.non-mandatory-course');

        Route::post('/courses/mandatory/{course_id}/payment', [CoursePaymentController::class, 'submit'])
            ->name('courses.payment.submit');

        Route::post('/courses/{course_id}/complete', [CourseController::class, 'completeCourse'])
            ->name('courses.complete');

        // Assessment Taking Module
        Route::get('/courses/{courseId}/assessments', [AssessmentTakingController::class, 'index'])
            ->name('assessments.index');

        Route::post('/assessments/{assessmentId}/start', [AssessmentTakingController::class, 'start'])
            ->name('assessments.start');

        Route::get('/assessments/attempt/{attemptId}', [AssessmentTakingController::class, 'take'])
            ->name('assessments.take');

        Route::post('/assessments/attempt/{attemptId}/submit', [AssessmentTakingController::class, 'submit'])
            ->name('assessments.submit');

        Route::get('/assessments/attempt/{attemptId}/result', [AssessmentTakingController::class, 'result'])
            ->name('assessments.result');

        Route::get('/courses/{courseId}/assessment-history', [AssessmentTakingController::class, 'history'])
            ->name('assessments.history');

        Route::get('/share-subscriptions', [ShareSubscriptionController::class, 'index'])
        ->name('user-share-subscriptions');

        Route::get('/share-subscription/create', [ShareSubscriptionController::class, 'create'])
            ->name('share-subscription.create');

        Route::post('/share-subscription', [ShareSubscriptionController::class, 'store'])
            ->name('share-subscription.store');

        // View Proof of Payment
        Route::get('/share-subscription/{id}/proof', [ShareSubscriptionController::class, 'viewProof'])
            ->name('share-subscription.proof');

        // Download Proof of Payment
        Route::get('/share-subscription/{id}/download', [ShareSubscriptionController::class, 'downloadProof'])
            ->name('share-subscription.download');

        Route::get(
            '/share-subscription/{id}',
            [ShareSubscriptionController::class, 'show']
        )->name('share-subscription.show');

        Route::get(
            '/share-subscription/{id}/edit',
            [ShareSubscriptionController::class, 'edit']
        )->name('share-subscription.edit');

        Route::put('/share-subscriptions/{id}', 
            [ShareSubscriptionController::class, 'update']
        )->name('share-subscription.update');

    }); 

    //Returned Application Resubmission Routes
    Route::get('/registration/{registrationId}/resubmit',
        [RegistrationController::class, 'showResubmit']
    )->middleware('signed')
    ->name('registration.resubmit.form');

    Route::put('/registration/{registrationId}/resubmit',
        [RegistrationController::class, 'resubmit']
    )->middleware('signed')
    ->name('registration.resubmit');

    Route::get('/registration/resubmission-success', function () {
        return view('resubmission-success');
    })->name('registration.resubmit.success');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    Route::middleware(['auth'])
        ->prefix('treasurer')
        ->name('treasurer.')
        ->group(function () {

        Route::get('/dashboard', [TreasurerPaymentController::class, 'index'])
            ->name('dashboard');

        Route::get('/payments/{id}', [TreasurerPaymentController::class, 'show'])
            ->name('payments.show');

        Route::post('/payments/{id}/approve', [TreasurerPaymentController::class, 'approve'])
            ->name('payments.approve');

        Route::post('/payments/{id}/return', [TreasurerPaymentController::class, 'returnPayment'])
            ->name('payments.return');

        Route::post('/payments/{id}/reject', [TreasurerPaymentController::class, 'reject'])
            ->name('payments.reject');

        Route::get('/payments/{id}/receipt', [TreasurerPaymentController::class, 'viewReceipt'])
            ->name('payments.receipt');

        Route::get('/payments/{id}/receipt/download', [TreasurerPaymentController::class, 'downloadReceipt'])
            ->name('payments.download');

        Route::get('/list-of-payment', [TreasurerPaymentController::class, 'paymentManagement'])
        ->name('list-of-payment');

        Route::get('/list-of-share-subscriptions',
            [AdminShareSubscriptionController::class, 'index']
        )->name('share-subscriptions.list-of-share-subscriptions');

        Route::get('/share-subscriptions/{id}',
            [AdminShareSubscriptionController::class, 'show']
        )->name('share-subscriptions.show');

        Route::post('/share-subscriptions/{id}/approve',
            [AdminShareSubscriptionController::class, 'approve']
        )->name('share-subscriptions.approve');

        Route::post('/share-subscriptions/{id}/reject',
            [AdminShareSubscriptionController::class, 'reject']
        )->name('share-subscriptions.reject');

        Route::get('/share-subscriptions/{id}/proof',
            [AdminShareSubscriptionController::class, 'viewProof']
        )->name('share-subscriptions.proof');

        Route::get('/share-subscriptions/{id}/download',
            [AdminShareSubscriptionController::class, 'downloadProof']
        )->name('share-subscriptions.download');

        Route::post('/share-subscriptions/{id}/return', 
            [AdminShareSubscriptionController::class, 'returnPayment']
        )->name('share-subscriptions.return');
            });

Route::middleware(['auth'])
    ->prefix('trainingCommittee')
    ->name('trainingCommittee.')
    ->group(function () {

        // Training Committee Dashboard
        Route::get('/dashboard', [TrainingCommitteeController::class, 'index'])
            ->name('dashboard');

        // Assign Webinar Schedule
        Route::get('/courses/{userCourse}/assign', [TrainingCommitteeController::class, 'create'])
            ->name('assign');

        Route::post('/courses/{userCourse}/assign', [TrainingCommitteeController::class, 'store'])
            ->name('store');

        // Edit Webinar Schedule
        Route::get('/courses/{userCourse}/edit', [TrainingCommitteeController::class, 'edit'])
            ->name('edit');

        Route::put('/courses/{userCourse}/update', [TrainingCommitteeController::class, 'update'])
            ->name('update');

    
        Route::get('/list-verified-enrollments', [TrainingCommitteeController::class, 'listVerifiedEnrollments'])
            ->name('list-verified-enrollments');

    });


    Route::get('/payment/{id}/proof',
    [CoursePaymentController::class, 'viewProof']
        )->name('user.courses.payment.proof')
        ->middleware('auth');