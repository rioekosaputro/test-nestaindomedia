<?php

return [
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'max' => [
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah digunakan.',

    'custom' => [
        'phone_number' => [
            'regex' => 'Nomor HP hanya boleh berisi angka (8-15 digit), boleh diawali +.',
        ],
    ],

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'phone_number' => 'nomor HP',
        'address' => 'alamat',
    ],
];
