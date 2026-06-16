<?php namespace Glider\Region\Console;

use Glider\Region\Models\Ams;
use Glider\Region\Models\Vilage;
use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class Improt67snp extends Command
{
    /**
     * @var string The console command name.
     */
    protected $name = 'region:improt67snp';

    /**
     * @var string The console command description.
     */
    protected $description = 'No description provided yet...';

    /**
     * Execute the console command.
     * @return void
     */
    public function handle()
    {

        $arr = [273230400 => 47.148,
            273233200 => 47.148,
            273233300 => 47.148,
            273233400 => 47.148,
            273235100 => 50.88628125,
            273237500 => 47.148,
            273239200 => 280.5,
            273243300 => 47.148,
            273249300 => 47.148,
            273255200 => 359.16,
            273255400 => 177,
            273264100 => 125.25,
            273267200 => 47.148,
            273269100 => 382.9710938,
            273269200 => 47.148,
            273273200 => 47.148,
            273273300 => 50.71635938,
            273633100 => 51.9058125,
            273637100 => 47.148,
            273645200 => 47.148,
            273653100 => 275.325,
            273655100 => 47.148,
            273663100 => 415.05,
            274045200 => 47.148,
            274047400 => 125.25,
            274430400 => 47.148,
            274430700 => 47.148,
            274431200 => 47.148,
            274441400 => 33.135,
            274441700 => 47.148,
            274443100 => 130.9717969,
            274443300 => 47.148,
            274443600 => 47.148,
            274445300 => 143.88,
            274445400 => 109.725,
            274445600 => 47.148,
            274447100 => 336.275625,
            274461200 => 147.3522656,
            274461300 => 47.148,
            274463700 => 304.9352344,
            274475400 => 47.148,
            274479400 => 114.9,
            274845300 => 47.148,
            274849500 => 47.148,
            274853100 => 64.00425,
            274859100 => 710.0465625,
            275047400 => 47.148,
            275443300 => 47.148,
            275837100 => 47.148,
            275837200 => 47.148,
            275853200 => 47.99760938,
            275859400 => 47.148,
            276030300 => 47.148,
            276049400 => 216.33,
            276233200 => 51.70190625,
            276235100 => 47.45385938,
            276237200 => 42.45,
            276243200 => 314.655,
            276249100 => 49.90073438,
            276253200 => 51.87182813,
            276253300 => 47.148,
            276253400 => 47.148,
            276269300 => 47.148,
            276273300 => 47.148,
            276273500 => 47.148,
            276633100 => 397.455,
            276635100 => 375.72,

        ];

        foreach ($arr as $kato => $budjet) {


            $vilage = Vilage::where('kato', $kato)->first();
            if (!$vilage) {
                file_put_contents('kato3.log', $kato . PHP_EOL , FILE_APPEND);
                continue;
            }

            $vilage->comment .= '<br> Строительство ВОЛС и РЛЛ АО "Казахстелеком" в 67 СНП. <br>Бюджет - ' . number_format($budjet, 2) . ' млн. тг.';

            $vilage->save();

        }
    }



    /**
     * Get the console command arguments.
     * @return array
     */
    protected function getArguments()
    {
        return [];
    }

    /**
     * Get the console command options.
     * @return array
     */
    protected function getOptions()
    {
        return [];
    }
}
