<?php
namespace Cylancer\Participants\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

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
class EventType extends AbstractEntity
{

    /**
     * hidden target groups
     *
     * @var ObjectStorage<FrontendUserGroup>
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     */
    protected $usergroups = null;

    /**
     *
     * @var string
     */
    protected string $title = '';

    /**
     *
     * @var string
     */
    protected string $description = '';

    /**
     *
     * @var string|null
     */
    protected ?string $color = null;

    /**
     * usual duration of the events of this type in minutes
     */
    protected int $duration = 0;

    /**
     * last change of the record (also used for the time stamp of the iCal export)
     */
    protected int $tstamp = 0;

    /**
     * public
     *
     * @var bool
     */
    protected bool $public = true;

    /**
     * __construct
     */
    public function __construct()
    {

        // Do not remove the next line: It would break the functionality
        $this->initStorageObjects();
    }

    /**
     * Initializes all ObjectStorage properties
     * Do not modify this method!
     * It will be rewritten on each save in the extension builder
     * You may modify the constructor of this class instead
     *
     * @return void
     */
    protected function initStorageObjects()
    {
        $this->usergroups = new ObjectStorage();
    }

    /**
     * Adds a user group
     *
     * @param FrontendUserGroup $usergroup
     * @return void
     */
    public function addUsergroup(FrontendUserGroup $usergroup)
    {
        $this->usergroups->attach($usergroup);
    }

    /**
     * Removes a user group
     *
     * @param FrontendUserGroup $usergroupToRemove
     *
     * @return void
     */
    public function removeUsergroup(FrontendUserGroup $usergroupToRemove)
    {
        $this->usergroups->detach($usergroupToRemove);
    }

    /**
     * Returns the usergroups
     *
     * @return ObjectStorage<FrontendUserGroup> $usergroups
     */
    public function getUsergroups()
    {
        return $this->usergroups;
    }

    /**
     * Sets the usergroups
     *
     * @param ObjectStorage<FrontendUserGroup> $usergroups
     * @return void
     */
    public function setUsergroups(ObjectStorage $usergroups)
    {
        $this->usergroups = $usergroups;
    }

    /**
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     *
     * @param string $s
     */
    public function setTitle(string $s): void
    {
        $this->title = $s;
    }

    /**
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     *
     * @param string $s
     */
    public function setDescription(string $s): void
    {
        $this->description = $s;
    }

    /**
     *
     * @return string|null
     */
    public function getColor(): ?string
    {
        return $this->color;
    }

    /**
     *
     * @param string|null $c
     */
    public function setColor(?string $c): void
    {
        $this->color = $c;
    }



    /**
     * Returns the public
     *
     * @return int $public
     */
    public function getPublic(): bool
    {
        return $this->public;
    }

    /**
     * Sets the public
     *
     * @param int $public
     * @return void
     */
    public function setPublic($public): void
    {
        $this->public = $public;
    }

    /**
     * Usual duration of the events of this type in minutes (0: not set yet).
     */
    public function getDuration(): int
    {
        return $this->duration;
    }

    public function setDuration(int $duration): void
    {
        $this->duration = $duration;
    }

    public function getTstamp(): int
    {
        return $this->tstamp;
    }
}
