<?php
/**
 * Text shown in error messaging.
 */
return [

    // Permissions
    'permission' => 'Du har ikke tilgang til å se denne siden.',
    'permissionJson' => 'Du har ikke tilgang til å utføre denne handlingen.',

    // Auth
    'error_user_exists_different_creds' => 'En konto med :email finnes allerede, men har andre opplysninger.',
    'auth_pre_register_theme_prevention' => 'Brukerkonto kunne ikke bli registrert for de angitte opplysningene',
    'email_already_confirmed' => 'E-posten er allerede bekreftet. Prøv å logge inn.',
    'email_confirmation_invalid' => 'Denne bekreftelseskoden er allerede brukt eller utløpt. Prøv å registrere deg på nytt.',
    'email_confirmation_expired' => 'Bekreftelseskoden er utløpt. En ny e-post er sendt.',
    'email_confirmation_awaiting' => 'Du må bekrefte e-posten for denne kontoen.',
    'ldap_fail_anonymous' => 'LDAP kan ikke brukes med anonym tilgang for denne tjeneren.',
    'ldap_fail_authed' => 'LDAP-tilgang feilet med angitt DN',
    'ldap_extension_not_installed' => 'PHP-modulen for LDAP er ikke installert.',
    'ldap_cannot_connect' => 'Klarer ikke koble til LDAP på denne adressen',
    'saml_already_logged_in' => 'Allerede logget inn',
    'saml_no_id' => 'The ID value from the external authentication system, for this user, is empty',
    'saml_no_email_address' => 'Denne kontoinformasjonen finnes ikke i det eksterne autentiseringssystemet.',
    'saml_invalid_response_id' => 'Forespørselen fra det eksterne autentiseringssystemet gjenkjennes ikke av en prosess som startes av dette programmet. Å navigere tilbake etter pålogging kan forårsake dette problemet.',
    'saml_fail_authed' => 'Innlogging gjennom :system feilet. Fikk ikke kontakt med autentiseringstjeneren.',
    'oidc_already_logged_in' => 'Allerede logget inn',
    'oidc_no_id' => 'The ID value from the external authentication system, for this user, is empty',
    'oidc_no_email_address' => 'Fant ikke en e-postadresse for denne brukeren i dataene fra det eksterne autentiseringssystemet',
    'oidc_fail_authed' => 'Innlogging ved hjelp av :system feilet, systemet ga ikke vellykket godkjenning',
    'social_no_action_defined' => 'Ingen handlinger er definert',
    'social_login_bad_response' => "Feilmelding mottatt fra innloggingstjenesten til :socialAccount: \n:error",
    'social_account_in_use' => 'Denne :socialAccount-kontoen er allerede registrert. Prøv å logge inn med alternativet :socialAccount.',
    'social_account_email_in_use' => 'E-posten :email er allerede i bruk. Har du allerede en konto hos :socialAccount, kan du koble den til fra profilsiden din.',
    'social_account_existing' => 'Denne :socialAccount-kontoen er allerede koblet til kontoen din.',
    'social_account_already_used_existing' => 'Denne :socialAccount-kontoen brukes allerede av en annen bruker.',
    'social_account_not_used' => 'Denne :socialAccount-kontoen er ikke koblet til noen konto. Koble den til i profilinnstillingene dine.',
    'social_account_register_instructions' => 'Har du ikke en konto her ennå, kan du bruke alternativet :socialAccount for å registrere deg.',
    'social_driver_not_found' => 'Autentiseringstjeneste fra sosiale medier er ikke installert',
    'social_driver_not_configured' => 'Innstillingene dine for :socialAccount er ikke angitt.',
    'invite_token_expired' => 'Invitasjonslenken har utløpt. Du kan i stedet prøve å tilbakestille passordet til kontoen din.',
    'login_user_not_found' => 'En bruker for denne handlingen ble ikke funnet.',

    // System
    'path_not_writable' => 'Filstien :filePath tillater ikke filer. Sjekk filtillatelsene i systemet.',
    'cannot_get_image_from_url' => 'Kan ikke hente bilde fra :url',
    'cannot_create_thumbs' => 'Kan ikke opprette miniatyrbilder. GD PHP er ikke installert.',
    'server_upload_limit' => 'Vedlegget er for stort. Prøv med et mindre vedlegg.',
    'server_post_limit' => 'Serveren kan ikke motta denne datamengden. Prøv igjen med mindre data eller en mindre fil.',
    'uploaded'  => 'Serveren godtar ikke filer som er så store.',

    // Drawing & Images
    'image_upload_error' => 'Bildet kunne ikke lastes opp, forsøk igjen.',
    'image_upload_type_error' => 'Bildeformatet støttes ikke, forsøk med et annet format.',
    'image_upload_replace_type' => 'Bildeerstatning må være av samme type',
    'image_upload_memory_limit' => 'Kunne ikke håndtere bildeopplasting og/eller lage miniatyrbilder på grunn av systemressursgrensen.',
    'image_thumbnail_memory_limit' => 'Kunne ikke opprette variasjoner i bildestørrelse på grunn av systemressursgrensen.',
    'image_gallery_thumbnail_memory_limit' => 'Kunne ikke opprette miniatyrbilder på grunn av systemressursgrensene.',
    'drawing_data_not_found' => 'Tegningsdata kunne ikke lastes. Det er mulig at tegningsfilen ikke finnes lenger, eller at du ikke har tillatelse til å få tilgang til den.',

    // Attachments
    'attachment_not_found' => 'Vedlegget ble ikke funnet',
    'attachment_upload_error' => 'Det oppstod en feil under opplasting av vedleggsfilen',

    // Pages
    'page_draft_autosave_fail' => 'Kunne ikke lagre utkastet, forsikre deg om at du er tilkoblet tjeneren (Har du nettilgang?)',
    'page_draft_delete_fail' => 'Kunne ikke slette sideutkastet og hente det lagrede innholdet på gjeldende side',
    'page_custom_home_deletion' => 'Kan ikke slette en side som er satt som forside.',

    // Entities
    'entity_not_found' => 'Elementet ble ikke funnet',
    'bookshelf_not_found' => 'Bokhyllen ble ikke funnet',
    'book_not_found' => 'Boken ble ikke funnet',
    'page_not_found' => 'Siden ble ikke funnet',
    'chapter_not_found' => 'Kapittelet ble ikke funnet',
    'selected_book_not_found' => 'Den valgte boken finnes ikke',
    'selected_book_chapter_not_found' => 'Den valgte boken eller det valgte kapittelet finnes ikke',
    'guests_cannot_save_drafts' => 'Gjester kan ikke lagre utkast',

    // Users
    'users_cannot_delete_only_admin' => 'Du kan ikke slette den eneste administratoren',
    'users_cannot_delete_guest' => 'Du kan ikke slette gjestebrukeren (du kan deaktivere offentlig visning i stedet)',
    'users_could_not_send_invite' => 'Kunne ikke opprette bruker fordi invitasjons-e-posten ikke kunne sendes',

    // Roles
    'role_cannot_be_edited' => 'Denne rollen kan ikke endres',
    'role_system_cannot_be_deleted' => 'Denne systemrollen kan ikke slettes',
    'role_registration_default_cannot_delete' => 'Du kan ikke slette en rolle som er satt som registreringsrolle (rollen nye kontoer får når de registrerer seg)',
    'role_cannot_remove_only_admin' => 'Denne brukeren er den eneste brukeren som er tildelt administratorrollen. Tilordne administratorrollen til en annen bruker før du prøver å fjerne den her.',

    // Comments
    'comment_list' => 'Det oppstod en feil under henting av kommentarene.',
    'cannot_add_comment_to_draft' => 'Du kan ikke legge til kommentarer i et utkast.',
    'comment_add' => 'Det oppstod en feil da kommentaren skulle legges til eller oppdateres.',
    'comment_delete' => 'Det oppstod en feil under sletting av kommentaren.',
    'empty_comment' => 'Kan ikke legge til en tom kommentar.',

    // Error pages
    '404_page_not_found' => 'Siden finnes ikke',
    'sorry_page_not_found' => 'Beklager, siden du leter etter ble ikke funnet.',
    'sorry_page_not_found_permission_warning' => 'Hvis du forventet at denne siden skulle eksistere, har du kanskje ikke tillatelse til å se den.',
    'image_not_found' => 'Bildet ble ikke funnet',
    'image_not_found_subtitle' => 'Beklager, bildefilen du ser etter ble ikke funnet.',
    'image_not_found_details' => 'Om du forventet at dette bildet skal eksistere, er det mulig det er slettet.',
    'return_home' => 'Gå til hovedsiden',
    'error_occurred' => 'Det oppstod en feil',
    'app_down' => ':appName er nede for øyeblikket',
    'back_soon' => 'Den vil snart være tilbake.',

    // Import
    'import_zip_cant_read' => 'Kunne ikke lese ZIP-filen.',
    'import_zip_cant_decode_data' => 'Kunne ikke finne og dekode innholdet i data.json i ZIP-filen.',
    'import_zip_no_data' => 'ZIP-filen inneholder ikke forventet innhold i form av bøker, kapitler eller sider.',
    'import_zip_data_too_large' => 'Innholdet i data.json i ZIP-filen overskrider maksimal opplastingsstørrelse som er satt for applikasjonen.',
    'import_validation_failed' => 'Validering av ZIP-importen feilet med disse feilene:',
    'import_zip_failed_notification' => 'Kunne ikke importere ZIP-fil.',
    'import_perms_books' => 'Du mangler nødvendige tillatelser for å opprette bøker.',
    'import_perms_chapters' => 'Du mangler de nødvendige tillatelsene for å opprette kapittel.',
    'import_perms_pages' => 'Du mangler nødvendige tillatelser for å opprette sider.',
    'import_perms_images' => 'Du mangler de nødvendige tillatelsene for å opprette bilder.',
    'import_perms_attachments' => 'Du mangler nødvendig tillatelse for å opprette vedlegg.',

    // API errors
    'api_no_authorization_found' => 'Ingen autorisasjonstoken ble funnet på forespørselen',
    'api_bad_authorization_format' => 'Det ble funnet et autorisasjonstoken på forespørselen, men formatet virket feil',
    'api_user_token_not_found' => 'Ingen samsvarende API-token ble funnet for det angitte autorisasjonstokenet',
    'api_incorrect_token_secret' => 'Hemmeligheten som er oppgitt for API-tokenet som ble brukt, er feil',
    'api_user_no_api_permission' => 'Eieren av API-tokenet som ble brukt, har ikke tillatelse til å foreta API-kall',
    'api_user_guest_no_access' => 'The guest account cannot be used for API calls while public access is disabled',
    'api_user_token_expired' => 'Autorisasjonstokenet som er brukt, har utløpt',
    'api_cookie_auth_only_get' => 'Bare GET-forespørsler er tillatt når API-et brukes med informasjonskapselbasert autentisering',

    // Settings & Maintenance
    'maintenance_test_email_failure' => 'Det oppstod en feil da en test-e-post ble sendt:',

    // HTTP errors
    'http_ssr_url_no_match' => 'URLen samsvarer ikke med de konfigurerte SSR-vertene',
];
