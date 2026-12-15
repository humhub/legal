<?php

/**
 * @link https://www.humhub.org/
 * @copyright Copyright (c) HumHub GmbH & Co. KG
 * @license https://www.humhub.com/licences
 */

namespace humhub\modules\legal\jobs;

use humhub\modules\content\models\ContentContainerSetting;
use humhub\modules\legal\Module;
use humhub\modules\legal\services\ExportService;
use humhub\modules\queue\LongRunningActiveJob;
use Yii;

class DeletePackages extends LongRunningActiveJob
{
    /**
     * @inheritdoc
     */
    public function run()
    {
        /* @var Module $module */
        $module = Yii::$app->getModule('legal');

        $userIds = ContentContainerSetting::find()
            ->select('user.id')
            ->innerJoin('user', 'user.contentcontainer_id = contentcontainer_setting.contentcontainer_id')
            ->where(['contentcontainer_setting.module_id' => 'legal'])
            ->andWhere(['contentcontainer_setting.name' => ExportService::PACKAGE_TIME])
            ->andWhere(['<', 'contentcontainer_setting.value', time() - ($module->getExportUserDays() * 86400)])
            ->column();

        foreach ($userIds as $userId) {
            if (!ExportService::instance((int)$userId)->deletePackage()) {
                Yii::error('Cannot delete data package for the user #' . $userId, 'legal');
            }
        }
    }
}
