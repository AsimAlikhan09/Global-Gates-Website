<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\CaseController;
use App\Http\Controllers\Admin\CaseStageController;
use App\Http\Controllers\Admin\ChatController;
use App\Http\Controllers\Admin\ConsultationController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EligibilityFormController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StoryController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('leads/datatable', [LeadController::class, 'datatable'])->name('leads.datatable');
    Route::middleware('can:manage-office')->group(function () {
        Route::get('leads/export', [LeadController::class, 'export'])->name('leads.export');
        Route::delete('leads/{lead}', [LeadController::class, 'destroy'])->name('leads.destroy');
    });
    Route::resource('leads', LeadController::class)->except('destroy');
    Route::post('leads/{lead}/notes', [LeadController::class, 'storeNote'])->name('leads.notes.store');
    Route::patch('leads/{lead}/notes/{note}/done', [LeadController::class, 'completeNote'])
        ->scopeBindings()
        ->name('leads.notes.done');

    Route::get('consultations/datatable', [ConsultationController::class, 'datatable'])->name('consultations.datatable');
    Route::resource('consultations', ConsultationController::class)->only(['index', 'edit', 'update']);

    Route::get('cases/datatable', [CaseController::class, 'datatable'])->name('cases.datatable');
    Route::resource('cases', CaseController::class)->only(['index', 'create', 'store', 'show', 'update']);

    Route::get('case-stages/datatable', [CaseStageController::class, 'datatable'])->name('case-stages.datatable');
    Route::resource('case-stages', CaseStageController::class)
        ->except('show')
        ->parameters(['case-stages' => 'caseStage']);

    Route::get('services/datatable', [ServiceController::class, 'datatable'])->name('services.datatable');
    Route::resource('services', ServiceController::class)->except('show');

    Route::get('packages/datatable', [PackageController::class, 'datatable'])->name('packages.datatable');
    Route::resource('packages', PackageController::class)->except('show');

    Route::get('countries/datatable', [CountryController::class, 'datatable'])->name('countries.datatable');
    Route::resource('countries', CountryController::class)->except('show');

    Route::get('programs/datatable', [ProgramController::class, 'datatable'])->name('programs.datatable');
    Route::resource('programs', ProgramController::class)->except('show');

    Route::get('eligibility-forms/datatable', [EligibilityFormController::class, 'datatable'])->name('eligibility-forms.datatable');
    Route::resource('eligibility-forms', EligibilityFormController::class)->except('show');

    Route::get('posts/datatable', [PostController::class, 'datatable'])->name('posts.datatable');
    Route::get('posts/{post}/preview', [PostController::class, 'preview'])->name('posts.preview');
    Route::resource('posts', PostController::class)->except('show');

    Route::get('stories/datatable', [StoryController::class, 'datatable'])->name('stories.datatable');
    Route::resource('stories', StoryController::class)->except('show');

    Route::get('faqs/datatable', [FaqController::class, 'datatable'])->name('faqs.datatable');
    Route::resource('faqs', FaqController::class)->except('show');

    Route::get('team/datatable', [TeamMemberController::class, 'datatable'])->name('team.datatable');
    Route::resource('team', TeamMemberController::class)->except('show')->parameters(['team' => 'member']);

    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('activity-logs/datatable', [ActivityLogController::class, 'datatable'])->name('activity-logs.datatable');

    Route::get('chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('chat/datatable', [ChatController::class, 'datatable'])->name('chat.datatable');
    Route::get('chat/feed', [ChatController::class, 'feed'])->name('chat.feed');
    Route::get('chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('chat/{conversation}/reply', [ChatController::class, 'reply'])->name('chat.reply');
    Route::post('chat/{conversation}/read', [ChatController::class, 'read'])->name('chat.read');
    Route::post('chat/{conversation}/close', [ChatController::class, 'close'])->name('chat.close');

    Route::middleware('can:manage-office')->group(function () {
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('users/datatable', [UserController::class, 'datatable'])->name('users.datatable');
        Route::resource('users', UserController::class)->except('show');
    });
});
