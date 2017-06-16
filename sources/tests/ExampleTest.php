<?php

use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ExampleTest extends TestCase
{
    /**
     * A basic functional test example.
     *
     * @return void
     */
    public function testBasicExample()
    {
        $this->visitRoute('home')
             ->see('LivingBeyond');
    }

    public function testRegistration(){
        $this->visitRoute('home')
            ->see('Log in');
    }
}
