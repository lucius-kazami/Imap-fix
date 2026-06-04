<?php namespace Glider\Region\Console;

use Glider\Region\Models\Ams;
use Glider\Region\Models\Vilage;
use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class Improt16snp extends Command
{
    /**
     * @var string The console command name.
     */
    protected $name = 'region:improt16snp';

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

        $arr = [273237400 => 103,
            274447300 => 103,
            274849300 => 103,
            275855200 => 103,
            275845300 => 103,
            275847400 => 103,
            276049600 => 103,
            276269200 => 103,
            276239300 => 103,
            274037400 => 103,
            274035400 => 103,
            274237300 => 103,
            273637100 => 65.25,
            273663100 => 65.25,
            275859400 => 65.25,
        ];

        foreach ($arr as $kato => $budjet) {


            $vilage = Vilage::where('kato', $kato)->first();
            if (!$vilage) {
                file_put_contents('kato3.log', $kato . PHP_EOL , FILE_APPEND);
                continue;
            }

            $vilage->comment .= '<br> Организация в 16 СНП без мобильной связи и интернета доступа к интернету. <br>Бюджет - ' . number_format($budjet, 2) . ' млн. тг.';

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
