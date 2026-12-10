<?php

namespace PgFactory\MarkdownPlus;

use Closure;
use Kirby\Cms\Page;

/**
 * What MarkdownPlus needs from the application it runs in (e.g. PageFactory).
 * The application provides it via the setters, typically once per request:
 *
 *     Host::setDev(true);
 *     Host::setTranslator(fn(string $key, string $default) => ...);
 *     Host::setMacroHandler(fn(string $name, string $args) => ...);
 *     Host::setPageResolver(fn() => $currentPage);
 *
 * Everything has a standalone default, so MarkdownPlus also works on its own.
 */
final class Host
{
    private static bool $dev = false;
    /** @var Closure|null fn(string $key, string $default): string */
    private static ?Closure $translator = null;
    /** @var Closure|null fn(string $macroName, string $argStr): mixed - returns false for unknown macros */
    private static ?Closure $macroHandler = null;
    /** @var Closure|null fn(): ?Page - null means: Kirby's current page */
    private static ?Closure $pageResolver = null;


    /**
     * @param bool $dev  development mode: e.g. more verbose logging
     * @return void
     */
    public static function setDev(bool $dev): void
    {
        self::$dev = $dev;
    } // setDev


    /**
     * @param Closure|null $fn  fn(string $key, string $default): string; null: texts aren't translated
     * @return void
     */
    public static function setTranslator(?Closure $fn): void
    {
        self::$translator = $fn;
    } // setTranslator


    /**
     * @param Closure|null $fn  fn(string $macroName, string $argStr): mixed, false for unknown macros;
     *                          null: macros aren't supported
     * @return void
     */
    public static function setMacroHandler(?Closure $fn): void
    {
        self::$macroHandler = $fn;
    } // setMacroHandler


    /**
     * @param Closure|null $fn  fn(): ?Page - page to be treated as current page; null: Kirby's current page
     * @return void
     */
    public static function setPageResolver(?Closure $fn): void
    {
        self::$pageResolver = $fn;
    } // setPageResolver


    /**
     * @return bool
     */
    public static function isDev(): bool
    {
        return self::$dev;
    } // isDev


    /**
     * @param string $key
     * @param string $default  text used if no translator is set (or it has none for the key)
     * @return string
     */
    public static function translate(string $key, string $default): string
    {
        return self::$translator ? (string)(self::$translator)($key, $default) : $default;
    } // translate


    /**
     * @return bool  whether a macro handler is set
     */
    public static function hasMacros(): bool
    {
        return self::$macroHandler !== null;
    } // hasMacros


    /**
     * @param string $macroName
     * @param string $argStr
     * @return mixed  macro output, false if the macro is unknown or macros aren't supported
     */
    public static function macro(string $macroName, string $argStr): mixed
    {
        return self::$macroHandler ? (self::$macroHandler)($macroName, $argStr) : false;
    } // macro


    /**
     * @return Page|null  the current page (possibly overridden by the application)
     */
    public static function page(): ?Page
    {
        return (self::$pageResolver ? (self::$pageResolver)() : null) ?? page();
    } // page

} // Host
