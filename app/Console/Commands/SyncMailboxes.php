<?php

namespace App\Console\Commands;

use App\Services\MailboxSync;
use Illuminate\Console\Command;

class SyncMailboxes extends Command
{
    protected $signature = 'mailboxes:sync';

    protected $description = 'Copie dans le dashboard les e-mails reçus par la boutique et le garage.';

    public function handle(MailboxSync $mailboxes): int
    {
        $result = $mailboxes->run();

        foreach ($result['errors'] as $mailbox => $error) {
            $this->error("$mailbox : $error");
        }

        $this->info($result['imported'].' e-mail(s) ajouté(s), '.$result['checked'].' boîte(s) relevée(s).');

        return $result['errors'] === [] ? self::SUCCESS : self::FAILURE;
    }
}
