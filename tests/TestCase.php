<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Le client de test annonce l'anglais par défaut ; le site détecte la
        // langue du navigateur, on simule donc un visiteur francophone.
        $this->withHeader('Accept-Language', 'fr-FR,fr;q=0.9');
    }
}
