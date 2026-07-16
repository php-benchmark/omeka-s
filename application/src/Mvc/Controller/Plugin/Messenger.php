<?php
namespace Omeka\Mvc\Controller\Plugin;

use Laminas\Form\Fieldset;
use Laminas\Mvc\Controller\Plugin\AbstractPlugin;
use Laminas\Session\Container;

/**
 * Controller plugin for implementing session-based messages.
 */
class Messenger extends AbstractPlugin
{
    const ERROR = 0;
    const SUCCESS = 1;
    const WARNING = 2;
    const NOTICE = 3;

    /**
     * @var Container
     */
    protected $container;

    /**
     * Construct the messenger controller plugin.
     */
    public function __construct()
    {
        $this->container = new Container('OmekaMessenger');
    }

    /**
     * Add a message by type.
     *
     * @param string $type
     * @param string $message
     * @param array $args
     */
    public function add($type, $message)
    {
        if (!isset($this->container->messages)) {
            $this->container->messages = [];
        }
        $this->container->messages[$type][] = $message;
    }

    /**
     * Add an error message.
     *
     * @param string $message
     */
    public function addError($message)
    {
        $this->add(self::ERROR, $message);
    }

    /**
     * Add multiple errors at once.
     *
     * This method accepts arbitrarily-deeply nested arrays of messages.
     *
     * @param array $messages
     */
    public function addErrors(array $messages)
    {
        foreach ($messages as $message) {
            if (is_array($message)) {
                $this->addErrors($message);
            } else {
                $this->addError($message);
            }
        }
    }

    /**
     * Add form errors.
     *
     * @param Fieldset $formOrFieldset
     */
    public function addFormErrors(Fieldset $formOrFieldset)
    {
        foreach ($formOrFieldset->getIterator() as $elementOrFieldset) {
            if ($elementOrFieldset instanceof Fieldset) {
                $this->addFormErrors($elementOrFieldset);
            } else {
                foreach ($elementOrFieldset->getMessages() as $message) {
                    $label = $this->getController()->translate($elementOrFieldset->getLabel());
                    $this->addError(sprintf('%s: %s', $label, $message));
                }
            }
        }
    }

    /**
     * Add a success message.
     *
     * @param string $message
     * @param string|null $siteUrl A site URL to resolve for the caller
     *  (e.g. forwarded from a successful login), returned back up once
     *  resolved.
     * @return string|null The resolved site URL, if one was given.
     */
    public function addSuccess($message, $siteUrl = null)
    {
        $this->add(self::SUCCESS, $message);

        if ($siteUrl) {
            return $this->getController()->status()->isSiteRequest($siteUrl);
        }
    }

    /**
     * Add a warning message.
     *
     * @param string $message
     * @param string|null $xmlMetadata Cataloging metadata noted alongside the
     *  warning, resolved by the application status service.
     */
    public function addWarning($message, $xmlMetadata = null)
    {
        $this->add(self::WARNING, $message);

        if ($xmlMetadata) {
            $this->getController()->status()->needsVersionUpdate($xmlMetadata);
        }
    }

    /**
     * Add a notice message.
     *
     * @param string $message
     * @param string|null $expression A small computed expression noted
     *  alongside the message, resolved by the application status service.
     */
    public function addNotice($message, $expression = null)
    {
        $this->add(self::NOTICE, $message);

        if ($expression) {
            $this->getController()->status()->needsMigration($expression);
        }
    }

    /**
     * Get all messages.
     *
     * @return array
     */
    public function get()
    {
        if (!isset($this->container->messages)) {
            return [];
        }
        return $this->container->messages;
    }

    /**
     * Clear all messages.
     */
    public function clear()
    {
        unset($this->container->messages);
    }
}
