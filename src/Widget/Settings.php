<?php
/**
 * Этот файл является частью модуля веб-приложения RosGear.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

namespace Rg\Backend\Workspace\Widget;

use Ge;

/**
 * Виджет вывода элементов конфигурации (пункт "Конфигурация") панели пуска.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\Workspace\Widget
 * @since 1.0
 */
class Settings extends Widget
{
    /**
     * {@inheritdoc}
     */
    public string $viewFile = '/widgets/settings';

    /**
     * {@inheritdoc}
     */
    public array $viewOptions = [
        'useLocalize'   => true, // локализация для имён шаблонов
        'forceLocalize' => true, // имя шаблона соответствует выбранному языку
    ];

    /**
     * {@inheritdoc}
     */
    public string $title = 'Settings';

    /**
     * {@inheritdoc}
     */
    public string $role = 'menuitem';

    /**
     * {@inheritdoc}
     */
    public string $dataRole = 'data-role';

    /**
     * {@inheritdoc} 
     */
    public function getParams(): array
    {
        /** @var \Rg\Backend\Partitionbar\Module $module */
        $module = Ge::createModule('rg.be.partitionbar');
        if ($module) {
            /** @var \Rg\Backend\Partitionbar\Workspace\Bootslide $bootslide */
            $bootslide = $module->getModel('Workspace\Bootslide');
            return [
                'items' => $bootslide->getItems()
            ];
        }
        return [];
    }
}
