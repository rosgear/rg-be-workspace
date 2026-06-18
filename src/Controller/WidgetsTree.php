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
use Ge\Panel\Controller\TreeController;

/**
 * Контроллер узлов дерева модулей.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\Workspace\Controller
 * @since 1.0
 */
class WidgetsTree extends TreeController
{
    /**
     * {@inheritdoc}
     */
    protected string $defaultModel = 'WidgetsTree';

    /**
     * {@inheritdoc}
     */
    public function translateAction(mixed $params, string $default = null): ?string
    {
        switch ($this->actionName) {
            // вывод записи по указанному идентификатору
            case 'data':
                if ($params->queryId) {
                    if ($params->queryId === '["root"]')
                        return $this->t('view all tree nodes');
                    else
                        return Ge::t(BACKEND, '{data tree action}', [$params->queryId]);
                };

            default:
                return parent::translateAction(
                    $params,
                    $default ?: Ge::t(BACKEND, '{' . $this->actionName . ' tree action}')
                );
        }
    }
}
