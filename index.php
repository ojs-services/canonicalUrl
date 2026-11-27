<?php

/**
 * @defgroup plugins_generic_canonicalUrl Canonical URL Plugin
 */

/**
 * @file plugins/generic/canonicalUrl/index.php
 *
 * Distributed under the GNU GPL v3.
 *
 * @brief Wrapper for the Canonical URL plugin (OJS 3.3).
 */

// This package is for OJS 3.3. OJS 3.4 and 3.5 have already loaded their namespaced
// application class when a plugin's index.php is read; OJS 3.3 has no such class. So on
// 3.4+ (wrong package, e.g. left in place when the site was upgraded) this file loads none
// of the plugin's code.
// The second argument must stay false: with autoloading, another plugin's class loader on
// a 3.3 site can load a core file twice, which is a fatal error. Do not test the plain
// name 'PKPApplication': 3.4 and 3.5 also define it, as an alias.
if (class_exists('PKP\core\PKPApplication', false)) {
	// Stay listed under the plugin's own name but add no hooks: the plugin list then
	// offers "Upgrade", which takes the OJS 3.4-3.5 package in one step. The class keeps
	// the name in version.xml, which OJS checks when it loads the plugin by that name.
	if (!class_exists('CanonicalUrlPlugin', false)) {
		class CanonicalUrlPlugin extends \PKP\plugins\GenericPlugin {
			public function getName() {
				return 'canonicalurlplugin';
			}

			public function register($category, $path, $mainContextId = null) {
				parent::register($category, $path, $mainContextId);
				return true; // listed, but adds no hooks: the site is not touched
			}

			public function getDisplayName() {
				return 'Canonical URL (OJS 3.3 package)';
			}

			public function getDescription() {
				return 'This is the OJS 3.3 package and does nothing on this site. '
					. 'Choose Upgrade and upload the OJS 3.4-3.5 package (canonicalUrl-ojs3.4-3.5-<version>.tar.gz); '
					. 'the settings are kept.';
			}
		}
	}
	return new CanonicalUrlPlugin();
}

require_once('CanonicalUrlPlugin.inc.php');

return new CanonicalUrlPlugin();
