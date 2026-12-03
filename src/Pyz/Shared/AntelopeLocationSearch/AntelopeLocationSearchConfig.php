<?php

namespace Pyz\Shared\AntelopeLocationSearch;

use Spryker\Shared\Kernel\AbstractBundleConfig;

class AntelopeLocationSearchConfig extends AbstractBundleConfig
{

    public const ANTELOPE_LOCATION_PUBLISH_SEARCH_QUEUE = 'publish.search.antelopelocation';


    public const ANTELOPE_LOCATION_SYNC_SEARCH_QUEUE = 'sync.search.antelopelocation';


    public const ENTITY_PYZ_ANTELOPE_LOCATION_CREATE = 'Entity.pyz_antelope_location.create';


    public const ENTITY_PYZ_ANTELOPE_LOCATION_UPDATE = 'Entity.pyz_antelope_location.update';


    public const ENTITY_PYZ_ANTELOPE_LOCATION_DELETE = 'Entity.pyz_antelope_location.delete';


    public const ANTELOPE_LOCATION_PUBLISH = 'AntelopeLocationSearch.antelope_location.publish';


    public const ANTELOPE_LOCATION_UNPUBLISH = 'AntelopeLocationSearch.antelope_location.unpublish';
}