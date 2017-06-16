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
        $this->visitRoute('login')
            ->see('Log in')
            ->type('saurabh.sri@czonetechnologies.com', 'email')
            ->type('123456', 'password')
            ->press('Submit')
            ->seePageIs('/my-profile');
    }
}
