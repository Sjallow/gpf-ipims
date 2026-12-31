<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\HRMController;
use App\Http\Controllers\Admin\PolicePostController;
use App\Http\Controllers\Admin\PoliceStationController;
use App\Http\Controllers\Admin\RegionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ArmoryController;
use App\Http\Controllers\ChargeOfficeController;
use App\Http\Controllers\CIDController;
use App\Http\Controllers\CidSupervisoryReviewController;
use App\Http\Controllers\CriminalRecordsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\MedicController;
use App\Http\Controllers\OicReviewController;
use App\Http\Controllers\OperationsController;
use App\Http\Controllers\PIUController;
use App\Http\Controllers\StatementController;
use App\Http\Controllers\TrafficController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'permission:dashboard.view'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Department Management
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/my-profile', [HRMController::class, 'selfProfile'])
        ->name('hrm.self');
    Route::get('/hrm', [HRMController::class, 'index'])
        ->middleware('permission:hrm.view')
        ->name('hrm.index');
    Route::get('/hrm/create', [HRMController::class, 'create'])
        ->middleware('permission:hrm.create')
        ->name('hrm.create');
    Route::post('/hrm', [HRMController::class, 'store'])
        ->middleware('permission:hrm.create')
        ->name('hrm.store');
    Route::get('/hrm/{personnelProfile}', [HRMController::class, 'show'])
        ->middleware('permission:hrm.view')
        ->name('hrm.show');
    Route::get('/hrm/{personnelProfile}/edit', [HRMController::class, 'edit'])
        ->middleware('permission:hrm.update')
        ->name('hrm.edit');
    Route::put('/hrm/{personnelProfile}', [HRMController::class, 'update'])
        ->middleware('permission:hrm.update')
        ->name('hrm.update');
    Route::delete('/hrm/{personnelProfile}', [HRMController::class, 'destroy'])
        ->middleware('permission:hrm.delete')
        ->name('hrm.destroy');
    Route::post('/hrm/{personnelProfile}/documents', [HRMController::class, 'storeDocument'])
        ->middleware('permission:hrm.documents.upload')
        ->name('hrm.documents.store');
    Route::get('/hrm/{personnelProfile}/documents/{document}/download', [HRMController::class, 'downloadDocument'])
        ->middleware('permission:hrm.documents.view')
        ->name('hrm.documents.download');
    Route::delete('/hrm/{personnelProfile}/documents/{document}', [HRMController::class, 'destroyDocument'])
        ->middleware('permission:hrm.documents.delete')
        ->name('hrm.documents.destroy');
    Route::post('/hrm/{personnelProfile}/profile-picture', [HRMController::class, 'updateProfilePicture'])
        ->name('hrm.profile-picture.update');
    Route::post('/hrm/{personnelProfile}/promotions', [HRMController::class, 'storePromotion'])
        ->middleware('permission:hrm.update')
        ->name('hrm.promotions.store');
    Route::patch('/hrm/promotions/{promotion}/complete', [HRMController::class, 'completePromotion'])
        ->middleware('permission:hrm.update')
        ->name('hrm.promotions.complete');
    Route::patch('/hrm/promotions/{promotion}/cancel', [HRMController::class, 'cancelPromotion'])
        ->middleware('permission:hrm.update')
        ->name('hrm.promotions.cancel');
    Route::post('/hrm/{personnelProfile}/postings', [HRMController::class, 'storePosting'])
        ->middleware('permission:hrm.update')
        ->name('hrm.postings.store');
    Route::patch('/hrm/postings/{posting}/complete', [HRMController::class, 'completePosting'])
        ->middleware('permission:hrm.update')
        ->name('hrm.postings.complete');
    Route::patch('/hrm/postings/{posting}/cancel', [HRMController::class, 'cancelPosting'])
        ->middleware('permission:hrm.update')
        ->name('hrm.postings.cancel');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}/roles', [UserController::class, 'updateRoles'])->name('users.roles.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->middleware('permission:audit_logs.view')
        ->name('audit-logs.index');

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

    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])
        ->middleware('permission:departments.delete')
        ->name('departments.destroy');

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

    Route::get('/charge-office', [ChargeOfficeController::class, 'index'])
        ->middleware('permission:charge_office.view')
        ->name('charge-office.index');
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

Route::middleware(['auth', 'permission:cases.view'])->get('/cid', [CIDController::class, 'index'])
    ->name('cid.index');
Route::middleware(['auth', 'permission:cases.view'])->get('/cid/cases/{case}', [CIDController::class, 'show'])
    ->name('cid.cases.show');
