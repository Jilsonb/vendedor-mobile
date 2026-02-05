<?php
use Illuminate\Auth\Access\AuthorizationException;

$this->renderable(function (AuthorizationException $e) {
    return response()->view('errors.403', [], 403);
});
