<?php

declare(strict_types=1);

namespace Pagemachine\MatomoTracking\Tracking;

interface ActionTrackerInterface
{
    /**
     * @throws TrackingRequestException
     */
    public function track(InstanceInterface $instance, ActionInterface $action): void;
}
