<?php
if (PHP_SAPI !== 'cli') {
    exit(1);
}

error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});
require_once dirname(__DIR__) . '/Browser.php';

function checkBrowserResult($condition, $case)
{
    if (!$condition) {
        throw new RuntimeException($case);
    }
}

class LegacyBrowserExample extends Browser
{
    public function rawAgent()
    {
        return $this->_agent;
    }

    protected function checkBrowserEdge()
    {
        return parent::checkBrowserEdge();
    }
}

$browser = new LegacyBrowserExample('Chrome/120.0.0.0 Safari/537.36');
checkBrowserResult($browser instanceof \cbschuld\Browser, 'Global alias');
checkBrowserResult($browser->getBrowser() === Browser::BROWSER_CHROME, 'Chrome');
foreach (array('Edge/' => false, 'Edg/' => false, 'EdgA/' => true, 'EdgiOS/' => true) as $marker => $mobile) {
    $ua = 'Mozilla/5.0 Chrome/120.0 Safari/537.36 ' . $marker . '119.10';
    $browser->setUserAgent($ua);
    checkBrowserResult($browser->rawAgent() === $ua, 'Subclass access');
    checkBrowserResult($browser->getBrowser() === Browser::BROWSER_EDGE, $marker);
    checkBrowserResult($browser->isMobile() === $mobile, 'Mobile ' . $marker);
    checkBrowserResult($browser->getVersion() === '119.10', 'Edge version');
    checkBrowserResult($browser->compareVersion('119.9'), 'Numeric comparison');
    checkBrowserResult(!$browser->compareVersion('120'), 'Upper bound');
    checkBrowserResult($browser->compareVersion('119.10', '=='), 'Equality');
}

$browser->setUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:115.0) Gecko/20100101 Firefox/115.0');
checkBrowserResult($browser->getBrowser() === Browser::BROWSER_FIREFOX, 'Firefox');
checkBrowserResult(!$browser->isMobile(), 'Reset mobile flag');
$browser->setUserAgent('Mozilla/5.0 Chrome/90.0 Mobile UCBrowser/13.4.0');
checkBrowserResult($browser->getBrowser() === Browser::BROWSER_UCBROWSER, 'UC before Chrome');
$browser->setUserAgent('');
checkBrowserResult($browser->getBrowser() === Browser::BROWSER_UNKNOWN, 'Empty agent');
echo 'Browser compatibility checks passed on PHP ', PHP_VERSION, PHP_EOL;
