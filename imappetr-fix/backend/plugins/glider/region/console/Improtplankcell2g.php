<?php namespace Glider\Region\Console;

use Glider\Region\Models\Ams;
use Glider\Region\Models\Plan;
use Glider\Region\Models\Vilage;
use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class Improtplankcell2g extends Command
{
    /**
     * @var string The console command name.
     */
    protected $name = 'region:improtplankcell2g';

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
        return;
        $this->output->writeln('Hello world!');
        $arr = [
            273239300,
            273267300,
            273257200,
            273237300,
            273659300,
            273635300,
            273667300,
            273639300,
            274053200,
            274037300,
            274043200,
            274043300,
            274035500,
            274237300,
            274249200,
            274243200,
            274243300,
            274243400,
            274439200,
            274471200,
            274430200,
            274447300,
            274465300,
            274465400,
            274479300,
            274447400,
            274467200,
            274855200,
            274859200,
            274855300,
            274849200,
            274859300,
            274833200,
            274859400,
            274865300,
            274841300,
            274849400,
            274863600,
            275033200,
            275039200,
            275033400,
            275039400,
            275049300,
            275045200,
            275845200,
            275843200,
            275847200,
            275855200,
            275839300,
            275857400,
            275839500,
            275845400,
            275847300,
            275835200,
            275855400,
            275830200,
            275833500,
            275859500,
            276033200,
            276045400,
            276030200,
            276047500,
            276045300,
            276043400,
            276045500,
            276033400,
            276053300,
            276235200,
            276275200,
            276239300,
            276239700,
            276635200,
            276643200,
            276637300,
            276643500,
            276633400,
            276647300,
            276639200,

        ];
        $plan = Plan::find(10);

        foreach ($arr as $kato) {
        $vilage = Vilage::where('kato', $kato)->first();
        if (!$vilage) {
            file_put_contents('kato.log', $kato . PHP_EOL , FILE_APPEND);
            continue;
        }

            $vilage->plans()->add($plan);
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
