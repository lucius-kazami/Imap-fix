<?php namespace Glider\Region;
use Backend;
use Glider\Region\Components\Providers;
use Glider\Region\Console\Improt11snp;
use Glider\Region\Console\Improt130snp;
use Glider\Region\Console\Improt16snp;
use Glider\Region\Console\Improt67snp;
use Glider\Region\Console\Improtams;
use Glider\Region\Console\Improtplankcell2g;
use Glider\Region\FormWidgets\Boximage;
use Glider\Region\FormWidgets\Coordinates;
use Glider\Region\FormWidgets\Coordplace;
use Glider\Region\FormWidgets\Coordspm;
use Glider\Region\FormWidgets\Line;
use Glider\Region\FormWidgets\Web;
use October\Rain\Support\Facades\Event;
use System\Classes\PluginBase;
use BackendAuth;

/**
 * region Plugin Information File
 */
class Plugin extends PluginBase
{
    /**
     * Returns information about this plugin.
     *
     * @return array
     */
    public function pluginDetails()
    {
        return [
            'name'        => 'region',
            'description' => 'No description provided yet...',
            'author'      => 'Mikhail Kapustin',
            'icon'        => 'icon-globe'
        ];
    }
    /**
     * Register method, called when the plugin is first registered.
     *
     * @return void
     */
    public function register()
    {
        $this->registerConsoleCommand('glider.region', Improtams::class);
        $this->registerConsoleCommand('glider.region11', Improt11snp::class);
        $this->registerConsoleCommand('glider.region130', Improt130snp::class);
        $this->registerConsoleCommand('glider.region16', Improt16snp::class);
        $this->registerConsoleCommand('glider.region67', Improt67snp::class);
//        $this->registerConsoleCommand('glider.region', Improtplankcell2g::class);
    }
    /**
     * Boot method, called right before the request route.
     *
     * @return array
     */
    public function boot()
    {
    }
    /**
     * Registers any front-end components implemented in this plugin.
     *
     * @return array
     */
    public function registerComponents()
    {
        return [
            'Glider\Region\Components\RegionList' => 'regionList',
            'Glider\Region\Components\PersonsList' => 'personList',
            'Glider\Region\Components\DropdownRegionList' => 'dropRegionList',
            'Glider\Region\Components\DropdownVilageList' => 'dropVilageList',
            'Glider\Region\Components\ListAnimalCategory' => 'listAnimalCategory',
            'Glider\Region\Components\Map' => 'map1',
            'Glider\Region\Components\Info' => 'info',
            'Glider\Region\Components\ListHistory' => 'listHistory',
            'Glider\Region\Components\ListMonuments' => 'listMonument',
            'Glider\Region\Components\Search' => 'search',
            'Glider\Region\Components\UpdateList' => 'UpdateList',
            Providers::class => 'connections'
        ];
    }
    /**
     * Registers any back-end permissions used by this plugin.
     *
     * @return array
     */
    public function registerPermissions()
    {
        //return []; // Remove this line to activate
        return [
            'glider.region.some_permission' => [
                'tab' => 'Карта',
                'label' => 'Карта'
            ],
        ];
    }
    /**
     * Registers back-end navigation items for this plugin.
     *
     * @return array
     */
    public function registerNavigation()
    {
        $user = BackendAuth::getUser();

        if ($user->role->name == "micro-provide") {
            return [
                'microprovide' => [
                    'label'       => 'Микро-провайдер-План',
                    'url'         => Backend::url('glider/region/microprovide'),
                    'icon'        => 'icon-globe',
                ],
                'access' => [
                    'label' => 'Переход на сайт',
                    'icon'  => 'icon-map',
                    'url'   => 'http://127.0.0.1:12002',
                ],
            ];
        }

        return [
            'region' => [
                'label'       => 'Районы',
                'url'         => Backend::url('glider/region/regions'),
                'icon'        => 'icon-globe',
                'permissions' => ['glider.region.*'],
                'order'       => 500,
                'sideMenu' => [
                    // 'oblasti' => [
                    //     'label'       => 'Области',
                    //     'icon'        => 'icon-globe',
                    //     'url'         => \Backend::url('glider/region/oblasti'),
                    // ],
                    'regions' => [
                        'label'       => 'Районы',
                        'icon'        => 'icon-map',
                        'url'         => \Backend::url('glider/region/regions'),
                    ],
                    'paintweb' => [
                        'label'       => 'Покрытие сети',
                        'icon'        => 'icon-globe',
                        'url'         => \Backend::url('glider/region/paintweb'),
                    ],
                    'paintline' => [
                        'label'       => 'Линии оптоволокна',
                        'icon'        => 'icon-at',
                        'url'         => \Backend::url('glider/region/paintline'),
                    ],
                    'vilage' => [
                        'label' => 'Населённые пункты',
                        'icon'  => 'icon-map-marker',
                        'url'   => \Backend::url('glider/region/vilage'),
                    ],

                    'villagesline' => [
                        'label' => 'Линии дорог',
                        'icon'  => 'icon-car',
                        'url'   => \Backend::url('glider/region/villagesline'),
                    ],
                    'typeproviders' => [
                        'label' => 'Провайдеры',
                        'icon'  => 'icon-wifi',
                        'url'   => \Backend::url('glider/region/typeproviders'),
                    ],
                    'typecommunications' => [
                        'label' => 'Типы подключений',
                        'icon'  => 'icon-plug',
                        'url'   => \Backend::url('glider/region/typecommunications'),
                    ],
                    'ams' => [
                        'label' => 'Провайдеры АМС',
                        'icon'  => 'icon-font',
                        'url'   => \Backend::url('glider/region/ams'),
                    ],
                    'plans' => [
                        'label' => 'Провайдеры планы',
                        'icon'  => 'icon-tasks',
                        'url'   => \Backend::url('glider/region/plans'),
                    ],
                    'vilagePlans' => [
                        'label' => 'Планы нас.пункт',
                        'icon'  => 'icon-calendar',
                        'url'   => \Backend::url('glider/region/vilageplans'),
                    ],
                    'vilageAms' => [
                        'label' => 'Строительный  АМС',
                        'icon'  => 'icon-font',
                        'url'   => \Backend::url('glider/region/vilageams'),
                    ],
                    'microprovide' => [
                        'label'       => 'Микро-провайдер-План',
                        'url'         => Backend::url('glider/region/microprovide'),
                        'icon'        => 'icon-podcast',
                    ],
                    'newhistory' => [
                        'label' => 'История развития',
                        'icon'  => 'icon-book',
                        'url'   => \Backend::url('glider/region/newhistory'),
                      ],
                    ],
                ],
            'access' => [
                'label' => 'Переход на сайт',
                'icon'  => 'icon-map',
                'url'   => 'http://127.0.0.1:12002',
            ],
        ];
    }
    public function registerFormWidgets()
    {
        return [
            Coordinates::class => [
                'label' => 'Coordinaes',
                'code' => 'coords'
            ],
            Web::class => [
                'label' => 'webCoord',
                'code' => 'web'
            ],
            Line::class => [
                'label' => 'lineCoord',
                'code' => 'line'
            ],
            Boximage::class => [
                'label' => 'Images',
                'code' => 'boximage'
            ],
            Coordplace::class => [
                'label' => 'Coordinates of place',
                'code' => 'coordplace'
            ],
            Coordspm::class =>
            [
                'label' => 'Coordinates 2 in 1',
                'code' => 'coordpm'
            ]
        ];
    }
}