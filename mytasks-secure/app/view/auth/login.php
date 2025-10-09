<?php
ob_start();
?>
<h1>Page de Connexion</h1>
<p>Bienvenue sur la page de connexion</p>
<?php
$content = ob_get_clean();
require_once __DIR__ . "/layout.php";
?>