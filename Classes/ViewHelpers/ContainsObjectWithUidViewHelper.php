<?php
namespace Cylancer\Participants\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 *
 * This file is part of the "Participants" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */
class ContainsObjectWithUidViewHelper extends AbstractViewHelper
{

    public function initializeArguments(): void
    {
        $this->registerArgument('uid', 'mixed', 'The object uid', true);
        $this->registerArgument('objects', 'mixed', 'Array or ObjectStorage of domain objects', true);
    }

    public function render(): bool
    {
        $uid = (int) $this->arguments['uid'];
        foreach ($this->arguments['objects'] ?? [] as $object) {
            if ($object->getUid() === $uid) {
                return true;
            }
        }

        return false;
    }
}
