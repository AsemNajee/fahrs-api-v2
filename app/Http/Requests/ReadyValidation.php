<?php 

namespace App\Http\Requests;

class ReadyValidation {
    public const array NAME         = ['required', 'string', 'min:3', 'max:100'];
    public const array PASSWORD     = ['required', 'string', 'min:8', 'max:50'];
    public const array SPACE_TITLE  = ['required', 'string', 'min:1', 'max:255'];
    public const array POST_TITLE   = ['string', 'min:1', 'max:255'];
    public const array POST_CONTENT = ['required', 'string', 'min:1', 'max:1000'];
    public const array USER_SLUG    = ['required', 'string', 'regex:    /^[A-Za-z][A-Za-z0-9_]{1,50}$/'];
    public const array SPACE_SLUG   = ['required', 'string', 'regex:/^[A-Za-z][A-Za-z0-9_]{1,50}$/'];
    public const array PHOTO        = ['image', 'max:1024']; // only 1MB is the max size of the photo
}

