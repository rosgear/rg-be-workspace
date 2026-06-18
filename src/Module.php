<?php
/**
 * Модуль веб-приложения RosGear.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

namespace Rg\Backend\Workspace;

/**
 * Модуль рабочего пространства.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\Workspace
 * @since 1.0
 */
class Module extends \Ge\Panel\Module\Module
{
    /**
     * {@inheritdoc}
     */
    public string $id = 'rg.be.workspace';

    /**
     * {@inheritdoc}
     */
    public function controllerMap(): array
    {
        return [
            'widgetstree' => 'WidgetsTree'
        ];
    }
}
