<?php

use App\Http\Controllers\AdminCopyPasteControlController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\JudgeProblemMediaController;
use App\Http\Controllers\JudgeProblemViolationController;
use App\Http\Controllers\LabTaskController;
use App\Http\Controllers\LocalFileProblemImportController;
use App\Http\Controllers\LocalJudgeController;
use App\Http\Controllers\NavigationController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\TabViolationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UvaPdfContestImportController;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - OfflineBridge Master Control Panel
|--------------------------------------------------------------------------
*/

Route::get('/', [NavigationController::class, 'dashboard'])->name('dashboard');
Route::get('/files', [LabTaskController::class, 'index'])
    ->middleware('not.tab_blocked')
    ->name('files.index');

Route::post('/tab-violations', [TabViolationController::class, 'store'])
    ->middleware('auth')
    ->name('tab-violations.store');
Route::get('/tab-policy-window', [TabViolationController::class, 'policyWindow'])
    ->middleware('auth')
    ->name('tab-policy-window');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:5,1')->name('register.store');
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/copy-paste-control', [AdminCopyPasteControlController::class, 'index'])
        ->name('admin.copy-paste-control');
    Route::post('/admin/copy-paste-control/tab-window', [AdminCopyPasteControlController::class, 'setTabPolicyWindow'])
        ->name('admin.copy-paste-control.tab-window');
    Route::post('/admin/copy-paste-control/tab-window/clear', [AdminCopyPasteControlController::class, 'clearTabPolicyWindow'])
        ->name('admin.copy-paste-control.tab-window.clear');
    Route::post('/admin/copy-paste-control/packet-tracer-mode/toggle', [AdminCopyPasteControlController::class, 'togglePacketTracerLabMode'])
        ->name('admin.copy-paste-control.packet-tracer-mode.toggle');
    Route::post('/admin/copy-paste-control/users/{user}/problems/{problem}/toggle', [AdminCopyPasteControlController::class, 'toggleProblemPermission'])
        ->whereNumber('user')
        ->whereNumber('problem')
        ->name('admin.copy-paste-control.permissions.toggle');
    Route::match(['post', 'patch'], '/admin/copy-paste-control/problem-blocks/{problemBlock}/unblock', [AdminCopyPasteControlController::class, 'unblock'])
        ->whereNumber('problemBlock')
        ->name('admin.copy-paste-control.unblock');
    Route::match(['post', 'patch'], '/admin/copy-paste-control/problem-blocks/{problemBlock}/unblock-and-allow', [AdminCopyPasteControlController::class, 'unblockAndAllow'])
        ->whereNumber('problemBlock')
        ->name('admin.copy-paste-control.unblock-and-allow');

    Route::get('/applications', [NavigationController::class, 'applications'])->name('applications.index');
    Route::post('/applications', [NavigationController::class, 'storeApplication'])->name('applications.store');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::match(['put', 'patch'], '/users/{id}', [UserController::class, 'update'])->whereNumber('id')->name('users.update');
    Route::post('/users/{id}/toggle-copy-paste', [UserController::class, 'toggleCopyPaste'])
        ->whereNumber('id')
        ->name('admin.users.toggle-copy-paste');
    Route::post('/users/{id}/toggle-tab-switch', [UserController::class, 'toggleTabSwitch'])
        ->whereNumber('id')
        ->name('admin.users.toggle-tab-switch');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->whereNumber('id')->name('users.destroy');
    Route::match(['post', 'patch'], '/problem-blocks/{problemBlock}/unblock', [JudgeProblemViolationController::class, 'unblock'])
        ->whereNumber('problemBlock')
        ->name('admin.problem-blocks.unblock');
    Route::match(['post', 'patch'], '/admin/tab-violations/{tabViolation}/unblock', [TabViolationController::class, 'unblock'])
        ->whereNumber('tabViolation')
        ->name('admin.tab-violations.unblock');
    Route::get('/clients', [NavigationController::class, 'clients'])->name('clients.index');
    Route::get('/activities', [NavigationController::class, 'activities'])->name('activities.index');
    Route::get('/logs', [NavigationController::class, 'logs'])->name('logs.index');
    Route::get('/settings', [NavigationController::class, 'settings'])->name('settings.index');
    Route::get('/backup', [NavigationController::class, 'backup'])->name('backup.index');
});

