<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\CourseController;
use \App\Http\Controllers\CartContoller;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index'])
    ->name('welcome');

Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('courses/my-courses', [CourseController::class, 'myCourses'])->middleware('auth')->name('courses.myCourses');
Route::get('courses/show/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('courses-status/{course}/{lesson?}', [CourseController::class, 'status'])->name('courses.status');

Route::get('cart', [CartContoller::class, 'index'])->name('cart.index');

Route::get('checkout', [CheckoutController::class, 'index'])
    ->middleware(\App\Http\Middleware\CheckCartItems::class)
    ->name('checkout.index');

//Route::get('checkout/createPaypalOrder', [CheckoutController::class, 'createPaypalOrder'])->name('checkout.createPaypalOrder');
Route::post('checkout/createPaypalOrder', [CheckoutController::class, 'createPaypalOrder'])->name('checkout.createPaypalOrder');

Route::post('checkout/capturePaypalOrder', [CheckoutController::class, 'capturePaypalOrder'])->name('checkout.capturePaypalOrder');

Route::get('thank-you', function() {
    return view('thank-you');
})->name('thank-you');

Route::get('/prueba', function() {
//    $course = Course::first();
//    $sections = $course->sections()->with(['lessons' => function($query) {
//        $query->orderBy('position', 'asc');
//    }])->get();
//    $orderLessons = $sections->pluck('lessons')->collapse()->pluck('id');
//    return $orderLessons->search(9) + 1;
//    return Cart::instance('shopping')->content();
    dd(auth()->user()->courses_enrolled->contains(36));

});
