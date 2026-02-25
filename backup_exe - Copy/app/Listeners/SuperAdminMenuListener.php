<?php

namespace App\Listeners;

use App\Events\SuperAdminMenuEvent;

class SuperAdminMenuListener
{
    public function handle(SuperAdminMenuEvent $event): void
    {
        $module = 'Base';
        $menu   = $event->menu;

        // ✅ Dashboard
        $menu->add([
            'category'   => 'General',
            'title'      => __('Dashboard'),
            'icon'       => 'home',
            'name'       => 'dashboard',
            'parent'     => null,
            'order'      => 1,
            'ignore_if'  => [],
            'depend_on'  => [],
            'route'      => 'dashboard',
            'module'     => $module,
            'permission' => ''
        ]);

       // Organisation
            $menu->add([
                'category'   => 'General',
                'title'      => __('Organisation'),
                'icon'       => 'building',
                'name'       => 'organisation',
                'parent'     => null,
                'order'      => 2,
                'ignore_if'  => [],
                'depend_on'  => [],
                'route'      => 'organisations.index',
                'module'     => 'Base',
                'permission' => ''
            ]);

    }
}
