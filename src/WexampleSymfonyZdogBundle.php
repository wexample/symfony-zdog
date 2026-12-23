<?php

namespace Wexample\SymfonyZdog;

use Wexample\SymfonyHelpers\Class\AbstractBundle;
use Wexample\SymfonyHelpers\Helper\BundleHelper;
use Wexample\SymfonyHelpers\Interface\LoaderBundleInterface;

/**
 * Zdog scenes in a page: the vue component drawing one (vue/zdog-scene), the
 * scene's format and its drawing being js-zdog's.
 */
class WexampleSymfonyZdogBundle extends AbstractBundle implements LoaderBundleInterface
{
    public static function getLoaderFrontPaths(): array
    {
        return [
            BundleHelper::getBundleCssAlias(static::class) => __DIR__.'/../assets/',
        ];
    }
}
