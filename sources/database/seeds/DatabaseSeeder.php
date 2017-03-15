<?php

use Illuminate\Database\Seeder;
use App\User;
class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);



        DB::table('users')->delete();

        $users = array(
            ['name' => 'Imtiyaz Ahmad', 'email' => 'mumtaz.ahmad@czonetechnologies.com', 'password' => Hash::make('password')],
            ['name' => 'Ashish Goel', 'email' => 'ashish@czonetechnologies.com', 'password' => Hash::make('password')],
            ['name' => 'LSK Singh', 'email' => 'sushi.kanta@czonetechnologies.com', 'password' => Hash::make('password')],

        );

        // Loop through each user above and create the record for them in the database
        foreach ($users as $user)
        {
            User::create($user);
        }


    }
}
