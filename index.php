<?php

/**
 * @defgroup plugins_generic_canonicalUrl Canonical URL Plugin
 */

/**
 * @file plugins/generic/canonicalUrl/index.php
 *
 * Distributed under the GNU GPL v3.
 *
 * @brief Wrong-package guard for the Canonical URL plugin. OJS 3.4 and 3.5 load the
 *   namespaced class CanonicalUrlPlugin directly and never read this file; OJS 3.3 loads
 *   every plugin through it.
 */

// This package is for OJS 3.4 and 3.5. A package installed on OJS 3.3 by mistake is
// stopped here: without this, the whole 3.3 site fails. OJS 3.4+ has already loaded its
// namespaced application class at this point; OJS 3.3 has no such class.
// The second argument must stay false: with autoloading, another plugin's class loader on
// a 3.3 site can load a core file twice, which is a fatal error. Do not test the plain
// name 'PKPApplication': 3.3, 3.4 and 3.5 all define it.
if (!class_exists('PKP\core\PKPApplication', false)) {
    // OJS 3.3 expects a plugin object here (returning nothing trips an assertion), so
    // return a placeholder that adds no hooks and says what to install.
    // tara-yoksay: P04 (import() runs only on OJS 3.3, where it exists)
    import('lib.pkp.classes.plugins.GenericPlugin');
    if (!class_exists('CanonicalUrlPlugin', false)) {
        class CanonicalUrlPlugin extends GenericPlugin
        {
            public function register($category, $path, $mainContextId = null)
            {
                parent::register($category, $path, $mainContextId);
                return true; // listed, but adds no hooks: the site is not touched
            }

            public function getDisplayName()
            {
                return 'Canonical URL (wrong package)';
            }

            public function getDescription()
            {
                return 'This package is for OJS 3.4 and 3.5 and does nothing on this site. '
                    . 'Delete it and install the OJS 3.3 package (canonicalUrl-ojs3.3-<version>.tar.gz).';
            }
        }
    }
    return new CanonicalUrlPlugin();
}

return new \APP\plugins\generic\canonicalUrl\CanonicalUrlPlugin();
