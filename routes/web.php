<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

/*
Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/hello', function (){
    echo 'Hello World!';
}); */


Route::get("/",function()
{
    return view("welcome");
});


Route::get("/intro",function()
{
    $name="WADJA";
    $prenom="Norbert";
    $age="19";

    /*return view("intro",['name'=>$name,'age'=>$age,'prenom'=> $prenom]);*/
    return view("intro",compact("name"));
});

Route::get('/students',function()
{
    $students =[
        ['last_name'=>"WADJA",'first_name'=>"Norbert",'age'=>19],
        ['last_name'=>"DUPONT",'first_name'=>"Jean",'age'=>20],
        ['last_name'=>"MARTIN",'first_name'=>"Marie",'age'=>18],
        ['last_name'=>"DURAND",'first_name'=>"Paul",'age'=>21],
        ['last_name'=>"LEROY",'first_name'=>"Sophie",'age'=>22],
        ['last_name'=>"MOREAU",'first_name'=>"Luc",'age'=>19],
        ['last_name'=>"GIRARD",'first_name'=>"Emma",'age'=>20],
        ['last_name'=>"FLEURY",'first_name'=>"Antoine",'age'=>18],
        ['last_name'=>"ROUX",'first_name'=>"Camille",'age'=>21],
        ['last_name'=>"LEFEBVRE",'first_name'=>"Julien",'age'=>22],
        ['last_name'=>"LAMBERT",'first_name'=>"Chloe",'age'=>19],
        ['last_name'=>"GARNIER",'first_name'=>"Maxime",'age'=>20],
        ['last_name'=>"BOUCHER",'first_name'=>"Manon",'age'=>18],
        ['last_name'=>"RICHARD",'first_name'=>"Alexandre",'age'=>21],
        ['last_name'=>"LEGRAND",'first_name'=>"Clara",'age'=>22],
        ['last_name'=>"ROBIN",'first_name'=>"Mathieu",'age'=>19],
        ['last_name'=>"GUILLAUME",'first_name'=>"Laura",'age'=>20],
        ['last_name'=>"MARTINEZ",'first_name'=>"Nicolas",'age'=>18],
        ['last_name'=>"LECLERC",'first_name'=>"Sophie",'age'=>21],
        ['last_name'=>"GOMEZ",'first_name'=>"Benjamin",'age'=>22],
        ['last_name'=>"BERNARD",'first_name'=>"Hugo",'age'=>19],
        ['last_name'=>"DUBOIS",'first_name'=>"Alice",'age'=>20],

    ];
    #return view("students",compact("students"));
    return view("students",compact("students"));
});

require __DIR__.'/settings.php';
