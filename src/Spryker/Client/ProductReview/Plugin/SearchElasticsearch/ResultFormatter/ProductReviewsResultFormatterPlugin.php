<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ProductReview\Plugin\SearchElasticsearch\ResultFormatter;

use Elastica\Result;
use Elastica\ResultSet;
use Spryker\Client\SearchElasticsearch\Plugin\ResultFormatter\AbstractElasticsearchResultFormatterPlugin;

/**
 * @method \Spryker\Client\ProductReview\ProductReviewFactory getFactory()
 */
class ProductReviewsResultFormatterPlugin extends AbstractElasticsearchResultFormatterPlugin
{
    public const string NAME = 'productReviews';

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
     * @return array<\Generated\Shared\Transfer\ProductReviewTransfer>
     */
    protected function formatSearchResult(ResultSet $searchResult, array $requestParameters): array
    {
        return $this->getFactory()
            ->createProductReviewSearchResultFormatter()
            ->formatProductReviews($this->getDocumentSources($searchResult));
    }

    /**
     * @return array<array<string, mixed>>
     */
    protected function getDocumentSources(ResultSet $searchResult): array
    {
        return array_map(static fn (Result $result): array => $result->getSource(), $searchResult->getResults());
    }
}
