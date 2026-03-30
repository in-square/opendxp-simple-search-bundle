<?php

namespace InSquare\OpendxpSimpleSearchBundle\Service;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

readonly class SearchService
{
    public function __construct(
        private Connection $connection,
        private string     $tableName,
        private int        $snippetLength,
        private bool       $useBooleanMode,
        private int        $minSearchLength
    ) {}


    public function search(
        string $query,
        string $locale,
        int $site = 0,
        int $limit = 20,
        int $offset = 0,
        bool $publishedOnly = true
    ): array {
        $qb = $this->createSearchQueryBuilder($query, $locale, $site, $publishedOnly);
        if ($qb === null) {
            return [];
        }

        return $qb
            ->setMaxResults($limit)
            ->setFirstResult($offset)
            ->executeQuery()
            ->fetchAllAssociative();
    }

    public function createSearchQueryBuilder(
        string $query,
        string $locale,
        int $site = 0,
        bool $publishedOnly = true
    ): ?QueryBuilder {
        if (mb_strlen($query) < $this->minSearchLength) {
            return null;
        }

        $query = $this->prepareQuery($query);
        $matchExpression = sprintf(
            'MATCH(content) AGAINST(:query %s)',
            $this->useBooleanMode ? 'IN BOOLEAN MODE' : ''
        );

        $qb = $this->connection->createQueryBuilder()
            ->select(
                'id',
                'type',
                'class_name',
                'ext_id',
                'locale',
                'site',
                'is_published',
                sprintf('%s AS relevance', $matchExpression),
                sprintf('%s AS snippet', $this->getSnippetExpression())
            )
            ->from($this->tableName)
            ->where($matchExpression)
            ->andWhere('locale = :locale')
            ->andWhere('site = :site')
            ->orderBy('relevance', 'DESC')
            ->addOrderBy('updated_at', 'DESC')
            ->setParameter('query', $query)
            ->setParameter('locale', $locale)
            ->setParameter('site', $site, \PDO::PARAM_INT);

        if ($publishedOnly) {
            $qb->andWhere('is_published = 1');
        }

        return $qb;
    }

    public function count(
        string $query,
        string $locale,
        int $site = 0,
        bool $publishedOnly = true
    ): int {
        $qb = $this->createSearchQueryBuilder($query, $locale, $site, $publishedOnly);
        if ($qb === null) {
            return 0;
        }

        $result = $qb
            ->resetOrderBy()
            ->resetQueryPart('select')
            ->select('COUNT(*)')
            ->executeQuery();

        return (int) (method_exists($result, 'fetchColumn') ? $result->fetchColumn(0) : $result->fetchOne());
    }

    private function prepareQuery(string $query): string
    {
        $query = trim($query);

        if (!$this->useBooleanMode) {
            return $query;
        }

        $words = explode(' ', $query);
        $words = array_filter($words, fn($w) => mb_strlen($w) >= $this->minSearchLength);

        if (empty($words)) {
            return $query;
        }

        return implode(' ', array_map(fn($w) => "+{$w}*", $words));
    }

    private function getSnippetExpression(): string
    {
        return sprintf(
            "SUBSTRING(content, 1, %d)",
            $this->snippetLength
        );
    }

    private function cleanSnippet(string $snippet): string
    {
        $snippet = trim($snippet);

        if (mb_strlen($snippet) >= $this->snippetLength) {
            $snippet = mb_substr($snippet, 0, $this->snippetLength - 3) . '...';
        }

        return $snippet;
    }
}
