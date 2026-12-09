<?php

/**
 * Pimcore
 *
 * This source file is available under two different licenses:
 * - GNU General Public License version 3 (GPLv3)
 * - Pimcore Commercial License (PCL)
 * Full copyright and license information is available in
 * LICENSE.md which is distributed with this source code.
 *
 *  @copyright  Copyright (c) Pimcore GmbH (http://www.pimcore.org)
 *  @license    http://www.pimcore.org/license     GPLv3 and PCL
 */

namespace Pimcore\Bundle\DataHubBundle\GraphQL\DataObjectType;

use GraphQL\Type\Definition\ResolveInfo;
use GraphQL\Type\Definition\UnionType;
use Pimcore\Bundle\DataHubBundle\GraphQL\FieldcollectionDescriptor;
use Pimcore\Bundle\DataHubBundle\GraphQL\Service;
use Pimcore\Bundle\DataHubBundle\GraphQL\Traits\ServiceTrait;
use Pimcore\Cache\RuntimeCache;
use Symfony\Component\DependencyInjection\ContainerAwareInterface;
use Symfony\Component\DependencyInjection\ContainerAwareTrait;

class FieldcollectionType extends UnionType implements ContainerAwareInterface
{
    use ContainerAwareTrait;

    use ServiceTrait;

    /**
     * The fieldcollection types of the union, from $config['types'].
     *
     * Not named $types: since webonyx/graphql-php 15.52.1 UnionType has a
     * protected typed $types of its own - redeclaring it doesn't compile.
     *
     * @var array
     */
    protected $fieldcollectionTypes = [];

    /**
     * @param Service $graphQlService
     * @param array $config
     */
    public function __construct(Service $graphQlService, $config = [])
    {
        $this->fieldcollectionTypes = $config['types'];
        $this->setGraphQLService($graphQlService);

        parent::__construct($config);
    }

    /**
     * @return array
     *
     * @throws \Exception
     */
    public function getTypes(): array
    {
        return $this->fieldcollectionTypes;
    }

    /**
     * @inheritdoc
     *
     * @return callable|null
     */
    public function resolveType($element, $context, ResolveInfo $info)
    {
        if ($element instanceof FieldcollectionDescriptor) {
            $fcName = $element['__fcType'];
            $fcKey = 'graphql_fieldcollection_' . $fcName;
            $type = RuntimeCache::get($fcKey);

            return $type;
        }

        return null;
    }
}
