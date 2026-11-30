<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Client\ProductReview\Plugin\SearchElasticsearch\ResultFormatter;

use Codeception\Test\Unit;
use Elastica\Query;
use Elastica\Response;
use Elastica\Result;
use Elastica\ResultSet;
use Generated\Shared\Search\ProductReviewIndexMap;
use Generated\Shared\Transfer\ProductReviewTransfer;
use Spryker\Client\ProductReview\Plugin\SearchElasticsearch\ResultFormatter\PaginatedProductReviewsResultFormatterPlugin;
use Spryker\Client\ProductReview\Plugin\SearchElasticsearch\ResultFormatter\ProductReviewsResultFormatterPlugin;
use Spryker\Client\ProductReview\Plugin\SearchElasticsearch\ResultFormatter\RatingAggregationResultFormatterPlugin;
use Spryker\Client\ProductReview\ProductReviewConfig;
use SprykerTest\Client\ProductReview\ProductReviewClientTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Client
 * @group ProductReview
 * @group Plugin
 * @group SearchElasticsearch
 * @group ResultFormatter
 * @group ProductReviewSearchElasticsearchResultFormatterPluginTest
 * Add your own group annotations below this line
 */
class ProductReviewSearchElasticsearchResultFormatterPluginTest extends Unit
{
    /**
     * @uses \Spryker\Client\ProductReview\Plugin\Elasticsearch\QueryExpander\RatingAggregationQueryExpanderPlugin::AGGREGATION_NAME
     */
    protected const string AGGREGATION_NAME_RATING = 'rating-aggregation';

    protected const int ID_PRODUCT_REVIEW = 1001;

    protected const string REVIEW_SUMMARY = 'Test review summary';

    protected ProductReviewClientTester $tester;

    public function testProductReviewsResultFormatterPluginMapsDocumentsToProductReviewTransfers(): void
    {
        // Arrange
        $resultSet = $this->createResultSet([[
            ProductReviewTransfer::ID_PRODUCT_REVIEW => static::ID_PRODUCT_REVIEW,
            ProductReviewTransfer::SUMMARY => static::REVIEW_SUMMARY,
        ]]);

        // Act
        $productReviewTransfers = (new ProductReviewsResultFormatterPlugin())->formatResult($resultSet);

        // Assert
        $this->assertCount(1, $productReviewTransfers);
        $this->assertSame(static::ID_PRODUCT_REVIEW, $productReviewTransfers[0]->getIdProductReview());
        $this->assertSame(static::REVIEW_SUMMARY, $productReviewTransfers[0]->getSummary());
    }

    public function testPaginatedProductReviewsResultFormatterPluginLimitsCurrentPageToMaxPageAndUsesModuleConfig(): void
    {
        // Arrange
        $paginationConfigTransfer = (new ProductReviewConfig())->getPaginationConfig();
        $totalHits = $paginationConfigTransfer->getDefaultItemsPerPage() * 3;

        // Act
        $paginationSearchResultTransfer = (new PaginatedProductReviewsResultFormatterPlugin())
            ->formatResult($this->createResultSet([], $totalHits), [$paginationConfigTransfer->getParameterName() => 10]);

        // Assert
        $this->assertSame($totalHits, $paginationSearchResultTransfer->getNumFound());
        $this->assertSame(3, $paginationSearchResultTransfer->getMaxPage());
        $this->assertSame(3, $paginationSearchResultTransfer->getCurrentPage());
        $this->assertEquals($paginationConfigTransfer, $paginationSearchResultTransfer->getConfig());
    }

    public function testRatingAggregationResultFormatterPluginReturnsReviewCountsByRatingSortedByRatingDescending(): void
    {
        // Arrange
        $resultSet = $this->createResultSet([], 0, [
            static::AGGREGATION_NAME_RATING => [
        'buckets' => [
                ['key' => 3, 'doc_count' => 7],
                ['key' => 5, 'doc_count' => 2],
            ]],
        ]);

        // Act
        $reviewCountsByRating = (new RatingAggregationResultFormatterPlugin())->formatResult($resultSet);

        // Assert
        $this->assertSame([5 => 2, 3 => 7], $reviewCountsByRating);
    }

    /**
     * @param array<array<string, mixed>> $searchResultData
     * @param array<string, mixed> $aggregations
     */
    protected function createResultSet(array $searchResultData, int $totalHits = 0, array $aggregations = []): ResultSet
    {
        $results = array_map(
            fn (array $data): Result => new Result(['_source' => [ProductReviewIndexMap::SEARCH_RESULT_DATA => $data]]),
            $searchResultData,
        );
        $response = new Response(['hits' => ['total' => ['value' => $totalHits]], 'aggregations' => $aggregations]);

        return new ResultSet($response, new Query(), $results);
    }
}
