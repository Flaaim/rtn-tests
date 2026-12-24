<?php

declare(strict_types=1);

namespace App\Testing\Query\Test;

use App\Testing\Entity\Test\Status;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;

/** @psalm-suppress UnusedClass */
final readonly class TestFetcher implements TestFetcherInterface
{
    public function __construct(
        private Connection $connection
    ) {}

    /**
     * @return array{items: list<array<string, mixed>>, totalCount: int}
     * @throws Exception
     */
    public function getPaginated(Filter $filter = new Filter(), int $page = 1, int $limit = 15): array
    {
        $page = max(1, $page);
        $limit = min(max(1, $limit), 100);
        $offset = ($page - 1) * $limit;

        $qb = $this->connection->createQueryBuilder();

        $qb->select('t.id, t.status, t.name, t.created_at, t.cipher, tc.name as category_name')
            ->leftJoin('t', 'test_categories', 'tc', 't.category_id = tc.id')
            ->from('tests', 't');

        if (null !== $filter->categoryId) {
            $qb->andWhere('t.category_id = :categoryId')
                ->setParameter('categoryId', $filter->categoryId);
        }

        if (null !== $filter->status) {
            $qb->andWhere('t.status = :status')
                ->setParameter('status', $filter->status);
        }

        if (null !== $filter->search) {
            $qb->andWhere($qb->expr()->or(
                $qb->expr()->like('t.name', ':search'),
                $qb->expr()->like('t.cipher', ':search')
            ))
                ->setParameter('search', '%' . $filter->search . '%');
        }

        $countQb = clone $qb;
        $totalCount = (int)$countQb->select('COUNT(t.id)')
            ->executeQuery()
            ->fetchOne();

        $rows = $qb->select('t.id, t.status, t.name, t.created_at, t.cipher, tc.name as category_name')
            ->orderBy('t.name', 'ASC')
            ->setFirstResult($offset)
            ->setMaxResults($limit)
            ->executeQuery()
            ->fetchAllAssociative();

        return [
            'items' => $rows,
            'totalCount' => $totalCount,
        ];
    }

    public function getOneById(string $id): array
    {
        $qb = $this->connection->createQueryBuilder();

        $result = $qb->select(
            '
            t.id,
            t.name,
            t.cipher,
            t.description,
            t.status,
            t.allowed_mistakes,
            t.course_ids,
            t.slug,
            t.tickets,
            t.created_at,
            t.category_id,
            tc.name as category_name,
            t.number_of_tickets,
            t.number_questions_in_ticket',
        )->from('tests', 't')

            ->where($qb->expr()->eq('t.id', ':id'))
            ->leftJoin('t', 'test_categories', 'tc', 't.category_id = tc.id')
            ->setParameter('id', $id)
            ->executeQuery();

        $row = $result->fetchAssociative();
        $test = [];
        if (false !== $row) {
            $test = [
                'id' => $row['id'],
                'name' => $row['name'],
                'cipher' => $row['cipher'],
                'description' => $row['description'],
                'status' => $row['status'],
                'slug' => $row['slug'],
                'course_ids' => $row['course_ids'],
                'tickets' => $row['tickets'],
                'created_at' => $row['created_at'],
                'settings' => [
                    'allowedMistakes' => $row['allowed_mistakes'],
                    'numberOfTickets' => $row['number_of_tickets'],
                    'numberQuestionsInTicket' => $row['number_questions_in_ticket'],
                ],
                'category' => [
                    'id' => $row['category_id'],
                    'name' => $row['category_name'],
                ],
            ];

            $courseIds = json_decode($test['course_ids'], true, JSON_THROW_ON_ERROR);

            if (!empty($courseIds) && \is_array($courseIds)) {
                $qbCourses = $this->connection->createQueryBuilder();

                $courses = $qbCourses->select('c.course_id, c.name')
                    ->from('courses', 'c')
                    ->where($qbCourses->expr()->in('c.course_id', ':courseIds'))
                    ->setParameter('courseIds', array_values(array_unique($courseIds)), ArrayParameterType::STRING)
                    ->executeQuery()
                    ->fetchAllAssociative();

                $test['courses'] = $courses;
            } else {
                $test['courses'] = [];
            }

            $tickets = json_decode($test['tickets'], true, JSON_THROW_ON_ERROR);
            $allQuestionIds = [];
            foreach ($tickets as $ticket) {
                if (!empty($ticket['questionIds']) && \is_array($ticket['questionIds'])) {
                    $allQuestionIds = array_merge($allQuestionIds, $ticket['questionIds']);
                }
            }
            $allQuestionIds = array_unique($allQuestionIds);

            $questionsById = [];

            if (!empty($allQuestionIds)) {
                $qbQuestions = $this->connection->createQueryBuilder();
                $questionsRaw = $qbQuestions->select('q.id, q.text, q.question_img, q.form, q.answers')
                    ->from('questions', 'q')
                    ->where($qbQuestions->expr()->in('q.id', ':questionIds'))
                    ->setParameter('questionIds', $allQuestionIds, ArrayParameterType::STRING)
                    ->executeQuery()
                    ->fetchAllAssociative();

                foreach ($questionsRaw as $q) {
                    $q['answers'] = json_decode($q['answers'], true, 512, JSON_THROW_ON_ERROR);
                    $questionsById[$q['id']] = $q;
                }
            }
            $data = [];
            foreach ($tickets as $ticket) {
                $ticketQuestions = [];
                if (!empty($ticket['questionIds']) && \is_array($ticket['questionIds'])) {
                    foreach ($ticket['questionIds'] as $qId) {
                        if (isset($questionsById[$qId])) {
                            $ticketQuestions[] = $questionsById[$qId];
                        }
                    }
                }

                $data[] = [
                    'number' => $ticket['number'],
                    'questions' => $ticketQuestions,
                ];
            }
            $test['tickets'] = $data;
        }

        return $test ?: [];
    }

    public function getByCategory(string $categorySlug): array
    {
        $qb = $this->connection->createQueryBuilder();

        return $qb->select('t.id, t.name, t.cipher, t.description, t.status, t.slug, t.created_at')
            ->from('tests', 't')
            ->innerJoin('t', 'test_categories', 'c', 't.category_id = c.id')
            ->where('c.slug = :slug')
            ->andWhere('t.status = :status')
            ->setParameter('slug', $categorySlug)
            ->setParameter('status', Status::ACTIVE)
            ->orderBy('t.name', 'ASC')
            ->executeQuery()
            ->fetchAllAssociative();
    }

    public function getBySlug(string $slug): array
    {
        $qb = $this->connection->createQueryBuilder();

        $result = $qb->select(
            '
            t.id,
            t.name,
            t.cipher,
            t.description,
            t.status,
            t.allowed_mistakes,
            t.course_ids,
            t.slug,
            t.tickets,
            t.created_at,
            t.number_of_tickets,
            t.number_questions_in_ticket',
        )->from('tests', 't')
            ->leftJoin('t', 'test_categories', 'c', 't.category_id = c.id')
            ->where('t.slug = :slug')
            ->andWhere('t.status = :status')
            ->setParameter('slug', $slug)
            ->setParameter('status', Status::ACTIVE)
            ->executeQuery();

        $row = $result->fetchAssociative();

        $test = [];
        if (false !== $row) {
            $test = [
                'id' => $row['id'],
                'name' => $row['name'],
                'cipher' => $row['cipher'],
                'description' => $row['description'],
                'status' => $row['status'],
                'courseIds' => json_decode($row['course_ids'], true, JSON_THROW_ON_ERROR),
                'slug' => $row['slug'],
                'tickets' => $row['tickets'],
                'createdAt' => $row['created_at'],
                'settings' => [
                    'allowedMistakes' => $row['allowed_mistakes'],
                    'numberOfTickets' => $row['number_of_tickets'],
                    'numberQuestionsInTicket' => $row['number_questions_in_ticket'],
                ],
            ];
            $tickets = json_decode($test['tickets'], true, JSON_THROW_ON_ERROR);
            $ticketNumbers = array_map(static function (array $ticket): array {
                unset($ticket['questionIds']);
                return $ticket;
            }, $tickets);

            $test['tickets'] = $ticketNumbers;
        }

        return $test ?: [];
    }

    public function getCompetencyMatrix(string $actorId): array
    {
        $qb = $this->connection->createQueryBuilder();

        $statuses = [
            \App\Testing\Entity\Attempt\Status::STATUS_PASSED,
            \App\Testing\Entity\Attempt\Status::STATUS_FAILED,
        ];

        $rows = $qb->select(
            't.id as test_id',
            't.name as test_name',
            't.cipher as test_cipher',
            'COUNT(ans.id) as total_answers',
            'SUM(CASE WHEN ans.is_correct = true THEN 1 ELSE 0 END) as correct_answers'
        )
            ->from('answers', 'ans')
            ->join('ans', 'attempts', 'a', 'ans.attempt_id = a.id')
            ->join('a', 'tests', 't', 'a.test_id = t.id')
            ->where('a.user_id = :actorId')
            ->andWhere($qb->expr()->in('a.status', ':statuses'))
            ->setParameter('actorId', $actorId)
            ->setParameter('statuses', $statuses, ArrayParameterType::STRING)
            ->groupBy('t.id', 't.name, t.cipher')
            ->orderBy('SUM(CASE WHEN ans.is_correct = true THEN 1 ELSE 0 END) * 100.0 / COUNT(ans.id)', 'ASC')
            ->executeQuery()
            ->fetchAllAssociative();

        $matrix = [
            'excellent' => [], // > 80%
            'good' => [],      // 50-80%
            'needsWork' => [], // < 50%
        ];

        foreach ($rows as $row) {
            $total = (int)$row['total_answers'];
            $correct = (int)$row['correct_answers'];
            $percentage = ($total > 0) ? (($correct * 100) / $total) : 0;

            $item = [
                'id' => $row['test_id'],
                'name' => $row['test_name'],
                'cipher' => $row['test_cipher'],
                'percentage' => round($percentage, 1),
                'total' => $total,
            ];

            if ($percentage >= 80) {
                $matrix['excellent'][] = $item;
            } elseif ($percentage >= 50) {
                $matrix['good'][] = $item;
            } else {
                $matrix['needsWork'][] = $item;
            }
        }

        return $matrix;
    }

    public function getOneByCourseId(string $courseId): ?array
    {
        $qb = $this->connection->createQueryBuilder();

        $result = $qb->select(
            '
        t.id,
        t.name,
        t.description,
        t.slug,
        c.id as category_id,
        c.name as category_name,
        c.slug as category_slug,
        p.id as parent_id,
        p.name as parent_name,
        p.slug as parent_slug
        '
        )
            ->from('tests', 't')
            ->leftJoin('t', 'test_categories', 'c', 't.category_id = c.id')
            ->leftJoin('c', 'test_categories', 'p', 'c.parent_id = p.id')
            ->where('t.course_ids @> :courseIdJson')
            ->setParameter('courseIdJson', json_encode([$courseId]))
            ->setMaxResults(1)
            ->executeQuery()
            ->fetchAssociative();

        if (false === $result) {
            return null;
        }

        return [
            'test_id' => $result['id'],
            'name' => $result['name'],
            'description' => $result['description'],
            'slug' => $result['slug'],
            'category' => [
                'id' => $result['category_id'],
                'name' => $result['category_name'],
                'slug' => $result['category_slug'],
                'parent' => $result['parent_id'] ? [
                    'id' => $result['parent_id'],
                    'name' => $result['parent_name'],
                    'slug' => $result['parent_slug'],
                ] : null,
            ],
        ];
    }

    public function getAllTestIdByCourseId(string $courseId): array
    {
        $qb = $this->connection->createQueryBuilder();

        return $qb->select(
            't.id',
        )->from('tests', 't')
            ->where('t.course_ids @> :courseIdJson')
            ->setParameter('courseIdJson', json_encode([$courseId]))
            ->executeQuery()
            ->fetchAllAssociative();
    }
}
