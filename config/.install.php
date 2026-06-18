<?php
/**
 * Этот файл является частью модуля веб-приложения RosGear.
 * 
 * Файл конфигурации установки модуля.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

return [
    'use'         => BACKEND,
    'id'          => 'rg.be.workspace',
    'name'        => 'Workspace',
    'description' => 'Workspace Control Panel',
    'namespace'   => 'Rg\Backend\Workspace',
    'path'        => '/rg/rg.be.workspace',
    'route'       => 'workspace',
    'routes'      => [
        [
            'type'    => 'crudSegments',
            'options' => [
                'module'      => 'rg.be.workspace',
                'route'       => 'workspace',
                'prefix'      => BACKEND
            ]
        ],
    ],
    'locales'     => ['ru_RU', 'en_GB'],
    'permissions' => [],
    'events'      => [],
    'required'    => [
        ['php', 'version' => '8.2'],
        ['app', 'code' => 'RG Workspace'],
        ['app', 'code' => 'RG CMS'],
        ['app', 'code' => 'RG CRM'],
    ]
];