Route::middleware(['auth', 'permission:cases.view'])->get('/serious-crime', [CIDController::class, 'seriousCrimeIndex'])
    ->name('serious-crime.index');
Route::middleware(['auth', 'permission:cases.create'])->post('/cid/cases', [CIDController::class, 'store'])
    ->name('cid.cases.store');
Route::middleware(['auth', 'permission:cases.create'])->post('/serious-crime/cases', [CIDController::class, 'storeSeriousCrime'])
    ->name('serious-crime.cases.store');
Route::middleware(['auth', 'permission:cases.return'])->post('/cid/cases/{case}/return', [CIDController::class, 'returnCase'])
    ->name('cid.cases.return');
Route::middleware(['auth', 'permission:cases.review'])->post('/cid/cases/{case}/investigation', [CIDController::class, 'updateInvestigation'])
    ->name('cid.cases.investigation');
Route::middleware(['auth', 'permission:cases.forward'])->post('/cid/cases/{case}/prosecution', [CIDController::class, 'updateProsecution'])
    ->name('cid.cases.prosecution');
Route::middleware(['auth', 'permission:cases.close'])->post('/cid/cases/{case}/conclude', [CIDController::class, 'concludeCase'])
    ->name('cid.cases.conclude');
Route::middleware(['auth', 'permission:cases.review'])->post('/cid/cases/{case}/approve', [CIDController::class, 'approveCase'])
    ->name('cid.cases.approve');
Route::middleware(['auth', 'permission:evidence.create'])->post('/cid/evidence/{evidence}/custody', [CIDController::class, 'addCustody'])
    ->name('cid.evidence.custody');

Route::middleware(['auth', 'permission:statements.create'])->post('/cid/cases/{case}/persons', [StatementController::class, 'storePerson'])
    ->name('cid.cases.persons.store');
Route::middleware(['auth', 'permission:statements.create'])->post('/cid/cases/{case}/statements', [StatementController::class, 'store'])
    ->name('cid.cases.statements.store');
Route::middleware(['auth', 'permission:statements.correct'])->post('/cid/statements/{statement}/related', [StatementController::class, 'storeRelated'])
    ->name('cid.statements.related.store');
Route::middleware(['auth', 'permission:statements.submit'])->post('/cid/statements/{statement}/submit', [StatementController::class, 'submit'])
    ->name('cid.statements.submit');
Route::middleware(['auth', 'permission:statements.download'])->get('/cid/statements/{statement}/download', [StatementController::class, 'download'])
    ->name('cid.statements.download');
Route::middleware(['auth', 'permission:cases.submit_oic'])->post('/cid/cases/{case}/submit-oic', [OicReviewController::class, 'submit'])
    ->name('cid.cases.submit-oic');
Route::middleware(['auth', 'permission:cases.submit_oic'])->post('/cid/cases/{case}/prepare-report', [OicReviewController::class, 'prepareReport'])
    ->name('cid.cases.prepare-report');
Route::middleware(['auth', 'permission:cases.case_file_requirements'])->post('/cid/cases/{case}/case-file/requirement', [OicReviewController::class, 'updateRequirement'])
    ->name('cid.cases.case-file.requirement');
Route::middleware(['auth', 'permission:cases.submit_oic'])->get('/cid/cases/{case}/case-file.pdf', [OicReviewController::class, 'pdf'])
    ->name('cid.cases.case-file.pdf');
Route::middleware(['auth'])->get('/cid/submissions/{submission}/case-file.pdf', [OicReviewController::class, 'submissionPdf'])
    ->name('cid.submissions.case-file.pdf');
Route::middleware(['auth', 'permission:cases.oic_decide'])->post('/cid/cases/{case}/oic-decision', [OicReviewController::class, 'decide'])
    ->name('cid.cases.oic-decision');
Route::middleware(['auth', 'permission:cases.oic_review'])->get('/cid/oic-review', [OicReviewController::class, 'dashboard'])
    ->name('cid.oic-review');
Route::middleware(['auth', 'permission:cid.supervisory.view'])->get('/cid/supervisory-review', [CidSupervisoryReviewController::class, 'dashboard'])
    ->name('cid.supervisory-review.dashboard');
Route::middleware(['auth', 'permission:cid.supervisory.view'])->get('/cid/supervisory-review/{case}', [CidSupervisoryReviewController::class, 'show'])
    ->whereNumber('case')
    ->name('cid.supervisory-review.show');
