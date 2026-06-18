<?php
/**
 * Этот файл является частью модуля веб-приложения RosGear.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

namespace Rg\Backend\Workspace\Controller;

use Ge\Panel\Http\Response;
use Ge\Panel\Controller\BaseController;
use Rg\Backend\Workspace\Widget\WelcomeWindow;

/**
 * Контроллер отображения приветствия при первом запуске рабочего пространства.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\Workspace\Controller
 * @since 1.0
 */
class Welcome extends BaseController
{
    /**
     * Создаёт виджет окна.
     * 
     * @return WelcomeWindow
     */
    public function createWidget(): WelcomeWindow
    {
        $window = new WelcomeWindow();
        return $window;
    }

     /**
     * Действие "index" выводит интерфейс окна приветствия.
     * 
     * @return Response
     */
    public function indexAction(): Response
    {
        /** @var Response $response */
        $response = $this->getResponse();

        /** @var WelcomeWindow $widget */
        $widget = $this->getWidget();
        // если была ошибка при формировании виджета
        if ($widget === false) {
            return $response;
        }

        $response
            ->setContent($widget->run())
            ->meta
                ->addWidget($widget);
        return $response;
    }
}