/*
|--------------------------------------------------------------------------
| Offline Local Programming Judge
|--------------------------------------------------------------------------
*/
Route::prefix('judge')->name('judge.')->group(function () {
    Route::middleware('not.tab_blocked')->group(function () {
        Route::get('/', [LocalJudgeController::class, 'index'])->name('index');
        Route::get('/problem/{id}', [LocalJudgeController::class, 'show'])->whereNumber('id')->name('show');
        Route::get('/problem/{problemId}/pdf', [JudgeProblemMediaController::class, 'showPdf'])
            ->whereNumber('problemId')
            ->name('problem.pdf');
        Route::post('/submit', [LocalJudgeController::class, 'submit'])->middleware('throttle:10,1')->name('submit');
    });
    Route::post('/problems/violation', [JudgeProblemViolationController::class, 'store'])
        ->middleware('auth')
        ->name('problems.violation');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/problems/create', [LocalJudgeController::class, 'createProblem'])->name('admin.problems.create');
        Route::post('/problems/store', [LocalJudgeController::class, 'storeProblem'])->name('admin.problems.store');
        Route::post('/problems/import', [LocalJudgeController::class, 'importProblem'])->middleware('throttle:5,1')->name('admin.problems.import');
        Route::post('/problems/import-pdf-url', [UvaPdfContestImportController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('admin.problems.importPdfUrl');
        Route::post('/problems/import-local-file', [LocalFileProblemImportController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('admin.problems.importLocalFile');
        Route::get('/problems/{id}/edit', [LocalJudgeController::class, 'editProblem'])
            ->whereNumber('id')
            ->name('problems.edit');
        Route::match(['put', 'patch'], '/problems/{id}', [LocalJudgeController::class, 'updateProblem'])
            ->whereNumber('id')
            ->name('problems.update');
        Route::delete('/problems/{id}', [LocalJudgeController::class, 'destroyProblem'])
            ->whereNumber('id')
            ->name('admin.problems.destroy');
        Route::post('/problems/media/images', [JudgeProblemMediaController::class, 'uploadImages'])
            ->name('admin.problems.media.images');
        Route::post('/problems/media/pdf', [JudgeProblemMediaController::class, 'uploadPdf'])
            ->name('admin.problems.media.pdf.upload');
        Route::post('/problems/media/pdf/generate', [JudgeProblemMediaController::class, 'generatePdf'])
            ->name('admin.problems.media.pdf.generate');
        Route::delete('/problems/{problemId}/media/pdf', [JudgeProblemMediaController::class, 'removePdf'])
            ->whereNumber('problemId')
            ->name('admin.problems.media.pdf.remove');
        Route::get('/submissions', [LocalJudgeController::class, 'allSubmissions'])->name('admin.submissions');
        Route::get('/submissions/{submission}', [LocalJudgeController::class, 'showSubmission'])
            ->whereNumber('submission')
            ->name('admin.submissions.show');
    });
});

/*
|--------------------------------------------------------------------------
| Lab Tasks & Local File Distribution Routes (.pkt Support)
|--------------------------------------------------------------------------
*/
Route::middleware('not.tab_blocked')->group(function () {
    Route::get('/labs', [LabTaskController::class, 'index'])->name('labs.index');
    Route::get('/labs/{id}/download', [LabTaskController::class, 'download'])->name('labs.download');
});
Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/labs/upload', [LabTaskController::class, 'store'])->name('labs.store');
    Route::delete('/labs/{id}', [LabTaskController::class, 'destroy'])->name('labs.destroy');
});

/*
|--------------------------------------------------------------------------
| Student Submissions & Instructor Evaluation Routes
|--------------------------------------------------------------------------
*/
Route::middleware('not.tab_blocked')->group(function () {
    Route::get('/submit', [SubmissionController::class, 'create'])->name('submissions.create');
    Route::get('/labs/submit', [SubmissionController::class, 'create'])->name('labs.submit');
    Route::post('/submit', [LabTaskController::class, 'storeSubmission'])->name('submissions.store');
    Route::post('/submissions/submit', [LabTaskController::class, 'storeSubmission']);
});
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/admin/submissions/{id}/download', [SubmissionController::class, 'download'])->name('submissions.download');
    Route::get('/admin/tasks/{id}/download-all', [SubmissionController::class, 'batchDownload'])
        ->name('admin.tasks.downloadAll');
});

/*
|--------------------------------------------------------------------------
| Live Activity Logs API Route (Offline LAN Polling - Zero WebSockets)
|--------------------------------------------------------------------------
*/
Route::get('/api/activities/stream', function (Request $request) {
    $limit = min((int) $request->query('limit', 15), 50);
    $logs = ActivityLog::recent($limit)->get();

    return response()->json([
        'latest_id' => ActivityLog::max('id') ?? 0,
        'count' => $logs->count(),
        'activities' => $logs->map(function ($log) {
            return [
                'id' => $log->id,
                'client_ip' => $log->client_ip,
                'action' => $log->action,
                'details' => $log->details,
                'status' => $log->status,
                'category' => $log->category,
                'icon' => $log->icon,
                'time' => $log->formatted_time,
                'date' => $log->created_at ? $log->created_at->format('M d, Y h:i A') : '',
            ];
        }),
    ]);
})->middleware(['auth', 'admin'])->name('activities.stream');

/*
|--------------------------------------------------------------------------
| Live Real-Time Telemetry & Workstation Heartbeat APIs
|--------------------------------------------------------------------------
*/
Route::get('/api/telemetry/live', [NavigationController::class, 'liveTelemetry'])
    ->middleware(['auth', 'admin'])
    ->name('telemetry.live');
Route::match(['get', 'post'], '/api/client/heartbeat', [NavigationController::class, 'clientHeartbeat'])->name('client.heartbeat');
