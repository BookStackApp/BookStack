<?php
/**
 * Activity text strings.
 * Is used for all the text within activity logs & notifications.
 */
return [

    // Pages
    'page_create'                 => 'oppretta side',
    'page_create_notification'    => 'Sida vart oppretta',
    'page_update'                 => 'oppdaterte side',
    'page_update_notification'    => 'Sida vart oppdatert',
    'page_delete'                 => 'sletta side',
    'page_delete_notification'    => 'Sida vart sletta',
    'page_restore'                => 'gjenoppretta side',
    'page_restore_notification'   => 'Sida vart gjenoppretta',
    'page_move'                   => 'flytta side',
    'page_move_notification'      => 'Sida vart flytta',

    // Chapters
    'chapter_create'              => 'oppretta kapittel',
    'chapter_create_notification' => 'Kapitlet vart oppretta',
    'chapter_update'              => 'oppdaterte kapittel',
    'chapter_update_notification' => 'Kapitlet vart oppdatert',
    'chapter_delete'              => 'sletta kapittel',
    'chapter_delete_notification' => 'Kapitlet vart sletta',
    'chapter_move'                => 'flytta kapittel',
    'chapter_move_notification' => 'Kapitlet vart flytta',

    // Books
    'book_create'                 => 'oppretta bok',
    'book_create_notification'    => 'Boka vart oppretta',
    'book_create_from_chapter'              => 'konverterte kapittelet til bok',
    'book_create_from_chapter_notification' => 'Kapitlet vart konvertert til ei bok',
    'book_update'                 => 'oppdaterte bok',
    'book_update_notification'    => 'Boka vart oppdatert',
    'book_delete'                 => 'sletta bok',
    'book_delete_notification'    => 'Boka vart sletta',
    'book_sort'                   => 'sorterte bok',
    'book_sort_notification'      => 'Sorteringa vart endra',

    // Bookshelves
    'bookshelf_create'            => 'oppretta hylle',
    'bookshelf_create_notification'    => 'Hylla vart oppretta',
    'bookshelf_create_from_book'    => 'endra frå bok til hylle',
    'bookshelf_create_from_book_notification'    => 'Boka vart konvertert til ei bokhylle',
    'bookshelf_update'                 => 'oppdaterte hylle',
    'bookshelf_update_notification'    => 'Hylla vart oppdatert',
    'bookshelf_delete'                 => 'sletta hylle',
    'bookshelf_delete_notification'    => 'Hylla vart sletta',

    // Revisions
    'revision_restore' => 'gjenoppretta revisjon',
    'revision_delete' => 'sletta revisjon',
    'revision_delete_notification' => 'Revisjon sletta',

    // Favourites
    'favourite_add_notification' => '«:name» vart lagt til i dine favorittar',
    'favourite_remove_notification' => '«:name» vart fjerna frå dine favorittar',

    // Watching
    'watch_update_level_notification' => 'Overvakingsinnstillingane vart oppdatert',

    // Auth
    'auth_login' => 'logga inn',
    'auth_register' => 'registrert som ny brukar',
    'auth_password_reset_request' => 'ba om tilbakestilling av passord',
    'auth_password_reset_update' => 'tilbakestilte brukarpassord',
    'mfa_setup_method' => 'konfigurert MFA-metode',
    'mfa_setup_method_notification' => 'Fleirfaktor-metoden vart konfigurert',
    'mfa_remove_method' => 'fjerna MFA-metode',
    'mfa_remove_method_notification' => 'Fleirfaktor-metoden vart fjerna',

    // Settings
    'settings_update' => 'oppdaterte innstillingar',
    'settings_update_notification' => 'Innstillingane er oppdatert',
    'maintenance_action_run' => 'køyrde vedlikehaldshandling',

    // Webhooks
    'webhook_create' => 'oppretta webhook',
    'webhook_create_notification' => 'Webhook vart oppretta',
    'webhook_update' => 'oppdatert webhook',
    'webhook_update_notification' => 'Webhook vart oppdatert',
    'webhook_delete' => 'sletta webhook',
    'webhook_delete_notification' => 'Webhook vart sletta',

    // Imports
    'import_create' => 'oppretta import',
    'import_create_notification' => 'Importen er lasta opp',
    'import_run' => 'oppdaterte import',
    'import_run_notification' => 'Innhaldet er importert',
    'import_delete' => 'sletta import',
    'import_delete_notification' => 'Importen er sletta',

    // Users
    'user_create' => 'oppretta brukar',
    'user_create_notification' => 'Brukar vart oppretta',
    'user_update' => 'oppdaterte brukar',
    'user_update_notification' => 'Brukaren vart oppdatert',
    'user_delete' => 'sletta brukar',
    'user_delete_notification' => 'Brukaren vart fjerna',
    'user_mfa_reset' => 'tilbakestilte MFA for brukar',
    'user_mfa_reset_notification' => 'Metodane for fleirfaktorautentisering er tilbakestilte',

    // API Tokens
    'api_token_create' => 'oppretta API-nøkkel',
    'api_token_create_notification' => 'API-token er oppretta',
    'api_token_update' => 'oppdaterte API-nøkkel',
    'api_token_update_notification' => 'API-token oppdatert',
    'api_token_delete' => 'sletta API-nøkkel',
    'api_token_delete_notification' => 'API-token vart sletta',

    // Roles
    'role_create' => 'oppretta rolle',
    'role_create_notification' => 'Rolla vart oppretta',
    'role_update' => 'oppdatert rolle',
    'role_update_notification' => 'Rolla vart oppdatert',
    'role_delete' => 'sletta rolle',
    'role_delete_notification' => 'Rolla vart fjerna',

    // Recycle Bin
    'recycle_bin_empty' => 'tømde papirkorga',
    'recycle_bin_restore' => 'gjenoppretta frå papirkorga',
    'recycle_bin_destroy' => 'fjerna frå papirkorga',

    // Comments
    'commented_on'                => 'kommenterte på',
    'comment_create'              => 'lagt til kommentar',
    'comment_update'              => 'oppdatert kommentar',
    'comment_delete'              => 'sletta kommentar',

    // Sort Rules
    'sort_rule_create' => 'oppretta sorteringsregel',
    'sort_rule_create_notification' => 'Sorteringsregelen er oppretta',
    'sort_rule_update' => 'oppdaterte sorteringsregel',
    'sort_rule_update_notification' => 'Sorteringsregelen er oppdatert',
    'sort_rule_delete' => 'sletta sorteringsregel',
    'sort_rule_delete_notification' => 'Sorteringsregelen er sletta',

    // Other
    'permissions_update'          => 'oppdaterte løyve',
];