Route::middleware(['auth', 'permission:cid.supervisory.review'])->post('/cid/supervisory-review/{case}/start', [CidSupervisoryReviewController::class, 'start'])
    ->name('cid.supervisory-review.start');
Route::middleware(['auth', 'permission:cid.supervisory.review'])->post('/cid/supervisory-review/{case}/submit', [CidSupervisoryReviewController::class, 'submit'])
    ->name('cid.supervisory-review.submit');
Route::middleware(['auth', 'permission:cid.supervisory.review'])->post('/cid/supervisory-review/{case}/decision', [CidSupervisoryReviewController::class, 'decide'])
    ->name('cid.supervisory-review.decision');
Route::middleware(['auth', 'permission:cid.supervisory.assign'])->post('/cid/supervisory-review/{case}/assign', [CidSupervisoryReviewController::class, 'assign'])
    ->name('cid.supervisory-review.assign');
Route::middleware(['auth', 'permission:cid.supervisory.assign'])->get('/cid/supervisory-review/assignments', [CidSupervisoryReviewController::class, 'assignmentManagement'])
    ->name('cid.supervisory-review.assignment');
Route::middleware(['auth', 'permission:cid.supervisory.assign'])->post('/cid/supervisory-review/assignments', [CidSupervisoryReviewController::class, 'storeAssignment'])
    ->name('cid.supervisory-review.assignment.store');

Route::get('/criminal-records/certificate/application', [CriminalRecordsController::class, 'publicApply'])
    ->name('criminal-records.public.apply');
Route::post('/criminal-records/certificate/application', [CriminalRecordsController::class, 'storePublicApplication'])
    ->name('criminal-records.public.apply.store');

Route::middleware(['auth'])->prefix('criminal-records')->name('criminal-records.')->group(function () {
    Route::get('/', [CriminalRecordsController::class, 'index'])->name('index');
    Route::patch('/applications/{application}/status', [CriminalRecordsController::class, 'updateStatus'])->name('applications.status');
    Route::post('/applications/{application}/issue', [CriminalRecordsController::class, 'issue'])->name('applications.issue');
    Route::get('/applications/{application}/certificate', [CriminalRecordsController::class, 'certificate'])->name('certificate');
    Route::get('/applications/{application}/certificate/download', [CriminalRecordsController::class, 'downloadCertificate'])->name('certificate.download');
});

Route::middleware(['auth', 'permission:evidence.view'])->prefix('evidence')->name('evidence.')->group(function () {
    Route::get('/', [EvidenceController::class, 'index'])->name('index');
    Route::get('/create', [EvidenceController::class, 'create'])
        ->middleware('permission:evidence.create')
        ->name('create');
    Route::post('/', [EvidenceController::class, 'store'])
        ->middleware('permission:evidence.create')
        ->name('store');
    Route::delete('/{evidence}', [EvidenceController::class, 'destroy'])
        ->middleware('permission:evidence.delete')
        ->name('destroy');
});

Route::middleware(['auth', 'permission:traffic.view'])->prefix('traffic')->name('traffic.')->group(function () {
    Route::get('/', [TrafficController::class, 'index'])->name('index');

    Route::post('/laws', [TrafficController::class, 'storeLaw'])
        ->middleware('permission:traffic.create')
        ->name('laws.store');
    Route::put('/laws/{law}', [TrafficController::class, 'updateLaw'])
        ->middleware('permission:traffic.update')
        ->name('laws.update');
    Route::delete('/laws/{law}', [TrafficController::class, 'destroyLaw'])
        ->middleware('permission:traffic.delete')
        ->name('laws.destroy');

    Route::post('/fines', [TrafficController::class, 'storeFine'])
        ->middleware('permission:traffic.create')
        ->name('fines.store');
    Route::patch('/fines/{fine}/status', [TrafficController::class, 'updateFineStatus'])
        ->middleware('permission:traffic.update')
        ->name('fines.status');
    Route::delete('/fines/{fine}', [TrafficController::class, 'destroyFine'])
        ->middleware('permission:traffic.delete')
        ->name('fines.destroy');

    Route::post('/spot-checks', [TrafficController::class, 'storeSpotCheck'])
        ->middleware('permission:traffic.create')
        ->name('spot-checks.store');
    Route::delete('/spot-checks/{spotCheck}', [TrafficController::class, 'destroySpotCheck'])
        ->middleware('permission:traffic.delete')
        ->name('spot-checks.destroy');
});

Route::get('/operations/event-permit/apply', [OperationsController::class, 'publicApply'])
    ->name('operations.public.apply');
Route::post('/operations/event-permit/apply', [OperationsController::class, 'storePublicRequest'])
    ->name('operations.public.apply.store');

