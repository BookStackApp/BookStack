<?php
/**
 * Validation Lines
 * The following language lines contain the default error messages used by
 * the validator class. Some of these rules have multiple versions such
 * as the size rules. Feel free to tweak each of these messages here.
 */
return [

    // Standard laravel validation lines
    'accepted'             => ':attribute må aksepteres.',
    'active_url'           => ':attribute er ikke en gyldig URL.',
    'after'                => ':attribute må være en dato etter :date.',
    'alpha'                => ':attribute kan bare inneholde bokstaver.',
    'alpha_dash'           => ':attribute kan bare inneholde bokstaver, tall, bindestreker og understreker.',
    'alpha_num'            => ':attribute kan bare inneholde bokstaver og tall.',
    'array'                => ':attribute må være en liste.',
    'backup_codes'         => 'Den angitte koden er ikke gyldig, eller er allerede benyttet.',
    'base64_uri_mime'      => ':attribute må være en gyldig base64-URI med data av MIME-typen :mime.',
    'before'               => ':attribute må være en dato før :date.',
    'between'              => [
        'numeric' => ':attribute må være mellom :min og :max.',
        'file'    => ':attribute må være mellom :min og :max kilobyte.',
        'string'  => ':attribute må være mellom :min og :max tegn.',
        'array'   => ':attribute må ha mellom :min og :max elementer.',
    ],
    'boolean'              => 'Feltet :attribute kan bare være sant eller usant.',
    'confirmed'            => 'Bekreftelsen av :attribute samsvarer ikke.',
    'current_password'     => 'Dette stemmer ikke med det nåværende passordet ditt.',
    'date'                 => ':attribute er ikke en gyldig dato.',
    'date_format'          => ':attribute samsvarer ikke med formatet :format.',
    'different'            => ':attribute og :other må være ulike.',
    'digits'               => ':attribute må ha :digits sifre.',
    'digits_between'       => ':attribute må ha mellom :min og :max sifre.',
    'email'                => ':attribute må være en gyldig e-postadresse.',
    'ends_with' => ':attribute må slutte med en av verdiene: :values',
    'file'                 => ':attribute må være en gyldig fil.',
    'filled'               => 'Feltet :attribute er påkrevd.',
    'gt'                   => [
        'numeric' => ':attribute må være større enn :value.',
        'file'    => ':attribute må være større enn :value kilobyte.',
        'string'  => ':attribute må være større enn :value tegn.',
        'array'   => ':attribute må ha flere enn :value elementer.',
    ],
    'gte'                  => [
        'numeric' => ':attribute må være større enn eller lik :value.',
        'file'    => ':attribute må være større enn eller lik :value kilobyte.',
        'string'  => ':attribute må være større enn eller lik :value tegn.',
        'array'   => ':attribute må ha :value elementer eller flere.',
    ],
    'exists'               => 'Den valgte verdien for :attribute er ugyldig.',
    'image'                => ':attribute må være et bilde.',
    'image_extension'      => ':attribute må ha et støttet filformat.',
    'in'                   => 'Den valgte verdien for :attribute er ugyldig.',
    'integer'              => ':attribute må være et heltall',
    'ip'                   => ':attribute må være en gyldig IP-adresse.',
    'ipv4'                 => ':attribute må være en gyldig IPv4-adresse.',
    'ipv6'                 => ':attribute må være en gyldig IPv6-adresse.',
    'json'                 => ':attribute må være en gyldig JSON-tekststreng.',
    'lt'                   => [
        'numeric' => ':attribute må være mindre enn :value.',
        'file'    => ':attribute må være mindre enn :value kilobyte.',
        'string'  => ':attribute må være mindre enn :value tegn.',
        'array'   => ':attribute må ha færre enn :value elementer.',
    ],
    'lte'                  => [
        'numeric' => ':attribute må være mindre enn eller lik :value.',
        'file'    => ':attribute må være mindre enn eller lik :value kilobyte.',
        'string'  => ':attribute må være mindre enn eller lik :value tegn.',
        'array'   => ':attribute må ha :value elementer eller færre.',
    ],
    'max'                  => [
        'numeric' => ':attribute kan ikke være større enn :max.',
        'file'    => ':attribute kan ikke være større enn :max kilobyte.',
        'string'  => ':attribute kan ikke være større enn :max tegn.',
        'array'   => ':attribute kan ikke inneholde flere enn :max elementer.',
    ],
    'mimes'                => ':attribute må være en fil av typen: :values.',
    'min'                  => [
        'numeric' => ':attribute må være minst :min.',
        'file'    => ':attribute må være minst :min kilobyte.',
        'string'  => ':attribute må være minst :min tegn.',
        'array'   => ':attribute må ha minst :min elementer.',
    ],
    'not_in'               => 'Den valgte verdien for :attribute er ugyldig.',
    'not_regex'            => 'Formatet på :attribute er ugyldig.',
    'numeric'              => ':attribute må være et tall.',
    'regex'                => 'Formatet på :attribute er ugyldig.',
    'required'             => 'Feltet :attribute er påkrevd.',
    'required_if'          => 'Feltet :attribute er påkrevd når :other er :value.',
    'required_with'        => 'Feltet :attribute er påkrevd når :values er tilgjengelig.',
    'required_with_all'    => 'Feltet :attribute er påkrevd når :values er tilgjengelig',
    'required_without'     => 'Feltet :attribute er påkrevd når :values ikke er tilgjengelig.',
    'required_without_all' => 'Feltet :attribute er påkrevd når ingen av :values er tilgjengelige.',
    'same'                 => ':attribute og :other må samsvare.',
    'safe_url'             => 'Den angitte lenken kan være farlig.',
    'size'                 => [
        'numeric' => ':attribute må være :size.',
        'file'    => ':attribute må være :size kilobyte.',
        'string'  => ':attribute må være :size tegn.',
        'array'   => ':attribute må inneholde :size elementer.',
    ],
    'string'               => ':attribute må være en tekststreng.',
    'timezone'             => ':attribute må være en tidssone.',
    'totp'                 => 'Den angitte koden er ikke gyldig eller har utløpt.',
    'unique'               => ':attribute er allerede tatt.',
    'url'                  => 'Formatet på :attribute er ugyldig.',
    'uploaded'             => 'Filen kunne ikke lastes opp. Tjeneren støtter ikke filer av denne størrelsen.',

    'zip_file' => ':attribute må vise til en fil i ZIP-filen.',
    'zip_file_size' => 'Filen :attribute kan ikke være større enn :size MB.',
    'zip_file_mime' => ':attribute må vise til en fil av typen :validTypes, men fant :foundType.',
    'zip_model_expected' => 'Forventet dataobjekt, men fant «:type».',
    'zip_unique' => ':attribute må være unik for objekttypen i ZIP-filen.',
    'zip_files_total_size' => 'Den samlede størrelsen på alle filene i importen kan ikke være mer enn :size MB',

    // Custom validation lines
    'custom' => [
        'password-confirm' => [
            'required_with' => 'passordbekreftelse er påkrevd',
        ],
    ],

    // Custom validation attributes
    'attributes' => [],
];
