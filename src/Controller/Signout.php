<?php
/**
 * Этот файл является частью модуля веб-приложения RosGear.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

namespace Rg\Backend\Workspace\Controller;

use Ge;
use Ge\Helper\Url;
use Ge\Panel\Http\Response;
use Ge\Panel\Controller\BaseController;

/**
 * Контроллер рабочего пространства.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\Workspace\Controller
 * @since 1.0
 */
class Signout extends BaseController
{
    /**
     * {@inheritdoc}
     */
    public function translateAction(mixed $params, string $default = null): ?string
    {
        switch ($this->actionName) {
            // выход из панели управления
            case '':
                return $this->t('sign out of user account');

            default:
                return parent::translateAction($params, $default);
        }
    }

    /**
     * Действие "index" удаляет сессию пользователя.
     * 
     * @return Response
     */
    public function indexAction(): Response
    {
        /** @var Response $response */
        $response = $this->getResponse();

        // проверка, если пользователь имеет сессию
        if (Ge::hasUserIdentity()) {
            //Ge::$app->audit->getDefaultRow(); // запомнить информацию о пользователе
            Ge::$app->session->destroy();
        }
        // перенаправить на страницу авторизации
        $response
            ->meta->command('redirect', Url::toBackend(''));
        return $response;
    }
}
