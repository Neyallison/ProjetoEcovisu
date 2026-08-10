<?php

require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Signer\Hmac\Sha256;

$dotenv = Dotenv::createUnsafeImmutable(__DIR__);
$dotenv->load();

$METABASE_SECRET_KEY = $_ENV['METABASEKEY'] ?? null;

// URL interna (opcional, usada pelo servidor)
$METABASE_INTERNAL_URL = $_ENV['METABASE_INTERNAL_URL'] ?? 'http://metabase-prod:3000';

// URL pública (usada no iframe)
$PUBLIC_METABASE_URL = "https://ecovisu.com:3000";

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
    ->expiresAt($now->modify('+1 day'))
    ->withClaim('resource', ['dashboard' => 1])
    ->withClaim('params', (object)[])
    ->getToken($config->signer(), $config->signingKey());

$jwt = $token->toString();

// 🔥 usando a URL pública aqui
$iframeUrl = "$PUBLIC_METABASE_URL/embed/dashboard/$jwt#bordered=true&titled=true";
?>

<!DOCTYPE html>
<html>
<body style="margin:0">

<iframe
    id="mb-frame"
    src="<?php echo $iframeUrl; ?>" 
    style="width:100%;height:100vh;border:none;">
</iframe>

<script>
async function atualizarIframe() {
    try {
        const res = await fetch('novo-token.php');
        
        if (!res.ok) {
            console.error('Erro ao buscar token');
            return;
        }

        const url = await res.text();
        console.log('Nova URL:', url);

        document.getElementById('mb-frame').src = url;

    } catch (e) {
        console.error('Erro no fetch:', e);
    }
}

// carrega ao abrir
atualizarIframe();

// renova antes de expirar
setInterval(atualizarIframe, 9 * 60 * 1000);
</script>

</body>
</html>