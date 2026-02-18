<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('home');
    })->name('home');

    Route::resource('events', EventController::class);
    Route::post('events/{event}/join', [EventController::class, 'join'])->name('events.join');
    Route::delete('events/{event}/leave', [EventController::class, 'leave'])->name('events.leave');
    
    // Chat
    Route::post('events/{event}/chat', [EventController::class, 'storeMessage'])->name('events.chat.store');
    
    // Bets
    Route::post('events/{event}/bets', [App\Http\Controllers\BetController::class, 'store'])->name('bets.store');
    Route::post('bets/{bet}/join', [App\Http\Controllers\BetController::class, 'join'])->name('bets.join');

    // Games
    Route::get('games', [GameController::class, 'index'])->name('games.index');
    Route::get('games/never', [GameController::class, 'never'])->name('games.never');
    Route::get('games/impostor', [GameController::class, 'impostor'])->name('games.impostor');
    Route::get('games/truth', [GameController::class, 'truth'])->name('games.truth');
    Route::get('games/would-you-rather', [App\Http\Controllers\GameController::class, 'wouldYouRather'])->name('games.would_you_rather');
    Route::get('games/charades', [App\Http\Controllers\GameController::class, 'charades'])->name('games.charades');
    
    // Ranking
    Route::get('ranking', [RankingController::class, 'index'])->name('ranking.index');
    
    // Profile
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('profile/{id?}', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('profile/{user}/rate', [ProfileController::class, 'rate'])->name('profile.rate');

    // Events & Bets
    Route::resource('events', EventController::class);
    Route::post('events/{event}/join', [EventController::class, 'join'])->name('events.join');
    Route::delete('events/{event}/leave', [EventController::class, 'leave'])->name('events.leave');
    Route::post('events/{event}/chat', [App\Http\Controllers\MessageController::class, 'store'])->name('events.chat.store');
    
    Route::post('events/{event}/bets', [App\Http\Controllers\BetController::class, 'store'])->name('bets.store');
    Route::post('bets/{bet}/join', [App\Http\Controllers\BetController::class, 'join'])->name('bets.join');
    Route::post('bets/{bet}/resolve', [App\Http\Controllers\BetController::class, 'resolve'])->name('bets.resolve');

    // Suggestions
    Route::get('suggestions', [App\Http\Controllers\SuggestionController::class, 'index'])->name('suggestions.index');
    Route::post('suggestions', [App\Http\Controllers\SuggestionController::class, 'store'])->name('suggestions.store');

    // Community
    Route::get('community', [App\Http\Controllers\UserController::class, 'index'])->name('community.index');

    // Roulette
    Route::get('roulette', [App\Http\Controllers\RouletteController::class, 'index'])->name('roulette.index');
    Route::post('roulette/spin', [App\Http\Controllers\RouletteController::class, 'spin'])->name('roulette.spin');

    // Shop
    Route::get('shop', [ShopController::class, 'index'])->name('shop.index');
    Route::post('shop/{item}/buy', [ShopController::class, 'purchase'])->name('shop.buy');
    Route::post('shop/{item}/equip', [ShopController::class, 'equip'])->name('shop.equip');
    Route::post('shop/{item}/unequip', [ShopController::class, 'unequip'])->name('shop.unequip');

    // Coins - Stripe
    Route::get('coins', [App\Http\Controllers\CoinsController::class, 'index'])->name('coins.index');
    Route::post('coins/checkout', [App\Http\Controllers\CoinsController::class, 'checkout'])->name('coins.checkout');
    Route::get('coins/success', [App\Http\Controllers\CoinsController::class, 'success'])->name('coins.success');

    // Premium
    Route::get('premium', [App\Http\Controllers\PremiumController::class, 'index'])->name('premium.index');
    Route::post('premium/checkout', [App\Http\Controllers\PremiumController::class, 'checkout'])->name('premium.checkout');
    Route::post('premium/redeem', [App\Http\Controllers\PremiumController::class, 'redeem'])->name('premium.redeem');
    Route::get('premium/success', [App\Http\Controllers\PremiumController::class, 'success'])->name('premium.success');

    // Admin Routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::delete('/users/{user}', [App\Http\Controllers\AdminController::class, 'destroyUser'])->name('users.destroy');
    });
});
