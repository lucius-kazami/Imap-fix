<?php namespace Glider\Region\Console;

use Glider\Region\Models\Ams;
use Glider\Region\Models\Vilage;
use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class Improt11snp extends Command
{
    /**
     * @var string The console command name.
     */
    protected $name = 'region:improt11snp';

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

        $arr = [273237100 => 148.9875,
            273620200 => 120.0328125,
            274455100 => 223.0734375,
            274463100 => 635.371875,
            274433100 => 126.8296875,
            274435100 => 218.1796875,
            274430300 => 226.6078125,
            274433300 => 98.2828125,
            274461400 => 193.4390625,
            276237100 => 162.9890625,
            276255100 => 132.403125];

        foreach ($arr as $kato => $budjet) {


            $vilage = Vilage::where('kato', $kato)->first();
            if (!$vilage) {
                file_put_contents('kato2.log', $kato . PHP_EOL , FILE_APPEND);
                continue;
            }

            $vilage->comment = '"Послдняя миля" от линий АО "Транстелеком". <br> Бюджет - ' . number_format($budjet, 2) . ' млн. тг.';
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
