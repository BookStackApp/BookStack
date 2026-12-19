<?php
/**
 * Validation Lines
 * The following language lines contain the default error messages used by
 * the validator class. Some of these rules have multiple versions such
 * as the size rules. Feel free to tweak each of these messages here.
 */
return [

    // Standard laravel validation lines
    'accepted'             => ':attribute må aksepterast.',
    'active_url'           => ':attribute er ikkje ein gyldig URL.',
    'after'                => ':attribute må vere ein dato etter :date.',
    'alpha'                => ':attribute kan berre innehalde bokstavar.',
    'alpha_dash'           => ':attribute kan berre innehalde bokstavar, tal, bindestrekar og understrekar.',
    'alpha_num'            => ':attribute kan berre innehalde bokstavar og tal.',
    'array'                => ':attribute må vere ei liste.',
    'backup_codes'         => 'Den oppgjevne koden er ikkje gyldig, eller er allereie brukt.',
    'base64_uri_mime'      => ':attribute må vere ein gyldig base64-URI med data av MIME-typen :mime.',
    'before'               => ':attribute må vere ein dato før :date.',
    'between'              => [
        'numeric' => ':attribute må vere mellom :min og :max.',
        'file'    => ':attribute må vere mellom :min og :max kilobyte.',
        'string'  => ':attribute må vere mellom :min og :max teikn.',
        'array'   => ':attribute må ha mellom :min og :max element.',
    ],
    'boolean'              => 'Feltet :attribute kan berre vere sant eller usant.',
    'confirmed'            => 'Stadfestinga av :attribute samsvarer ikkje.',
    'current_password'     => 'Dette stemmer ikkje med det noverande passordet ditt.',
    'date'                 => ':attribute er ikkje ein gyldig dato.',
    'date_format'          => ':attribute samsvarer ikkje med formatet :format.',
    'different'            => ':attribute og :other må vere ulike.',
    'digits'               => ':attribute må vere :digits siffer.',
    'digits_between'       => ':attribute må ha mellom :min og :max siffer.',
    'email'                => ':attribute må vere ei gyldig e-postadresse.',
    'ends_with' => ':attribute må slutte med ein av verdiane: :values',
    'file'                 => ':attribute må vere ei gyldig fil.',
    'filled'               => 'Feltet :attribute er påkravd.',
    'gt'                   => [
        'numeric' => ':attribute må vere større enn :value.',
        'file'    => ':attribute må vere større enn :value kilobyte.',
        'string'  => ':attribute må vere større enn :value teikn.',
        'array'   => ':attribute må ha fleire enn :value element.',
    ],
    'gte'                  => [
        'numeric' => ':attribute må vere større enn eller lik :value.',
        'file'    => ':attribute må vere større enn eller lik :value kilobyte.',
        'string'  => ':attribute må vere større enn eller lik :value teikn.',
        'array'   => ':attribute må ha :value element eller fleire.',
    ],
    'exists'               => 'Den valde verdien for :attribute er ugyldig.',
    'image'                => ':attribute må vere eit bilete.',
    'image_extension'      => ':attribute må ha eit støtta filformat.',
    'in'                   => 'Den valde verdien for :attribute er ugyldig.',
    'integer'              => ':attribute må vere eit heiltal',
    'ip'                   => ':attribute må vere ei gyldig IP-adresse.',
    'ipv4'                 => ':attribute må vere ei gyldig IPv4-adresse.',
    'ipv6'                 => ':attribute må vere ei gyldig IPv6-adresse.',
    'json'                 => ':attribute må vere ein gyldig JSON-tekststreng.',
    'lt'                   => [
        'numeric' => ':attribute må vere mindre enn :value.',
        'file'    => ':attribute må vere mindre enn :value kilobyte.',
        'string'  => ':attribute må vere mindre enn :value teikn.',
        'array'   => ':attribute må ha færre enn :value element.',
    ],
    'lte'                  => [
        'numeric' => ':attribute må vere mindre enn eller lik :value.',
        'file'    => ':attribute må vere mindre enn eller lik :value kilobyte.',
        'string'  => ':attribute må vere mindre enn eller lik :value teikn.',
        'array'   => ':attribute må ha :value element eller færre.',
    ],
    'max'                  => [
        'numeric' => ':attribute kan ikkje vere større enn :max.',
        'file'    => ':attribute kan ikkje vere større enn :max kilobyte.',
        'string'  => ':attribute kan ikkje vere større enn :max teikn.',
        'array'   => ':attribute kan ikkje innehalde fleire enn :max element.',
    ],
    'mimes'                => ':attribute må vere ei fil av typen: :values.',
    'min'                  => [
        'numeric' => ':attribute må vere minst :min.',
        'file'    => ':attribute må vere minst :min kilobyte.',
        'string'  => ':attribute må vere minst :min teikn.',
        'array'   => ':attribute må ha minst :min element.',
    ],
    'not_in'               => 'Den valde verdien for :attribute er ugyldig.',
    'not_regex'            => 'Formatet på :attribute er ugyldig.',
    'numeric'              => ':attribute må vere eit tal.',
    'regex'                => 'Formatet på :attribute er ugyldig.',
    'required'             => 'Feltet :attribute er påkravd.',
    'required_if'          => 'Feltet :attribute er påkravd når :other er :value.',
    'required_with'        => 'Feltet :attribute er påkravd når :values er tilgjengeleg.',
    'required_with_all'    => 'Feltet :attribute er påkravd når :values er tilgjengeleg',
    'required_without'     => 'Feltet :attribute er påkravd når :values ikkje er tilgjengeleg.',
    'required_without_all' => 'Feltet :attribute er påkravd når ingen av :values er tilgjengelege.',
    'same'                 => ':attribute og :other må samsvare.',
    'safe_url'             => 'Den oppgjevne lenkja kan vere farleg.',
    'size'                 => [
        'numeric' => ':attribute må vere :size.',
        'file'    => ':attribute må vere :size kilobyte.',
        'string'  => ':attribute må vere :size teikn.',
        'array'   => ':attribute må innehalde :size element.',
    ],
    'string'               => ':attribute må vere ein tekststreng.',
    'timezone'             => ':attribute må vere ei tidssone.',
    'totp'                 => 'Den oppgjevne koden er ikkje gyldig eller har gått ut.',
    'unique'               => ':attribute er allereie teke.',
    'url'                  => 'Formatet på :attribute er ugyldig.',
    'uploaded'             => 'Fila kunne ikkje lastast opp. Tenaren støttar ikkje filer av denne storleiken.',

    'zip_file' => ':attribute må vise til ei fil i ZIP-fila.',
    'zip_file_size' => 'Fila :attribute kan ikkje vere større enn :size MB.',
    'zip_file_mime' => ':attribute må vise til ei fil av typen :validTypes, men fann :foundType.',
    'zip_model_expected' => 'Forventa dataobjekt, men fann «:type».',
    'zip_unique' => ':attribute må vere unik for objekttypen i ZIP-fila.',
    'zip_files_total_size' => 'Den samla storleiken på alle filene i importen kan ikkje vere større enn :size MB',

    // Custom validation lines
    'custom' => [
        'password-confirm' => [
            'required_with' => 'passordstadfesting er påkravd',
        ],
    ],

    // Custom validation attributes
    'attributes' => [],
];
