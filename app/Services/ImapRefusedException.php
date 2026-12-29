<?php

namespace App\Services;

use RuntimeException;

/** Le serveur de messagerie a répondu NO ou BAD à une commande. */
class ImapRefusedException extends RuntimeException {}
