<?php

return [
    'required' => 'Please fill in your :attribute.',
    'email' => 'That doesn’t look like a valid email address.',
    
    'min' => [
        'numeric' => 'You must be at least :min years old to join Activit.',
        'string' => 'Your :attribute needs at least :min characters.',
    ],
    'max' => [
        'string' => 'Your :attribute can’t be longer than :max characters.',
    ],

    'confirmed' => 'Oops! Your :attribute confirmation doesn’t match.',
    'unique' => 'This :attribute is already taken. Try logging in!',
    'numeric' => 'The :attribute should be a number.',

    'custom' => [
        'age' => [
            'min' => 'Activit is for people aged 15 or older. 😉',
        ],
        'email' => [
            'unique' => 'This email is already in use. Want to log in instead?',
        ],
        'password' => [
            'confirmed' => 'Your passwords don’t match. Try again!',
        ],
    ],

    'attributes' => [
        'email' => 'email',
        'password' => 'password',
        'age' => 'age',
        'fname' => 'first name',
        'lname' => 'last name',
    ],
];
