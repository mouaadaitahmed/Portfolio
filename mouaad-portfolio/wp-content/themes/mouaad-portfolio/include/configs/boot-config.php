<?php

return [
    'always' => [
        MP\Customizer\ResumeSetting::class,
        MP\Project\ProjectPostType::class,
        MP\Project\TechTaxonomy::class,
        MP\Contact\AjaxHandler::class,
    ],
    'admin' => [
        MP\Project\ProjectMetaBox::class,
    ],
    'front' => [
        MP\Asset\EnqueueAssets::class,
    ],
];
