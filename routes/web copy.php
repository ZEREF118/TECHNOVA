<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

$contacts = [
    0 => [
        'id' => 1,
        'name' => 'John',
        'email' => 'john@gmail.com',
        'phone' => '123456789'
    ],
    1 => [
        'id' => 2,
        'name' => 'Mary',
        'email' => 'mary@gmail.com',
        'phone' => '987654321'
    ],
    2 => [
        'id' => 3,
        'name' => 'Peter',
        'email' => 'peter@gmail.com',
        'phone' => '123456789'
    ]
];



//http://localhost:8000/contacts GET
Route::get('/contacts', function () use ($contacts) {
    return view('contacts.index', ['contacts_list' => $contacts]);
});


//http://localhost:8000/contacts/create GET
Route::get('/contacts/create', function () {
    return view('contacts.create');
});


//http://localhost:8000/contacts/{id} GET
Route::get('/contacts/{id}', function ($id) use ($contacts) {
    return view('contacts.show', ['contact' => $contacts[$id]]);
});

//http://localhost:8000/contacts/edit/{id} GET
Route::get('/contacts/edit/{id}', function ($id) use ($contacts) {
    return view('contacts.edit', ['edited_contact' => $contacts[$id]]);
});

//http://localhost:8000/contacts POST
Route::post('/contacts', function (Request $request) use ($contacts) {
    $contacts[] = [
        'id' => count($contacts) + 1,
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone
    ];
    return view('contacts.index', ['contacts_list' => $contacts]);
});

//http://localhost:8000/contacts PUT
Route::put('/contacts/{id}', function (Request $request, $id) {
    $id = $id - 1;
    $contacts[$id]['name'] = $request->name;
    $contacts[$id]['email'] = $request->email;
    $contacts[$id]['phone'] = $request->phone;
    return view('contacts.index', ['contacts_list' => $contacts]);
});

//http://localhost:8000/contacts PATCH
Route::patch('/contacts/{id}', function (Request $request, $id) {
    $id = $id - 1;
    $contacts[$id]['name'] = $request->name;
    $contacts[$id]['email'] = $request->email;
    $contacts[$id]['phone'] = $request->phone;
    return view('contacts.index', ['contacts_list' => $contacts]);
});

//http://localhost:8000/contacts DELETE
Route::delete('/contacts/{id}', function ($id) use ($contacts) {
    unset($contacts[$id - 1]);
    return view('contacts.index', ['contacts_list' => $contacts]);
});


/*
route::get('/contacts', function () {
    return view('contacts.index');
})->name('contacts.index');

Route::get('/contacts/create', function () {
    return view('contacts.create');
})->name('contacts.create');

Route::post('/contacts', function () {
    return view('contacts.index');
})->name('contacts.store');

Route::get('/contacts/{id}', function ($id) {
    return view('contacts.show', ['id' => $id]);
})->name('contacts.show');

Route::get('/contacts/{id}/edit', function ($id) {
    return view('contacts.edit', ['id' => $id]);
})->name('contacts.edit');

Route::put('/contacts/{id}', function ($id) {
    return view('contacts.index');
})->name('contacts.update');

Route::delete('/contacts/{id}', function ($id) {
    return view('contacts.index');
})->name('contacts.destroy');

*/


/*

// Routes Publiques	
route::get('/', [BController::class, 'index'])->name('home');
route::get('/categories/{category}', [ContactController::class, 'category'])->name('category.show');
route::get('/posts/{id}', [ContactController::class, 'show'])->name('post.show');
route::get('/about', [ContactController::class, 'about'])->name('about');
route::get('/contact', [ContactController::class, 'contact'])->name('contact');
route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Routes Admin
Route::get('/admin', [ContactController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/posts', [ContactController::class, 'index'])->name('admin.posts.index');
Route::get('/admin/posts/create', [ContactController::class, 'create'])->name('admin.posts.create');        
Route::get('/admin/posts/{id}/edit', [ContactController::class, 'edit'])->name('admin.posts.edit');
Route::get('/admin/posts/{id}', [ContactController::class, 'show'])->name('admin.posts.show');
Route::post('/admin/posts', [ContactController::class, 'store'])->name('admin.posts.store');
Route::put('/admin/posts/{id}', [ContactController::class, 'update'])->name('admin.posts.update');
Route::delete('/admin/posts/{id}', [ContactController::class, 'destroy'])->name('admin.posts.destroy');

*/