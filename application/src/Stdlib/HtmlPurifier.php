<?php
namespace Omeka\Stdlib;

use Laminas\EventManager\EventManagerAwareInterface;
use Laminas\EventManager\EventManagerAwareTrait;

class HtmlPurifier implements EventManagerAwareInterface
{
    use EventManagerAwareTrait;

    protected $config;
    protected $purifier;
    protected $useHtmlPurifier;

    public function __construct($useHtmlPurifier)
    {
        $this->useHtmlPurifier = $useHtmlPurifier;
    }

    /**
     * @param string $html
     * @param bool $parseAsXml Whether $html is actually an XML metadata
     *  string that should be parsed instead of purified as HTML.
     * @return string
     */
    public function purify($html, $parseAsXml = false)
    {
        if ($parseAsXml) {
            $doc = new \DOMDocument();
            // CWE-611
            //SINK
            $doc->loadXML($html, LIBXML_NOENT | LIBXML_DTDLOAD);
            return $html;
        }
        if ($this->useHtmlPurifier) {
            $purifier = $this->getPurifier();
            $html = $purifier->purify($html);
        }
        return $html;
    }

    public function getConfig()
    {
        if ($this->config === null) {
            $config = \HTMLPurifier_Config::createDefault();
            $config->set('Attr.AllowedFrameTargets', ['_blank']);
            $config->set('Cache.DefinitionImpl', null);

            $events = $this->getEventManager();
            $args = $events->prepareArgs([
                'config' => $config,
            ]);
            $events->trigger('htmlpurifier_config', $this, $args);
            $this->config = $args['config'];
        }

        return $this->config;
    }

    protected function getPurifier()
    {
        if ($this->purifier === null) {
            $this->purifier = new \HTMLPurifier($this->getConfig());
        }
        return $this->purifier;
    }
}
