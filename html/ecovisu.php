<?php
 


require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Signer\Hmac\Sha256;

$dotenv = Dotenv::createUnsafeImmutable(__DIR__);
$dotenv->load();



$METABASE_SECRET_KEY = $_ENV['METABASEKEY'] ?? null;
$METABASE_URL = $_ENV['METABASE_URL'] ?? 'http://localhost:3000';



if (!$METABASE_SECRET_KEY) {
    die('METABASEKEY não definida no .env');
}

$config = Configuration::forSymmetricSigner(
    new Sha256(),
    InMemory::plainText($METABASE_SECRET_KEY)
);
$now = new DateTimeImmutable();

$token = $config->builder()
    ->issuedAt($now)
    ->expiresAt($now->modify('+10 minutes'))
    ->withClaim('resource', ['dashboard' => 2])
    ->withClaim('params', (object)[])
    ->getToken($config->signer(), $config->signingKey());

$jwt = $token->toString();

$iframeUrl = "$METABASE_URL/embed/dashboard/$jwt#bordered=true&titled=true";
?>

<!DOCTYPE html>
<html>
<body style="margin:0">

<iframe
src="<?php echo $iframeUrl; ?>"
style="width:100%;height:100vh;border:none;">
</iframe>

</body>
</html>