<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

// Ancienne page conservée uniquement comme redirection de compatibilité.
header('Location: quote-tracking.php', true, 302);
exit;
