<?php
namespace app\common\util;
use MatthiasMullie\Minify;

class Minifier
{
    public static function minifyCSS(array $files, string $outputFile)
    {
        $minifier = new Minify\CSS();
        foreach ($files as $file) {
            $minifier->add($file);
        }
        $minifier->minify($outputFile);
    }

    public static function minifyJS(array $files, string $outputFile)
    {
        $minifier = new Minify\JS();
        foreach ($files as $file) {
            $minifier->add($file);
        }
        $minifier->minify($outputFile);
    }
}
