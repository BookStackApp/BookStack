<?php
/**
 * Activity text strings.
 * Is used for all the text within activity logs & notifications.
 */
return [

    // Pages
    'page_create'                 => 'opprettet side',
    'page_create_notification'    => 'Siden ble opprettet',
    'page_update'                 => 'oppdaterte side',
    'page_update_notification'    => 'Siden ble oppdatert',
    'page_delete'                 => 'slettet side',
    'page_delete_notification'    => 'Siden ble slettet',
    'page_restore'                => 'gjenopprettet side',
    'page_restore_notification'   => 'Siden ble gjenopprettet',
    'page_move'                   => 'flyttet side',
    'page_move_notification'      => 'Siden ble flyttet',

    // Chapters
    'chapter_create'              => 'opprettet kapittel',
    'chapter_create_notification' => 'Kapittelet ble opprettet',
    'chapter_update'              => 'oppdaterte kapittel',
    'chapter_update_notification' => 'Kapittelet ble oppdatert',
    'chapter_delete'              => 'slettet kapittel',
    'chapter_delete_notification' => 'Kapittelet ble slettet',
    'chapter_move'                => 'flyttet kapittel',
    'chapter_move_notification' => 'Kapittelet ble flyttet',

    // Books
    'book_create'                 => 'opprettet bok',
    'book_create_notification'    => 'Boken ble opprettet',
    'book_create_from_chapter'              => 'konverterte kapittelet til bok',
    'book_create_from_chapter_notification' => 'Kapittelet ble konvertert til en bok',
    'book_update'                 => 'oppdaterte bok',
    'book_update_notification'    => 'Boken ble oppdatert',
    'book_delete'                 => 'slettet bok',
    'book_delete_notification'    => 'Boken ble slettet',
    'book_sort'                   => 'sorterte bok',
    'book_sort_notification'      => 'Boken ble omsortert',

    // Bookshelves
    'bookshelf_create'            => 'opprettet hylle',
    'bookshelf_create_notification'    => 'Hyllen ble opprettet',
    'bookshelf_create_from_book'    => 'endret fra bok til hylle',
    'bookshelf_create_from_book_notification'    => 'Boken ble konvertert til en bokhylle',
    'bookshelf_update'                 => 'oppdaterte hylle',
    'bookshelf_update_notification'    => 'Hyllen ble oppdatert',
    'bookshelf_delete'                 => 'slettet hylle',
    'bookshelf_delete_notification'    => 'Hyllen ble slettet',

    // Revisions
    'revision_restore' => 'gjenopprettet revisjon',
    'revision_delete' => 'slettet revisjon',
    'revision_delete_notification' => 'Revisjonen ble slettet',

    // Favourites
    'favourite_add_notification' => '«:name» ble lagt til i dine favoritter',
    'favourite_remove_notification' => '«:name» ble fjernet fra dine favoritter',

    // Watching
    'watch_update_level_notification' => 'Overvåkingsinnstillingene ble oppdatert',

    // Auth
    'auth_login' => 'logget inn',
    'auth_register' => 'registrert som ny bruker',
    'auth_password_reset_request' => 'ba om tilbakestilling av passord',
    'auth_password_reset_update' => 'tilbakestilte brukerpassord',
    'mfa_setup_method' => 'konfigurerte MFA-metode',
    'mfa_setup_method_notification' => 'Flerfaktor-metoden ble konfigurert',
    'mfa_remove_method' => 'fjernet MFA-metode',
    'mfa_remove_method_notification' => 'Flerfaktor-metoden ble fjernet',

    // Settings
    'settings_update' => 'oppdaterte innstillinger',
    'settings_update_notification' => 'Innstillingene er oppdatert',
    'maintenance_action_run' => 'kjørte vedlikeholdshandling',

    // Webhooks
    'webhook_create' => 'opprettet webhook',
    'webhook_create_notification' => 'Webhook ble opprettet',
    'webhook_update' => 'oppdaterte webhook',
    'webhook_update_notification' => 'Webhook ble oppdatert',
    'webhook_delete' => 'slettet webhook',
    'webhook_delete_notification' => 'Webhook ble slettet',

    // Imports
    'import_create' => 'opprettet import',
    'import_create_notification' => 'Importen ble lastet opp',
    'import_run' => 'oppdaterte import',
    'import_run_notification' => 'Innholdet ble importert',
    'import_delete' => 'slettet import',
    'import_delete_notification' => 'Importen ble slettet',

    // Users
    'user_create' => 'opprettet bruker',
    'user_create_notification' => 'Brukeren ble opprettet',
    'user_update' => 'oppdaterte bruker',
    'user_update_notification' => 'Brukeren ble oppdatert',
    'user_delete' => 'slettet bruker',
    'user_delete_notification' => 'Brukeren ble fjernet',
    'user_mfa_reset' => 'tilbakestilte MFA for bruker',
    'user_mfa_reset_notification' => 'Metodene for flerfaktorautentisering er tilbakestilt',

    // API Tokens
    'api_token_create' => 'opprettet API-nøkkel',
    'api_token_create_notification' => 'API-token er opprettet',
    'api_token_update' => 'oppdaterte API-nøkkel',
    'api_token_update_notification' => 'API-token ble oppdatert',
    'api_token_delete' => 'slettet API-nøkkel',
    'api_token_delete_notification' => 'API-token ble slettet',

    // Roles
    'role_create' => 'opprettet rolle',
    'role_create_notification' => 'Rollen ble opprettet',
    'role_update' => 'oppdaterte rolle',
    'role_update_notification' => 'Rollen ble oppdatert',
    'role_delete' => 'slettet rolle',
    'role_delete_notification' => 'Rollen ble fjernet',

    // Recycle Bin
    'recycle_bin_empty' => 'tømte papirkurven',
    'recycle_bin_restore' => 'gjenopprettet fra papirkurven',
    'recycle_bin_destroy' => 'fjernet fra papirkurven',

    // Comments
    'commented_on'                => 'kommenterte på',
    'comment_create'              => 'la til kommentar',
    'comment_update'              => 'oppdaterte kommentar',
    'comment_delete'              => 'slettet kommentar',

    // Sort Rules
    'sort_rule_create' => 'opprettet sorteringsregel',
    'sort_rule_create_notification' => 'Sorteringsregelen ble opprettet',
    'sort_rule_update' => 'oppdaterte sorteringsregel',
    'sort_rule_update_notification' => 'Sorteringsregelen ble oppdatert',
    'sort_rule_delete' => 'slettet sorteringsregel',
    'sort_rule_delete_notification' => 'Sorteringsregelen ble slettet',

    // Other
    'permissions_update'          => 'oppdaterte tillatelser',
];
