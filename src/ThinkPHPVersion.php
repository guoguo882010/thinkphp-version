<?php
namespace RSHDSDK\ThinkPHPVersion;

/**
 * 获取当前项目使用的 ThinkPHP 版本号
 */
class ThinkPHPVersion
{
    /**
     * 从 composer.lock 中读取 topthink/framework 的版本号
     * @return string|null
     */
    public static function getVersion()
    {
        $dir = __DIR__;

        while ($dir !== dirname($dir)) {
            $lockPath = $dir . '/composer.lock';
            if (file_exists($lockPath)) {
                $json = file_get_contents($lockPath);
                $data = json_decode($json, true);
                if (isset($data['packages']) && is_array($data['packages'])) {
                    foreach ($data['packages'] as $package) {
                        if (isset($package['name']) && $package['name'] === 'topthink/framework') {
                            return self::removeV($package['version'] ?? null);
                        }
                    }
                }
                break;
            }
            $dir = dirname($dir); // 向上一级
        }

        return null;
    }

    /**
     * 移除版本号第一个字符v
     * @param string|null $version
     * @return string|null
     */
    protected static function removeV($version)
    {
        if (empty($version)) {
            return null;
        }

        return  ltrim($version, 'v');
    }
}