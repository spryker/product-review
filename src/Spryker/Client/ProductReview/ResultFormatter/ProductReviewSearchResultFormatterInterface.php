<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ProductReview\ResultFormatter;

use Generated\Shared\Transfer\PaginationSearchResultTransfer;

interface ProductReviewSearchResultFormatterInterface
{
    /**
     * @param array<array<string, mixed>> $documentSources
     *
     * @return array<\Generated\Shared\Transfer\ProductReviewTransfer>
     */
    public function formatProductReviews(array $documentSources): array;

    /**
     * @param array<string, mixed> $requestParameters
     */
    public function formatPagination(int $totalHits, array $requestParameters): PaginationSearchResultTransfer;

    /**
     * @param array<string, mixed> $ratingAggregation
     *
     * @return array<int, int> Keys are ratings, values are review counts, sorted by rating descending.
     */
    public function formatRatingAggregation(array $ratingAggregation): array;
}
