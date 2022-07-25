<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Str;

class WeightAutomationUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = [
            "David Kyalo",
            "Kelvin Kyalo",
            "Patric Odongo",
            "William Kiilu",
            "David Mwaura ",
            "Wilson Kariuki",
            "Martin Sabato",
            "Anthony Chege",
            "George Munene",
            "Patric Njogu",
            "Joshua Mutinda",
            "Felix Ngandi",
            "Domnic Kiilu",
        ];

        //  for each user create details insert into db
        foreach ($users as $key => $user) {
            $user_detail = explode(" ",$user);
            $code_token = random_int(0, 10000);
            $new_user =  [
                    'ID' => Str::uuid(),
                    'EmployeeCode' =>  $code_token,
                    'FirstName' => $user_detail[0],
                    'LastName' => $user_detail[1],
                    'LoginID' => $user_detail[0],
                    'Password' => Hash::make($user_detail[1].'2022'),
                    'OfficeID' => 'BA957C26-E867-4111-9FC0-42D7CA866FFC',
                    'OfficeCode' => 'KE',
                    'Email' => '',
                    'Role' => 2,
                    'CreatedBy' => 'Admin',
                    'CreatedOn' => Carbon::now(),
                    'LastModifiedBy' => 'Admin',
                    'LastModifiedOn' =>  Carbon::now(),
                    'IsActive' => 1,
                    'IsDeleted' => 0,
                    'APIToken' => $code_token
                ];
                // create the new user
                User::create($new_user);
        }
    }
}
