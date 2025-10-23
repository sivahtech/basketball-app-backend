
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminLeagueController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\LeagueController;
use App\Http\Controllers\User\DraftController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\Admin\PageController;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/test-api', function (Request $request) {
    return 'hello';
});

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register'])->name('register.custom');

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.custom');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Users Routes

    // Route::resource('users', UserController::class);

    Route::post('/users/update', [UserController::class, 'update'])->name('users.update');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/add', [UserController::class, 'add'])->name('users.add');
    Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
    
    Route::delete('admin/user-delete/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/all-pages', [AdminController::class, 'allpages'])->name('all.pages');
    Route::get('/create-page', [AdminController::class, 'addPage'])->name('create.page');
    Route::post('save-page', [PageController::class, 'savePage'])->name('save.page');
    Route::get('view-page/{id}', [PageController::class, 'PageView'])->name('view.page');
    Route::get('update-page/{id}', [PageController::class, 'updatePageView'])->name('update.page');
    Route::post('update-page-content', [PageController::class, 'updatePage'])->name('update.page.content');
    Route::delete('delete-page/{id}', [PageController::class, 'deletePage'])->name('delete.page');

});

Route::prefix('/admin/leagues')->middleware(['auth', 'admin'])->name('admin.leagues.')->group(function () {
    Route::get('/myadminleagues', [UserController::class, 'myadminLeagues'])->name('myadminleague');
    Route::get('/', [AdminLeagueController::class, 'index'])->name('index'); // list leagues user is in
    Route::get('/standing', [AdminLeagueController::class, 'standings'])->name('standing');
    Route::get('/{id}', [AdminLeagueController::class, 'show'])->name('show'); // view league details
    Route::get('/teams/{id}', [AdminLeagueController::class, 'teams'])->name('teams');
    Route::delete('teams-destroy/{id}/{leagueID}', [AdminLeagueController::class, 'destroyTeams'])->name('teams.destroy');
});

Route::get('/user/profile', [ProfileController::class, 'show'])->name('profile.show'); // /user/profile
Route::post('/user/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::get('user/settings', [ProfileController::class, 'settings'])->name('user.settings');
Route::post('user/change-password', [ProfileController::class, 'changePassword'])->name('userchange.password');

Route::middleware(['auth', 'user'])->group(function () {

    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    

    Route::prefix('user/leagues')->name('user.leagues.')->group(function () {

        Route::get('/my', [UserController::class, 'myLeagues'])->name('my');
        Route::get('/created', [LeagueController::class, 'myCreatedLeagues'])->name('created');
        Route::get('/', [LeagueController::class, 'index'])->name('index'); // list leagues user is in
        Route::get('/create', [LeagueController::class, 'createForm'])->name('create.form'); // show form
        Route::post('/create', [LeagueController::class, 'create'])->name('create'); // create new league
        Route::get('/standing', [LeagueController::class, 'standings'])->name('standing');
        Route::post('/{id}/join', [LeagueController::class, 'join'])->name('join'); // join league
        Route::get('/{id}', [LeagueController::class, 'show'])->name('show'); // view league details
        
        Route::get('/{league}/draft', [DraftController::class, 'start'])->name('draft.start');
        Route::get('/{league}/draft-front', [DraftController::class, 'draftfrontend'])->name('draft.frontend');
        // routes/api.php
        Route::post('/draft/status', [DraftController::class, 'status'])->name('draft.status');
        Route::post('/draft/pick', [DraftController::class, 'pick'])->name('draft.pick');
    });
    
});

Route::prefix('user')->name('user')->group(function () {
    
Route::get('/leader-board/{league_id}', [DraftController::class, 'LeaderBoardbyLeague'])->name('LeaderBoardbyLeague');
Route::get('/teams-scores/{league_id}', [DraftController::class, 'memberTeamsScores'])->name('memberTeamsScores');

});

Route::delete('/leagues/delete/{id}', [LeagueController::class, 'destroyLeague'])->name('destroy.league');

Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');

    return "All caches cleared successfully!";
}); // only logged-in users can access
