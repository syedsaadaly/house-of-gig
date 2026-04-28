<?php

namespace App\Services;

use App\Models\Service;
use App\Models\User; // Vendor = User
use Illuminate\Support\Collection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ServiceSearchService
{
    /**
     * Search services by filters and membership rules
     */
    public function search(array $filters, ?string $userPackageType, int $allowedVendors): Collection
    {
        if (!$userPackageType || $allowedVendors === 0) {
            return collect();
        }

        $vendors = User::role('vendor')
            ->with(['activeSubscription.membership','vendorProfile'])
            ->get()
            ->filter(function ($vendor) use ($userPackageType) {
                $membership = $vendor->activeSubscription?->membership;
                return $membership && $this->vendorMatchesUserPackage($membership->package_type, $userPackageType);
            });


        if ($vendors->isEmpty()) {
            return collect();
        }

        $priorityPackages = $this->vendorPackagePriority($userPackageType);

        $vendors = $vendors->sortBy(function ($vendor) use ($priorityPackages) {
            return array_search(
                $vendor->activeSubscription->membership->package_type,
                $priorityPackages
            );
        })->take($allowedVendors);

        $activeSubscriptionIds = $vendors->map(function ($vendor) {
            return $vendor->vendorProfile->id ?? null;
        });

        $servicesQuery = Service::whereIn('vendor_id', $activeSubscriptionIds);

        if (!empty($filters['service'])) {
            $servicesQuery->where('name', 'like', "%{$filters['service']}%");
        }
        if (!empty($filters['location'])) {
            $servicesQuery->where('location', 'like', "%{$filters['location']}%");
        }
        if (!empty($filters['category_id'])) {
            $servicesQuery->where('category_id', $filters['category_id']);
        }

        return $servicesQuery->with('vendor')->get();
    }

    /**
     * Check if vendor package matches user membership package rules
     */
    protected function vendorMatchesUserPackage(string $vendorPackage, string $userPackage): bool
    {
        $priority = $this->vendorPackagePriority($userPackage);
        return in_array($vendorPackage, $priority);
    }

    /**
     * Vendor package priority based on user membership
     */
    protected function vendorPackagePriority(string $userPackage): array
    {
        return match ($userPackage) {
            'basic'    => ['basic'],
            'standard' => ['standard', 'basic'],
            'advanced'  => ['advanced', 'standard', 'basic'],
            default    => ['basic'],
        };
    }

     /**
     * Check how many images vendor can still upload
     */
    public function remainingVendorImages(User $vendor): int|string
    {
        $subscription = $vendor->activeSubscription;
        $membership   = $subscription?->membership;

        if (!$membership) {
            return 0;
        }

        if ($membership->photos_allowed === 'unlimited') {
            return 'unlimited';
        }

        $allowed = (int) ($membership->photos_allowed ?? 0);

        if ($allowed === 0) {
            return 0;
        }

        $serviceIds = Service::where('vendor_id', $vendor->vendorProfile->id)
            ->pluck('id');

        if ($serviceIds->isEmpty()) {
            return $allowed;
        }

        $used = Media::where('model_type', Service::class)
            ->whereIn('model_id', $serviceIds)
            ->count();

        return max(0, $allowed - $used);
    }
}

