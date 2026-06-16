<?php namespace Glider\Softlance;

use Backend;
use System\Classes\PluginBase;

/**
 * softlance Plugin Information File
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
            'name'        => 'softlance',
            'description' => 'No description provided yet...',
            'author'      => 'glider',
            'icon'        => 'icon-leaf'
        ];
    }

    /**
     * Register method, called when the plugin is first registered.
     *
     * @return void
     */
    public function register()
    {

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
        return []; // Remove this line to activate

        return [
            'Glider\Softlance\Components\MyComponent' => 'myComponent',
        ];
    }

    /**
     * Registers any back-end permissions used by this plugin.
     *
     * @return array
     */
    public function registerPermissions()
    {
        return []; // Remove this line to activate

        return [
            'glider.softlance.some_permission' => [
                'tab' => 'softlance',
                'label' => 'Some permission'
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
        return []; // Remove this line to activate

        return [
            'softlance' => [
                'label'       => 'softlance',
                'url'         => Backend::url('glider/softlance/mycontroller'),
                'icon'        => 'icon-leaf',
                'permissions' => ['glider.softlance.*'],
                'order'       => 500,
            ],
        ];
    }
}
