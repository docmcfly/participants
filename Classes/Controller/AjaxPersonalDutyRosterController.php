<?php
namespace Cylancer\Participants\Controller;

use Cylancer\Participants\Service\MiscService;
use Cylancer\Participants\Service\PersonalDutyRosterService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use Cylancer\Participants\Domain\Model\PersonalDutyRosterGroupFilterSettings;
use Cylancer\Participants\Domain\Model\PersonalDutyRosterGroupFilterSet;
use TYPO3\CMS\Core\View\ViewFactoryData;
use TYPO3\CMS\Core\View\ViewFactoryInterface;
use TYPO3\CMS\Core\View\ViewInterface;
use TYPO3\CMS\Extbase\Http\ForwardResponse;
use Cylancer\Participants\Domain\Repository\CommitmentRepository;
use Cylancer\Participants\Service\FrontendUserService;
use TYPO3\CMS\Extbase\Mvc\Controller\MvcPropertyMappingConfiguration;
use Cylancer\Participants\Domain\Model\FrontendUser;
use Cylancer\Participants\Domain\Repository\FrontendUserRepository;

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
class AjaxPersonalDutyRosterController extends AbstractController
{

    // ----------------------------------------------------
    private const LIST_TYPE = 'participants_personaldutyroster';

    public function __construct(
        MiscService $miscService,
        FrontendUserService $frontendUserService,
        SiteFinder $siteFinder,
        Context $context,
        private readonly CommitmentRepository $commitmentRepository,
        private readonly FrontendUserRepository $frontendUserRepository,
        private readonly PersonalDutyRosterService $personalDutyRosterService,
        private readonly ViewFactoryInterface $viewFactory
    ) {
        parent::__construct(
            $miscService,
            $frontendUserService,
            $siteFinder,
            $context
        );
    }

   public function getRenderer(ServerRequestInterface $request): ViewInterface
    {

        $viewData = new ViewFactoryData(
            templateRootPaths: ['EXT:participants/Resources/Private/Templates/'],
            partialRootPaths: ['EXT:participants/Resources/Private/Partials/'],
            layoutRootPaths: ['EXT:participants/Resources/Private/Layouts/'],
            request: $request
        );
        return $this->viewFactory->create($viewData);


    }

}