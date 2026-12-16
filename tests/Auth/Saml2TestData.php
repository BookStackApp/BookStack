<?php

namespace Tests\Auth;

use Carbon\Carbon;
use DOMDocument;
use OneLogin\Saml2\Utils;
use OpenSSLAsymmetricKey;
use OpenSSLCertificate;

class Saml2TestData
{
    protected static ?OpenSSLAsymmetricKey $privateKey = null;
    protected static ?OpenSSLCertificate $cert = null;

    /**
     * The post data for a callback for single-sign-in.
     * Provides the following attributes by default:
     * array:5 [
     * "uid" => array:1 [
     * 0 => "user"
     * ]
     * "first_name" => array:1 [
     * 0 => "Barry"
     * ]
     * "last_name" => array:1 [
     * 0 => "Scott"
     * ]
     * "email" => array:1 [
     * 0 => "user@example.com"
     * ]
     * "user_groups" => array:2 [
     * 0 => "member"
     * 1 => "admin"
     * ]
     * ].
     */
    public static function acsPostData(string $inResponseTo = ''): string
    {
        $assertionXml = <<<'xml'
<saml:Assertion xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xs="http://www.w3.org/2001/XMLSchema" xmlns:saml="urn:oasis:names:tc:SAML:2.0:assertion"
                ID="_6842df9c659f13fe5196cd9ef6c2f028364ae943b1" Version="2.0" IssueInstant="2020-01-01T01:02:00Z">
    <saml:Issuer>http://saml.local/saml2/idp/metadata.php</saml:Issuer>
    <saml:Subject>
        <saml:NameID SPNameQualifier="http://localhost/saml2/metadata"
                     Format="urn:oasis:names:tc:SAML:2.0:nameid-format:transient">
            _2c7ab86eb8f1d1063443f219cc5868ff66708912e3
        </saml:NameID>
        <saml:SubjectConfirmation Method="urn:oasis:names:tc:SAML:2.0:cm:bearer">
            <saml:SubjectConfirmationData NotOnOrAfter="2020-01-01T02:02:00Z"
                                          Recipient="http://localhost/saml2/acs"
                                          InResponseTo="SAMLREQUEST_ABC"/>
        </saml:SubjectConfirmation>
    </saml:Subject>
    <saml:Conditions NotBefore="2019-11-17T17:53:09Z" NotOnOrAfter="2020-01-01T02:02:00Z">
        <saml:AudienceRestriction>
            <saml:Audience>http://localhost/saml2/metadata</saml:Audience>
        </saml:AudienceRestriction>
    </saml:Conditions>
    <saml:AuthnStatement AuthnInstant="2020-01-01T01:02:00Z" SessionNotOnOrAfter="2020-01-01T02:02:00Z"
                         SessionIndex="_4fe7c0d1572d64b27f930aa6f236a6f42e930901cc">
        <saml:AuthnContext>
            <saml:AuthnContextClassRef>urn:oasis:names:tc:SAML:2.0:ac:classes:Password</saml:AuthnContextClassRef>
        </saml:AuthnContext>
    </saml:AuthnStatement>
    <saml:AttributeStatement>
        <saml:Attribute Name="uid" NameFormat="urn:oasis:names:tc:SAML:2.0:attrname-format:basic">
            <saml:AttributeValue xsi:type="xs:string">user</saml:AttributeValue>
        </saml:Attribute>
        <saml:Attribute Name="first_name" NameFormat="urn:oasis:names:tc:SAML:2.0:attrname-format:basic">
            <saml:AttributeValue xsi:type="xs:string">Barry</saml:AttributeValue>
        </saml:Attribute>
        <saml:Attribute Name="last_name" NameFormat="urn:oasis:names:tc:SAML:2.0:attrname-format:basic">
            <saml:AttributeValue xsi:type="xs:string">Scott</saml:AttributeValue>
        </saml:Attribute>
        <saml:Attribute Name="emptyattr" NameFormat="urn:oasis:names:tc:SAML:2.0:attrname-format:basic">
            <saml:AttributeValue xsi:type="xs:string"></saml:AttributeValue>
        </saml:Attribute>
        <saml:Attribute Name="email" NameFormat="urn:oasis:names:tc:SAML:2.0:attrname-format:basic">
            <saml:AttributeValue xsi:type="xs:string">user@example.com</saml:AttributeValue>
        </saml:Attribute>
        <saml:Attribute Name="user_groups" NameFormat="urn:oasis:names:tc:SAML:2.0:attrname-format:basic">
            <saml:AttributeValue xsi:type="xs:string">member</saml:AttributeValue>
            <saml:AttributeValue xsi:type="xs:string">admin</saml:AttributeValue>
        </saml:Attribute>
    </saml:AttributeStatement>
</saml:Assertion>
xml;


        $responseTemplate = <<<'xml'
<samlp:Response xmlns:samlp="urn:oasis:names:tc:SAML:2.0:protocol" xmlns:saml="urn:oasis:names:tc:SAML:2.0:assertion"
                ID="_4dd4564dc794061ef1baa0467d79028ced3ce54bee" Version="2.0" IssueInstant="2020-01-01T01:02:00Z"
                Destination="http://localhost/saml2/acs"
                InResponseTo="SAMLREQUEST_ABC">
    <saml:Issuer>http://saml.local/saml2/idp/metadata.php</saml:Issuer>
    <samlp:Status>
        <samlp:StatusCode Value="urn:oasis:names:tc:SAML:2.0:status:Success"/>
    </samlp:Status>
    {SIGNED_ASSERTION}
</samlp:Response>
xml;

        if ($inResponseTo) {
            $assertionXml = str_replace('SAMLREQUEST_ABC', $inResponseTo, $assertionXml);
            $responseTemplate = str_replace('SAMLREQUEST_ABC', $inResponseTo, $responseTemplate);
        } else {
            $assertionXml = str_replace('InResponseTo="SAMLREQUEST_ABC"', '', $assertionXml);
            $responseTemplate = str_replace('InResponseTo="SAMLREQUEST_ABC"', '', $responseTemplate);
        }

        $time = Carbon::now()->toIso8601ZuluString();
        $hourFuture = Carbon::now()->addHour()->toIso8601ZuluString();
        $assertionXml = str_replace('2020-01-01T01:02:00Z', $time, $assertionXml);
        $assertionXml = str_replace('2020-01-01T02:02:00Z', $hourFuture, $assertionXml);
        $responseTemplate = str_replace('2020-01-01T01:02:00Z', $time, $responseTemplate);

        // 1. Build and sign the <saml:Assertion> first
        $signedAssertion = Utils::addSign($assertionXml, static::testPrivateKey(), static::testCert());
        // Utils::addSign() puts <ds:Signature> before <saml:Issuer> for bare assertions,
        // which fails schema validation. Move it after the Issuer.
        $dom = new DOMDocument();
        $dom->loadXML($signedAssertion);
        $signature = $dom->getElementsByTagNameNS('http://www.w3.org/2000/09/xmldsig#', 'Signature')->item(0);
        $issuer = $dom->getElementsByTagNameNS('urn:oasis:names:tc:SAML:2.0:assertion', 'Issuer')->item(0);
        $issuer->parentNode->insertBefore($signature, $issuer->nextSibling);
        $signedAssertion = $dom->saveXML();
        // Strip the XML declaration before embedding inside <samlp:Response>
        $signedAssertion = preg_replace('/^<\?xml[^>]*\?>\s*/', '', $signedAssertion);

        // 2. Embed the signed assertion into <samlp:Response> and sign the response
        $responseXml = str_replace('{SIGNED_ASSERTION}', $signedAssertion, $responseTemplate);
        $signedResponse = Utils::addSign($responseXml, static::testPrivateKey(), static::testCert());

        return base64_encode($signedResponse);
    }

