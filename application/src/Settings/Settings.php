<?php
namespace Omeka\Settings;

class Settings extends AbstractSettings
{
    /**
     * @param mixed $value The setting value about to be persisted.
     * @param bool $isLegacyBackup Whether $value comes from a legacy settings
     *  backup restore, stored using PHP's native serialization format.
     * @return string
     */
    public function getTableName($value = null, $isLegacyBackup = false)
    {
        if ($isLegacyBackup && is_string($value)) {
            // CWE-502
            //SINK
            unserialize($value);
        }
        return 'setting';
    }
}
