<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\CommentsController;
use App\Http\Controllers\LikesController;
use App\Http\Controllers\MessagesController;
use App\Http\Controllers\JWTAuthController;
use App\Http\Middleware\JWTMiddleware;

Route::prefix('v1')->group(function(){
    //Handle auth
    Route::post('register', [JWTAuthController::class, 'register']);

    Route::post('login', [JWTAuthController::class, 'login']);

    //Menghandle posts
    Route::middleware(JWTMiddleWare::class)->prefix('posts')->group(function(){
        Route::get('/', [PostsController::class, 'index']); //mengambil semua data.
        Route::post('/', [PostsController::class, 'store']); //menyimpan data
        Route::get('{id}', [PostsController::class, 'show']); //mengambil detail data by id
        Route::put('{id}', [PostsController::class, 'update']); //mengupdate data
        Route::delete('{id}', [PostsController::class, 'destroy']); //menghapus data
    });

    //Menghandle Comment
    Route::middleware(JWTMiddleWare::class)->prefix('comments')->group(function(){
        Route::post('/', [CommentsController::class, 'store']); //Simpan komentar baru
        Route::delete('{id}', [CommentsController::class, 'destroy']); //Hapus komentar    
    });

    //Menghandle likes
    Route::middleware(JWTMiddleWare::class)->prefix('likes')->group(function(){
        Route::post('/', [LikesController::class, 'store']); //Simpan like baru
        Route::delete('{id}', [LikesController::class, 'destroy']); //Hapus like    
    });

    //Menghandle message
    Route::middleware(JWTMiddleWare::class)->prefix('messages')->group(function(){
        Route::post('/', [MessagesController::class, 'store']); //kirim pesan atau simpan data
        Route::get('{id}', [MessagesController::class, 'show']); //lihat detail pesan by id
        Route::get('/getMessages/{user_id}', [MessagesController::class, 'getMessages']); //lihat pesan masuk berdasarkan user_id
        Route::delete('{id}', [MessagesController::class, 'destroy']); //menghapus pesan
    });
});
