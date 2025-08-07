# 获取当前项目使用的 ThinkPHP 版本号

可用于所有 ThinkPHP 版本。

## 原理

从根目录中的 composer.lock 读取版本号。

## 安装

```php
composer require guoguo882010/thinkphp-version
```

## 使用

```php

use RSHDSDK\ThinkPHPVersion\ThinkPHPVersion;

ThinkPHPVersion::getVersion(); //输出：5.1.42

```