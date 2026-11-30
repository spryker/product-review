<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ProductReview\ResultFormatter;

use Generated\Shared\Search\ProductReviewIndexMap;
use Generated\Shared\Transfer\PaginationSearchResultTransfer;
use Generated\Shared\Transfer\ProductReviewTransfer;
use Spryker\Client\ProductReview\Pagination\ProductReviewPaginationConfigReaderInterface;

class ProductReviewSearchResultFormatter implements ProductReviewSearchResultFormatterInterface
{
    protected const string KEY_BUCKETS = 'buckets';

    protected const string KEY_BUCKET_KEY = 'key';

    protected const string KEY_BUCKET_DOC_COUNT = 'doc_count';

    public function __construct(protected ProductReviewPaginationConfigReaderInterface $productReviewPaginationConfigReader)
    {
    }

    /**
     * @param array<array<string, mixed>> $documentSources
     *
     * @return array<\Generated\Shared\Transfer\ProductReviewTransfer>
     */
    public function formatProductReviews(array $documentSources): array
    {
        $productReviewTransfers = [];

        foreach ($documentSources as $documentSource) {
            $productReviewTransfers[] = (new ProductReviewTransfer())
                ->fromArray($documentSource[ProductReviewIndexMap::SEARCH_RESULT_DATA], true);
        }

        return $productReviewTransfers;
    }

    /**
     * @param array<string, mixed> $requestParameters
     */
    public function formatPagination(int $totalHits, array $requestParameters): PaginationSearchResultTransfer
    {
        $itemsPerPage = $this->productReviewPaginationConfigReader->getCurrentItemsPerPage($requestParameters);
        $maxPage = (int)ceil($totalHits / $itemsPerPage);
        $currentPage = min($this->productReviewPaginationConfigReader->getCurrentPage($requestParameters), $maxPage);

        return (new PaginationSearchResultTransfer())
            ->setNumFound($totalHits)
            ->setCurrentPage($currentPage)
            ->setMaxPage($maxPage)
            ->setCurrentItemsPerPage($itemsPerPage)
            ->setConfig($this->productReviewPaginationConfigReader->getPaginationConfig());
    }

    /**
     * @param array<string, mixed> $ratingAggregation
     *
     * @return array<int, int> Keys are ratings, values are review counts, sorted by rating descending.
     */
    public function formatRatingAggregation(array $ratingAggregation): array
    {
        $reviewCountsByRating = [];

        foreach ($ratingAggregation[static::KEY_BUCKETS] as $bucket) {
            $reviewCountsByRating[$bucket[static::KEY_BUCKET_KEY]] = $bucket[static::KEY_BUCKET_DOC_COUNT];
        }

        krsort($reviewCountsByRating);

        return $reviewCountsByRating;
    }
}
