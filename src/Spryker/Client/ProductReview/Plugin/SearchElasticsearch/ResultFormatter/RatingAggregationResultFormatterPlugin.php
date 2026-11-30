<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ProductReview\Plugin\SearchElasticsearch\ResultFormatter;

use Elastica\ResultSet;
use Spryker\Client\SearchElasticsearch\Plugin\ResultFormatter\AbstractElasticsearchResultFormatterPlugin;

/**
 * @method \Spryker\Client\ProductReview\ProductReviewFactory getFactory()
 */
class RatingAggregationResultFormatterPlugin extends AbstractElasticsearchResultFormatterPlugin
{
    public const string NAME = 'ratingAggregation';

    /**
     * @uses \Spryker\Client\ProductReview\Plugin\Elasticsearch\QueryExpander\RatingAggregationQueryExpanderPlugin::AGGREGATION_NAME
     */
    protected const string AGGREGATION_NAME_RATING = 'rating-aggregation';

    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function getName(): string
    {
        return static::NAME;
    }

    /**
     * @param array<string, mixed> $requestParameters
     *
     * @return array<int, int>
     */
    protected function formatSearchResult(ResultSet $searchResult, array $requestParameters): array
    {
        return $this->getFactory()
            ->createProductReviewSearchResultFormatter()
            ->formatRatingAggregation($searchResult->getAggregation(static::AGGREGATION_NAME_RATING));
    }
}
