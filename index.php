<?php

@include_once __DIR__ . '/vendor/autoload.php';
include_once __DIR__ . '/src/Host.php';
include_once __DIR__ . '/src/MarkdownPlus.php';

Kirby::plugin('pgfactory/markdownplus', [
    'components' => [
        'markdown' => function (Kirby $kirby, string|null $text = null) {
            if (!$text) {
                return '';
            }
            $md = new PgFactory\MarkdownPlus\MarkdownPlus();
            return $md->compile($text);
        }
    ]
]);


/**
 * Kirby's page() helper, except that the current page may be overridden by the application
 * (see Host::setPageResolver()).
 * @param string|null $arg
 * @return \Kirby\Cms\Page|mixed|null
 */
function pfyPage(string|null $arg = null)
{
    if ($arg === null) {
        return PgFactory\MarkdownPlus\Host::page();
    }
    return page($arg);
} // pfyPage
