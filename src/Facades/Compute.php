<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Compute\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Compute\ComputeClient.
 *
 * @property-read \HiTechCloud\Compute\Resources\ServicesResource $services
 * @property-read \HiTechCloud\Compute\Resources\CloudVirtualMachineResource $cloudVirtualMachine
 * @property-read \HiTechCloud\Compute\Resources\VirtualizorServicesResource $virtualizorServices
 * @property-read \HiTechCloud\Compute\Resources\CloudServiceResource $cloudService
 * @property-read \HiTechCloud\Compute\Resources\FibaCloudResource $fibaCloud
 * @property-read \HiTechCloud\Compute\Resources\VCloudStackPublicCloudResource $vCloudStackPublicCloud
 * @property-read \HiTechCloud\Compute\Resources\LocationV2Resource $locationV2
 * @property-read \HiTechCloud\Compute\Resources\OpenClawManagementResource $openClawManagement
 * @property-read \HiTechCloud\Compute\Resources\HiTechCloudProxmoxResource $hiTechCloudProxmox
 * @property-read \HiTechCloud\Compute\Resources\HiTechCloudVirtualizorResource $hiTechCloudVirtualizor
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Compute\ComputeClient
 */
final class Compute extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-compute';
    }

    /** The underlying client, for resource access: Compute::client()->services->... */
    public static function client(): \HiTechCloud\Compute\ComputeClient
    {
        /** @var \HiTechCloud\Compute\ComputeClient */
        return static::getFacadeRoot();
    }
}
