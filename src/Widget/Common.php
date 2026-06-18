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
use Ge\Helper\Browser;

/**
 * Виджета для формирования интерфейса общей информации о пользователе в панели пуска.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\Workspace\Widget
 * @since 1.0
 */
class Common extends Widget
{
    /**
     * {@inheritdoc}
     */
    public string $viewFile = '/widgets/common';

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
    public string $title = 'Common';

    /**
     * {@inheritdoc}
     */
    public string $role = 'menuitem';

    /**
     * {@inheritdoc}
     */
    public function getParams(): array
    {
        if (!Ge::hasUserIdentity()) {
            return [];
        }

        /** @var \Ge\Panel\User\UserIdentity $identity */
        $identity = Ge::userIdentity();
        /** @var \Ge\Panel\User\UserRoles $useRoles */
        $useRoles = $identity->getRoles()->all();
        /** @var \Ge\Panel\User\UserProfile $profile */
        $profile = $identity->getProfile();

        // доступные группы пользователей
        $roles = [];
        foreach ($useRoles as $id => $role) {
            $roles[] = $role['name'] . ' (' . $role['shortname'] . ')';
        }

        // имя
        if ($profile->name)
            $name = $profile->name;
        else {
            $name = [];
            if ($profile->secondName)
                $name[] = $profile->secondName;
            if ($profile->firstName)
                $name[] = $profile->firstName;
            if ($profile->patronymicName)
                $name[] = $profile->patronymicName;
            $name = implode(' ', $name);
        }

        // информация о сайте
        $siteMeta = [
            'domain'      => $_SERVER['SERVER_NAME'],
            'id'          => '',
            'dataId'      => '',
            'title'       => '',
            'description' => '',
            'robots'      => '',
            'active'      => false
        ];
        if (GE_MULTISITE && Ge::$services->isRegistered('multiSite')) {
            /** @var array|null $site */
            $site = Ge::$app->multiSite->getByDomain();
            if ($site) {
                $meta = Ge::$app->multiSite->getDefaultSiteMeta($site['id']);
                if ($meta) {
                    $siteMeta = array_merge($siteMeta, $meta);
                    $siteMeta['id']     = $site['id'];
                    $siteMeta['dataId'] = $site['dataId'];
                    $siteMeta['active'] = $site['active'];
                }
            }
        } else {
            $meta = Ge::$app->page->getDefaultMeta();
            if ($meta)
                $siteMeta = array_merge($siteMeta, $meta);
                $siteMeta['active'] = Ge::$app->page->active;
        }

        return [
            'profileName' => $name,
            'username'    => $identity->getUsername(),
            'visitedDate' => Ge::$app->formatter->toDateTime($identity->visitedDate),
            'browser'     => Browser::browserName(),
            'os'          => Browser::platformName(),
            'ipAddress'   => Ge::$app->request->getUserIp(),
            'roles'       => implode(', ', $roles),
            'site'        => $siteMeta
        ];
    }
}