Route::middleware(['auth', 'permission:operations.view'])->prefix('operations')->name('operations.')->group(function () {
    Route::get('/', [OperationsController::class, 'index'])->name('index');
    Route::get('/event-permits/{eventPermit}', [OperationsController::class, 'show'])->name('event-permits.show');
});

Route::middleware(['auth', 'permission:operations.review'])->prefix('operations')->name('operations.')->group(function () {
    Route::post('/event-permits/{eventPermit}/commissioner-review', [OperationsController::class, 'commissionerReview'])
        ->name('event-permits.commissioner-review');
    Route::post('/event-permits/{eventPermit}/forward-to-aig', [OperationsController::class, 'forwardToAig'])
        ->name('event-permits.forward-to-aig');
    Route::post('/event-permits/{eventPermit}/send-to-clerk', [OperationsController::class, 'sendToClerk'])
        ->name('event-permits.send-to-clerk');
});

Route::middleware(['auth', 'permission:operations.approve'])->prefix('operations')->name('operations.')->group(function () {
    Route::post('/event-permits/{eventPermit}/aig-approve', [OperationsController::class, 'aigApprove'])
        ->name('event-permits.aig-approve');
});

Route::middleware(['auth', 'permission:operations.clerk'])->prefix('operations')->name('operations.')->group(function () {
    Route::post('/event-permits/{eventPermit}/clerk-issue-permit', [OperationsController::class, 'clerkIssuePermit'])
        ->name('event-permits.clerk-issue-permit');
});

Route::middleware(['auth', 'permission:operations.manage'])->prefix('operations')->name('operations.')->group(function () {
    Route::post('/event-permits/{eventPermit}/reject', [OperationsController::class, 'reject'])
        ->name('event-permits.reject');
});

Route::middleware(['auth'])->prefix('piu')->name('piu.')->group(function () {
    Route::get('/', [PIUController::class, 'headquarters'])
        ->middleware('permission:piu.view')
        ->name('headquarters');
    Route::post('/duty-exchange', [PIUController::class, 'exchangeDuty'])
        ->middleware('permission:piu.manage')
        ->name('duty-exchange');
    Route::get('/admin-dashboard', [PIUController::class, 'adminDashboard'])
        ->middleware('permission:piu.dashboard.view')
        ->name('admin-dashboard');
    Route::get('/clerk-office', [PIUController::class, 'clerkOffice'])
        ->middleware('permission:piu.clerk.view')
        ->name('clerk-office');
    Route::get('/acu', [PIUController::class, 'acu'])
        ->middleware('permission:piu.acu.view')
        ->name('acu');
    Route::get('/tsu', [PIUController::class, 'tsu'])
        ->middleware('permission:piu.tsu.view')
        ->name('tsu');
    Route::get('/base', [PIUController::class, 'base'])
        ->middleware('permission:piu.base.view')
        ->name('base');
    Route::get('/medic-center', [PIUController::class, 'medicCenter'])
        ->middleware('permission:piu.medic_center.view')
        ->name('medic-center');
    Route::get('/medic', [MedicController::class, 'index'])
        ->middleware('permission:piu.medic_center.view')
        ->name('medic.index');
    Route::post('/medic/patients', [MedicController::class, 'storePatient'])
        ->middleware('permission:piu.medic_center.view')
        ->name('medic.patients.store');
    Route::get('/medic/patients/{patient}', [MedicController::class, 'show'])
        ->middleware('permission:piu.medic_center.view')
        ->name('medic.patients.show');
    Route::post('/medic/patients/{patient}/visits', [MedicController::class, 'storeVisit'])
        ->middleware('permission:piu.medic_center.view')
        ->name('medic.visits.store');
    Route::get('/armory', [PIUController::class, 'armory'])
        ->middleware('permission:piu.armory.view')
        ->name('armory');
    Route::get('/armory/manage', [ArmoryController::class, 'index'])
        ->middleware('permission:piu.armory.view')
        ->name('armory.manage');
    Route::post('/armory/items', [ArmoryController::class, 'storeItem'])
        ->middleware('permission:piu.armory.view')
        ->name('armory.items.store');
    Route::post('/armory/items/{item}/transactions', [ArmoryController::class, 'storeTransaction'])
        ->middleware('permission:piu.armory.view')
        ->name('armory.transactions.store');
    Route::get('/logistic-store', [PIUController::class, 'logisticStore'])
        ->middleware('permission:piu.logistic_store.view')
        ->name('logistic-store');
});
