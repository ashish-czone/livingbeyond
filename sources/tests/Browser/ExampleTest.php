<?php

namespace Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class ExampleTest extends DuskTestCase
{
    /**
     * A basic browser test example.
     *
     * @return void
     */
    public function testBasicExample()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/')
                    ->assertSee('Living');
        });

    }

    /**
     * Test login process
     *
     * @return void
     */
    public function testLogin()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                ->type('email', 'saurabh')
                ->type('password', '123456')
                ->press('Submit')
                ->pause(1000)
                ->assertSee('Please enter valid Email')
                ->type('email', 'saurabh.sri@czonetechnologies.com')
                ->press('Submit')
                ->pause(2000)
                ->assertSee('My Profile')
            ;
        });
    }

    /**
     * Test User detail update process
     */
    public function testUpdateUserDetails(){
        $this->browse(function (Browser $browser){
           $browser->visit('/user/details')
                    ->pause(1000)
                    ->type('spouse', 'Mrs. Rita Lahiri')
                    ->type('father', 'Mr. M Singh')
                    ->type('mother', 'Mrs. Anna');

           $addButtons = $browser->elements('.btn-adddetail-radius');
           $addButtons[0]->click();

           $elements = $browser->elements('.user-detail input[type=text]');
            foreach ($elements as $key => $element) {
                $element->clear();
            }

            $browser
                    ->pause(1000)
                    ->press('Submit')
                    ->pause(1000)
                    ->assertSee('Mrs. Rita Lahiri')
                    ->assertSee('Mr. M Singh')
                    ->assertSee('Mrs. Anna')
                    ->assertSee('child no. 1')
                    ->assertSee('child no. 2')

               ;
        });
    }

}
