<?php

Route::group(['prefix' => 'albums', 'as' => 'albums', 'namespace' => 'Album'], function () {
    Route::post('music-count', 'MusicCountValidation')->name('music-count');
});
