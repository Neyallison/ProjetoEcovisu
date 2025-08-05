<?php 
include 'vendor/autoload.php';

use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Signer\Hmac\Sha256;

$metabaseSiteUrl = 'metabase:3000';

// Substituir por sua chave de api da instância do metabase local,
// No ambiente de produção a chave de API não pode ser colocoada no repositório.
$metabaseSecretKey = $_ENV["METABASEKEY"];

$config = Configuration::forSymmetricSigner(new Sha256(), InMemory::plainText($metabaseSecretKey));


$token = ( $config-> builder())
    ->withClaim('resource', ['dashboard' => 1])
    ->withClaim('params', (object)[])
    ->getToken($config->signer(), $config->signingKey());

$iframeUrl = $metabaseSiteUrl . "/embed/dashboard/" . $token->toString() . "#bordered=true&titled=true";

?>
<style>
    iframe {
    width: 100%;
    height: 100vh;
  }
</style>
<iframe
  src="<?php echo $iframeUrl ?>" frameborder="0" 
></iframe>
