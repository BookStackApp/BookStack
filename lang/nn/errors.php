<?php
/**
 * Text shown in error messaging.
 */
return [

    // Permissions
    'permission' => 'Du har ikkje tilgang til å sjå denne sida.',
    'permissionJson' => 'Du har ikkje løyve til å utføre denne handlinga.',

    // Auth
    'error_user_exists_different_creds' => 'Ein konto med :email finst allereie, men har andre opplysingar.',
    'auth_pre_register_theme_prevention' => 'Brukarkontoen kunne ikkje registrerast med dei oppgitte opplysingane',
    'email_already_confirmed' => 'E-posten er allereie stadfesta. Prøv å logge inn.',
    'email_confirmation_invalid' => 'Denne stadfestingskoden er allereie brukt eller utgått. Prøv å registrere deg på nytt.',
    'email_confirmation_expired' => 'Stadfestingskoden er utgått. Ein ny e-post er sendt.',
    'email_confirmation_awaiting' => 'Du må stadfeste e-postadressa for denne kontoen.',
    'ldap_fail_anonymous' => 'LDAP kan ikkje brukast med anonym tilgang for denne tenaren.',
    'ldap_fail_authed' => 'LDAP-tilgang mislukkast med oppgjeven DN',
    'ldap_extension_not_installed' => 'PHP-modulen for LDAP er ikkje installert.',
    'ldap_cannot_connect' => 'Klarer ikkje å kople til LDAP på denne adressa',
    'saml_already_logged_in' => 'Allereie innlogga',
    'saml_no_id' => 'ID-verdien fra det eksterne autentiseringssystemet, for denne brukeren, er tom',
    'saml_no_email_address' => 'Denne kontoinformasjonen finst ikkje i det eksterne autentiseringssystemet.',
    'saml_invalid_response_id' => 'Førespurnaden frå det eksterne autentiseringssystemet blir ikkje gjenkjend av ein prosess som er starta av denne applikasjonen. Å gå tilbake etter innlogging kan føre til dette problemet.',
    'saml_fail_authed' => 'Innlogging gjennom :system mislukkast. Fekk ikkje kontakt med autentiseringstenaren.',
    'oidc_already_logged_in' => 'Allereie innlogga',
    'oidc_no_id' => 'ID-verdien fra det eksterne autentiseringssystemet, for denne brukeren, er tom',
    'oidc_no_email_address' => 'Fann ikkje ei e-postadresse for denne brukaren i dataa frå det eksterne autentiseringssystemet',
    'oidc_fail_authed' => 'Innlogging med :system mislukkast. Systemet gav ikkje vellykka godkjenning',
    'social_no_action_defined' => 'Ingen handling er definert',
    'social_login_bad_response' => "Feilmelding motteken frå innloggingstenesta til :socialAccount: \n:error",
    'social_account_in_use' => 'Denne :socialAccount-kontoen er allereie registrert. Prøv å logge inn med alternativet :socialAccount.',
    'social_account_email_in_use' => 'E-posten :email er allereie i bruk. Har du allereie ein konto hos :socialAccount, kan du kople han til frå profilsida di.',
    'social_account_existing' => 'Denne :socialAccount-kontoen er allereie kopla til kontoen din.',
    'social_account_already_used_existing' => 'Denne :socialAccount-kontoen blir allereie brukt av ein annan.',
    'social_account_not_used' => 'Denne :socialAccount-kontoen er ikkje kopla til nokon konto. Kople han til i profilinnstillingane dine.',
    'social_account_register_instructions' => 'Har du ikkje ein konto her enno, kan du bruke alternativet :socialAccount for å registrere deg.',
    'social_driver_not_found' => 'Autentiseringstenesta for sosiale medium er ikkje installert',
    'social_driver_not_configured' => 'Innstillingane dine for :socialAccount er ikkje angitte.',
    'invite_token_expired' => 'Invitasjonslenkja er utgått. Du kan i staden prøve å tilbakestille passordet til kontoen din.',
    'login_user_not_found' => 'Fann ingen brukar for denne handlinga.',

    // System
    'path_not_writable' => 'Filstien :filePath tillèt ikkje filer. Sjekk filløyva i systemet.',
    'cannot_get_image_from_url' => 'Kan ikkje hente bilete frå :url',
    'cannot_create_thumbs' => 'Kan ikkje opprette miniatyrbilete. GD PHP er ikkje installert.',
    'server_upload_limit' => 'Vedlegget er for stort. Prøv med eit mindre vedlegg.',
    'server_post_limit' => 'Serveren kan ikkje ta i mot denne mengda med data. Prøv igjen med mindre data eller ei mindre fil.',
    'uploaded'  => 'Tenaren godtek ikkje filer som er så store.',

    // Drawing & Images
    'image_upload_error' => 'Biletet kunne ikkje lastast opp, prøv igjen',
    'image_upload_type_error' => 'Bileteformatet er ikkje støtta, prøv med eit anna format',
    'image_upload_replace_type' => 'Bileteerstatning må vere av same type',
    'image_upload_memory_limit' => 'Klarte ikkje å ta i mot bilete og lage miniatyrbilete grunna grenser knytt til systemet.',
    'image_thumbnail_memory_limit' => 'Klarte ikkje å lage miniatyrbilete grunna grenser knytt til systemet.',
    'image_gallery_thumbnail_memory_limit' => 'Klarte ikkje å lage miniatyrbilete grunna grenser knytt til systemet.',
    'drawing_data_not_found' => 'Teikningsdata kunne ikkje lastast. Det kan hende teikningsfila ikkje finst lenger, eller at du ikkje har løyve til å få tilgang til ho.',

    // Attachments
    'attachment_not_found' => 'Vedlegget vart ikkje funne',
    'attachment_upload_error' => 'Ein feil oppstod under opplasting av vedleggsfila',

    // Pages
    'page_draft_autosave_fail' => 'Kunne ikkje lagre utkastet. Sørg for at du er kopla til tenaren (har du nettilgang?)',
    'page_draft_delete_fail' => 'Kunne ikkje slette sideutkastet og hente det lagra innhaldet på noverande side',
    'page_custom_home_deletion' => 'Kan ikkje slette ei side som er sett som framside.',

    // Entities
    'entity_not_found' => 'Elementet vart ikkje funne',
    'bookshelf_not_found' => 'Hylla vart ikkje funnen',
    'book_not_found' => 'Boka vart ikkje funnen',
    'page_not_found' => 'Sida vart ikkje funnen',
    'chapter_not_found' => 'Kapitlet vart ikkje funne',
    'selected_book_not_found' => 'Den valde boka finst ikkje',
    'selected_book_chapter_not_found' => 'Den valde boka eller det valde kapitlet finst ikkje',
    'guests_cannot_save_drafts' => 'Gjester kan ikkje lagre utkast',

    // Users
    'users_cannot_delete_only_admin' => 'Du kan ikkje slette den einaste administratoren',
    'users_cannot_delete_guest' => 'Du kan ikkje slette gjestebrukaren (du kan slå av offentleg visning i staden)',
    'users_could_not_send_invite' => 'Kunne ikkje opprette brukaren fordi invitasjonse-posten ikkje vart send',

    // Roles
    'role_cannot_be_edited' => 'Denne rolla kan ikkje endrast',
    'role_system_cannot_be_deleted' => 'Denne systemrolla kan ikkje slettast',
    'role_registration_default_cannot_delete' => 'Du kan ikkje slette ei rolle som er sett som registreringsrolle (rolla nye kontoar får når dei registrerer seg)',
    'role_cannot_remove_only_admin' => 'Denne brukaren er den einaste som er tildelt administratorrolla. Tildel administratorrolla til ein annan brukar før du prøver å fjerne ho her.',

    // Comments
    'comment_list' => 'Det oppstod ein feil under henting av kommentarane.',
    'cannot_add_comment_to_draft' => 'Du kan ikkje leggje til kommentarar i eit utkast.',
    'comment_add' => 'Det oppstod ein feil då kommentaren skulle leggjast til eller oppdaterast.',
    'comment_delete' => 'Det oppstod ein feil under sletting av kommentaren.',
    'empty_comment' => 'Kan ikkje leggje til ein tom kommentar.',

    // Error pages
    '404_page_not_found' => 'Sida finst ikkje',
    'sorry_page_not_found' => 'Beklagar, sida du leitar etter vart ikkje funnen.',
    'sorry_page_not_found_permission_warning' => 'Viss du venta at denne sida skulle finnast, har du kanskje ikkje løyve til å sjå ho.',
    'image_not_found' => 'Bilete vart ikkje funne',
    'image_not_found_subtitle' => 'Orsak, biletefila vart ikkje funne.',
    'image_not_found_details' => 'Det kan sjå ut til at biletet du leiter etter er sletta.',
    'return_home' => 'Gå til heimesida',
    'error_occurred' => 'Ein feil oppstod',
    'app_down' => ':appName er nede for augneblinken',
    'back_soon' => 'Han kjem snart tilbake.',

    // Import
    'import_zip_cant_read' => 'Kunne ikkje lese ZIP-fila.',
    'import_zip_cant_decode_data' => 'Fann ikkje, eller kunne ikkje dekode, innhaldet i data.json i ZIP-fila.',
    'import_zip_no_data' => 'ZIP-fila inneheld ikkje forventa innhald i form av bøker, kapittel eller sider.',
    'import_zip_data_too_large' => 'Innhaldet i data.json i ZIP-fila er større enn den maksimale opplastingsstorleiken som er sett for applikasjonen.',
    'import_validation_failed' => 'Validering av ZIP-importen mislukkast med desse feila:',
    'import_zip_failed_notification' => 'Kunne ikkje importere ZIP-fila.',
    'import_perms_books' => 'Du manglar nødvendig løyve til å opprette bøker.',
    'import_perms_chapters' => 'Du manglar nødvendig løyve til å opprette kapittel.',
    'import_perms_pages' => 'Du manglar nødvendig løyve til å opprette sider.',
    'import_perms_images' => 'Du manglar nødvendig løyve til å opprette bilete.',
    'import_perms_attachments' => 'Du manglar nødvendig løyve til å opprette vedlegg.',

    // API errors
    'api_no_authorization_found' => 'Fann ikkje autorisasjonstoken i førespurnaden',
    'api_bad_authorization_format' => 'Fann eit autorisasjonstoken i førespurnaden, men formatet såg feil ut',
    'api_user_token_not_found' => 'Fann ingen samsvarande API-token for det oppgjevne autorisasjonstokenet',
    'api_incorrect_token_secret' => 'Den hemmelege verdien som er oppgjeven for API-tokenet som vart brukt, er feil',
    'api_user_no_api_permission' => 'Eigaren av API-tokenet som vart brukt, har ikkje løyve til å gjere API-kall',
    'api_user_guest_no_access' => 'Gjestekontoen kan ikke brukes til API-anrop da offentlig tilgang er deaktivert',
    'api_user_token_expired' => 'Autorisasjonstokenet som er brukt, har utløpt',
    'api_cookie_auth_only_get' => 'Berre GET-førespurnader er tillatne når API-et blir brukt med informasjonskapselbasert autentisering',

    // Settings & Maintenance
    'maintenance_test_email_failure' => 'Feil oppstod då ei test-e-post vart send:',

    // HTTP errors
    'http_ssr_url_no_match' => 'URL-en samsvarer ikkje med dei konfigurerte SSR-vertane',
];
