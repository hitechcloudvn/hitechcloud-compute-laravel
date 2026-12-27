<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Compute\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Compute endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/service', 'services->service()', ''],
        ['GET', '/service/{id}', 'services->serviceDetails()', ''],
        ['GET', '/service/{id}/methods', 'services->serviceMethods()', ''],
        ['POST', '/service/{id}/cancel', 'services->serviceCancel()', 'dangerous'],
        ['GET', '/service/{id}/label', 'services->serviceGetLabel()', ''],
        ['POST', '/service/{id}/label', 'services->serviceSetLabel()', ''],
        ['POST', '/service/{id}/renew', 'services->serviceRenew()', 'dangerous'],
        ['GET', '/service/{id}/cycle', 'services->serviceCycle()', ''],
        ['POST', '/service/{id}/cycle', 'services->serviceCycleSet()', ''],
        ['GET', '/service/{id}/upgrade', 'cloudVirtualMachine->upgrade()', ''],
        ['POST', '/service/{id}/upgrade', 'cloudVirtualMachine->upgradeTest()', ''],
        ['GET', '/service/{id}/vms', 'cloudVirtualMachine->vms()', ''],
        ['POST', '/service/{id}/vms', 'cloudVirtualMachine->vmsCreate()', ''],
        ['GET', '/service/{id}/vms/{vmid}', 'cloudVirtualMachine->vmsGet()', ''],
        ['DELETE', '/service/{id}/vms/{vmid}', 'cloudVirtualMachine->vmsDelete()', 'dangerous'],
        ['PUT', '/service/{id}/vms/{vmid}', 'cloudVirtualMachine->vmsEdit()', ''],
        ['POST', '/service/{id}/vms/{vmid}/stop', 'cloudVirtualMachine->vmsStop()', ''],
        ['POST', '/service/{id}/vms/{vmid}/start', 'cloudVirtualMachine->vmsStart()', ''],
        ['POST', '/service/{id}/vms/{vmid}/reboot', 'cloudVirtualMachine->vmsReboot()', ''],
        ['POST', '/service/{id}/vms/{vmid}/rebuild', 'cloudVirtualMachine->vmsRebuild()', 'dangerous'],
        ['GET', '/service/{id}/resources', 'cloudVirtualMachine->resources()', ''],
        ['GET', '/service/{id}/vms/{vmid}/usage/cpu', 'cloudVirtualMachine->vmsUsageCpu()', ''],
        ['GET', '/service/{id}/vms/{vmid}/usage/net', 'cloudVirtualMachine->vmsUsageNet()', ''],
        ['GET', '/service/{id}/vms/{vmid}/usage/memory', 'cloudVirtualMachine->vmsUsageDisk()', ''],
        ['GET', '/service/{id}/vms/{vmid}/images', 'cloudVirtualMachine->images()', ''],
        ['POST', '/service/{id}/vms/{vmid}/images', 'cloudVirtualMachine->imagesMount()', ''],
        ['GET', '/service/{id}/templates/{vmid}', 'cloudVirtualMachine->templatesRebuild()', ''],
        ['POST', '/service/{id}/vms/{vmid}/boot', 'cloudVirtualMachine->bootorder()', 'dangerous'],
        ['POST', '/service/{id}/vms/{vmid}/tuntap', 'cloudVirtualMachine->pxe()', ''],
        ['POST', '/service/{id}/vms/{vmid}/suspend', 'virtualizorServices->vmsSuspend()', ''],
        ['POST', '/service/{id}/vms/{vmid}/unsuspend', 'virtualizorServices->vmsUnsuspend()', ''],
        ['POST', '/service/{id}/vms/{vmid}/resetpwd', 'virtualizorServices->vmsResetPwd()', 'dangerous'],
        ['GET', '/service/{id}/vms/{vmid}/rebuild', 'virtualizorServices->vmsRebuildList()', ''],
        ['POST', '/service/{id}/vms/{vmid}/addsshkey', 'virtualizorServices->vmsResetPwd2()', 'dangerous'],
        ['POST', '/service/{id}/vms/{vmid}/shutdown', 'cloudService->vmsShutdown()', ''],
        ['POST', '/service/{id}/vms/{vmid}/reset', 'cloudService->vmsReset()', 'dangerous'],
        ['GET', '/service/{id}/vms/{vmid}/ips', 'cloudService->vmInterfaceListIp()', ''],
        ['GET', '/service/{id}/vms/{vmid}/ippool', 'cloudService->vmInterfaceListIplist()', ''],
        ['POST', '/service/{id}/vms/{vmid}/ippool/{pool}', 'cloudService->vmInterfaceAllocateIp()', ''],
        ['GET', '/service/{id}/networks', 'cloudService->networks()', ''],
        ['GET', '/service/{id}/vms/{vmid}/interfaces', 'cloudService->vmInterfaceList()', ''],
        ['POST', '/service/{id}/vms/{vmid}/interfaces', 'cloudService->vmInterfaceCreate()', ''],
        ['GET', '/service/{id}/vms/{vmid}/interfaces/{iface}', 'cloudService->vmInterfaceDetails()', ''],
        ['PUT', '/service/{id}/vms/{vmid}/interfaces/{iface}', 'cloudService->vmInterfaceUpdate()', ''],
        ['DELETE', '/service/{id}/vms/{vmid}/interfaces/{iface}', 'cloudService->vmInterfaceRemove()', ''],
        ['GET', '/service/{id}/fibacloud/status', 'fibaCloud->status()', ''],
        ['POST', '/service/{id}/fibacloud/power', 'fibaCloud->power()', ''],
        ['GET', '/service/{id}/fibacloud/templates', 'fibaCloud->templates()', ''],
        ['POST', '/service/{id}/vms/{vmid}/rescue', 'vCloudStackPublicCloud->vmsRescue()', ''],
        ['POST', '/service/{id}/vms/{vmid}/unrescue', 'vCloudStackPublicCloud->vmsUnrescue()', ''],
        ['GET', '/service/{id}/vms/{vmid}/console', 'vCloudStackPublicCloud->vmsGet2()', ''],
        ['GET', '/service/{id}/vms/{vmid}/usage', 'vCloudStackPublicCloud->vmsGet3()', ''],
        ['GET', '/location_v2/countries', 'locationV2->getCountries()', ''],
        ['GET', '/location_v2/{code}/state', 'locationV2->getState()', ''],
        ['GET', '/location_v2/state/{id}/city', 'locationV2->getCity()', ''],
        ['GET', '/location_v2/state/city/{name}', 'locationV2->getCityByStateName()', ''],
        ['GET', '/service/{id}/openclawmanagement/status', 'openClawManagement->status2()', ''],
        ['POST', '/service/{id}/openclawmanagement/restart', 'openClawManagement->restart()', ''],
        ['GET', '/service/{id}/htcpve/status', 'hiTechCloudProxmox->status3()', ''],
        ['POST', '/service/{id}/htcpve/power', 'hiTechCloudProxmox->power2()', ''],
        ['GET', '/service/{id}/htcpve/vms', 'hiTechCloudProxmox->vms2()', ''],
        ['GET', '/service/{id}/htcpve/ips', 'hiTechCloudProxmox->ips()', ''],
        ['POST', '/service/{id}/htcpve/rdns', 'hiTechCloudProxmox->rdns()', ''],
        ['GET', '/service/{id}/htcpve/backups', 'hiTechCloudProxmox->backups()', ''],
        ['POST', '/service/{id}/htcpve/backups', 'hiTechCloudProxmox->createbackup()', ''],
        ['GET', '/service/{id}/htcpve/snapshots', 'hiTechCloudProxmox->snapshots()', ''],
        ['POST', '/service/{id}/htcpve/snapshots', 'hiTechCloudProxmox->createsnapshot()', ''],
        ['GET', '/service/{id}/htcpve/usage', 'hiTechCloudProxmox->usage()', ''],
        ['GET', '/service/{id}/htcvz/status', 'hiTechCloudVirtualizor->status4()', ''],
        ['POST', '/service/{id}/htcvz/power', 'hiTechCloudVirtualizor->power3()', ''],
        ['GET', '/service/{id}/htcvz/bandwidth', 'hiTechCloudVirtualizor->bandwidth()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:compute:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Compute API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudCompute::client()->...');

        return self::SUCCESS;
    }
}
