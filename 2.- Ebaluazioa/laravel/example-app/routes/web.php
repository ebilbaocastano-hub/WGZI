<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Teams\TeamInvitationController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

//Route::inertia('/', 'Welcome')->name('home');

// Route::get('/', function () {
//     return 'Ongi etorri nire webgunera!';
// })->name('home');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/welcome/{name?}', [HomeController::class, 'welcome'])->name('welcome');

Route::get('contact', function () {
    return 'kontaktu orria';
});

/*Route::get('{n}', function($n) {

return 'Nire orriaren zenbakia: ' . $n . ' !';

});*/

Route::get('/posts/{category}/{id}', function (string $category, string $id) {
    return 'Kategoria: ' . $category . ', argitalpena: ' . $id;
})->whereNumber('id');

// Route::get('/welcome/{name?}', function (string $name = 'Gonbidatua') {
//     return 'Kaixo, ' . $name;
// });



Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');
    });

Route::middleware(['auth'])->group(function () {
    Route::post('invitations/{invitation}/accept', [TeamInvitationController::class, 'accept'])->name('invitations.accept');
    Route::delete('invitations/{invitation}', [TeamInvitationController::class, 'decline'])->name('invitations.decline');
});

require __DIR__.'/settings.php';
