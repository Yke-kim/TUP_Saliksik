<?php

use Illuminate\Support\Facades\{
    Route,
    Gate
};

use App\Http\Controllers\{
    CommonPageController,
    CoordinatorController,
    FacultyController,
    GuestPageController,
    PanelistController,
    NotificationController,
    ReportController,
    AuditLogController,
};

// RESEARCH CONTROLLERS
use App\Http\Controllers\Research\{
    ProposalSubmissionController,
    ProposalReviewController,
    ResearchProgressController,
    ResearchViewController
};

// URDS CONTROLLERS
use App\Http\Controllers\Admin\{
    UserVerificationController,
    URDSAuthController,
    URDSDashboardController,
    URDSUserManagementController,
    URDSPanelistController,
    SystemConfigurationController
};

use App\Http\Controllers\Auth\{
    LoginController,
    RegisterController,
    EmailVerificationController,
    ForgotPasswordController,
    ResetPasswordController
};

/*
|--------------------------------------------------------------------------
| 🌐 PUBLIC (GUEST) ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [GuestPageController::class, 'home'])->name('home');
Route::get('/about', [GuestPageController::class, 'about'])->name('about');
Route::get('/help-and-info', [GuestPageController::class, 'helpAndInfo'])->name('help-and-info');
Route::get('/research/view/{researchSlug}', [GuestPageController::class, 'publicView'])
    ->name('public.view.research');
Route::get('/researchers', [GuestPageController::class, 'listResearchers'])->name('researchers.index');
Route::get('/researcher/{researcherSlug}/profile', [GuestPageController::class, 'viewResearcherAccount'])->name('researcher.account.view');
Route::get('/research/ongoing', [GuestPageController::class, 'listAllResearch'])->name('research.ongoing');
Route::get('/research/completed', [GuestPageController::class, 'listAllResearch'])->name('research.completed');
Route::get('/research/all', [GuestPageController::class, 'listAllResearch'])->name('research.all');
Route::get('/privacy-policy', [GuestPageController::class, 'privacyPolicy'])->name('privacy-policy');

/*
|--------------------------------------------------------------------------
| 🔐 AUTHENTICATION & REGISTRATION
|--------------------------------------------------------------------------
*/
// LOGIN
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login-form');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// REGISTER
Route::get('/register', [GuestPageController::class, 'register'])->name('register-form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

// EMAIL VERIFICATION
Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify']) ->middleware('signed')->name('verification.verify');
Route::middleware('auth')->group(function () {
    Route::get('/email/verified', function () {
        return view('auth.email-verified');})->name('verification.verified');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')->name('verification.send');
    Route::post('/email/verification/check', [EmailVerificationController::class, 'check'])->name('verification.check');
});

//PasswordReset
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/update', [ResetPasswordController::class, 'reset'])->name('password.update');

/*
|--------------------------------------------------------------------------
| 🎓 FACULTY ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'can:is-faculty'])->group(function () {
    Route::get('/faculty-dashboard', [FacultyController::class, 'facultyLandingPage'])->name('faculty-dashboard');
    Route::get('/about-tab', [FacultyController::class, 'aboutTab'])->name('about-tab');
    Route::get('/proposal-tab', [FacultyController::class, 'proposal'])->name('proposal-tab');

    // Research - VIEW & LIST (ResearchViewController)
    Route::get('/research-tab', [ResearchViewController::class, 'listResearch'])->name('faculty.list.research');
    Route::get('/research-tab/research/{slug}', [ResearchViewController::class, 'showResearch'])->name('faculty.view.research');
    Route::get('/research-tab/research/{slug}/download-congratulatory-letter', [FacultyController::class, 'downloadCongratulatoryLetter'])->name('research.download.congratulatory');

    // Research - ACTIVE UPDATES (ResearchProgressController)
    Route::delete('/research-tab/research/{slug}/delete-file/{fileSlug}', [ResearchProgressController::class, 'researchUpdateFileDelete'])->name('files.delete');
    Route::get('/research-tab/research/{slug}/update', [ResearchProgressController::class, 'researchUpdateForm'])->name('research.update');
    Route::post('/research-tab/research/{slug}/submit-update', [ResearchProgressController::class, 'updateResearch'])->name('submit.research.update');

    // Proposal Submission (ProposalSubmissionController)
    Route::get('/proposal-tab/proposal-template', [FacultyController::class, 'proposalTemplates'])->name('proposal.templates');
    Route::get('/proposal-tab/proposal-template/submit-proposal/{slug?}', [FacultyController::class, 'submitProposal'])->name('proposal-pages.submit-proposal');
    Route::post('/proposal-tab/proposal-template/submit-proposal/{slug?}', [ProposalSubmissionController::class, 'storeProposal'])->name('proposal.submit');

    // Proposal Management (ProposalSubmissionController & ResearchViewController)
    Route::get('/proposal-tab/drafts', [ResearchViewController::class, 'listDrafts'])->name('list.of.drafts');
    Route::get('/proposal-tab/proposal/{slug}/edit', [ProposalSubmissionController::class, 'editDraft'])->name('edit.draft');
    Route::get('/proposal-tab/proposal/{slug}/delete', [ProposalSubmissionController::class, 'deleteDraft'])->name('delete.draft');
    Route::put('/proposal-tab/proposal/{slug}/update', [ProposalSubmissionController::class, 'update'])->name('proposals.update');
    
    // Proposal Lists (ResearchViewController)
    Route::get('/proposal-tab/all-proposals', [ResearchViewController::class, 'listAllSubmission'])->name('proposal.submissions');
    Route::get('/proposal-tab/proposals-for-revision', [ResearchViewController::class, 'listForRevision'])->name('proposal.revisions');
    Route::get('/proposal-tab/reconsidered-proposals', [ResearchViewController::class, 'listReconsidered'])->name('proposal.reconsidered');
    Route::get('/proposal-tab/proposal/{slug}', [ResearchViewController::class, 'showProposal'])->name('faculty.view.a.proposal');
});

/*
|--------------------------------------------------------------------------
| 📋 COORDINATOR ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'can:is-coordinator'])->group(function () {
    Route::get('/coordinator-dashboard', [CoordinatorController::class, 'coordinatorDashboard'])->name('coordinator-dashboard');
    Route::get('/coordinator-reports', [CoordinatorController::class, 'coordinatorReports'])->name('coordinator-reports');
    Route::get('/coordinator-reports/export/{section}', [ReportController::class, 'exportCoordinatorCsv'])->name('coordinator.export.csv');
    Route::get('/coordinator/faculty-management', [CoordinatorController::class, 'usersManagementCoordinator'])->name('coordinator.users.management');
    Route::get('/coordinator/view-facuty-account/{slug}', [CoordinatorController::class, 'viewUserAccountCoordinator'])->name('coordinator.view.user.account');

    // Research View & Verification (ResearchViewController & ResearchProgressController)
    Route::get('/coordinator-research', [ResearchViewController::class, 'listResearch'])->name('coordinator.list.research');
    Route::get('/coordinator-research/research/{slug}', [ResearchViewController::class, 'showResearch'])->name('coordinator.view.research');
    Route::post('/coordinator-research/research/{slug}/update-verification', [ResearchProgressController::class, 'submitResearchUpdateVerification'])->name('coordinator.research.update.verification');

    // Proposal Reviews (ResearchViewController & ProposalReviewController)
    Route::get('/coordinator/pending-proposals', [ResearchViewController::class, 'viewPendingProposals'])->name('list.pending.proposals');
    Route::get('/coordinator/returned-proposals', [ResearchViewController::class, 'viewReturnedProposals'])->name('list.returned.proposals');
    Route::get('/coordinator/pending-proposals/{slug}', [ResearchViewController::class, 'showProposal'])->name('coordinator.view.a.proposal');
    
    // Decisions (ProposalReviewController)
    Route::get('/coordinator/return-proposal/{slug}', [ProposalReviewController::class, 'returnToFaculty'])->name('return.To.Faculty');
    Route::post('/proposals/{slug}/c/submit-decision', [ProposalReviewController::class, 'submitMarkForProposal'])->name('submit.Mark.For.Proposal');
});

/*
|--------------------------------------------------------------------------
| 🧑‍💼 URDS (ADMIN) ROUTES
|--------------------------------------------------------------------------
*/
// Admin Login Routes (handled by URDSAuthController)
Route::get('/urds/login', [URDSAuthController::class, 'showURDSLoginForm'])->name('urds.login.form');
Route::post('/urds/login', [URDSAuthController::class, 'urdsLogin'])->name('urds.login');

Route::middleware(['auth', 'verified', 'can:is-urds'])->group(function () {

    // Dashboard (handled by URDSDashboardController)
    Route::get('/urds-dashboard', [URDSDashboardController::class, 'urdsDashboard'])->name('urds-dashboard');
    
    // Research View & Verification (ResearchViewController & ResearchProgressController)
    Route::get('/urds-research',  [ResearchViewController::class, 'listResearch'])->name('urds.list.research');
    Route::get('/urds-research/research/{slug}', [ResearchViewController::class, 'showResearch'])->name('urds.view.research');
    Route::post('/urds-research/research/{slug}/update-verification', [ResearchProgressController::class, 'submitResearchUpdateVerification'])->name('urds.research.update.verification');
    
    // Contract Submit Status (SystemConfigurationController)
    Route::post('/urds-research/research/{slug}/contract-submit', [SystemConfigurationController::class, 'toggleContractStatus'])->name('urds.research.contract.submit');
    
    // Reports (handled by URDSDashboardController)
    Route::get('/urds-reports', [URDSDashboardController::class, 'urdsReports'])->name('urds-reports');
    Route::get('/urds-reports/export/{section}', [ReportController::class, 'exportUrdCsv'])->name('urds.export.csv');

    // Proposal Management (ResearchViewController & ProposalReviewController)
    Route::get('/urds/pending-proposals', [ResearchViewController::class, 'viewPendingProposals'])->name('list.for.approval.proposals');
    Route::get('/urds/proposal/{slug}', [ResearchViewController::class, 'showProposal'])->name('urds.view.a.proposal');
    Route::post('/urds/proposals/{slug}/submit-decision', [ProposalReviewController::class, 'U_submitMarkforProposal'])->name('u.submit.mark.for.proposal');
    
    // Rated / Colloquium (ResearchViewController & ProposalReviewController)
    Route::get('/urds/research-colloquium', [ResearchViewController::class, 'viewRatedProposals'])->name('view.rated.proposals');
    Route::post('/urds/proposal/{slug}/mark-rated', [ProposalReviewController::class, 'urdsProposalMarkRated'])->name('urds.mark.proposal.rated');
    Route::get('/urds/proposals/{slug}/rating/{ratingSlug}', [ResearchViewController::class, 'viewPanelistRating'])->name('admin.view.panelist.rating');
    
    // Panelist Ratings Printing (handled by URDSPanelistController & ResearchViewController)
    Route::get('/urds/panelist-ratings-for-printing', [URDSPanelistController::class, 'panelistRatingsForPrinting'])->name('panelist.with.ratings');
    Route::get('/urds/panelist-ratings-for-printing/{slug}', [URDSPanelistController::class, 'displayPanelistRatingsForPrinting'])->name('display.panelist.ratings.for.printing');
    Route::get('/urds/panelist-ratings-for-printing/{slug}/rating/{ratingSlug}', [ResearchViewController::class, 'printPanelistRating'])->name('admin.print.panelist.rating');

    // Call for proposals (handled by SystemConfigurationController)
    Route::get('/urds/call-for-proposals', [SystemConfigurationController::class, 'callForProposals'])->name('call.for.proposals');
    Route::get('/urds/call-for-proposals/{id}/update', [SystemConfigurationController::class, 'showUpdateCallForProposalsForm'])->name('edit.call.for.proposals');
    Route::put('/urds/call-for-proposals/update/{id}', [SystemConfigurationController::class, 'updateCallForProposals'])->name('update.call.for.proposals');
    Route::get('/urds/call-for-proposals/thematic-areas', [SystemConfigurationController::class, 'updateThematicArea'])->name('update.thematic.area');

    // Banner Announcements (handled by SystemConfigurationController)
    Route::get('/urds/banner-announcements', [SystemConfigurationController::class, 'showAnnouncementImages'])->name('banner.announcements');
    Route::get('/urds/banner-announcements/upload', [SystemConfigurationController::class, 'uploadAnnouncementImages'])->name('upload.banner.announcements');
    Route::post('/urds/banner-announcements/upload', [SystemConfigurationController::class, 'storeAnnouncementImages'])->name('store.banner.announcements');
    Route::delete('/urds/banner-announcements/delete/{id}', [SystemConfigurationController::class, 'deleteAnnouncementImage'])->name('announcement.image.delete');

    // Panelists (handled by URDSPanelistController)
    Route::get('/urds/panelists', [URDSPanelistController::class, 'listPanelist'])->name('list.panelist');
    Route::get('/urds/panelists/add', [URDSPanelistController::class, 'addPanelist'])->name('add.panelist');
    Route::get('/urds/panelists/{slug}/edit', [URDSPanelistController::class, 'editPanelist'])->name('edit.panelist');
    Route::put('/urds/panelists/{slug}/update', [URDSPanelistController::class, 'updatePanelist'])->name('update.panelist');
    Route::post('/urds/panelists/store', [URDSPanelistController::class, 'storePanelist'])->name('store.panelist');
    Route::post('/urds/panelist/{id}/toggle-status', [URDSPanelistController::class, 'toggleStatus'])->name('panelist.toggleStatus');
    Route::post('/urds/panelists/print', [URDSPanelistController::class, 'printPanelistList'])->name('panelists.print');

    // Management Policy (handled by SystemConfigurationController)
    Route::get('/urds/system-management', [SystemConfigurationController::class, 'managementPolicy'])->name('management-policy');
    Route::post('urds/system-management/update', [SystemConfigurationController::class, 'updateSystemSetting'])->name('system-management.update');
    Route::post('/urds/system-management/{id}/toggle-status', [SystemConfigurationController::class, 'toggleManagementPolicyStatus'])->name('system-management-toggle-update');
    Route::post('/system-management/reset', [SystemConfigurationController::class, 'reset'])->name('system-management.reset');
    
    // Audit Logs
    Route::get('/urds/audit-logs/export', [AuditLogController::class, 'export'])->name('admin.audit-logs.export');
    Route::get('/urds/audit-logs/archives', [AuditLogController::class, 'listArchives'])->name('admin.audit-logs.archives');
    Route::get('/urds/audit-logs/archives/{filename}', [AuditLogController::class, 'downloadArchive'])->name('admin.audit-logs.download-archive');

    // Users Account Management (handled by URDSUserManagementController)
    Route::get('/urds/user-management', [URDSUserManagementController::class, 'usersManagementURDS'])->name('urds.users.management');
    
    // File download for management templates (SystemConfigurationController)
    Route::get('/urds/downloadfile/{slug}', [SystemConfigurationController::class, 'downloadManagement'])->name('management.download');
    
    Route::get('/urds/view-account/{slug}', [URDSUserManagementController::class, 'viewUserAccountURDS'])->name('urds.view.user.account');
    Route::post('/urds/user-management/{id}/active-status', [URDSUserManagementController::class, 'userManagementAction'])->name('user-management-status-update');
});

/*
|--------------------------------------------------------------------------
| 🎓 PANELIST ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/panelist/login', [PanelistController::class, 'showLoginForm'])->name('panelist.login');
Route::post('/panelist/login', [PanelistController::class, 'login'])->name('panelist.login.submit');
Route::post('/panelist/logout', [PanelistController::class, 'logout'])->name('panelist.logout');

Route::middleware(['auth:panelist', 'can:is-panelist'])->group(function() {
    Route::get('/panelist/dashboard', [PanelistController::class, 'panelistDashboard'])
        ->name('panelist-dashboard');
    Route::get('/panelist/rate-proposal/{slug}', [PanelistController::class, 'panelistRating'])
        ->name('panelist.rate');
    Route::post('/panelist/{id}/submit', [PanelistController::class, 'submitRating'])
        ->name('panelist.submit.rating');
    Route::put('/panelist/rating/{id}/update', [PanelistController::class, 'updateRating'])
    ->name('panelist.update.rating');

    Route::get('/files/view/{slug}/panelist', [PanelistController::class, 'viewFilePanelist'])->name('files.view.panelist');

});
/*
|--------------------------------------------------------------------------
| 🌍 UNIVERSAL (AUTHENTICATED) ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Account
    Route::get('/my-account', [CommonPageController::class, 'myAccount'])->name('my-account-tab');
    Route::get('/account-settings', [CommonPageController::class, 'accountSettings'])->name('account-settings');
    Route::post('/account/update', [CommonPageController::class, 'updateAccount'])->name('account.update');
    Route::post('/account/password', [CommonPageController::class, 'updatePassword'])->name('account.password');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications-tab');
    Route::get('/notifications/fetch', [NotificationController::class, 'fetch'])->name('notifications.fetch');
    Route::get('/notifications/count', [NotificationController::class, 'count'])->name('notifications.count');
    Route::post('/notifications/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-read/{id}', [NotificationController::class, 'markAsReadOne'])->name('notifications.mark-read-one');
    Route::delete('/notifications/delete-all', [NotificationController::class, 'deleteAll'])->name('notifications.delete-all');

    // Files (ResearchViewController)
    Route::get('/download/{slug}', [ResearchViewController::class, 'downloadFile'])->name('files.download');
    Route::get('/files/view/{slug}', [ResearchViewController::class, 'viewFile'])->name('files.view');
});

/*
|--------------------------------------------------------------------------
| 👥 STAFF ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('can:is-staff')->group(function () {
    Route::get('/users/pending', [UserVerificationController::class, 'showPendingUsers'])->name('user-acc-management.pending');
    Route::post('/users/{id}/verify', [UserVerificationController::class, 'verifyUser'])->name('users.verify');
});

/*
|--------------------------------------------------------------------------
| 🔐 GATES (ROLE-BASED ACCESS)
|--------------------------------------------------------------------------
*/
Gate::define('is-urds', fn($user) => $user->user_role === 'admin' && $user->hasVerifiedEmail());
Gate::define('is-coordinator', fn($user) => $user->user_role === 'coordinator' && $user->hasVerifiedEmail());
Gate::define('is-faculty', fn($user) => $user->user_role === 'faculty' && $user->hasVerifiedEmail());
Gate::define('is-staff', fn($user) => in_array($user->user_role, ['admin', 'coordinator']) && $user->hasVerifiedEmail());
Gate::define('is-panelist', fn() => auth('panelist')->check());