<?php

require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Signer\Hmac\Sha256;

$dotenv = Dotenv::createUnsafeImmutable(__DIR__);
$dotenv->load();

$METABASE_SECRET_KEY = $_ENV['METABASEKEY'] ?? null;

if (!$METABASE_SECRET_KEY) {
    http_response_code(500);
    exit("METABASEKEY não definida.");
}

$config = Configuration::forSymmetricSigner(
    new Sha256(),
    InMemory::plainText($METABASE_SECRET_KEY)
);

$now = new DateTimeImmutable();

$token = $config->builder()
    ->issuedAt($now)
    ->expiresAt($now->modify('+1 day'))
    ->withClaim('resource', ['dashboard' => 1])
    ->withClaim('params', (object)[])
    ->getToken($config->signer(), $config->signingKey());

$jwt = $token->toString();

echo "https://ecovisu.com/metabase/embed/dashboard/$jwt#bordered=true&titled=true";