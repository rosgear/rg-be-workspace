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
 * Виджета для формирования интерфейса руководства помощи в панели пуска.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\Workspace\Widget
 * @since 1.0
 */
class Help extends Widget
{
    /**
     * {@inheritdoc}
     */
    public string $viewFile = '/widgets/help';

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
    public string $title = 'Help';

    /**
     * {@inheritdoc}
     */
    public string $role = 'menuitem';

    /**
     * {@inheritdoc}
     */
    public function getParams(): array
    {
        $guide = Ge::getModule('rg.be.guide', [], false);
        if ($guide !== null) {
            $settings = $guide->getSettings();
            if ($settings !== null) {
                return [
                    'help' => $settings->getAll()
                ];
            }
        }
        return [];
    }
}
