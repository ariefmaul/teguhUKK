<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines (Bahasa Indonesia)
    |--------------------------------------------------------------------------
    |
    | Baris bahasa berikut berisi pesan error default yang digunakan oleh
    | class validator. Beberapa aturan memiliki beberapa versi seperti
    | aturan ukuran. Silakan sesuaikan pesan di bawah ini jika perlu.
    |
    */

    'accepted' => 'Bagian :attribute harus diterima.',
    'accepted_if' => 'Bagian :attribute harus diterima ketika :other adalah :value.',
    'active_url' => 'Bagian :attribute bukan URL yang valid.',
    'after' => 'Bagian :attribute harus berupa tanggal setelah :date.',
    'after_or_equal' => 'Bagian :attribute harus berupa tanggal setelah atau sama dengan :date.',
    'alpha' => 'Bagian :attribute hanya boleh berisi huruf.',
    'alpha_dash' => 'Bagian :attribute hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
    'alpha_num' => 'Bagian :attribute hanya boleh berisi huruf dan angka.',
    'any_of' => 'Bagian :attribute tidak valid.',
    'array' => 'Bagian :attribute harus berupa array.',
    'ascii' => 'Bagian :attribute hanya boleh berisi karakter alfanumerik byte-tunggal dan simbol.',
    'before' => 'Bagian :attribute harus berupa tanggal sebelum :date.',
    'before_or_equal' => 'Bagian :attribute harus berupa tanggal sebelum atau sama dengan :date.',
    'between' => [
        'array' => 'Bagian :attribute harus memiliki antara :min dan :max item.',
        'file' => 'Bagian :attribute harus berukuran antara :min dan :max kilobyte.',
        'numeric' => 'Bagian :attribute harus bernilai antara :min dan :max.',
        'string' => 'Bagian :attribute harus terdiri dari :min hingga :max karakter.',
    ],
    'boolean' => 'Bagian :attribute harus bernilai true atau false.',
    'can' => 'Bagian :attribute berisi nilai yang tidak diizinkan.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'contains' => 'Bagian :attribute harus mengandung nilai yang diperlukan.',
    'current_password' => 'Password salah.',
    'date' => 'Bagian :attribute bukan tanggal yang valid.',
    'date_equals' => 'Bagian :attribute harus berupa tanggal sama dengan :date.',
    'date_format' => 'Bagian :attribute tidak sesuai format :format.',
    'decimal' => 'Bagian :attribute harus memiliki :decimal tempat desimal.',
    'declined' => 'Bagian :attribute harus ditolak.',
    'declined_if' => 'Bagian :attribute harus ditolak ketika :other adalah :value.',
    'different' => 'Bagian :attribute dan :other harus berbeda.',
    'digits' => 'Bagian :attribute harus :digits digit.',
    'digits_between' => 'Bagian :attribute harus antara :min dan :max digit.',
    'dimensions' => 'Bagian :attribute memiliki dimensi gambar yang tidak valid.',
    'distinct' => 'Bagian :attribute memiliki nilai duplikat.',
    'doesnt_contain' => 'Bagian :attribute tidak boleh mengandung salah satu dari: :values.',
    'doesnt_end_with' => 'Bagian :attribute tidak boleh diakhiri dengan salah satu dari: :values.',
    'doesnt_start_with' => 'Bagian :attribute tidak boleh diawali dengan salah satu dari: :values.',
    'email' => 'Bagian :attribute harus berupa alamat email yang valid.',
    'encoding' => 'Bagian :attribute harus dikodekan dengan :encoding.',
    'ends_with' => 'Bagian :attribute harus diakhiri dengan salah satu dari: :values.',
    'enum' => ':attribute tidak valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'extensions' => 'Bagian :attribute harus memiliki salah satu ekstensi: :values.',
    'file' => 'Bagian :attribute harus berupa berkas.',
    'filled' => 'Bagian :attribute harus memiliki nilai.',
    'gt' => [
        'array' => 'Bagian :attribute harus memiliki lebih dari :value item.',
        'file' => 'Bagian :attribute harus lebih besar dari :value kilobyte.',
        'numeric' => 'Bagian :attribute harus lebih besar dari :value.',
        'string' => 'Bagian :attribute harus lebih panjang dari :value karakter.',
    ],
    'gte' => [
        'array' => 'Bagian :attribute harus memiliki :value item atau lebih.',
        'file' => 'Bagian :attribute harus lebih besar dari atau sama dengan :value kilobyte.',
        'numeric' => 'Bagian :attribute harus lebih besar dari atau sama dengan :value.',
        'string' => 'Bagian :attribute harus lebih panjang dari atau sama dengan :value karakter.',
    ],
    'hex_color' => 'Bagian :attribute harus berupa kode warna heksadesimal yang valid.',
    'image' => 'Bagian :attribute harus berupa gambar.',
    'in' => ':attribute yang dipilih tidak valid.',
    'in_array' => 'Bagian :attribute harus ada di :other.',
    'in_array_keys' => 'Bagian :attribute harus berisi setidaknya salah satu dari kunci: :values.',
    'integer' => 'Bagian :attribute harus berupa bilangan bulat.',
    'ip' => 'Bagian :attribute harus berupa alamat IP yang valid.',
    'ipv4' => 'Bagian :attribute harus berupa alamat IPv4 yang valid.',
    'ipv6' => 'Bagian :attribute harus berupa alamat IPv6 yang valid.',
    'json' => 'Bagian :attribute harus berupa string JSON yang valid.',
    'list' => 'Bagian :attribute harus berupa daftar.',
    'lowercase' => 'Bagian :attribute harus berupa huruf kecil.',
    'lt' => [
        'array' => 'Bagian :attribute harus memiliki kurang dari :value item.',
        'file' => 'Bagian :attribute harus kurang dari :value kilobyte.',
        'numeric' => 'Bagian :attribute harus kurang dari :value.',
        'string' => 'Bagian :attribute harus kurang dari :value karakter.',
    ],
    'lte' => [
        'array' => 'Bagian :attribute tidak boleh memiliki lebih dari :value item.',
        'file' => 'Bagian :attribute harus kurang dari atau sama dengan :value kilobyte.',
        'numeric' => 'Bagian :attribute harus kurang dari atau sama dengan :value.',
        'string' => 'Bagian :attribute harus kurang dari atau sama dengan :value karakter.',
    ],
    'mac_address' => 'Bagian :attribute harus berupa alamat MAC yang valid.',
    'max' => [
        'array' => 'Bagian :attribute tidak boleh memiliki lebih dari :max item.',
        'file' => 'Bagian :attribute tidak boleh lebih besar dari :max kilobyte.',
        'numeric' => 'Bagian :attribute tidak boleh lebih besar dari :max.',
        'string' => 'Bagian :attribute tidak boleh lebih panjang dari :max karakter.',
    ],
    'max_digits' => 'Bagian :attribute tidak boleh memiliki lebih dari :max digit.',
    'mimes' => 'Bagian :attribute harus berupa berkas dengan tipe: :values.',
    'mimetypes' => 'Bagian :attribute harus berupa berkas dengan tipe: :values.',
    'min' => [
        'array' => 'Bagian :attribute harus memiliki setidaknya :min item.',
        'file' => 'Bagian :attribute harus berukuran minimal :min kilobyte.',
        'numeric' => 'Bagian :attribute harus bernilai minimal :min.',
        'string' => 'Bagian :attribute harus memiliki minimal :min karakter.',
    ],
    'min_digits' => 'Bagian :attribute harus memiliki setidaknya :min digit.',
    'missing' => 'Bagian :attribute harus hilang.',
    'missing_if' => 'Bagian :attribute harus hilang ketika :other adalah :value.',
    'missing_unless' => 'Bagian :attribute harus hilang kecuali :other adalah :value.',
    'missing_with' => 'Bagian :attribute harus hilang ketika :values ada.',
    'missing_with_all' => 'Bagian :attribute harus hilang ketika :values ada.',
    'multiple_of' => 'Bagian :attribute harus kelipatan dari :value.',
    'not_in' => ':attribute yang dipilih tidak valid.',
    'not_regex' => 'Format bagian :attribute tidak valid.',
    'numeric' => 'Bagian :attribute harus berupa angka.',
    'password' => [
        'letters' => 'Bagian :attribute harus mengandung setidaknya satu huruf.',
        'mixed' => 'Bagian :attribute harus mengandung huruf besar dan huruf kecil.',
        'numbers' => 'Bagian :attribute harus mengandung setidaknya satu angka.',
        'symbols' => 'Bagian :attribute harus mengandung setidaknya satu simbol.',
        'uncompromised' => 'Bagian :attribute muncul dalam kebocoran data. Silakan gunakan :attribute lain.',
    ],
    'present' => 'Bagian :attribute harus tersedia.',
    'present_if' => 'Bagian :attribute harus tersedia ketika :other adalah :value.',
    'present_unless' => 'Bagian :attribute harus tersedia kecuali :other adalah :value.',
    'present_with' => 'Bagian :attribute harus tersedia ketika :values ada.',
    'present_with_all' => 'Bagian :attribute harus tersedia ketika :values ada.',
    'prohibited' => 'Bagian :attribute dilarang.',
    'prohibited_if' => 'Bagian :attribute dilarang ketika :other adalah :value.',
    'prohibited_if_accepted' => 'Bagian :attribute dilarang ketika :other diterima.',
    'prohibited_if_declined' => 'Bagian :attribute dilarang ketika :other ditolak.',
    'prohibited_unless' => 'Bagian :attribute dilarang kecuali :other berada dalam :values.',
    'prohibits' => 'Bagian :attribute melarang :other untuk hadir.',
    'regex' => 'Format bagian :attribute tidak valid.',
    'required' => 'Bagian :attribute wajib diisi.',
    'required_array_keys' => 'Bagian :attribute harus berisi entri untuk: :values.',
    'required_if' => 'Bagian :attribute wajib diisi ketika :other adalah :value.',
    'required_if_accepted' => 'Bagian :attribute wajib diisi ketika :other diterima.',
    'required_if_declined' => 'Bagian :attribute wajib diisi ketika :other ditolak.',
    'required_unless' => 'Bagian :attribute wajib diisi kecuali :other berada dalam :values.',
    'required_with' => 'Bagian :attribute wajib diisi ketika :values ada.',
    'required_with_all' => 'Bagian :attribute wajib diisi ketika :values ada.',
    'required_without' => 'Bagian :attribute wajib diisi ketika :values tidak ada.',
    'required_without_all' => 'Bagian :attribute wajib diisi ketika tidak ada :values hadir.',
    'same' => 'Bagian :attribute harus sama dengan :other.',
    'size' => [
        'array' => 'Bagian :attribute harus mengandung :size item.',
        'file' => 'Bagian :attribute harus berukuran :size kilobyte.',
        'numeric' => 'Bagian :attribute harus bernilai :size.',
        'string' => 'Bagian :attribute harus terdiri dari :size karakter.',
    ],
    'starts_with' => 'Bagian :attribute harus diawali dengan salah satu dari: :values.',
    'string' => 'Bagian :attribute harus berupa string.',
    'timezone' => 'Bagian :attribute harus zona waktu yang valid.',
    'unique' => ':attribute sudah digunakan.',
    'uploaded' => 'Bagian :attribute gagal diunggah.',
    'uppercase' => 'Bagian :attribute harus berupa huruf besar.',
    'url' => 'Bagian :attribute harus berupa URL yang valid.',
    'ulid' => 'Bagian :attribute harus berupa ULID yang valid.',
    'uuid' => 'Bagian :attribute harus berupa UUID yang valid.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Di sini Anda dapat menentukan pesan validasi kustom untuk atribut
    | menggunakan konvensi "attribute.rule" untuk menamai baris.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | Baris berikut digunakan untuk menukar placeholder atribut dengan
    | sesuatu yang lebih ramah pembaca seperti "Alamat E-Mail".
    |
    */

    'attributes' => [],

];
