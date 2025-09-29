<?php

namespace App\Filter;

use ApiPlatform\Doctrine\Orm\Filter\AbstractFilter;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use Doctrine\ORM\QueryBuilder;

final class DistanceFilter extends AbstractFilter
{
    protected function filterProperty(
        string $property, 
        $value, 
        QueryBuilder $queryBuilder, 
        QueryNameGeneratorInterface $queryNameGenerator, 
        string $resourceClass, 
        Operation $operation = null, 
        array $context = []
    ): void {
        if ($property !== 'distance' || !isset($value['lat'], $value['lng'], $value['radius'])) {
            return;
        }

        $rootAlias = $queryBuilder->getRootAliases()[0];
        
        // Haversine formula for distance calculation
        $queryBuilder
            ->addSelect(sprintf(
                '(6371 * acos(cos(radians(%f)) * cos(radians(%s.latitude)) * cos(radians(%s.longitude) - radians(%f)) + sin(radians(%f)) * sin(radians(%s.latitude)))) AS HIDDEN distance',
                $value['lat'],
                $rootAlias,
                $rootAlias,
                $value['lng'],
                $value['lat'],
                $rootAlias
            ))
            ->having('distance <= :radius')
            ->setParameter('radius', $value['radius'])
            ->orderBy('distance', 'ASC');
    }

    public function getDescription(string $resourceClass): array
    {
        return [
            'distance' => [
                'property' => 'distance',
                'type' => 'object',
                'required' => false,
                'swagger' => [
                    'description' => 'Filter playgrounds by distance in kilometers',
                    'name' => 'distance',
                    'type' => 'object',
                    'properties' => [
                        'lat' => ['type' => 'number', 'description' => 'Latitude of the center point'],
                        'lng' => ['type' => 'number', 'description' => 'Longitude of the center point'],
                        'radius' => ['type' => 'number', 'description' => 'Radius in kilometers']
                    ]
                ]
            ]
        ];
    }
}
