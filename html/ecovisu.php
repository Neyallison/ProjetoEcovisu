<?php 

echo "<h1>Olá</h1>";

require_once __DIR__ . '/vendor/autoload.php';

 $metabaseSiteUrl = 'metabase';
        $metabaseSecretKey = 'YOUR_SECRET_KEY';

        $signer = new \Lcobucci\JWT\Signer\Hmac\Sha256();
        $token = (new \Lcobucci\JWT\Builder())
            ->set('resource', ['dashboard' => 1])
            ->set('params', ['your_custom_param' => 0])
            ->sign($signer, $metabaseSecretKey)
            ->getToken();

        $iframeUrl = "$metabaseSiteUrl/embed/dashboard/$token#bordered=true&titled=true";


?>

 <iframe
        src="<?php echo $iframeUrl ?>" frameborder="0"
        width="100%"
        height="800"
        allowtransparency
></iframe>
