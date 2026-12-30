<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Prix de départ d'une clé mécanique : 30 000 FCFA, comme dans config/pricing.php. Un texte réécrit dans l'administration n'est pas touché. */
    private const TEXTS = [
        'answer' => ['Comptez à partir de 25 000 FCFA pour la copie d’une clé mécanique.', 'Comptez à partir de 30 000 FCFA pour la copie d’une clé mécanique.'],
        'answer_en' => ['Copying a mechanical key starts at 25,000 FCFA.', 'Copying a mechanical key starts at 30,000 FCFA.'],
    ];

    public function up(): void
    {
        foreach (self::TEXTS as $column => [$old, $new]) {
            $this->replace($column, $old, $new);
        }
    }

    public function down(): void
    {
        foreach (self::TEXTS as $column => [$old, $new]) {
            $this->replace($column, $new, $old);
        }
    }

    private function replace(string $column, string $from, string $to): void
    {
        foreach (DB::table('faqs')->where($column, 'like', $from.'%')->get(['id', $column]) as $faq) {
            DB::table('faqs')->where('id', $faq->id)->update([$column => str_replace($from, $to, $faq->{$column})]);
        }
    }
};