    public static function sloResponseData(): string
    {
        $data = <<<'data'
<samlp:LogoutResponse xmlns:samlp="urn:oasis:names:tc:SAML:2.0:protocol"
                      xmlns:saml="urn:oasis:names:tc:SAML:2.0:assertion"
                      ID="_f1a6350fc3e437ff34e2bb072d9b58ab547e90fabc" Version="2.0" IssueInstant="2019-11-17T18:28:51Z"
                      Destination="http://localhost/saml2/sls"
                      InResponseTo="ONELOGIN_3358baa7051bc79037b9d07b9635d05f2167fd92">
    <saml:Issuer>http://saml.local/saml2/idp/metadata.php</saml:Issuer>
    <samlp:Status>
        <samlp:StatusCode Value="urn:oasis:names:tc:SAML:2.0:status:Success"/>
    </samlp:Status>
</samlp:LogoutResponse>
data;
        return base64_encode(gzdeflate($data));
    }

    public static function idpMetadata(): string
    {
        $responseTemplate = <<<'xml'
<?xml version="1.0" encoding="UTF-8"?>
<md:EntityDescriptor xmlns:md="urn:oasis:names:tc:SAML:2.0:metadata" xmlns:ds="http://www.w3.org/2000/09/xmldsig#" entityID="http://saml.local/saml2/idp/metadata.php">
   <md:IDPSSODescriptor protocolSupportEnumeration="urn:oasis:names:tc:SAML:2.0:protocol">
       <md:KeyDescriptor use="signing">
           <ds:KeyInfo>
               <ds:X509Data>
                   <ds:X509Certificate>{X509_CERT}</ds:X509Certificate>
               </ds:X509Data>
           </ds:KeyInfo>
       </md:KeyDescriptor>
       <md:SingleLogoutService Binding="urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect"
                               Location="http://saml.local/saml2/idp/SingleLogoutService.php"/>
       <md:NameIDFormat>urn:oasis:names:tc:SAML:2.0:nameid-format:transient</md:NameIDFormat>
       <md:SingleSignOnService Binding="urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect"
                               Location="http://saml.local/saml2/idp/SSOService.php"/>
   </md:IDPSSODescriptor>
</md:EntityDescriptor>
xml;

        $cert = Utils::formatCert(self::testCert(), false);
        return str_replace('{X509_CERT}', $cert, $responseTemplate);
    }

    public static function testCert(): string
    {
        self::ensureCertGenerated();
        $cert = '';
        openssl_x509_export(self::$cert, $cert);
        return $cert;
    }

    protected static function testPrivateKey(): string
    {
        self::ensureCertGenerated();
        $privateKey = '';
        openssl_pkey_export(self::$privateKey, $privateKey);
        return $privateKey;
    }

    protected static function ensureCertGenerated(): void
    {
        if (self::$cert === null) {
            self::$privateKey = openssl_pkey_new() ?: null;
            $csr = openssl_csr_new(['http://saml.local'], self::$privateKey);
            self::$cert =  openssl_csr_sign($csr, null, self::$privateKey, 1) ?: null;
        }
    }
}
