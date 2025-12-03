<?php 

use Illuminate\Support\Facades\Gate;
Gate::define('admin-actions', function($user){
    return $user->hasRole('admin');
});
