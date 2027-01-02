<?php
/**
 * Authentication Language Lines
 * The following language lines are used during authentication for various
 * messages that we need to display to the user.
 */
return [

    'failed' => 'Disse opplysningene samsvarer ikke med det vi har registrert.',
    'throttle' => 'For mange forsøk, prøv igjen om :seconds sekunder.',
    'mfa_throttle' => 'For mange forsøk på flerfaktorbekreftelse. Prøv igjen om :seconds sekunder.',

    // Login & Register
    'sign_up' => 'Registrer deg',
    'log_in' => 'Logg inn',
    'log_in_with' => 'Logg inn med :socialDriver',
    'sign_up_with' => 'Registrer med :socialDriver',
    'logout' => 'Logg ut',

    'name' => 'Navn',
    'username' => 'Brukernavn',
    'email' => 'E-post',
    'password' => 'Passord',
    'password_new' => 'Nytt passord',
    'password_new_confirm' => 'Bekreft nytt passord',
    'password_current' => 'Bekreft nåværende passord',
    'password_confirm' => 'Bekreft passord',
    'password_hint' => 'Må være minst 8 tegn',
    'forgot_password' => 'Glemt passord?',
    'remember_me' => 'Husk meg',
    'ldap_email_hint' => 'Oppgi en e-post for denne kontoen.',
    'create_account' => 'Opprett konto',
    'already_have_account' => 'Har du allerede en konto?',
    'dont_have_account' => 'Mangler du en konto?',
    'social_login' => 'Sosiale kontoer',
    'social_registration' => 'Registrer via sosiale kontoer',
    'social_registration_text' => 'Bruk en annen tjeneste for å registrere deg.',

    'register_thanks' => 'Takk for at du registrerte deg!',
    'register_confirm' => 'Sjekk e-posten din for informasjon som gir deg tilgang til :appName.',
    'registrations_disabled' => 'Registrering er deaktivert.',
    'registration_email_domain_invalid' => 'Du kan ikke bruke det domenet for å registrere en konto.',
    'register_success' => 'Takk for registreringen! Du kan nå logge inn på tjenesten.',

    // Login auto-initiation
    'auto_init_starting' => 'Forsøker innlogging',
    'auto_init_starting_desc' => 'Vi kontakter autentiseringssystemet ditt for å påbegynne innloggingsprosessen. Dersom det ikke er noe fremdrift i løpet av fem sekunder kan du trykke på lenken under.',
    'auto_init_start_link' => 'Fortsett med autentisering',

    // Password Reset
    'reset_password' => 'Nullstill passord',
    'reset_password_send_instructions' => 'Oppgi e-posten som er koblet til kontoen din, så sender vi en epost hvor du kan nullstille passordet.',
    'reset_password_send_button' => 'Send nullstillingslenke',
    'reset_password_sent' => 'En nullstillingslenke ble sendt til :email hvis adressen finnes i systemet.',
    'reset_password_success' => 'Passordet ble nullstilt.',
    'email_reset_subject' => 'Nullstill passordet ditt for :appName',
    'email_reset_text' => 'Du mottar denne e-posten fordi vi har mottatt en forespørsel om å nullstille passordet for kontoen din.',
    'email_reset_not_requested' => 'Hvis det ikke var deg, trenger du ikke gjøre noe.',

    // Email Confirmation
    'email_confirm_subject' => 'Bekreft e-postadressen for :appName',
    'email_confirm_greeting' => 'Takk for at du registrerte deg på :appName!',
    'email_confirm_text' => 'Bekreft e-posten din ved å trykke på knappen nedenfor:',
    'email_confirm_action' => 'Bekreft e-post',
    'email_confirm_send_error' => 'Bekreftelse er krevd av systemet, men systemet kan ikke sende disse. Kontakt admin for å løse problemet.',
    'email_confirm_success' => 'E-postadressen din er verifisert! Du kan nå logge inn.',
    'email_confirm_resent' => 'Bekreftelsespost ble sendt, sjekk innboksen din.',
    'email_confirm_thanks' => 'Takk for verifiseringen!',
    'email_confirm_thanks_desc' => 'Vent et øyeblikk mens verifiseringen blir utført. Om du ikke blir videresendt i løpet av tre sekunder kan du trykke «Fortsett» nedenfor.',

    'email_not_confirmed' => 'E-posten er ikke bekreftet.',
    'email_not_confirmed_text' => 'E-postadressen er ennå ikke bekreftet.',
    'email_not_confirmed_click_link' => 'Trykk på lenken i e-posten du fikk vedrørende din registrering.',
    'email_not_confirmed_resend' => 'Om du ikke finner den i innboksen eller søppelposten, kan du få tilsendt ny ved å trykke på knappen under.',
    'email_not_confirmed_resend_button' => 'Send bekreftelsespost på nytt',

    // User Invite
    'user_invite_email_subject' => 'Du er invitert til :appName!',
    'user_invite_email_greeting' => 'En konto er opprettet for deg på :appName.',
    'user_invite_email_text' => 'Trykk på knappen under for å opprette et sikkert passord:',
    'user_invite_email_action' => 'Angi passord',
    'user_invite_page_welcome' => 'Velkommen til :appName!',
    'user_invite_page_text' => 'For å fullføre prosessen må du oppgi et passord som sikrer din konto på :appName for fremtidige besøk.',
    'user_invite_page_confirm_button' => 'Bekreft passord',
    'user_invite_success_login' => 'Passordet ble satt. Du skal nå kunne logge inn med det nye passordet ditt for å få tilgang til :appName!',

    // Session
    'session_refreshing' => 'Oppdaterer økten ...',
    'session_refreshing_desc' => 'Innloggingsøkten din oppdateres. Denne fanen skal lukkes av seg selv når den er ferdig.',

    // Multi-factor Authentication
    'mfa_setup' => 'Konfigurer flerfaktor-autentisering',
    'mfa_setup_desc' => 'Konfigurer flerfaktor-autentisering som et ekstra lag med sikkerhet for brukerkontoen din.',
    'mfa_setup_configured' => 'Allerede konfigurert',
    'mfa_setup_reconfigure' => 'Konfigurer på nytt',
    'mfa_setup_remove_confirmation' => 'Er du sikker på at du vil deaktivere denne flerfaktor-autentiseringsmetoden?',
    'mfa_setup_action' => 'Konfigurasjon',
    'mfa_backup_codes_usage_limit_warning' => 'Du har færre enn 5 sikkerhetskoder igjen. Generer og lagre et nytt sett før du går tom for koder, slik at du ikke blir låst ute av kontoen din.',
    'mfa_option_totp_title' => 'Mobilapplikasjon',
    'mfa_option_totp_desc' => 'For å bruke flerfaktorautentisering trenger du en mobilapplikasjon som støtter TOTP-teknologien, slik som Google Authenticator, Authy eller Microsoft Authenticator.',
    'mfa_option_backup_codes_title' => 'Sikkerhetskoder',
    'mfa_option_backup_codes_desc' => 'Genererer et sett med engangskoder som du kan bruke ved innlogging for å bekrefte identiteten din. Sørg for å lagre disse på et sikkert sted.',
    'mfa_gen_confirm_and_enable' => 'Bekreft og aktiver',
    'mfa_gen_backup_codes_title' => 'Konfigurasjon av sikkerhetskoder',
    'mfa_gen_backup_codes_desc' => 'Lagre listen med koder nedenfor på et trygt sted. Når du skal ha tilgang til systemet, kan du bruke en av dem som en faktor ved innlogging.',
    'mfa_gen_backup_codes_download' => 'Last ned koder',
    'mfa_gen_backup_codes_usage_warning' => 'Hver kode kan bare brukes én gang',
    'mfa_gen_totp_title' => 'Oppsett for mobilapplikasjon',
    'mfa_gen_totp_desc' => 'For å bruke flerfaktorautentisering trenger du en mobilapplikasjon som støtter TOTP-teknologien, slik som Google Authenticator, Authy eller Microsoft Authenticator.',
    'mfa_gen_totp_scan' => 'Scan QR-koden nedenfor med valgt TOTP-applikasjon for å starte.',
    'mfa_gen_totp_verify_setup' => 'Bekreft oppsett',
    'mfa_gen_totp_verify_setup_desc' => 'Bekreft at oppsettet fungerer ved å skrive inn koden fra TOTP-applikasjonen i boksen nedenfor:',
    'mfa_gen_totp_provide_code_here' => 'Skriv inn den genererte koden her',
    'mfa_verify_access' => 'Bekreft tilgang',
    'mfa_verify_access_desc' => 'Brukerkontoen din krever at du bekrefter din identitet med en ekstra autentiseringsfaktor før du får tilgang. Bekreft identiteten med en av dine konfigurerte metoder for å fortsette.',
    'mfa_verify_no_methods' => 'Ingen metoder er konfigurert',
    'mfa_verify_no_methods_desc' => 'Ingen metoder for flerfaktorautentisering er satt opp for kontoen din. Du må sette opp minst én metode for å få tilgang.',
    'mfa_verify_use_totp' => 'Bekreft med mobilapplikasjon',
    'mfa_verify_use_backup_codes' => 'Bekreft med sikkerhetskode',
    'mfa_verify_backup_code' => 'Sikkerhetskode',
    'mfa_verify_backup_code_desc' => 'Skriv inn en av dine ubrukte sikkerhetskoder under:',
    'mfa_verify_backup_code_enter_here' => 'Skriv inn sikkerhetskode her',
    'mfa_verify_totp_desc' => 'Skriv inn koden, generert ved hjelp av mobilapplikasjonen, nedenfor:',
    'mfa_setup_login_notification' => 'Flerfaktorautentisering er konfigurert. Logg inn på nytt med denne metoden.',
];
