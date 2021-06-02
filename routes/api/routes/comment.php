<?php

Route::get('{comment}', 'CommentShowController')->name('show');
Route::patch('{comment}', 'CommentUpdateController')->name('update');
Route::delete('{comment}', 'CommentDeleteController')->name('delete');

Route::post('{comment}/like', 'CommentLikeController')->name('like');
Route::get('{comment}/children', 'CommentChildrenController')->name('children');
