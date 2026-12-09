<?php

namespace Database\Seeders;

use App\Models\FillingAssistance;
use Illuminate\Database\Seeder;

class FillingAssistanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $filling_assistance       = new FillingAssistance;
        $filling_assistance->type = 'ic';
        $filling_assistance->rule = 'The 7th and 8th digits of the identification number must only be one of these numbers; 01, 02, 03, 04, 05, 06, 07, 08, 09, 10, 11, 12, 13, 14, 15, 16, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40, 41, 42, 43, 44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65, 66, 67, 68, 71, 72, 74, 75, 76, 77, 78, 79, 82, 83, 84, 85, 86, 87, 88, 89, 90, 91, 92, 93, 98, 99.';
        $filling_assistance->save();

        $filling_assistance       = new FillingAssistance;
        $filling_assistance->type = 'ic';
        $filling_assistance->rule = 'If the person is a male, their last identification number should be an odd number.';
        $filling_assistance->save();

        $filling_assistance       = new FillingAssistance;
        $filling_assistance->type = 'ic';
        $filling_assistance->rule = 'If the person is a female, their last identification number should be an even number.';
        $filling_assistance->save();

        $filling_assistance       = new FillingAssistance;
        $filling_assistance->type = 'ic';
        $filling_assistance->rule = 'Has a Malaysian flag.';
        $filling_assistance->save();

        $filling_assistance       = new FillingAssistance;
        $filling_assistance->type = 'ic';
        $filling_assistance->rule = 'The total length of the identification number is 14 digits.';
        $filling_assistance->save();

        $filling_assistance       = new FillingAssistance;
        $filling_assistance->type = 'phone_number';
        $filling_assistance->rule = 'Cannot be blank.';
        $filling_assistance->save();

        $filling_assistance       = new FillingAssistance;
        $filling_assistance->type = 'phone_number';
        $filling_assistance->rule = 'Allow only 0, 1, 2, 3, 4, 5, 6, 7, 8, 9 digits';
        $filling_assistance->save();

        $filling_assistance       = new FillingAssistance;
        $filling_assistance->type = 'phone_number';
        $filling_assistance->rule = 'Minimum 7 digits.';
        $filling_assistance->save();

        $filling_assistance       = new FillingAssistance;
        $filling_assistance->type = 'phone_number';
        $filling_assistance->rule = 'Maximum 15 digits.';
        $filling_assistance->save();

        $filling_assistance       = new FillingAssistance;
        $filling_assistance->type = 'email';
        $filling_assistance->rule = 'Must be a valid email address format (e.g., name@example.com)';
        $filling_assistance->save();

        $filling_assistance       = new FillingAssistance;
        $filling_assistance->type = 'email';
        $filling_assistance->rule = 'Must contain only one "@" symbol';
        $filling_assistance->save();

        $filling_assistance       = new FillingAssistance;
        $filling_assistance->type = 'email';
        $filling_assistance->rule = 'Must have a valid domain name and extension (e.g., .com, .net, .org, .my)';
        $filling_assistance->save();
    }
}
