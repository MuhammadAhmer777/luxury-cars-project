<?php



use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


// ==========================================
// ALL CARS DATA
// ==========================================

$cars = [

    [
        'name' => 'Suzuki Alto',
        'slug' => 'suzuki-alto',
        'type' => 'Hatchback',
        'price' => 'Rs. 29.95–33.26 lakh',
        'image' => 'alto.jpg',
        'description' => 'A compact city car with practical features and economical everyday driving.'
    ],

    [
        'name' => 'Suzuki Cultus',
        'slug' => 'suzuki-cultus',
        'type' => 'Hatchback',
        'price' => 'Rs. 40.89–45.91 lakh',
        'image' => 'cultus.jpg',
        'description' => 'A practical hatchback with comfortable seating and a convenient design.'
    ],

    [
        'name' => 'Suzuki Swift',
        'slug' => 'suzuki-swift',
        'type' => 'Hatchback',
        'price' => 'Rs. 44.60–47.66 lakh',
        'image' => 'swift.jpg',
        'description' => 'A sporty hatchback with modern styling and a comfortable interior.'
    ],

    [
        'name' => 'Suzuki Every',
        'slug' => 'suzuki-every',
        'type' => 'Van',
        'price' => 'Rs. 29.12–29.65 lakh',
        'image' => 'every.jpg',
        'description' => 'A compact van with practical interior space and versatile utility.'
    ],

    [
        'name' => 'Toyota Yaris',
        'slug' => 'toyota-yaris',
        'type' => 'Sedan',
        'price' => 'Rs. 46.49–60.49 lakh',
        'image' => 'yaris.jpg',
        'description' => 'A modern sedan with comfortable seating and attractive styling.'
    ],

    [
        'name' => 'Toyota Corolla',
        'slug' => 'toyota-corolla',
        'type' => 'Sedan',
        'price' => 'Rs. 60.99–77.49 lakh',
        'image' => 'corolla.jpg',
        'description' => 'A popular sedan offering a spacious cabin and practical everyday comfort.'
    ],

    [
        'name' => 'Toyota Corolla Cross',
        'slug' => 'corolla-cross',
        'type' => 'SUV',
        'price' => 'Rs. 72.35–97.29 lakh',
        'image' => 'corolla-cross.jpg',
        'description' => 'A modern crossover combining SUV styling and useful cabin space.'
    ],

    [
        'name' => 'Toyota Fortuner',
        'slug' => 'toyota-fortuner',
        'type' => 'SUV',
        'price' => 'Rs. 1.24–2.05 crore',
        'image' => 'fortuner.jpg',
        'description' => 'A premium SUV with bold styling and a spacious interior.'
    ],

    [
        'name' => 'Toyota Hilux Revo',
        'slug' => 'hilux-revo',
        'type' => 'Pickup',
        'price' => 'Rs. 1.14–1.58 crore',
        'image' => 'hilux.jpg',
        'description' => 'A versatile pickup designed for utility and demanding journeys.'
    ],

    [
        'name' => 'Honda City',
        'slug' => 'honda-city',
        'type' => 'Sedan',
        'price' => 'Rs. 46.96–61.49 lakh',
        'image' => 'city.jpg',
        'description' => 'An elegant sedan with a comfortable cabin and practical features.'
    ],

    [
        'name' => 'Honda Civic',
        'slug' => 'honda-civic',
        'type' => 'Sedan',
        'price' => 'Rs. 84.99 lakh–1.01 crore',
        'image' => 'civic.jpg',
        'description' => 'A stylish sedan with a refined interior and modern design.'
    ],

    [
        'name' => 'Honda BR-V',
        'slug' => 'honda-brv',
        'type' => 'SUV',
        'price' => 'Rs. 64.29 lakh',
        'image' => 'brv.jpg',
        'description' => 'A practical family vehicle with flexible seating and useful space.'
    ],

    [
        'name' => 'Honda HR-V',
        'slug' => 'honda-hrv',
        'type' => 'SUV',
        'price' => 'Rs. 72.99–92.99 lakh',
        'image' => 'hrv.jpg',
        'description' => 'A modern SUV with attractive styling and convenient features.'
    ],

    [
        'name' => 'Kia Sportage',
        'slug' => 'kia-sportage',
        'type' => 'SUV',
        'price' => 'Rs. 78.99 lakh–1.33 crore',
        'image' => 'sportage.jpg',
        'description' => 'A premium SUV with modern styling and comfortable seating.'
    ],

    [
        'name' => 'Haval H6',
        'slug' => 'haval-h6',
        'type' => 'SUV',
        'price' => 'Rs. 89.24 lakh–1.20 crore',
        'image' => 'haval.jpg',
        'description' => 'A modern SUV available in petrol and electrified variants.'
    ],

];


// ==========================================
// LOGIN & REGISTER ROUTES
// ==========================================

Route::middleware('guest')->group(function () {

    // LOGIN PAGE
    Route::get('/login', [AuthController::class, 'loginPage'])
        ->name('login');

    // LOGIN SUBMIT
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');


    // REGISTER PAGE
    Route::get('/register', [AuthController::class, 'registerPage'])
        ->name('register');

    // REGISTER SUBMIT
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});


// ==========================================
// AUTHENTICATED WEBSITE ROUTES
// ==========================================

Route::middleware('auth')->group(function () use ($cars) {


    // HOME PAGE
    Route::get('/', function () use ($cars) {

        return view('home', compact('cars'));

    })->name('home');


    // ALL CARS PAGE
    Route::get('/cars', function () use ($cars) {

        return view('cars', compact('cars'));

    })->name('cars');


    // CAR DETAILS PAGE
    Route::get('/cars/{slug}', function ($slug) use ($cars) {

        $car = collect($cars)->firstWhere('slug', $slug);

        if (!$car) {
            abort(404);
        }

        return view('car-details', compact('car'));

    })->name('cars.show');


    // ABOUT PAGE
    Route::get('/about', function () {

        return view('about');

    })->name('about');


    // CONTACT PAGE
    Route::get('/contact', function () {

        return view('contact');

    })->name('contact');


    // DASHBOARD
    Route::get('/dashboard', function () {

        return redirect()->route('home');

    })->name('dashboard');


    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


});
